<?php

namespace App\Services;

use App\Models\LabOrder;
use App\Models\LabOrderItem;
use Illuminate\Database\Eloquent\Builder;

class LabReportService extends BaseReportService
{
    protected array $testTypes = [];

    protected array $doctors = [];

    protected array $departments = [];

    public function filterByTestType(?string $testType): self
    {
        if ($testType) {
            $this->testTypes = [$testType];
        }

        return $this;
    }

    public function filterByDoctor(?int $doctorId): self
    {
        if ($doctorId) {
            $this->doctors = [$doctorId];
        }

        return $this;
    }

    public function filterByDepartment(?int $departmentId): self
    {
        if ($departmentId) {
            $this->departments = [$departmentId];
        }

        return $this;
    }

    public function generateSummary(): array
    {
        $orders = $this->ordersQuery();
        $activeOrderIds = (clone $orders)
            ->where('status', '!=', 'cancelled')
            ->select('lab_orders.id');

        return [
            'total_orders' => (clone $orders)->count(),
            'pending_orders' => (clone $orders)->where('status', 'pending')->count(),
            'in_progress_orders' => (clone $orders)->where('status', 'in_progress')->count(),
            'completed_orders' => (clone $orders)->where('status', 'completed')->count(),
            'verified_orders' => (clone $orders)->where('status', 'verified')->count(),
            'pending_results' => LabOrderItem::whereIn('lab_order_id', $activeOrderIds)->where('status', 'pending')->count(),
            'unverified_results' => LabOrderItem::whereIn('lab_order_id', $activeOrderIds)->where('status', 'entered')->count(),
            'verified_results' => LabOrderItem::whereIn('lab_order_id', $activeOrderIds)->where('status', 'verified')->count(),
        ];
    }

    public function generateData(): array
    {
        return [
            'orders' => $this->ordersQuery()
                ->with(['patient', 'doctor', 'items.test'])
                ->latest('ordered_at')
                ->orderByDesc('id')
                ->paginate($this->perPage)
                ->withQueryString(),
        ];
    }

    public function generateCharts(): array
    {
        return [];
    }

    public function generate(): array
    {
        return [
            'date_range' => $this->getDateRange(),
            'summary' => $this->generateSummary(),
            'data' => $this->generateData(),
            'generated_at' => now(),
        ];
    }

    private function ordersQuery(): Builder
    {
        return LabOrder::query()
            ->when($this->startDate, fn (Builder $query) => $query->where('ordered_at', '>=', $this->startDate))
            ->when($this->endDate, fn (Builder $query) => $query->where('ordered_at', '<=', $this->endDate))
            ->when($this->doctors, fn (Builder $query) => $query->whereIn('doctor_id', $this->doctors))
            ->when($this->departments, fn (Builder $query) => $query->whereHas(
                'doctor',
                fn (Builder $doctorQuery) => $doctorQuery->whereIn('department_id', $this->departments)
            ))
            ->when($this->testTypes, fn (Builder $query) => $query->whereHas(
                'items',
                fn (Builder $itemQuery) => $itemQuery->whereIn('test_code_snapshot', $this->testTypes)
            ));
    }
}
