<?php

namespace App\Traits;

use App\Models\SaasTenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

trait BelongsToTenant
{
    /**
     * Boot the BelongsToTenant trait.
     */
    public static function bootBelongsToTenant(): void
    {
        // 1. Global Scope for Tenant Isolation
        static::addGlobalScope('tenantScope', function (Builder $builder) {
            if (!Auth::check()) {
                return;
            }

            $user = Auth::user();
            $table = $builder->getModel()->getTable();

            // Safety check: Only scope if the underlying table actually has a tenant_id column
            if (!Schema::hasColumn($table, 'tenant_id')) {
                return;
            }

            // Resolve Tenant ID for current user
            $tenantId = $user->tenant_id;
            if (empty($tenantId) && !empty($user->branch_id)) {
                $rawBranchId = $user->getRawOriginal('branch_id');
                if ($rawBranchId) {
                    $tenantId = DB::table('branches')->where('id', $rawBranchId)->value('tenant_id');
                }
            }

            // Global Platform SuperAdmin (tenant-less) can view all tenants,
            // or view a specific tenant if impersonating or filtered in session
            if (empty($tenantId) && ($user->isSuperAdmin() || (int)$user->id === 1)) {
                $sessionTenantId = session('saas_active_tenant_id') ?: session('tenant_filter_id');
                if ($sessionTenantId) {
                    $builder->where($table . '.tenant_id', (int)$sessionTenantId);
                }
                return;
            }

            // If tenantId could not be determined, fail closed (cannot view any records)
            if (empty($tenantId)) {
                $builder->whereRaw('1 = 0');
                return;
            }

            $allowNull = property_exists(static::class, 'allowSharedTenantNull') && static::$allowSharedTenantNull;

            if ($allowNull) {
                $builder->where(function ($q) use ($table, $tenantId) {
                    $q->where($table . '.tenant_id', $tenantId)
                      ->orWhereNull($table . '.tenant_id');
                });
            } else {
                $builder->where($table . '.tenant_id', $tenantId);
            }
        });

        // 2. Automatically assign tenant_id (and branch_id if applicable) upon creation
        static::creating(function ($model) {
            if (!Auth::check()) {
                return;
            }

            $user = Auth::user();
            $table = $model->getTable();

            // Auto-fill tenant_id if empty
            if (Schema::hasColumn($table, 'tenant_id') && empty($model->tenant_id)) {
                $tenantId = $user->tenant_id ?: session('saas_active_tenant_id');
                if (empty($tenantId) && !empty($user->branch_id)) {
                    $rawBranchId = $user->getRawOriginal('branch_id');
                    if ($rawBranchId) {
                        $tenantId = DB::table('branches')->where('id', $rawBranchId)->value('tenant_id');
                    }
                }
                if (!empty($tenantId)) {
                    $model->tenant_id = $tenantId;
                }
            }

            // Auto-fill branch_id if table has it and it is empty
            if (Schema::hasColumn($table, 'branch_id') && empty($model->branch_id)) {
                $activeBranchId = session('branch_filter_id') 
                    ?: session('branch_id') 
                    ?: $user->getRawOriginal('branch_id');

                $scoped = function_exists('get_scoped_branch_ids') ? get_scoped_branch_ids() : [];
                if (!empty($scoped) && !in_array((int)$activeBranchId, array_map('intval', $scoped), true)) {
                    $activeBranchId = $scoped[0] ?? $user->branch_id;
                }

                $model->branch_id = (int)($activeBranchId ?: 1);
            }
        });
    }

    /**
     * Relationship to SaaS Tenant
     */
    public function tenant()
    {
        return $this->belongsTo(SaasTenant::class, 'tenant_id');
    }
}
