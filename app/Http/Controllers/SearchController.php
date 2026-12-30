<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\InventoryItem;
use App\Models\Invoice;
use App\Models\LabOrder;
use App\Models\Patient;
use App\Models\Report;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $query = trim($validated['q'] ?? '');
        $results = [
            'patients' => collect(),
            'doctors' => collect(),
            'appointments' => collect(),
            'lab_orders' => collect(),
            'invoices' => collect(),
            'inventory_items' => collect(),
            'reports' => collect(),
        ];

        if ($query !== '') {
            $term = "%{$query}%";
            $results['patients'] = Patient::query()
                ->where(function (Builder $builder) use ($query, $term): void {
                    $builder->where('first_name', 'like', $term)
                        ->orWhere('last_name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('phone', 'like', $term);

                    if (ctype_digit($query)) {
                        $builder->orWhere('id', (int) $query);
                    }
                })
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->limit(8)
                ->get();

            $results['doctors'] = Doctor::query()
                ->with('department:id,name')
                ->where(function (Builder $builder) use ($term): void {
                    $builder->where('name', 'like', $term)
                        ->orWhere('specialization', 'like', $term)
                        ->orWhereHas('department', fn (Builder $department) => $department->where('name', 'like', $term));
                })
                ->orderBy('name')
                ->limit(8)
                ->get();

            $results['appointments'] = Appointment::query()
                ->with(['patient:id,first_name,last_name', 'doctor:id,name'])
                ->where(function (Builder $builder) use ($term): void {
                    $builder->where('appointment_no', 'like', $term)
                        ->orWhere('status', 'like', $term)
                        ->orWhereHas('patient', function (Builder $patient) use ($term): void {
                            $patient->where('first_name', 'like', $term)
                                ->orWhere('last_name', 'like', $term);
                        })
                        ->orWhereHas('doctor', fn (Builder $doctor) => $doctor->where('name', 'like', $term));
                })
                ->latest('appointment_date')
                ->limit(8)
                ->get();

            $results['lab_orders'] = LabOrder::query()
                ->with('patient:id,first_name,last_name')
                ->where(function (Builder $builder) use ($term): void {
                    $builder->where('order_no', 'like', $term)
                        ->orWhere('status', 'like', $term)
                        ->orWhereHas('patient', function (Builder $patient) use ($term): void {
                            $patient->where('first_name', 'like', $term)
                                ->orWhere('last_name', 'like', $term);
                        })
                        ->orWhereHas('items', fn (Builder $item) => $item->where('test_name_snapshot', 'like', $term));
                })
                ->latest('ordered_at')
                ->limit(8)
                ->get();

            $results['invoices'] = Invoice::query()
                ->with('patient:id,first_name,last_name')
                ->where(function (Builder $builder) use ($term): void {
                    $builder->where('invoice_no', 'like', $term)
                        ->orWhere('status', 'like', $term)
                        ->orWhereHas('patient', function (Builder $patient) use ($term): void {
                            $patient->where('first_name', 'like', $term)
                                ->orWhere('last_name', 'like', $term);
                        });
                })
                ->latest('invoice_date')
                ->limit(8)
                ->get();

            $results['inventory_items'] = InventoryItem::query()
                ->where(function (Builder $builder) use ($term): void {
                    $builder->where('name', 'like', $term)
                        ->orWhere('sku', 'like', $term)
                        ->orWhere('unit', 'like', $term);
                })
                ->orderBy('name')
                ->limit(8)
                ->get();

            $results['reports'] = Report::query()
                ->where('name', 'like', $term)
                ->orWhere('type', 'like', $term)
                ->latest()
                ->limit(8)
                ->get();
        }

        return view('search.results', [
            'query' => $query,
            'results' => $results,
            'groups' => [
                ['key' => 'patients', 'title' => 'Patients', 'route' => 'patients.show'],
                ['key' => 'doctors', 'title' => 'Doctors', 'route' => 'doctors.show'],
                ['key' => 'appointments', 'title' => 'Appointments', 'route' => 'appointments.show'],
                ['key' => 'lab_orders', 'title' => 'Laboratory orders', 'route' => 'lab-orders.show'],
                ['key' => 'invoices', 'title' => 'Invoices', 'route' => 'invoices.show'],
                ['key' => 'inventory_items', 'title' => 'Inventory', 'route' => 'inventory-items.show'],
                ['key' => 'reports', 'title' => 'Reports', 'route' => 'reports.show'],
            ],
        ]);
    }
}
