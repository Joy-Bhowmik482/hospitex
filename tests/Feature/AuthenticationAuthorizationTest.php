<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Bed;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\InventoryItem;
use App\Models\Invoice;
use App\Models\LabOrder;
use App\Models\LabOrderItem;
use App\Models\LabTest;
use App\Models\Patient;
use App\Models\Report;
use App\Models\Role;
use App\Models\Room;
use App\Models\User;
use App\Models\Ward;
use Database\Seeders\RolesPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;
use App\Services\LabReportService;
use RuntimeException;

class AuthenticationAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_inactive_users_cannot_log_in(): void
    {
        $user = $this->createUser('inactive@example.test', false, ['view-dashboard']);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'HospitexPass123!',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_active_users_can_log_in_and_reach_their_authorized_dashboard(): void
    {
        $user = $this->createUser('active@example.test', true, ['view-dashboard']);

        $this->get('/login')
            ->assertOk()
            ->assertSee('hospitex-theme', false);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'HospitexPass123!',
        ])->assertRedirect(route('dashboard'));

        $this->get('/dashboard')->assertOk();
    }

    public function test_inactive_users_with_existing_sessions_are_blocked(): void
    {
        $user = $this->createUser('disabled-session@example.test', true, [], 'admin');
        $this->actingAs($user);
        $this->withSession(['disabled-session-test' => 'present']);
        $user->update(['is_active' => false]);

        $this->get('/dashboard')->assertForbidden()->assertSessionMissing('disabled-session-test');
        $this->assertGuest();
    }

    public function test_unauthenticated_users_cannot_access_protected_routes(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_active_users_can_access_all_modules_without_permissions(): void
    {
        $user = $this->createUser('all-access@example.test', true, ['view-dashboard']);

        $this->actingAs($user)->get('/patients')->assertOk();
        $this->get('/invoices')->assertOk();
        $this->get('/users')->assertOk();
        $this->get('/lab/orders')->assertOk();
        $this->get('/lab-tests')->assertOk();
    }

    public function test_primary_module_lists_use_the_shared_hospitex_list_skin(): void
    {
        $user = $this->createUser('list-skin@example.test', true, ['view-dashboard']);
        $this->actingAs($user);

        foreach ([
            'patients.index',
            'appointments.index',
            'admissions.index',
            'inventory-items.index',
            'invoices.index',
            'beds.index',
            'doctors.index',
            'lab-orders.index',
            'users.index',
        ] as $routeName) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertSee('class="app-main app-list-view"', false);
        }
    }

    public function test_active_pending_users_can_access_all_modules(): void
    {
        $user = $this->createUser('pending-lab@example.test', true, ['manage-patients'], 'pending');

        $this->actingAs($user)->get('/lab/orders')->assertOk();
        $this->get('/reports/lab')->assertOk();
        $this->get('/patients')->assertOk();
    }

    public function test_dashboard_upcoming_appointments_excludes_completed_visits(): void
    {
        $user = $this->createUser('dashboard-appointments@example.test', true, []);
        $department = Department::create(['name' => 'Dashboard Services', 'code' => 'DASH']);
        $patient = Patient::create([
            'first_name' => 'Dashboard',
            'last_name' => 'Patient',
            'email' => 'dashboard-patient@example.test',
            'phone' => '555-0198',
        ]);
        $doctor = Doctor::create([
            'name' => 'Dashboard Doctor',
            'department_id' => $department->id,
            'is_active' => true,
        ]);

        foreach (['Pending', 'Confirmed', 'Completed'] as $status) {
            Appointment::create([
                'appointment_no' => 'DASH-' . strtoupper($status),
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'department_id' => $department->id,
                'appointment_date' => now()->addDay(),
                'appointment_time' => now(),
                'status' => $status,
                'created_by' => $user->id,
            ]);
        }

        $this->actingAs($user)->get('/dashboard')->assertOk()
            ->assertViewHas('upcomingAppointments', function ($appointments): bool {
                $appointmentNumbers = $appointments->pluck('appointment_no');

                return $appointmentNumbers->contains('DASH-PENDING')
                    && $appointmentNumbers->contains('DASH-CONFIRMED')
                    && ! $appointmentNumbers->contains('DASH-COMPLETED');
            });
    }

    public function test_dashboard_statistics_and_cards_use_live_records_and_filtered_destinations(): void
    {
        $admin = $this->createUser('dashboard-stats@example.test', true, [], 'admin');
        $department = Department::create(['name' => 'Statistics Services', 'code' => 'STAT']);
        $patient = Patient::create([
            'first_name' => 'Statistics',
            'last_name' => 'Patient',
            'email' => 'statistics-patient@example.test',
            'phone' => '555-0197',
        ]);
        $activeDoctor = Doctor::create([
            'name' => 'Active Statistics Doctor',
            'department_id' => $department->id,
            'is_active' => true,
        ]);
        Doctor::create([
            'name' => 'Inactive Statistics Doctor',
            'department_id' => $department->id,
            'is_active' => false,
        ]);

        foreach ([
            ['STAT-APT-TODAY', today(), 'Cancelled'],
            ['STAT-APT-TOMORROW', today()->addDay(), 'Pending'],
        ] as [$number, $date, $status]) {
            Appointment::create([
                'appointment_no' => $number,
                'patient_id' => $patient->id,
                'doctor_id' => $activeDoctor->id,
                'department_id' => $department->id,
                'appointment_date' => $date,
                'appointment_time' => now(),
                'status' => $status,
                'created_by' => $admin->id,
            ]);
        }
        Appointment::create([
            'appointment_no' => 'STAT-APT-CONFIRMED',
            'patient_id' => $patient->id,
            'doctor_id' => $activeDoctor->id,
            'department_id' => $department->id,
            'appointment_date' => today(),
            'appointment_time' => now(),
            'status' => 'Confirmed',
            'created_by' => $admin->id,
        ]);

        Admission::create([
            'admission_no' => 'STAT-ADM-OPEN',
            'patient_id' => $patient->id,
            'doctor_id' => $activeDoctor->id,
            'department_id' => $department->id,
            'admitted_at' => now(),
            'status' => 'Admitted',
            'created_by' => $admin->id,
        ]);
        Admission::create([
            'admission_no' => 'STAT-ADM-CLOSED',
            'patient_id' => $patient->id,
            'doctor_id' => $activeDoctor->id,
            'department_id' => $department->id,
            'admitted_at' => now()->subDay(),
            'status' => 'Discharged',
            'created_by' => $admin->id,
        ]);
        $ward = Ward::create(['name' => 'Statistics Ward', 'code' => 'STAT']);
        $room = Room::create([
            'ward_id' => $ward->id,
            'room_no' => 'STAT-01',
            'room_type' => 'General',
            'daily_rate' => 100,
        ]);
        Bed::create(['room_id' => $room->id, 'bed_no' => 'STAT-BED-AVAILABLE', 'status' => 'Available']);
        Bed::create(['room_id' => $room->id, 'bed_no' => 'STAT-BED-OCCUPIED', 'status' => 'Occupied']);

        $labTest = LabTest::create(['code' => 'STAT-TEST', 'name' => 'Statistics panel']);
        foreach ([
            ['STAT-LAB-PENDING', 'pending', 'pending'],
            ['STAT-LAB-PROGRESS', 'in_progress', 'pending'],
            ['STAT-LAB-UNVERIFIED', 'completed', 'entered'],
        ] as [$orderNo, $orderStatus, $itemStatus]) {
            $order = LabOrder::create([
                'order_no' => $orderNo,
                'patient_id' => $patient->id,
                'requested_by' => $admin->id,
                'status' => $orderStatus,
                'ordered_at' => now(),
            ]);
            $order->items()->create([
                'lab_test_id' => $labTest->id,
                'test_code_snapshot' => $labTest->code,
                'test_name_snapshot' => $labTest->name,
                'status' => $itemStatus,
                'result_value' => $itemStatus === 'entered' ? 'Awaiting review' : null,
                'entered_by' => $itemStatus === 'entered' ? $admin->id : null,
                'entered_at' => $itemStatus === 'entered' ? now() : null,
            ]);
        }

        foreach ([
            ['STAT-INV-UNPAID', 'Unpaid'],
            ['STAT-INV-PARTIAL', 'Partial'],
            ['STAT-INV-PAID', 'Paid'],
        ] as [$invoiceNo, $status]) {
            Invoice::create([
                'invoice_no' => $invoiceNo,
                'patient_id' => $patient->id,
                'invoice_date' => today(),
                'status' => $status,
                'subtotal' => 100,
                'discount' => 0,
                'tax' => 0,
                'net_total' => 100,
                'created_by' => $admin->id,
            ]);
        }
        InventoryItem::create([
            'name' => 'Statistics low stock',
            'sku' => 'STAT-LOW',
            'unit' => 'box',
            'qty_on_hand' => 2,
            'reorder_level' => 2,
        ]);
        InventoryItem::create([
            'name' => 'Statistics out of stock',
            'sku' => 'STAT-OUT',
            'unit' => 'box',
            'qty_on_hand' => 0,
            'reorder_level' => 5,
        ]);
        InventoryItem::create([
            'name' => 'Statistics healthy stock',
            'sku' => 'STAT-HEALTHY',
            'unit' => 'box',
            'qty_on_hand' => 6,
            'reorder_level' => 5,
        ]);

        $dashboard = $this->actingAs($admin)->get(route('dashboard'))->assertOk();
        $greeting = now()->hour < 12 ? 'Good Morning' : (now()->hour < 18 ? 'Good Afternoon' : 'Good Evening');
        $dashboard->assertSee($greeting)
            ->assertSee($admin->name)
            ->assertSee('Your hospital operations, connected and under control.')
            ->assertSee(now()->format('l'))
            ->assertSee(now()->format('d M Y'))
            ->assertSee('Appointments today')
            ->assertSee('Active doctors')
            ->assertSee('Available beds')
            ->assertSee('Add new patient')
            ->assertSee('data-theme-toggle', false)
            ->assertSee('href="' . route('patients.create') . '"', false)
            ->assertSee('href="' . route('appointments.index') . '"', false);
        $stats = collect($dashboard->viewData('stats'))->keyBy('label');
        $this->assertSame([
            'Total patients' => 1,
            "Today's appointments" => 2,
            'Active doctors' => 1,
            'Open admissions' => 1,
            'Available beds' => 1,
            'Active lab orders' => 2,
            'Unverified results' => 1,
            'Open invoices' => 2,
            'Low-stock items' => 2,
        ], $stats->map(fn (array $stat): int => $stat['value'])->all());

        $destinations = [
            'Total patients' => route('patients.index'),
            "Today's appointments" => route('appointments.index', ['date' => 'today']),
            'Active doctors' => route('doctors.index'),
            'Open admissions' => route('admissions.index'),
            'Available beds' => route('beds.index'),
            'Active lab orders' => route('lab-orders.index', ['filter' => 'active']),
            'Unverified results' => route('lab-orders.index', ['filter' => 'unverified']),
            'Open invoices' => route('invoices.index', ['status' => 'open']),
            'Low-stock items' => route('inventory-items.index', ['stock_status' => 'low-stock']),
        ];
        foreach ($destinations as $label => $url) {
            $this->assertSame($url, $stats->get($label)['url']);
            $dashboard->assertSee('href="' . $url . '"', false);
        }
        foreach ([
            route('lab-orders.index', ['filter' => 'active']),
            route('lab-orders.index', ['filter' => 'unverified']),
            route('invoices.index', ['status' => 'open']),
            route('inventory-items.index', ['stock_status' => 'low-stock']),
        ] as $attentionUrl) {
            $dashboard->assertSee('href="' . $attentionUrl . '"', false);
        }

        $this->get($destinations['Total patients'])->assertOk();
        $this->get($destinations['Active doctors'])->assertOk();
        $this->get($destinations['Open admissions'])->assertOk();
        $this->get($destinations['Available beds'])->assertOk();

        $this->get($destinations["Today's appointments"])
            ->assertOk()
            ->assertSee('STAT-APT-TODAY')
            ->assertSee('STAT-APT-CONFIRMED')
            ->assertDontSee('STAT-APT-TOMORROW');
        $this->get($destinations['Active lab orders'])
            ->assertOk()
            ->assertSee('STAT-LAB-PENDING')
            ->assertSee('STAT-LAB-PROGRESS')
            ->assertDontSee('STAT-LAB-UNVERIFIED');
        $this->get($destinations['Unverified results'])
            ->assertOk()
            ->assertSee('STAT-LAB-UNVERIFIED')
            ->assertDontSee('STAT-LAB-PENDING');
        $this->get($destinations['Open invoices'])
            ->assertOk()
            ->assertSee('STAT-INV-UNPAID')
            ->assertSee('STAT-INV-PARTIAL')
            ->assertDontSee('STAT-INV-PAID');
        $this->get($destinations['Low-stock items'])
            ->assertOk()
            ->assertSee('data-low-stock="true"', false)
            ->assertSee('data-stock-status="out-of-stock"', false)
            ->assertDontSee('Statistics healthy stock');
    }

    public function test_dashboard_analytics_uses_the_selected_period_and_sums_monthly_totals(): void
    {
        $admin = $this->createUser('dashboard-analytics@example.test', true, [], 'admin');
        $firstPatient = Patient::create([
            'first_name' => 'Analytics',
            'last_name' => 'First',
            'email' => 'analytics-first@example.test',
            'phone' => '555-0196',
        ]);
        $secondPatient = Patient::create([
            'first_name' => 'Analytics',
            'last_name' => 'Second',
            'email' => 'analytics-second@example.test',
            'phone' => '555-0195',
        ]);
        Patient::whereKey($firstPatient->id)->update([
            'created_at' => today()->startOfMonth()->addDays(2),
        ]);
        Patient::whereKey($secondPatient->id)->update([
            'created_at' => today()->startOfMonth()->addDays(3),
        ]);

        foreach ([
            ['ANALYTICS-INV-ONE', 'Unpaid', 100, today()->startOfMonth()->addDays(2)],
            ['ANALYTICS-INV-TWO', 'Partial', 200, today()->startOfMonth()->addDays(3)],
            ['ANALYTICS-INV-CANCELLED', 'Cancelled', 700, today()->startOfMonth()->addDays(4)],
        ] as [$invoiceNo, $status, $total, $date]) {
            Invoice::create([
                'invoice_no' => $invoiceNo,
                'patient_id' => $firstPatient->id,
                'invoice_date' => $date,
                'status' => $status,
                'subtotal' => $total,
                'discount' => 0,
                'tax' => 0,
                'net_total' => $total,
                'created_by' => $admin->id,
            ]);
        }

        $this->actingAs($admin)
            ->get(route('dashboard', ['analytics_period' => '6m']))
            ->assertOk()
            ->assertViewHas('analyticsPeriod', '6m')
            ->assertSee('chart-dashboard-invoiced-revenue', false)
            ->assertSee('chart-dashboard-operational-activity', false)
            ->assertSessionHasNoErrors();

        $response = $this->get(route('dashboard', ['analytics_period' => '6m']));
        $analytics = $response->viewData('analytics');
        $this->assertCount(6, $analytics['operationalActivity']['labels']);
        $this->assertSame(2, $analytics['operationalActivity']['datasets'][0]['data'][5]);
        $this->assertSame(300.0, $analytics['invoicedRevenue']['datasets'][0]['data'][5]);

        $this->get(route('dashboard', ['analytics_period' => '7d']))
            ->assertOk()
            ->assertViewHas('analyticsPeriod', '7d')
            ->assertViewHas('analytics', fn (array $analytics): bool => count($analytics['operationalActivity']['labels']) === 7);

        $this->get(route('dashboard', ['analytics_period' => '30d']))
            ->assertOk()
            ->assertViewHas('analyticsPeriod', '30d')
            ->assertViewHas('analytics', fn (array $analytics): bool => count($analytics['patientRegistrations']['labels']) === 30
                && count($analytics['operationalActivity']['labels']) === 30);

        $this->get(route('dashboard', ['analytics_period' => 'unsupported']))
            ->assertRedirect()
            ->assertSessionHasErrors('analytics_period');
    }

    public function test_global_search_returns_matches_from_existing_modules(): void
    {
        $user = $this->createUser('search-user@example.test', true, []);
        $department = Department::create(['name' => 'Search Services', 'code' => 'SEARCH']);
        $patient = Patient::create([
            'first_name' => 'Search',
            'last_name' => 'Patient',
            'email' => 'search-patient@example.test',
            'phone' => '555-0199',
        ]);
        $doctor = Doctor::create([
            'name' => 'Search Doctor',
            'department_id' => $department->id,
            'specialization' => 'Search medicine',
            'is_active' => true,
        ]);
        Appointment::create([
            'appointment_no' => 'SEARCH-APT-001',
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'department_id' => $department->id,
            'appointment_date' => now(),
            'appointment_time' => now(),
            'status' => 'Pending',
            'created_by' => $user->id,
        ]);
        $order = LabOrder::create([
            'order_no' => 'SEARCH-LAB-001',
            'patient_id' => $patient->id,
            'requested_by' => $user->id,
            'status' => 'pending',
            'ordered_at' => now(),
        ]);
        $test = LabTest::create(['code' => 'SEARCH-TEST', 'name' => 'Search panel', 'is_active' => true]);
        $order->items()->create([
            'lab_test_id' => $test->id,
            'test_code_snapshot' => $test->code,
            'test_name_snapshot' => $test->name,
            'status' => 'pending',
        ]);
        Invoice::create([
            'invoice_no' => 'SEARCH-INV-001',
            'patient_id' => $patient->id,
            'invoice_date' => today(),
            'status' => 'Unpaid',
            'subtotal' => 100,
            'discount' => 0,
            'tax' => 0,
            'net_total' => 100,
            'created_by' => $user->id,
        ]);
        InventoryItem::create([
            'name' => 'Search gauze',
            'sku' => 'SEARCH-GAUZE',
            'unit' => 'box',
            'qty_on_hand' => 12,
            'reorder_level' => 2,
        ]);
        Report::create([
            'name' => 'Search report',
            'type' => 'patient',
            'parameters' => [],
            'data' => [],
            'created_by' => $user->id,
        ]);

        $this->actingAs($user)->get(route('search', ['q' => 'Search']))
            ->assertOk()
            ->assertSee('Search Patient')
            ->assertSee('Search Doctor')
            ->assertSee('SEARCH-APT-001')
            ->assertSee('SEARCH-LAB-001')
            ->assertSee('SEARCH-INV-001')
            ->assertSee('Search gauze')
            ->assertSee('Search report');

        $this->get(route('patients.show', $patient))
            ->assertOk()
            ->assertSee('Appointments')
            ->assertSee('SEARCH-LAB-001')
            ->assertSee('Invoices');
    }

    public function test_assigning_an_access_role_approves_a_pending_user(): void
    {
        $admin = $this->createUser('approve-admin@example.test', true, [], 'admin');
        $user = $this->createUser('approved-user@example.test', true, ['manage-patients'], 'pending');
        $pendingRole = $user->roles()->where('slug', 'pending')->firstOrFail();
        $accessRole = Role::create(['name' => 'Patient Manager', 'slug' => 'patient-manager']);
        $permission = Permission::where('slug', 'manage-patients')->firstOrFail();
        $accessRole->permissions()->attach($permission);

        $this->actingAs($admin)->get(route('users.edit', $user))
            ->assertOk()
            ->assertSee('This account is awaiting approval')
            ->assertDontSee($pendingRole->name);

        $this->put(route('users.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'is_active' => true,
            'role_ids' => [$pendingRole->id, $accessRole->id],
        ])->assertRedirect(route('users.index'));

        $this->assertFalse($user->fresh()->hasRole('pending'));
        $this->assertTrue($user->fresh()->hasRole('patient-manager'));
        $this->actingAs($user->fresh())->get('/patients')->assertOk();
    }

    public function test_active_users_can_access_all_modules_regardless_of_role_permissions(): void
    {
        $user = $this->createUser('all-modules@example.test', true, ['view-dashboard']);
        $paths = [
            '/dashboard',
            '/patients',
            '/doctors',
            '/appointments',
            '/wards',
            '/invoices',
            '/inventory-items',
            '/reports/lab',
            '/lab/orders',
            '/lab/orders/create',
            '/lab-tests',
            '/reports',
            '/reports/patient',
            '/reports/financial',
            '/reports/daily',
            '/reports/pharmacy',
            '/reports/create-patient',
            '/users',
        ];

        foreach ($paths as $path) {
            $this->actingAs($user)->get($path)->assertOk();
        }
    }

    public function test_administrators_can_access_modules_without_explicit_role_permissions(): void
    {
        $admin = $this->createUser('route-admin@example.test', true, [], 'admin');

        $this->actingAs($admin)->get('/users')->assertOk();
        $this->get('/patients')->assertOk();
        $this->get('/lab-tests')->assertOk();
        $this->get('/reports/lab')->assertOk();
    }

    public function test_production_admin_seeding_requires_an_explicit_existing_active_user(): void
    {
        $admin = $this->createUser('configured-admin@example.test', true, []);
        $inactive = $this->createUser('inactive-admin@example.test', false, []);
        $previousEnvironment = app()->environment();
        $previousAdminEmail = config('app.admin_email');
        app()->detectEnvironment(fn (): string => 'production');

        try {
            config(['app.admin_email' => null]);
            try {
                (new RolesPermissionsSeeder())->run();
                $this->fail('Production seeding accepted a missing administrator email.');
            } catch (RuntimeException $exception) {
                $this->assertStringContainsString('HOSPITEX_ADMIN_EMAIL', $exception->getMessage());
            }

            config(['app.admin_email' => $inactive->email]);
            try {
                (new RolesPermissionsSeeder())->run();
                $this->fail('Production seeding accepted an inactive administrator account.');
            } catch (RuntimeException $exception) {
                $this->assertStringContainsString('active user', $exception->getMessage());
            }

            config(['app.admin_email' => $admin->email]);
            (new RolesPermissionsSeeder())->run();
            $this->assertTrue($admin->fresh()->isAdmin());
            $this->assertDatabaseHas('permissions', ['slug' => 'verify-lab-results']);
        } finally {
            app()->detectEnvironment(fn (): string => $previousEnvironment);
            config(['app.admin_email' => $previousAdminEmail]);
        }
    }

    public function test_registration_gets_full_access_and_accepts_a_simple_password(): void
    {
        $this->post('/register', [
            'name' => 'New User',
            'email' => 'new-user@example.test',
            'password' => 'simplepw',
            'password_confirmation' => 'simplepw',
            'role_ids' => [1],
        ])->assertRedirect('/login')->assertSessionHas('success', 'Account created. You can sign in now.');

        $user = User::where('email', 'new-user@example.test')->firstOrFail();
        $this->assertEquals(['registered-user'], $user->roles()->pluck('slug')->all());
        $this->assertEquals(['view-dashboard'], $user->roles()->first()->permissions()->pluck('slug')->all());
        $this->assertTrue($user->is_active);
        $this->assertTrue($user->isAdmin());
        $this->assertTrue($user->hasPermission('manage-patients'));

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'simplepw',
        ])->assertRedirect(route('dashboard'));

        $this->get('/dashboard')->assertOk();
        $this->get('/patients')->assertOk();
        $this->get('/users')->assertOk();
    }

    public function test_logout_requires_post_and_invalidates_the_session(): void
    {
        $user = $this->createUser('admin@example.test', true, [], 'admin');
        $this->actingAs($user);
        $this->withSession(['logout-test' => 'present']);

        $this->get('/logout')->assertStatus(405);

        $this->post('/logout')->assertRedirect('/login')->assertSessionMissing('logout-test');
        $this->assertGuest();
    }

    public function test_active_users_can_view_reports_created_by_other_users(): void
    {
        $owner = $this->createUser('report-owner@example.test', true, ['view-reports']);
        $otherUser = $this->createUser('report-reader@example.test', true, ['view-reports']);
        $report = Report::create([
            'name' => 'Private report',
            'type' => 'patient',
            'parameters' => [],
            'data' => [],
            'created_by' => $owner->id,
        ]);

        $this->actingAs($otherUser)->get(route('reports.show', $report))->assertOk();
        $this->get(route('reports.index'))->assertSee('Private report');
        $this->actingAs($owner)->get(route('reports.index'))->assertSee('Private report');
        $this->get(route('reports.show', $report))->assertOk();
        $this->get('/reports/999999')->assertNotFound();
    }

    public function test_active_users_can_create_any_report_type(): void
    {
        $user = $this->createUser('report-creator@example.test', true, ['create-reports']);

        $this->actingAs($user)->post(route('reports.store'), [
            'name' => 'Patient data',
            'type' => 'patient',
        ])->assertRedirect(route('reports.index'));

        $role = $user->roles()->firstOrFail();
        $patientReportPermission = Permission::firstOrCreate(
            ['slug' => 'view-patient-reports'],
            ['name' => 'View Patient Reports', 'module' => 'reports']
        );
        $role->permissions()->syncWithoutDetaching([$patientReportPermission->id]);

        $this->post(route('reports.store'), [
            'name' => 'Patient data',
            'type' => 'patient',
        ])->assertRedirect(route('reports.index'));

        $this->post(route('reports.store'), [
            'name' => 'Financial data',
            'type' => 'financial',
        ])->assertRedirect(route('reports.index'));
    }

    public function test_active_users_can_manage_roles_and_pending_is_reserved(): void
    {
        $admin = $this->createUser('role-manager@example.test', true, []);
        $permission = Permission::firstOrCreate(
            ['slug' => 'manage-appointments'],
            ['name' => 'Manage Appointments', 'module' => 'appointments']
        );

        $this->actingAs($admin)->post(route('roles.store'), [
            'name' => 'Appointment Clerk',
            'slug' => 'appointment-clerk',
            'permission_ids' => [$permission->id],
        ])->assertRedirect(route('roles.index'));

        $role = Role::where('slug', 'appointment-clerk')->firstOrFail();
        $this->assertTrue($role->permissions->contains($permission));

        $this->post(route('roles.store'), [
            'name' => 'Pending',
            'slug' => 'pending',
            'permission_ids' => [$permission->id],
        ])->assertSessionHasErrors('slug');
    }

    public function test_lab_report_uses_real_order_and_result_counts(): void
    {
        $admin = $this->createUser('lab-admin@example.test', true, [], 'admin');
        $this->assertTrue($admin->isAdmin());
        $patient = Patient::create([
            'first_name' => 'Report',
            'last_name' => 'Patient',
            'email' => 'lab-report@example.test',
            'phone' => '555-0103',
        ]);
        $test = LabTest::create(['code' => 'LIPID', 'name' => 'Lipid profile', 'is_active' => true]);
        $order = LabOrder::create([
            'order_no' => 'LAB-REPORT-PENDING',
            'patient_id' => $patient->id,
            'requested_by' => $admin->id,
            'status' => 'in_progress',
            'ordered_at' => now(),
        ]);
        $order->items()->create([
            'lab_test_id' => $test->id,
            'test_code_snapshot' => $test->code,
            'test_name_snapshot' => $test->name,
            'status' => 'pending',
        ]);
        $report = (new LabReportService())->generate();
        $this->assertSame(1, $report['summary']['total_orders']);
        $this->assertSame(1, $report['summary']['pending_results']);

        $response = $this->actingAs($admin)->get(route('reports.lab'));
        $response->assertOk()->assertSee('Total orders')->assertSee('Verified results')->assertSee('LAB-REPORT-PENDING');
    }

    public function test_lab_order_result_persists_unverified_and_requires_independent_verification(): void
    {
        $manager = $this->createUser('lab-manager@example.test', true, ['manage-lab', 'view-lab-reports']);
        $technician = $this->createUser('lab-technician@example.test', true, ['enter-lab-results', 'verify-lab-results', 'view-lab-reports']);
        $verifier = $this->createUser('lab-verifier@example.test', true, ['verify-lab-results', 'view-lab-reports']);
        $patient = Patient::create([
            'first_name' => 'Test',
            'last_name' => 'Patient',
            'email' => 'lab-patient@example.test',
            'phone' => '555-0101',
        ]);
        $this->actingAs($manager)->post(route('lab-tests.store'), [
            'code' => 'CBC',
            'name' => 'Complete blood count',
            'specimen_type' => 'Blood',
            'unit' => 'cells/uL',
            'reference_range' => 'See laboratory reference',
            'is_active' => '1',
        ])->assertRedirect(route('lab-tests.index'));
        $test = LabTest::where('code', 'CBC')->firstOrFail();

        $this->actingAs($manager)->post(route('lab-orders.store'), [
            'patient_id' => $patient->id,
            'test_ids' => [$test->id],
        ])->assertRedirect();
        $order = LabOrder::with('items')->firstOrFail();
        $item = $order->items->firstOrFail();
        $test->update(['code' => 'CBC-UPDATED', 'name' => 'Updated catalog name']);

        $unauthorized = $this->createUser('lab-no-permission@example.test', true, []);
        $this->actingAs($unauthorized)->post(route('lab-orders.results.store', [$order, $item]), [
            'result_value' => 'Result entered for test',
            'result_notes' => 'Initial observation',
        ])->assertRedirect();
        $item->refresh();
        $this->assertSame('entered', $item->status);
        $this->assertSame('Result entered for test', $item->result_value);
        $this->assertSame($unauthorized->id, $item->entered_by);
        $this->assertSame('completed', $order->fresh()->status);

        $this->actingAs($unauthorized)->post(route('lab-orders.results.verify', [$order, $item]))
            ->assertForbidden();
        $this->assertSame('entered', $item->fresh()->status);

        $this->actingAs($verifier)->get(route('lab-orders.print', $order))->assertStatus(409);
        $this->actingAs($verifier)->post(route('lab-orders.results.verify', [$order, $item]))->assertRedirect();

        $item->refresh();
        $this->assertSame('verified', $item->status);
        $this->assertSame($verifier->id, $item->verified_by);
        $this->assertNotSame($item->entered_by, $item->verified_by);
        $this->assertSame('verified', $order->fresh()->status);
        $this->get(route('lab-orders.print', $order))->assertOk()
            ->assertSee('Result entered for test')
            ->assertSee('Complete blood count')
            ->assertSee('CBC');
        $this->actingAs($technician)->post(route('lab-orders.results.store', [$order, $item]), [
            'result_value' => 'Changed after verification',
        ])->assertStatus(409);
    }

    public function test_lab_order_rejects_duplicate_tests_and_unverified_results_cannot_be_printed(): void
    {
        $manager = $this->createUser('lab-validation-manager@example.test', true, ['manage-lab', 'view-lab-reports', 'enter-lab-results']);
        $patient = Patient::create([
            'first_name' => 'Validation',
            'last_name' => 'Patient',
            'email' => 'lab-validation@example.test',
            'phone' => '555-0102',
        ]);
        $test = LabTest::create(['code' => 'BMP', 'name' => 'Basic metabolic panel', 'is_active' => true]);

        $this->actingAs($manager)->post(route('lab-orders.store'), [
            'patient_id' => $patient->id,
            'test_ids' => [$test->id, $test->id],
        ])->assertSessionHasErrors('test_ids.1');
        $this->assertDatabaseCount('lab_orders', 0);

        $order = LabOrder::create([
            'order_no' => 'LAB-TEST-UNVERIFIED',
            'patient_id' => $patient->id,
            'requested_by' => $manager->id,
            'status' => 'in_progress',
            'ordered_at' => now(),
        ]);
        $item = $order->items()->create([
            'lab_test_id' => $test->id,
            'test_code_snapshot' => $test->code,
            'test_name_snapshot' => $test->name,
            'specimen_type_snapshot' => $test->specimen_type,
            'status' => 'entered',
            'result_value' => 'Not final',
            'entered_by' => $manager->id,
            'entered_at' => now(),
        ]);

        $this->get(route('lab-orders.print', $order))->assertStatus(409);
        $this->actingAs($manager)->post(route('lab-orders.results.store', [$order, $item]), [
            'result_value' => '',
        ])->assertSessionHasErrors('result_value');
    }

    private function createUser(string $email, bool $active, array $permissions, ?string $roleSlug = null): User
    {
        $roleSlug ??= Str::slug('staff-' . $email);

        $user = User::create([
            'name' => 'Test User',
            'email' => $email,
            'password' => Hash::make('HospitexPass123!'),
            'is_active' => $active,
        ]);
        $role = Role::firstOrCreate(
            ['slug' => $roleSlug],
            ['name' => ucfirst($roleSlug)]
        );

        foreach ($permissions as $permissionSlug) {
            $permission = Permission::firstOrCreate(
                ['slug' => $permissionSlug],
                ['name' => ucfirst(str_replace('-', ' ', $permissionSlug)), 'module' => 'test']
            );
            $role->permissions()->syncWithoutDetaching([$permission->id]);
        }

        $user->roles()->attach($role);

        return $user;
    }
}
