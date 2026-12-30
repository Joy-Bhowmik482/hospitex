<?php

namespace App\Providers;

use App\Models\InventoryItem;
use App\Models\Invoice;
use App\Models\LabOrder;
use App\Models\LabOrderItem;
use App\Models\Report;
use App\Models\Setting;
use App\Policies\ReportPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Report::class, ReportPolicy::class);

        View::composer(['includePage', 'lab.orders.print', 'duty_rosters.print'], function ($view): void {
            $profile = Setting::query()
                ->whereIn('key', ['site.name', 'site.address', 'site.phone', 'site.email', 'branding.logo_url'])
                ->get()
                ->mapWithKeys(fn (Setting $setting): array => [
                    $setting->key => is_array($setting->value)
                        ? data_get($setting->value, 'value')
                        : $setting->value,
                ])
                ->all();

            $view->with('printProfile', $profile);
        });

        View::composer('includePage', function ($view): void {
            $user = auth()->user();
            $items = collect();

            if ($user) {
                $isAdmin = $user->isAdmin();
                $canAccessAny = fn (array $permissions): bool => $isAdmin
                    || collect($permissions)->contains(
                        fn (string $permission): bool => $user->hasPermission($permission)
                    );
                $labPermissions = ['view-lab-reports', 'manage-lab', 'enter-lab-results', 'verify-lab-results'];

                if ($canAccessAny($labPermissions)) {
                    $items->push([
                        'label' => 'Active laboratory orders',
                        'detail' => 'Awaiting completion',
                        'value' => LabOrder::whereIn('status', ['pending', 'in_progress'])->count(),
                        'url' => route('lab-orders.index', ['filter' => 'active']),
                    ], [
                        'label' => 'Unverified results',
                        'detail' => 'Require independent verification',
                        'value' => LabOrderItem::where('status', 'entered')->whereNull('verified_at')->count(),
                        'url' => route('lab-orders.index', ['filter' => 'unverified']),
                    ]);
                }

                if ($canAccessAny(['manage-billing'])) {
                    $items->push([
                        'label' => 'Open invoices',
                        'detail' => 'Unpaid or partially paid',
                        'value' => Invoice::whereIn('status', ['Unpaid', 'Partial'])->count(),
                        'url' => route('invoices.index', ['status' => 'open']),
                    ]);
                }

                if ($canAccessAny(['manage-inventory'])) {
                    $items->push([
                        'label' => 'Low-stock items',
                        'detail' => 'At or below reorder level',
                        'value' => InventoryItem::whereColumn('qty_on_hand', '<=', 'reorder_level')->count(),
                        'url' => route('inventory-items.index', ['stock_status' => 'low-stock']),
                    ]);
                }
            }

            $view->with('operationalAttention', $items);
        });
    }
}
