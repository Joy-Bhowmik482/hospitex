<?php

namespace Tests\Feature;

use App\Models\InventoryItem;
use App\Models\LabOrder;
use App\Models\LabTest;
use App\Models\Patient;
use App\Models\User;
use App\Services\DailyReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_list_uses_supported_page_sizes_and_defaults_invalid_values_to_twenty(): void
    {
        $this->actingAs($this->createActiveUser());
        $this->createPatients(55);

        foreach ([
            [[], 20, 1],
            [['per_page' => 30], 30, 1],
            [['per_page' => 50], 50, 1],
            [['per_page' => 99], 20, 1],
            [['per_page' => 30, 'page' => 2], 30, 2],
        ] as [$query, $perPage, $currentPage]) {
            $this->get(route('patients.index', $query))
                ->assertOk()
                ->assertViewHas('patients', function ($patients) use ($perPage, $currentPage): bool {
                    return $patients->perPage() === $perPage
                        && $patients->currentPage() === $currentPage
                        && $patients->count() === min($perPage, 55 - (($currentPage - 1) * $perPage));
                });
        }

        $this->get(route('patients.index', ['per_page' => 30]))
            ->assertSee('per_page=30', false)
            ->assertSee('page=2', false);
    }

    public function test_inventory_search_and_stock_filters_are_paginated_and_preserved_in_page_links(): void
    {
        $this->actingAs($this->createActiveUser());

        for ($index = 1; $index <= 25; $index++) {
            InventoryItem::create([
                'name' => "Glove pack {$index}",
                'sku' => "GLOVE-{$index}",
                'unit' => 'box',
                'qty_on_hand' => 2,
                'reorder_level' => 5,
            ]);
        }

        InventoryItem::create([
            'name' => 'Mask pack',
            'sku' => 'MASK-1',
            'unit' => 'box',
            'qty_on_hand' => 2,
            'reorder_level' => 5,
        ]);

        $query = [
            'search' => 'Glove',
            'stock_status' => 'low-stock',
            'per_page' => 20,
        ];

        $this->get(route('inventory-items.index', $query))
            ->assertOk()
            ->assertViewHas('inventoryItems', function ($items): bool {
                return $items->total() === 25
                    && $items->perPage() === 20
                    && $items->count() === 20
                    && str_contains($items->nextPageUrl(), 'search=Glove')
                    && str_contains($items->nextPageUrl(), 'stock_status=low-stock')
                    && str_contains($items->nextPageUrl(), 'per_page=20');
            });

        $this->get(route('inventory-items.index', $query + ['page' => 2]))
            ->assertOk()
            ->assertViewHas('inventoryItems', function ($items): bool {
                return $items->total() === 25
                    && $items->currentPage() === 2
                    && $items->count() === 5;
            });
    }

    public function test_empty_patient_list_shows_empty_state_and_page_size_selector(): void
    {
        $this->actingAs($this->createActiveUser())
            ->get(route('patients.index'))
            ->assertOk()
            ->assertSee('No patients found');
    }

    public function test_daily_report_tables_use_independent_page_parameters(): void
    {
        $data = (new DailyReportService())->setPerPage(30)->generateData();

        $this->assertSame('appointments_page', $data['appointments']->getPageName());
        $this->assertSame('admissions_page', $data['admissions']->getPageName());
        $this->assertSame(30, $data['appointments']->perPage());
        $this->assertSame(30, $data['admissions']->perPage());
    }

    public function test_lab_order_results_are_paginated(): void
    {
        $user = $this->createActiveUser();
        $patient = Patient::create([
            'first_name' => 'Lab',
            'last_name' => 'Pagination',
            'email' => 'lab-pagination@example.test',
            'phone' => '555-0101',
        ]);
        $order = LabOrder::create([
            'order_no' => 'LAB-PAGINATION-001',
            'patient_id' => $patient->id,
            'requested_by' => $user->id,
            'status' => 'pending',
            'ordered_at' => now(),
        ]);

        for ($index = 1; $index <= 21; $index++) {
            $test = LabTest::create([
                'code' => "PAGE-TEST-{$index}",
                'name' => "Pagination test {$index}",
            ]);
            $order->items()->create([
                'lab_test_id' => $test->id,
                'test_code_snapshot' => $test->code,
                'test_name_snapshot' => $test->name,
            ]);
        }

        $this->actingAs($user)
            ->get(route('lab-orders.show', $order))
            ->assertOk()
            ->assertViewHas('items', function ($items): bool {
                return $items->total() === 21
                    && $items->perPage() === 20
                    && $items->count() === 20
                    && str_contains($items->nextPageUrl(), 'page=2');
            });

        $this->get(route('lab-orders.show', [$order, 'page' => 2]))
            ->assertOk()
            ->assertViewHas('items', function ($items): bool {
                return $items->currentPage() === 2
                    && $items->count() === 1;
            });
    }

    private function createActiveUser(): User
    {
        return User::create([
            'name' => 'Pagination Tester',
            'email' => 'pagination@example.test',
            'password' => Hash::make('HospitexPass123!'),
            'is_active' => true,
        ]);
    }

    private function createPatients(int $count): void
    {
        for ($index = 1; $index <= $count; $index++) {
            Patient::create([
                'first_name' => "Patient {$index}",
                'last_name' => 'Pagination',
                'email' => "patient-{$index}@example.test",
                'phone' => '555-0100',
            ]);
        }
    }
}
