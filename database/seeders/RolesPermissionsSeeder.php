<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use RuntimeException;

class RolesPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = config('app.admin_email');
        if (app()->environment(['local', 'testing'])) {
            $user = $adminEmail
                ? User::where('email', $adminEmail)->first()
                : User::where('email', 'test@example.com')->first();
        } else {
            if (!$adminEmail) {
                throw new RuntimeException('Set HOSPITEX_ADMIN_EMAIL to an existing active account before seeding production roles.');
            }

            $user = User::where('email', $adminEmail)->where('is_active', true)->first();
            if (!$user) {
                throw new RuntimeException('HOSPITEX_ADMIN_EMAIL must match an existing active user before seeding production roles.');
            }
        }

        $permissions = [
            ['name' => 'Manage Users', 'slug' => 'manage-users', 'module' => 'users'],
            ['name' => 'Manage Patients', 'slug' => 'manage-patients', 'module' => 'patients'],
            ['name' => 'View Dashboard', 'slug' => 'view-dashboard', 'module' => 'dashboard'],
            ['name' => 'Use Global Search', 'slug' => 'view-global-search', 'module' => 'search'],
            ['name' => 'Manage Clinical Staff', 'slug' => 'manage-clinical-staff', 'module' => 'clinical-staff'],
            ['name' => 'Manage Appointments', 'slug' => 'manage-appointments', 'module' => 'appointments'],
            ['name' => 'Manage Wards', 'slug' => 'manage-wards', 'module' => 'wards'],
            ['name' => 'Manage Billing', 'slug' => 'manage-billing', 'module' => 'billing'],
            ['name' => 'Manage Inventory', 'slug' => 'manage-inventory', 'module' => 'inventory'],
            ['name' => 'View Activity Logs', 'slug' => 'view-activity-logs', 'module' => 'activity-logs'],
            ['name' => 'Manage Settings', 'slug' => 'manage-settings', 'module' => 'settings'],
            ['name' => 'Manage Reports', 'slug' => 'manage-reports', 'module' => 'reports'],
            ['name' => 'View Reports', 'slug' => 'view-reports', 'module' => 'reports'],
            ['name' => 'Create Reports', 'slug' => 'create-reports', 'module' => 'reports'],
            ['name' => 'View Patient Reports', 'slug' => 'view-patient-reports', 'module' => 'reports'],
            ['name' => 'View Financial Reports', 'slug' => 'view-financial-reports', 'module' => 'reports'],
            ['name' => 'View Daily Reports', 'slug' => 'view-daily-reports', 'module' => 'reports'],
            ['name' => 'View Lab Reports', 'slug' => 'view-lab-reports', 'module' => 'reports'],
            ['name' => 'View Pharmacy Reports', 'slug' => 'view-pharmacy-reports', 'module' => 'reports'],
            ['name' => 'Delete Reports', 'slug' => 'delete-reports', 'module' => 'reports'],
            ['name' => 'Export Reports', 'slug' => 'export-reports', 'module' => 'reports'],
            ['name' => 'Manage Laboratory Tests and Orders', 'slug' => 'manage-lab', 'module' => 'laboratory'],
            ['name' => 'Enter Laboratory Results', 'slug' => 'enter-lab-results', 'module' => 'laboratory'],
            ['name' => 'Verify Laboratory Results', 'slug' => 'verify-lab-results', 'module' => 'laboratory'],
        ];

        foreach ($permissions as $p) {
            Permission::firstOrCreate(['slug' => $p['slug']], $p);
        }

        $role = Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Administrator']);
        $perms = Permission::all();
        $role->permissions()->sync($perms->pluck('id')->toArray());

        if ($user) {
            $role->users()->syncWithoutDetaching([$user->id]);
        }
    }
}
