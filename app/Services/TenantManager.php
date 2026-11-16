<?php

namespace App\Services;

use App\Models\SaasTenant;
use App\Models\Branch;
use App\Models\Product;
use App\Models\Invoice;
use App\Models\BranchProduct;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;

class TenantManager
{
    protected static ?SaasTenant $currentTenant = null;

    /**
     * Automatically ensure SaaS database tables and seeders exist
     */
    public static function ensureTablesExist(): void
    {
        try {
            if (!Schema::hasTable('saas_tenants')) {
                Artisan::call('migrate', ['--force' => true]);
            }
            if (Schema::hasTable('saas_plans') && \App\Models\SaasPlan::count() === 0) {
                (new \Database\Seeders\SaasPlatformSeeder())->run();
            }
            if (Schema::hasTable('saas_plans') && \App\Models\SaasPlan::count() > 0 && \App\Models\SaasPlan::where('is_active', true)->count() === 0) {
                \App\Models\SaasPlan::query()->update(['is_active' => true]);
            }

            // Permanent Lifetime Exemption for Platform Owner & SuperAdmin Accounts
            if (Schema::hasTable('users')) {
                $superEmails = [
                    'demopos@smcloud.com',
                    'superadmin@smcloud.com',
                    'admin@smcloud.com',
                    'demouser@gmail.com',
                    'dreampos@smcloud.com',
                    'demopos@smcloudit.top',
                    'johirulsobuj03@gmail.com',
                ];
                \App\Models\User::whereIn('email', $superEmails)
                    ->orWhere('id', 1)
                    ->update([
                        'role_id' => 2,
                        'tenant_id' => null,
                        'status' => 1,
                    ]);
            }

            // Ensure Default Platform Tenant 1 is permanently active
            if (Schema::hasTable('saas_tenants')) {
                \App\Models\SaasTenant::where('id', 1)->update([
                    'status' => 'active',
                    'trial_ends_at' => \Carbon\Carbon::now()->addYears(50),
                    'subscription_ends_at' => \Carbon\Carbon::now()->addYears(50),
                ]);
            }
        } catch (\Throwable $e) {
            // Silently handle
        }
    }

    /**
     * Resolve the active tenant from request (Subdomain, Custom Domain, Session, or Default)
     */
    public function resolveTenant(Request $request): ?SaasTenant
    {
        try {
            static::ensureTablesExist();
            // 1. Check Session (Impersonation or Manual switch)
            if (session()->has('saas_active_tenant_id')) {
                $tenant = SaasTenant::find(session('saas_active_tenant_id'));
                if ($tenant) {
                    static::$currentTenant = $tenant;
                    return $tenant;
                }
            }

            // 2. Check Host / Subdomain
            $host = $request->getHost();
            $appHost = parse_url(config('app.url', 'http://localhost'), PHP_URL_HOST) ?? 'localhost';

            // Check if custom domain
            if ($host !== $appHost && $host !== 'localhost' && $host !== '127.0.0.1') {
                $customTenant = SaasTenant::where('custom_domain', $host)->first();
                if ($customTenant) {
                    static::$currentTenant = $customTenant;
                    return $customTenant;
                }

                // Check if subdomain (e.g. "aarongpos.posapp.com")
                if (str_contains($host, '.' . $appHost)) {
                    $subdomain = str_replace('.' . $appHost, '', $host);
                    $subTenant = SaasTenant::where('domain_slug', $subdomain)->first();
                    if ($subTenant) {
                        static::$currentTenant = $subTenant;
                        return $subTenant;
                    }
                }
            }

            // 3. Fallback: Use demo tenant or first active tenant in development
            if (!static::$currentTenant) {
                // If user is superadmin or platform owner, do not attach an arbitrary tenant
                if (auth()->check() && (auth()->user()->isSuperAdmin() || empty(auth()->user()->tenant_id))) {
                    return null;
                }
                static::$currentTenant = SaasTenant::first();
            }

            return static::$currentTenant;
        } catch (\Throwable $e) {
            // Database table not migrated yet or connection issue
            return null;
        }
    }

    public static function getTenant(): ?SaasTenant
    {
        try {
            if (!static::$currentTenant) {
                if (auth()->check() && auth()->user()->tenant_id) {
                    static::$currentTenant = auth()->user()->tenant ?: SaasTenant::find(auth()->user()->tenant_id);
                }
            }
            if (!static::$currentTenant && session()->has('saas_active_tenant_id')) {
                static::$currentTenant = SaasTenant::find(session('saas_active_tenant_id'));
            }
            if (!static::$currentTenant) {
                // If user is superadmin or platform owner, do not attach an arbitrary tenant
                if (auth()->check() && (auth()->user()->isSuperAdmin() || empty(auth()->user()->tenant_id))) {
                    return null;
                }
                static::$currentTenant = SaasTenant::first();
            }
            return static::$currentTenant;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function setTenant(SaasTenant $tenant): void
    {
        static::$currentTenant = $tenant;
        session(['saas_active_tenant_id' => $tenant->id]);
    }

    public static function impersonate(SaasTenant $tenant): void
    {
        session(['saas_impersonator_id' => auth()->id()]);
        session(['saas_active_tenant_id' => $tenant->id]);
        static::$currentTenant = $tenant;
    }

    public static function stopImpersonating(): void
    {
        session()->forget(['saas_impersonator_id', 'saas_active_tenant_id']);
        static::$currentTenant = null;
    }

    public static function isImpersonating(): bool
    {
        return session()->has('saas_impersonator_id');
    }

    // ==========================================
    // PLAN LIMITS & FEATURE GATES
    // ==========================================

    public static function canCreateBranch(): bool
    {
        try {
            $tenant = static::getTenant();
            if (!$tenant || !$tenant->plan) return true;

            $max = (int) $tenant->plan->max_branches;
            if ($max === 0) return true; // 0 = unlimited

            return Branch::where('tenant_id', $tenant->id)->count() < $max;
        } catch (\Throwable $e) {
            return true;
        }
    }

    public static function canCreateProduct(): bool
    {
        try {
            $tenant = static::getTenant();
            if (!$tenant || !$tenant->plan) return true;

            $max = (int) $tenant->plan->max_products;
            if ($max === 0) return true; // 0 = unlimited

            $tenantBranchIds = Branch::where('tenant_id', $tenant->id)->pluck('id')->toArray();
            $count = BranchProduct::whereIn('branch_id', $tenantBranchIds)->distinct('product_id')->count('product_id');
            return $count < $max;
        } catch (\Throwable $e) {
            return true;
        }
    }

    public static function canCreateInvoice(): bool
    {
        try {
            $tenant = static::getTenant();
            if (!$tenant || !$tenant->plan) return true;

            $max = (int) $tenant->plan->max_invoices_per_month;
            if ($max === 0) return true; // 0 = unlimited

            $tenantBranchIds = Branch::where('tenant_id', $tenant->id)->pluck('id')->toArray();
            $monthCount = Invoice::whereIn('branch_id', $tenantBranchIds)
                ->whereMonth('date', Carbon::now()->month)
                ->whereYear('date', Carbon::now()->year)
                ->count();

            return $monthCount < $max;
        } catch (\Throwable $e) {
            return true;
        }
    }

    public static function hasFeature(string $featureName): bool
    {
        try {
            $tenant = static::getTenant();
            if (!$tenant || !$tenant->plan) return true;

            return (bool) ($tenant->plan->{$featureName} ?? true);
        } catch (\Throwable $e) {
            return true;
        }
    }
}