<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    ActivityLogController,
    AdmissionController,
    AppointmentController,
    AssetController,
    BedAllocationController,
    BedController,
    DashboardController,
    DepartmentController,
    DoctorController,
    DoctorScheduleController,
    DutyRosterController,
    InsuranceProviderController,
    InventoryItemController,
    InventoryMovementController,
    InvoiceController,
    LabOrderController,
    LabTestController,
    MaintenanceScheduleController,
    PatientController,
    PermissionController,
    ReportController,
    RoleController,
    RoomController,
    SearchController,
    ServiceController,
    SettingController,
    StaffController,
    UserController,
    WardController
};
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

//----Registration Routes----
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:5,1')->name('register.submit');

// Login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:6,1')->name('login.submit');

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

//----Protected Routes----
Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'active.account', 'activity.logger'])->group(function () {
    Route::get('/account/pending', fn () => view('account.pending'))->name('account.pending');

    Route::middleware('permission:view-dashboard')->get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    Route::middleware('permission:view-global-search')->get('/search', [SearchController::class, 'index'])
        ->name('search');

    Route::middleware('permission:manage-patients')->resource('patients', PatientController::class);

    Route::middleware('admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('roles', RoleController::class);
        Route::resource('permissions', PermissionController::class);
        Route::get('activity-logs/login-history', [ActivityLogController::class, 'loginHistory'])->name('activity-logs.login-history');
        Route::get('activity-logs/audit-trail', [ActivityLogController::class, 'auditTrail'])->name('activity-logs.audit-trail');
        Route::resource('activity-logs', ActivityLogController::class)->only(['index', 'show']);
        Route::get('security/rbac', fn () => view('security.rbac'))->name('security.rbac');
        Route::get('security/roles', fn () => view('security.roles'))->name('security.roles');
        Route::get('security/permissions', fn () => view('security.permissions'))->name('security.permissions');
        Route::get('settings/hospital-profile', [SettingController::class, 'hospitalProfile'])->name('settings.hospital-profile');
        Route::resource('settings', SettingController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    });

    Route::middleware('permission:manage-clinical-staff')->group(function () {
        Route::resource('departments', DepartmentController::class);
        Route::resource('staff', StaffController::class);
        Route::resource('doctors', DoctorController::class);
        Route::resource('doctor-schedules', DoctorScheduleController::class);
        Route::get('duty-roster', [DutyRosterController::class, 'weekly'])->name('duty-roster.index');
        Route::get('duty-rosters/available', [DutyRosterController::class, 'available'])->name('duty-rosters.available');
        Route::get('duty-rosters/print', [DutyRosterController::class, 'print'])->name('duty-rosters.print');
        Route::get('duty-rosters/export-pdf', [DutyRosterController::class, 'exportPdf'])->name('duty-rosters.export-pdf');
        Route::resource('duty-rosters', DutyRosterController::class);
    });

    Route::middleware('permission:manage-appointments')->group(function () {
        Route::resource('appointments', AppointmentController::class);
        Route::get('appointments-queue', [AppointmentController::class, 'queue'])->name('appointments.queue');
        Route::post('appointments/{appointment}/change-status', [AppointmentController::class, 'changeStatus'])->name('appointments.changeStatus');
        Route::get('appointments-opd', [AppointmentController::class, 'opd'])->name('appointments.opd');
        Route::get('appointments-followup', [AppointmentController::class, 'followup'])->name('appointments.followup');
        Route::get('appointments-status', [AppointmentController::class, 'status'])->name('appointments.status');
    });

    Route::middleware('permission:manage-wards')->group(function () {
        Route::resource('wards', WardController::class);
        Route::resource('rooms', RoomController::class);
        Route::resource('beds', BedController::class);
        Route::resource('admissions', AdmissionController::class);
        Route::resource('bed-allocations', BedAllocationController::class);
    });

    Route::middleware('permission:manage-billing')->group(function () {
        Route::resource('invoices', InvoiceController::class);
        Route::resource('services', ServiceController::class);
        Route::resource('insurance-providers', InsuranceProviderController::class);
    });

    Route::middleware('permission:manage-inventory')->group(function () {
        Route::resource('assets', AssetController::class);
        Route::resource('inventory-items', InventoryItemController::class);
        Route::resource('inventory-movements', InventoryMovementController::class);
        Route::resource('maintenance-schedules', MaintenanceScheduleController::class);
        Route::post('maintenance-schedules/{maintenanceSchedule}/complete', [MaintenanceScheduleController::class, 'complete'])->name('maintenance-schedules.complete');
        Route::post('inventory-items/{inventoryItem}/add-movement', [InventoryItemController::class, 'addMovement'])->name('inventory-items.add-movement');
    });

    Route::middleware('permission:view-lab-reports,manage-lab,enter-lab-results,verify-lab-results')->group(function () {
        Route::get('lab/orders', [LabOrderController::class, 'index'])->name('lab-orders.index');
        Route::get('lab/orders/create', [LabOrderController::class, 'create'])
            ->middleware('permission:manage-lab')->name('lab-orders.create');
        Route::get('lab/orders/{labOrder}', [LabOrderController::class, 'show'])->name('lab-orders.show');
        Route::get('lab/orders/{labOrder}/print', [LabOrderController::class, 'print'])->name('lab-orders.print');
    });

    Route::middleware('permission:manage-lab')->group(function () {
        Route::post('lab/orders', [LabOrderController::class, 'store'])->name('lab-orders.store');
        Route::post('lab/orders/{labOrder}/cancel', [LabOrderController::class, 'cancel'])->name('lab-orders.cancel');
        Route::resource('lab-tests', LabTestController::class)->except(['show', 'destroy']);
    });

    Route::middleware('permission:enter-lab-results')->post(
        'lab/orders/{labOrder}/items/{item}/result',
        [LabOrderController::class, 'storeResult']
    )->name('lab-orders.results.store');
    Route::middleware('permission:verify-lab-results')->post(
        'lab/orders/{labOrder}/items/{item}/verify',
        [LabOrderController::class, 'verifyResult']
    )->name('lab-orders.results.verify');

    Route::middleware('permission:manage-reports,view-patient-reports')->get('reports/patient', [ReportController::class, 'patientReports'])->name('reports.patient');
    Route::middleware('permission:manage-reports,view-financial-reports')->get('reports/financial', [ReportController::class, 'financialReports'])->name('reports.financial');
    Route::middleware('permission:manage-reports,view-daily-reports')->get('reports/daily', [ReportController::class, 'dailyReports'])->name('reports.daily');
    Route::middleware('permission:manage-reports,view-lab-reports')->get('reports/lab', [ReportController::class, 'labReports'])->name('reports.lab');
    Route::middleware('permission:manage-reports,view-pharmacy-reports')->get('reports/pharmacy', [ReportController::class, 'pharmacyReports'])->name('reports.pharmacy');

    Route::middleware('permission:manage-reports,create-reports')->group(function () {
        Route::get('reports/create-patient', [ReportController::class, 'createPatient'])->name('reports.create-patient');
        Route::get('reports/create-financial', [ReportController::class, 'createFinancial'])->name('reports.create-financial');
        Route::get('reports/create-daily', [ReportController::class, 'createDaily'])->name('reports.create-daily');
        Route::get('reports/create-lab', [ReportController::class, 'createLab'])->name('reports.create-lab');
        Route::get('reports/create-pharmacy', [ReportController::class, 'createPharmacy'])->name('reports.create-pharmacy');
        Route::get('reports/create', [ReportController::class, 'create'])->name('reports.create');
        Route::post('reports', [ReportController::class, 'store'])->name('reports.store');
    });

    Route::middleware('permission:manage-reports,view-reports')->group(function () {
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/{report}', [ReportController::class, 'show'])->name('reports.show');
        Route::post('reports/{report}/toggle-favorite', [ReportController::class, 'toggleFavorite'])->name('reports.toggle-favorite');
        Route::get('reports/print/{type}', [ReportController::class, 'print'])->name('reports.print');
    });

    Route::middleware('permission:manage-reports,export-reports')->group(function () {
        Route::get('reports/{report}/export', [ReportController::class, 'export'])->name('reports.export');
        Route::get('reports/export/patient-pdf', [ReportController::class, 'exportPatientPdf'])->name('reports.export-patient-pdf');
        Route::get('reports/export/financial-pdf', [ReportController::class, 'exportFinancialPdf'])->name('reports.export-financial-pdf');
        Route::get('reports/export/daily-pdf', [ReportController::class, 'exportDailyPdf'])->name('reports.export-daily-pdf');
        Route::get('reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.export-excel');
    });

    Route::middleware('permission:manage-reports,delete-reports')->delete('reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');
});