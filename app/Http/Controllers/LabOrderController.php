<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\LabOrder;
use App\Models\LabOrderItem;
use App\Models\LabTest;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LabOrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = LabOrder::with(['patient', 'requester'])
            ->withCount('items');

        if ($request->query('filter') === 'active') {
            $query->whereIn('status', ['pending', 'in_progress']);
        } elseif ($request->query('filter') === 'unverified') {
            $query->whereHas('items', fn ($items) => $items
                ->where('status', 'entered')
                ->whereNull('verified_at'));
        }

        $orders = $query
            ->latest('ordered_at')
            ->paginate($this->perPage($request))
            ->withQueryString();

        return view('lab.orders.index', [
            'orders' => $orders,
            'orderFilter' => $request->query('filter'),
        ]);
    }

    public function create(): View
    {
        $patients = Patient::orderBy('last_name')->orderBy('first_name')->get();
        $doctors = Doctor::where('is_active', true)->orderBy('name')->get();
        $tests = LabTest::where('is_active', true)->orderBy('name')->get();

        return view('lab.orders.create', compact('patients', 'doctors', 'tests'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'doctor_id' => ['nullable', 'exists:doctors,id'],
            'clinical_notes' => ['nullable', 'string', 'max:5000'],
            'test_ids' => ['required', 'array', 'min:1'],
            'test_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('lab_tests', 'id')->where('is_active', true),
            ],
        ]);

        $order = DB::transaction(function () use ($data, $request): LabOrder {
            $order = LabOrder::create([
                'order_no' => 'LAB-' . Str::ulid(),
                'patient_id' => $data['patient_id'],
                'doctor_id' => $data['doctor_id'] ?? null,
                'doctor_name_snapshot' => isset($data['doctor_id'])
                    ? Doctor::findOrFail($data['doctor_id'])->name
                    : null,
                'requested_by' => $request->user()->id,
                'status' => 'pending',
                'clinical_notes' => $data['clinical_notes'] ?? null,
                'ordered_at' => now(),
            ]);

            $tests = LabTest::whereIn('id', $data['test_ids'])
                ->where('is_active', true)
                ->get()
                ->keyBy('id');
            abort_unless($tests->count() === count($data['test_ids']), 422, 'Only active catalog tests can be ordered.');

            foreach ($data['test_ids'] as $testId) {
                $test = $tests->get($testId);
                $order->items()->create([
                    'lab_test_id' => $test->id,
                    'test_code_snapshot' => $test->code,
                    'test_name_snapshot' => $test->name,
                    'specimen_type_snapshot' => $test->specimen_type,
                    'unit_snapshot' => $test->unit,
                    'reference_range_snapshot' => $test->reference_range,
                    'status' => 'pending',
                ]);
            }

            return $order;
        });

        return redirect()->route('lab-orders.show', $order)->with('success', 'Laboratory order created.');
    }

    public function show(Request $request, LabOrder $labOrder): View
    {
        $labOrder->load(['patient', 'doctor', 'requester']);
        $items = $labOrder->items()
            ->with(['test', 'enteredBy', 'verifiedBy'])
            ->orderBy('id')
            ->paginate($this->perPage($request))
            ->withQueryString();

        return view('lab.orders.show', ['order' => $labOrder, 'items' => $items]);
    }

    public function storeResult(Request $request, LabOrder $labOrder, LabOrderItem $item): RedirectResponse
    {
        abort_unless($item->lab_order_id === $labOrder->id, 404);

        $data = $request->validate([
            'result_value' => ['required', 'string', 'max:5000'],
            'result_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($item, $labOrder, $request, $data): void {
            $order = LabOrder::query()->lockForUpdate()->findOrFail($labOrder->id);
            $lockedItem = LabOrderItem::query()->lockForUpdate()->findOrFail($item->id);
            abort_unless($lockedItem->lab_order_id === $order->id, 404);
            abort_unless($lockedItem->status !== 'verified' && $order->status !== 'cancelled', 409, 'Verified or cancelled laboratory work cannot be changed.');

            $lockedItem->update([
                ...$data,
                'status' => 'entered',
                'entered_by' => $request->user()->id,
                'entered_at' => now(),
                'verified_by' => null,
                'verified_at' => null,
            ]);
            $this->refreshOrderStatus($order);
        });

        return back()->with('success', 'Result saved as unverified.');
    }

    public function verifyResult(Request $request, LabOrder $labOrder, LabOrderItem $item): RedirectResponse
    {
        abort_unless($item->lab_order_id === $labOrder->id, 404);

        DB::transaction(function () use ($item, $labOrder, $request): void {
            $order = LabOrder::query()->lockForUpdate()->findOrFail($labOrder->id);
            $lockedItem = LabOrderItem::query()->lockForUpdate()->findOrFail($item->id);
            abort_unless($lockedItem->lab_order_id === $order->id, 404);
            abort_unless($order->status !== 'cancelled', 409, 'Cancelled laboratory orders cannot be verified.');
            abort_unless(
                $lockedItem->status === 'entered' && filled($lockedItem->result_value) && $lockedItem->entered_by,
                409,
                'A saved result with an identified author is required before verification.'
            );
            abort_unless($lockedItem->entered_by !== $request->user()->id, 403, 'A different authorized user must verify this result.');

            $lockedItem->update([
                'status' => 'verified',
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);
            $this->refreshOrderStatus($order);
        });

        return back()->with('success', 'Laboratory result verified.');
    }

    public function cancel(LabOrder $labOrder): RedirectResponse
    {
        DB::transaction(function () use ($labOrder): void {
            $order = LabOrder::query()->lockForUpdate()->findOrFail($labOrder->id);
            abort_unless(
                $order->status === 'pending' && !$order->items()->where('status', '!=', 'pending')->exists(),
                409,
                'An order can only be cancelled before result entry.'
            );
            $order->update(['status' => 'cancelled']);
        });

        return back()->with('success', 'Laboratory order cancelled.');
    }

    public function print(LabOrder $labOrder): View
    {
        abort_unless(
            $labOrder->status === 'verified'
                && $labOrder->items()->exists()
                && !$labOrder->items()->where('status', '!=', 'verified')->exists(),
            409,
            'Only fully verified laboratory orders can be printed as final reports.'
        );

        $labOrder->load(['patient', 'doctor', 'requester', 'items.test', 'items.enteredBy', 'items.verifiedBy']);

        return view('lab.orders.print', ['order' => $labOrder]);
    }

    private function refreshOrderStatus(LabOrder $order): void
    {
        $statuses = $order->items()->pluck('status');

        $status = $statuses->every(fn (string $value): bool => $value === 'verified')
            ? 'verified'
            : ($statuses->every(fn (string $value): bool => $value !== 'pending') ? 'completed' : 'in_progress');

        $order->update(['status' => $status]);
    }
}
