<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $permissions = [
        ['name' => 'View Dashboard', 'slug' => 'view-dashboard', 'module' => 'dashboard'],
        ['name' => 'Use Global Search', 'slug' => 'view-global-search', 'module' => 'search'],
        ['name' => 'Manage Users', 'slug' => 'manage-users', 'module' => 'users'],
        ['name' => 'Manage Patients', 'slug' => 'manage-patients', 'module' => 'patients'],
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
    ];

    public function up(): void
    {
        $now = now();

        foreach ($this->permissions as $permission) {
            DB::table('permissions')->updateOrInsert(
                ['slug' => $permission['slug']],
                [...$permission, 'updated_at' => $now, 'created_at' => $now]
            );
        }

        $adminRoleId = DB::table('roles')->where('slug', 'admin')->value('id');
        if (!$adminRoleId) {
            return;
        }

        $permissionIds = DB::table('permissions')
            ->whereIn('slug', array_column($this->permissions, 'slug'))
            ->pluck('id');

        foreach ($permissionIds as $permissionId) {
            DB::table('permission_role')->insertOrIgnore([
                'role_id' => $adminRoleId,
                'permission_id' => $permissionId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        // Keep permission data and role assignments intact when rolling back application code.
    }
};
