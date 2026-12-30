<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Bed;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\InventoryItem;
use App\Models\LabOrder;
use App\Models\LabOrderItem;
use App\Models\Patient;
use App\Services\DashboardAnalyticsService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, DashboardAnalyticsService $analyticsService)
    {
        $today = today()->toDateString();
        $user = $request->user();
        $validated = $request->validate([
            'analytics_period' => ['sometimes', 'in:7d,30d,6m'],
        ]);
        $analyticsPeriod = $validated['analytics_period'] ?? '7d';
        $analytics = $analyticsService->generate($analyticsPeriod);

        $stats = [
            [
                'label' => 'Total patients',
                'value' => Patient::count(),
                'note' => 'Registered patient records',
                'icon' => 'users',
                'tone' => 'blue',
                'route' => 'patients.index',
                'permission' => 'manage-patients',
            ],
            [
                'label' => "Today's appointments",
                'value' => Appointment::whereDate('appointment_date', $today)
                    ->count(),
                'note' => 'Scheduled visits today',
                'icon' => 'calendar',
                'tone' => 'orange',
                'route' => 'appointments.index',
                'query' => ['date' => 'today'],
                'permission' => 'manage-appointments',
            ],
            [
                'label' => 'Active doctors',
                'value' => Doctor::where('is_active', true)->count(),
                'note' => 'Available in the directory',
                'icon' => 'stethoscope',
                'tone' => 'violet',
                'route' => 'doctors.index',
                'permission' => 'manage-clinical-staff',
            ],
            [
                'label' => 'Open admissions',
                'value' => Admission::where('status', 'Admitted')->count(),
                'note' => 'Patients currently admitted',
                'icon' => 'clipboard',
                'tone' => 'teal',
                'route' => 'admissions.index',
                'permission' => 'manage-wards',
            ],
            [
                'label' => 'Available beds',
                'value' => Bed::where('status', 'Available')->count(),
                'note' => 'Currently available for admission',
                'icon' => 'bed',
                'tone' => 'green',
                'route' => 'beds.index',
                'permission' => 'manage-wards',
            ],
            [
                'label' => 'Active lab orders',
                'value' => LabOrder::whereIn('status', ['pending', 'in_progress'])->count(),
                'note' => 'Awaiting result completion',
                'icon' => 'flask',
                'tone' => 'cyan',
                'route' => 'lab-orders.index',
                'query' => ['filter' => 'active'],
                'permissions' => ['view-lab-reports', 'manage-lab', 'enter-lab-results', 'verify-lab-results'],
            ],
            [
                'label' => 'Unverified results',
                'value' => LabOrderItem::where('status', 'entered')->whereNull('verified_at')->count(),
                'note' => 'Require independent verification',
                'icon' => 'shield-check',
                'tone' => 'rose',
                'route' => 'lab-orders.index',
                'query' => ['filter' => 'unverified'],
                'permissions' => ['view-lab-reports', 'manage-lab', 'enter-lab-results', 'verify-lab-results'],
            ],
            [
                'label' => 'Open invoices',
                'value' => Invoice::whereIn('status', ['Unpaid', 'Partial'])->count(),
                'note' => 'Unpaid or partially paid',
                'icon' => 'receipt',
                'tone' => 'amber',
                'route' => 'invoices.index',
                'query' => ['status' => 'open'],
                'permission' => 'manage-billing',
            ],
            [
                'label' => 'Low-stock items',
                'value' => InventoryItem::whereColumn('qty_on_hand', '<=', 'reorder_level')->count(),
                'note' => 'At or below reorder level',
                'icon' => 'box',
                'tone' => 'coral',
                'route' => 'inventory-items.index',
                'query' => ['stock_status' => 'low-stock'],
                'permission' => 'manage-inventory',
            ],
        ];

        $stats = array_map(function (array $stat) use ($user): array {
            $permissions = $stat['permissions'] ?? [$stat['permission']];

            if (collect($permissions)->contains(
                fn (string $permission): bool => $user->hasPermission($permission)
            )) {
                $stat['url'] = route($stat['route'], $stat['query'] ?? []);
            }

            unset($stat['route'], $stat['query'], $stat['permission'], $stat['permissions']);

            return $stat;
        }, $stats);

        $modules = collect([
            [
                'title' => 'Patient management',
                'description' => 'Find patient records and manage care details.',
                'icon' => 'users',
                'tone' => 'blue',
                'route' => 'patients.index',
                'permission' => 'manage-patients',
            ],
            [
                'title' => 'Doctors and staff',
                'description' => 'Manage clinicians, staff, and departments.',
                'icon' => 'stethoscope',
                'tone' => 'violet',
                'route' => 'doctors.index',
                'permission' => 'manage-clinical-staff',
            ],
            [
                'title' => 'Appointments',
                'description' => 'Review schedules and manage patient visits.',
                'icon' => 'calendar',
                'tone' => 'orange',
                'route' => 'appointments.index',
                'permission' => 'manage-appointments',
            ],
            [
                'title' => 'Laboratory',
                'description' => 'Manage orders, results, and verification.',
                'icon' => 'flask',
                'tone' => 'cyan',
                'route' => 'lab-orders.index',
                'permissions' => ['view-lab-reports', 'manage-lab', 'enter-lab-results', 'verify-lab-results'],
            ],
            [
                'title' => 'Admissions and beds',
                'description' => 'Review admissions, wards, and bed availability.',
                'icon' => 'bed',
                'tone' => 'green',
                'route' => 'admissions.index',
                'permission' => 'manage-wards',
            ],
            [
                'title' => 'Billing and invoices',
                'description' => 'Manage invoices, services, and insurance providers.',
                'icon' => 'receipt',
                'tone' => 'amber',
                'route' => 'invoices.index',
                'permission' => 'manage-billing',
            ],
            [
                'title' => 'Inventory',
                'description' => 'Monitor stock levels and inventory movements.',
                'icon' => 'box',
                'tone' => 'coral',
                'route' => 'inventory-items.index',
                'permission' => 'manage-inventory',
            ],
            [
                'title' => 'Reports',
                'description' => 'Explore operational and financial reports.',
                'icon' => 'chart',
                'tone' => 'violet',
                'route' => 'reports.index',
                'permissions' => ['manage-reports', 'view-reports'],
            ],
            [
                'title' => 'Users and security',
                'description' => 'Manage user accounts, roles, and audit history.',
                'icon' => 'shield-check',
                'tone' => 'teal',
                'route' => 'users.index',
                'admin' => true,
            ],
            [
                'title' => 'System settings',
                'description' => 'Review hospital profile and application settings.',
                'icon' => 'settings',
                'tone' => 'blue',
                'route' => 'settings.index',
                'admin' => true,
            ],
        ])->filter(function (array $module) use ($user): bool {
            if ($module['admin'] ?? false) {
                return $user->isAdmin();
            }

            $permissions = $module['permissions'] ?? [$module['permission']];

            return collect($permissions)->contains(
                fn (string $permission): bool => $user->hasPermission($permission)
            );
        })->map(function (array $module): array {
            $module['url'] = route($module['route']);

            return $module;
        })->values();

        $quickActions = collect([
            ['label' => 'Add new patient', 'route' => 'patients.create', 'permission' => 'manage-patients', 'icon' => 'users', 'tone' => 'blue'],
            ['label' => 'Create appointment', 'route' => 'appointments.create', 'permission' => 'manage-appointments', 'icon' => 'calendar', 'tone' => 'orange'],
            ['label' => 'Create lab order', 'route' => 'lab-orders.create', 'permission' => 'manage-lab', 'icon' => 'flask', 'tone' => 'cyan'],
            ['label' => 'Create invoice', 'route' => 'invoices.create', 'permission' => 'manage-billing', 'icon' => 'receipt', 'tone' => 'amber'],
            ['label' => 'Add doctor', 'route' => 'doctors.create', 'permission' => 'manage-clinical-staff', 'icon' => 'stethoscope', 'tone' => 'violet'],
        ])->filter(fn (array $action): bool => $user->hasPermission($action['permission']))
            ->map(function (array $action): array {
                $action['url'] = route($action['route']);

                return $action;
            })->values();

        $upcomingAppointments = Appointment::with(['patient', 'doctor'])
            ->where('appointment_date', '>=', now())
            ->whereIn('status', ['Pending', 'Confirmed'])
            ->orderBy('appointment_date')
            ->limit(5)
            ->get();

        $activeLabOrders = LabOrder::with('patient')
            ->whereIn('status', ['pending', 'in_progress'])
            ->orderBy('ordered_at')
            ->limit(5)
            ->get();

        $openInvoices = Invoice::with('patient')
            ->whereIn('status', ['Unpaid', 'Partial'])
            ->latest('invoice_date')
            ->limit(5)
            ->get();

        $recentActivity = ActivityLog::with('user')
            ->latest()
            ->limit(6)
            ->get();

        return view('dashboard', [
            'stats' => $stats,
            'analytics' => $analytics,
            'analyticsPeriod' => $analyticsPeriod,
            'modules' => $modules,
            'quickActions' => $quickActions,
            'upcomingAppointments' => $upcomingAppointments,
            'activeLabOrders' => $activeLabOrders,
            'openInvoices' => $openInvoices,
            'recentActivity' => $recentActivity,
        ]);
    }
}
