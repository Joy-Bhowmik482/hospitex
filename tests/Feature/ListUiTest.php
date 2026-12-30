<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\InsuranceProvider;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ListUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_listing_uses_shared_table_styles_and_icon_actions(): void
    {
        $user = User::create([
            'name' => 'Ada Lovelace',
            'email' => 'ada.lovelace@example.test',
            'password' => Hash::make('HospitexPass123!'),
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('.hospitex-type .app-main table', false)
            ->assertSee('AL', false)
            ->assertSee('Never signed in')
            ->assertSee('data-action-type="view"', false)
            ->assertSee('data-action-type="edit"', false)
            ->assertSee('data-action-type="delete"', false)
            ->assertSee('Delete this user? This action cannot be undone.');
    }

    public function test_user_search_status_and_page_size_work_together(): void
    {
        $viewer = User::create([
            'name' => 'Preview Admin',
            'email' => 'preview.admin@example.test',
            'password' => Hash::make('HospitexPass123!'),
            'is_active' => true,
        ]);
        User::create([
            'name' => 'Ada Lovelace',
            'email' => 'ada.lovelace@example.test',
            'password' => Hash::make('HospitexPass123!'),
            'is_active' => true,
        ]);
        User::create([
            'name' => 'Grace Hopper',
            'email' => 'grace.hopper@example.test',
            'password' => Hash::make('HospitexPass123!'),
            'is_active' => false,
        ]);

        $this->actingAs($viewer)
            ->get(route('users.index', [
                'search' => 'Ada',
                'status' => 'active',
                'sort' => 'name',
                'direction' => 'desc',
                'per_page' => 30,
            ]))
            ->assertOk()
            ->assertSee('Ada Lovelace')
            ->assertDontSee('Grace Hopper')
            ->assertSee('value="30" selected', false)
            ->assertSee('Search: Ada')
            ->assertSee('Status: Active');
    }

    public function test_invoice_service_and_provider_searches_filter_database_results(): void
    {
        $viewer = User::create([
            'name' => 'Preview Admin',
            'email' => 'search.preview@example.test',
            'password' => Hash::make('HospitexPass123!'),
            'is_active' => true,
        ]);
        $patient = Patient::create([
            'first_name' => 'Avery',
            'last_name' => 'Patient',
            'email' => 'avery.patient@example.test',
            'phone' => '555-0191',
        ]);

        Service::create(['name' => 'Cardiology Consult', 'code' => 'CARD-SEARCH', 'price' => 120, 'is_active' => true]);
        Service::create(['name' => 'Radiology Scan', 'code' => 'RAD-SEARCH', 'price' => 80, 'is_active' => true]);
        InsuranceProvider::create(['name' => 'Northshore Plan', 'email' => 'northshore@example.test', 'is_active' => true]);
        InsuranceProvider::create(['name' => 'Beacon Plan', 'email' => 'beacon@example.test', 'is_active' => true]);
        Invoice::create([
            'invoice_no' => 'SEARCH-INVOICE-01',
            'patient_id' => $patient->id,
            'invoice_date' => today(),
            'status' => 'Unpaid',
            'subtotal' => 120,
            'discount' => 0,
            'tax' => 0,
            'net_total' => 120,
            'created_by' => $viewer->id,
        ]);
        Invoice::create([
            'invoice_no' => 'OTHER-INVOICE-02',
            'patient_id' => $patient->id,
            'invoice_date' => today(),
            'status' => 'Paid',
            'subtotal' => 80,
            'discount' => 0,
            'tax' => 0,
            'net_total' => 80,
            'created_by' => $viewer->id,
        ]);

        $this->actingAs($viewer)
            ->get(route('services.index', ['search' => 'Cardiology']))
            ->assertOk()
            ->assertSee('Cardiology Consult')
            ->assertDontSee('Radiology Scan');

        $this->get(route('insurance-providers.index', ['search' => 'Northshore']))
            ->assertOk()
            ->assertSee('Northshore Plan')
            ->assertDontSee('Beacon Plan');

        $this->get(route('invoices.index', ['search' => 'SEARCH-INVOICE']))
            ->assertOk()
            ->assertSee('SEARCH-INVOICE-01')
            ->assertDontSee('OTHER-INVOICE-02');
    }
}
