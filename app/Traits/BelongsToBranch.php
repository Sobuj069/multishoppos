<?php

namespace App\Traits;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

trait BelongsToBranch
{
    /**
     * In-memory per-request cache of table column checks to eliminate repeated SHOW COLUMNS queries.
     *
     * @var array<string, bool>
     */
    protected static array $branchColumnCache = [];

    protected static function cachedHasColumn(string $table, string $column): bool
    {
        $key = $table . '.' . $column;
        if (!array_key_exists($key, self::$branchColumnCache)) {
            try {
                self::$branchColumnCache[$key] = Schema::hasColumn($table, $column);
            } catch (\Throwable $e) {
                self::$branchColumnCache[$key] = false;
            }
        }
        return self::$branchColumnCache[$key];
    }

    /**
     * Boot the BelongsToBranch trait.
     */
    public static function bootBelongsToBranch(): void
    {
        // 1. Global Scope for Branch Isolation
        static::addGlobalScope('branchScope', function (Builder $builder) {
            if (!Auth::check()) {
                return;
            }

            $user = Auth::user();
            $table = $builder->getModel()->getTable();

            // Safety check: Only scope if the underlying table actually has a branch_id column
            if (!self::cachedHasColumn($table, 'branch_id')) {
                return;
            }

            // Resolve Tenant ID for the user
            $tenantId = $user->tenant_id;
            if (empty($tenantId)) {
                $rawBranchId = $user->getRawOriginal('branch_id');
                if ($rawBranchId) {
                    $tenantId = DB::table('branches')->where('id', $rawBranchId)->value('tenant_id');
                }
            }

            // Global Platform SuperAdmin (tenant-less) can view all branches,
            // or filter by selected branch in session
            if (empty($tenantId) && ($user->isSuperAdmin() || (int)$user->id === 1)) {
                $filterBranchId = session('branch_filter_id', null);
                if ($filterBranchId) {
                    $allowNull = property_exists(static::class, 'allowSharedBranchNull') && static::$allowSharedBranchNull;
                    if ($allowNull) {
                        $builder->where(function ($q) use ($table, $filterBranchId) {
                            $q->where($table . '.branch_id', (int)$filterBranchId)
                              ->orWhereNull($table . '.branch_id');
                        });
                    } else {
                        $builder->where($table . '.branch_id', (int)$filterBranchId);
                    }
                }
                return;
            }

            // For SaaS Tenants and regular users, limit strictly to authorized branches
            $scopedBranchIds = function_exists('get_scoped_branch_ids')
                ? get_scoped_branch_ids()
                : [(int)($user->branch_id ?: 1)];

            if (empty($scopedBranchIds)) {
                $scopedBranchIds = [(int)($user->branch_id ?: 1)];
            }

            $allowNull = property_exists(static::class, 'allowSharedBranchNull') && static::$allowSharedBranchNull;

            if ($allowNull) {
                $builder->where(function ($q) use ($table, $scopedBranchIds) {
                    $q->whereIn($table . '.branch_id', $scopedBranchIds)
                      ->orWhereNull($table . '.branch_id');
                });
            } else {
                $builder->whereIn($table . '.branch_id', $scopedBranchIds);
            }
        });

        // 2. Automatically assign AND enforce branch_id and tenant_id upon creation/update
        $enforceBranchOwnership = function ($model) {
            if (!Auth::check()) {
                return;
            }

            $user = Auth::user();
            $table = $model->getTable();
            $scoped = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];

            if (self::cachedHasColumn($table, 'branch_id')) {
                if (empty($model->branch_id)) {
                    $activeBranchId = session('branch_filter_id')
                        ?: session('branch_id')
                        ?: $user->getRawOriginal('branch_id');

                    if (!empty($scoped) && !in_array((int)$activeBranchId, $scoped, true)) {
                        $activeBranchId = $scoped[0] ?? $user->branch_id;
                    }

                    $model->branch_id = (int)($activeBranchId ?: 1);
                } elseif (!empty($scoped) && !in_array((int)$model->branch_id, $scoped, true)) {
                    // Hard block: never allow a scoped tenant/branch user to write into another tenant/branch
                    $model->branch_id = (int)$scoped[0];
                }
            }

            // Auto-fill tenant_id if table has it and it is empty
            if (self::cachedHasColumn($table, 'tenant_id') && empty($model->tenant_id)) {
                $tenantId = $user->tenant_id;
                if (empty($tenantId) && !empty($model->branch_id)) {
                    $tenantId = DB::table('branches')->where('id', $model->branch_id)->value('tenant_id');
                }
                if (!empty($tenantId)) {
                    $model->tenant_id = $tenantId;
                }
            }
        };

        static::creating($enforceBranchOwnership);
        static::updating($enforceBranchOwnership);
    }

    /**
     * Relationship to Branch.
     */
    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }
}
