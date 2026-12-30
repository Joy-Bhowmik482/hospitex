<?php

namespace App\Services;

use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Bed;
use App\Models\Invoice;
use App\Models\LabOrder;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class DashboardAnalyticsService
{
    public function generate(string $period): array
    {
        if (! in_array($period, ['7d', '30d', '6m'], true)) {
            throw new InvalidArgumentException('Unsupported dashboard analytics period.');
        }

        $today = today();
        $isMonthly = $period === '6m';
        $startDate = match ($period) {
            '7d' => $today->copy()->subDays(6)->startOfDay(),
            '30d' => $today->copy()->subDays(29)->startOfDay(),
            '6m' => $today->copy()->startOfMonth()->subMonths(5)->startOfDay(),
        };
        $endDate = $today->copy()->endOfDay();
        $periods = $this->periods($startDate, $period);

        $patientRegistrations = $this->dateSeries(
            Patient::query(),
            'created_at',
            $startDate,
            $endDate,
            $periods,
            $isMonthly
        );
        $appointmentActivity = $this->dateSeries(
            Appointment::query(),
            'appointment_date',
            $startDate,
            $endDate,
            $periods,
            $isMonthly
        );

        $revenueRows = Invoice::query()
            ->selectRaw('DATE(invoice_date) as period_date, SUM(net_total) as total')
            ->where('status', '!=', 'Cancelled')
            ->whereBetween('invoice_date', [$startDate->toDateString(), $today->toDateString()])
            ->groupBy('period_date')
            ->orderBy('period_date')
            ->get();

        $labStatuses = [
            'pending' => ['Pending', '#e99a55'],
            'in_progress' => ['In progress', '#3a8b9b'],
            'completed' => ['Completed', '#197c6b'],
            'verified' => ['Verified', '#5f9e75'],
            'cancelled' => ['Cancelled', '#9aa8a4'],
        ];
        $labCounts = LabOrder::query()
            ->selectRaw('status, COUNT(*) as total')
            ->whereBetween('ordered_at', [$startDate, $endDate])
            ->groupBy('status')
            ->pluck('total', 'status');

        $bedCounts = Bed::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $bedStatuses = [
            'Occupied' => ['Occupied', '#e99a55'],
            'Available' => ['Available', '#197c6b'],
            'Maintenance' => ['Maintenance', '#9aa8a4'],
        ];

        return [
            'periodLabel' => match ($period) {
                '7d' => 'Past 7 days',
                '30d' => 'Past 30 days',
                '6m' => 'Past 6 months',
            },
            'patientRegistrations' => [
                'labels' => $this->periodLabels($periods),
                'datasets' => [[
                    'label' => 'New patients',
                    'data' => $patientRegistrations,
                    'backgroundColor' => 'rgba(25, 124, 107, 0.14)',
                    'borderColor' => '#197c6b',
                    'borderWidth' => 2,
                    'fill' => true,
                    'tension' => 0.35,
                    'pointBackgroundColor' => '#197c6b',
                ]],
            ],
            'appointmentActivity' => [
                'labels' => $this->periodLabels($periods),
                'datasets' => [[
                    'label' => 'Appointments',
                    'data' => $appointmentActivity,
                    'backgroundColor' => 'rgba(233, 154, 85, 0.35)',
                    'borderColor' => '#c97b36',
                    'borderWidth' => 2,
                    'borderRadius' => 6,
                ]],
            ],
            'invoicedRevenue' => [
                'labels' => $this->periodLabels($periods),
                'datasets' => [[
                    'label' => 'Invoiced amount',
                    'data' => $this->seriesValues($revenueRows, $periods, $isMonthly, true),
                    'backgroundColor' => 'rgba(120, 107, 183, 0.14)',
                    'borderColor' => '#786bb7',
                    'borderWidth' => 2,
                    'fill' => true,
                    'tension' => 0.35,
                    'pointBackgroundColor' => '#786bb7',
                ]],
            ],
            'bedOccupancy' => [
                'labels' => array_column($bedStatuses, 0),
                'datasets' => [[
                    'label' => 'Beds',
                    'data' => array_map(
                        fn (string $status): int => (int) $bedCounts->get($status, 0),
                        array_keys($bedStatuses)
                    ),
                    'backgroundColor' => array_column($bedStatuses, 1),
                    'borderWidth' => 0,
                ]],
            ],
            'laboratoryActivity' => [
                'labels' => array_column($labStatuses, 0),
                'datasets' => [[
                    'label' => 'Orders',
                    'data' => array_map(
                        fn (string $status): int => (int) $labCounts->get($status, 0),
                        array_keys($labStatuses)
                    ),
                    'backgroundColor' => array_column($labStatuses, 1),
                    'borderWidth' => 0,
                ]],
            ],
            'operationalActivity' => [
                'labels' => $this->periodLabels($periods),
                'datasets' => [
                    $this->activityDataset(
                        'New patients',
                        $this->dateSeries(Patient::query(), 'created_at', $startDate, $endDate, $periods, $isMonthly),
                        '#197c6b'
                    ),
                    $this->activityDataset(
                        'Appointments',
                        $this->dateSeries(Appointment::query(), 'appointment_date', $startDate, $endDate, $periods, $isMonthly),
                        '#c97b36'
                    ),
                    $this->activityDataset(
                        'Admissions',
                        $this->dateSeries(Admission::query(), 'admitted_at', $startDate, $endDate, $periods, $isMonthly),
                        '#4b85bd'
                    ),
                    $this->activityDataset(
                        'Lab orders',
                        $this->dateSeries(LabOrder::query(), 'ordered_at', $startDate, $endDate, $periods, $isMonthly),
                        '#3a8b9b'
                    ),
                ],
            ],
        ];
    }

    private function dateSeries(
        Builder $query,
        string $dateColumn,
        Carbon $startDate,
        Carbon $endDate,
        array $periods,
        bool $monthly
    ): array {
        $rows = $query
            ->selectRaw("DATE({$dateColumn}) as period_date, COUNT(*) as total")
            ->whereBetween($dateColumn, [$startDate, $endDate])
            ->groupBy('period_date')
            ->orderBy('period_date')
            ->get();

        return $this->seriesValues($rows, $periods, $monthly);
    }

    private function seriesValues(Collection $rows, array $periods, bool $monthly, bool $decimal = false): array
    {
        $values = collect($periods)->mapWithKeys(fn (array $period): array => [$period['key'] => 0]);

        foreach ($rows as $row) {
            $date = Carbon::parse($row->period_date);
            $key = $monthly ? $date->format('Y-m') : $date->toDateString();

            if ($values->has($key)) {
                $amount = $decimal ? (float) $row->total : (int) $row->total;
                $values->put(
                    $key,
                    $monthly ? $values->get($key) + $amount : $amount
                );
            }
        }

        return collect($periods)
            ->map(fn (array $period) => $decimal ? round($values->get($period['key']), 2) : $values->get($period['key']))
            ->all();
    }

    private function periods(Carbon $startDate, string $period): array
    {
        $monthly = $period === '6m';
        $count = match ($period) {
            '7d' => 7,
            '30d' => 30,
            '6m' => 6,
        };

        return collect(range(0, $count - 1))
            ->map(function (int $offset) use ($startDate, $monthly): array {
                $date = $monthly
                    ? $startDate->copy()->addMonths($offset)
                    : $startDate->copy()->addDays($offset);

                return [
                    'key' => $monthly ? $date->format('Y-m') : $date->toDateString(),
                    'label' => $monthly ? $date->format('M Y') : $date->format('D, M j'),
                ];
            })
            ->all();
    }

    private function periodLabels(array $periods): array
    {
        return array_column($periods, 'label');
    }

    private function activityDataset(string $label, array $values, string $color): array
    {
        return [
            'label' => $label,
            'data' => $values,
            'borderColor' => $color,
            'backgroundColor' => $color,
            'borderWidth' => 2,
            'fill' => false,
            'tension' => 0.3,
            'pointRadius' => 3,
        ];
    }
}
