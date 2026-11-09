<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'name',
        'phone',
        'email',
        'shop_name',
        'address',
        'logo',
        'status',
        'ssl_permission',
        'ssl_store_id',
        'ssl_store_password',
        'ssl_mode',
        'created_by',
    ];

    public function tenant()
    {
        return $this->belongsTo(SaasTenant::class, 'tenant_id');
    }

    public function scopeForCurrentTenant($query)
    {
        $user = auth()->user();
        if (!$user) {
            return $query;
        }
        $tenantId = !empty($user->tenant_id) ? $user->tenant_id : ($user->branch?->tenant_id ?? null);
        if ($tenantId) {
            return $query->where('branches.tenant_id', $tenantId);
        }
        if (($user->isSuperAdmin() || $user->id == 1) && empty($tenantId)) {
            return $query;
        }
        return $query->where('branches.id', $user->branch_id ?? 1);
    }

    protected static function booted()
    {
        static::created(function ($branch) {
            static::ensureDefaultsForBranch($branch->id);
        });

        // Strict SaaS Tenant Isolation: ensure merchants never see other merchants' branches
        static::addGlobalScope('tenantScope', function ($builder) {
            if (auth()->check()) {
                $user = auth()->user();
                $tenantId = !empty($user->tenant_id) ? $user->tenant_id : ($user->branch?->tenant_id ?? null);

                // 1. Only global platform superadmin (empty tenant_id AND isSuperAdmin/id==1) has full cross-tenant visibility
                if (empty($tenantId) && ($user->isSuperAdmin() || $user->id == 1)) {
                    return;
                }

                // 2. If user belongs to a SaaS merchant/tenant: strictly limit to branches belonging to their tenant
                if (!empty($tenantId)) {
                    $builder->where('branches.tenant_id', $tenantId);
                    return;
                }

                // 3. For any standard single-branch non-tenant user: limit to their assigned branch
                if (!empty($user->branch_id)) {
                    $builder->where('branches.id', $user->branch_id);
                }
            }
        });

        if (env('HIDE_ADMIN_BRANCH') === 'yes') {
            static::addGlobalScope('hideAdminBranch', function ($builder) {
                $hasIdBound = false;
                foreach ($builder->getQuery()->wheres as $where) {
                    if (isset($where['column']) && (
                        $where['column'] === 'id' || 
                        $where['column'] === 'branches.id'
                    )) {
                        $hasIdBound = true;
                        break;
                    }
                }
                if (!$hasIdBound) {
                    $builder->where('branches.id', '!=', 1);
                }
            });
        }
    }

    public static function ensureDefaultsForBranch($branchId)
    {
        if (empty($branchId)) {
            return;
        }

        try {
            // 1. Ensure Walking Supplier for this branch
            $hasWalkingSupplier = \App\Models\Supplier::where('branch_id', $branchId)
                ->where(function ($q) {
                    $q->where('name', 'LIKE', '%walking%')
                      ->orWhere('name', 'LIKE', '%walk-in%')
                      ->orWhere('name', 'LIKE', '%walk in%');
                })
                ->exists();

            if (!$hasWalkingSupplier) {
                \App\Models\Supplier::create([
                    'branch_id'      => $branchId,
                    'name'           => 'Walking Supplier',
                    'phone'          => '00000000000',
                    'address'        => 'Dhaka, Bangladesh',
                    'email'          => null,
                    'date'           => date('Y-m-d'),
                    'advance_amount' => 0,
                    'due_amount'     => 0,
                    'status'         => '1',
                ]);
            }

            // 2. Ensure Walking Customer for this branch
            $hasWalkingCustomer = \App\Models\Customer::where('branch_id', $branchId)
                ->where(function ($q) {
                    $q->where('name', 'LIKE', '%walking%')
                      ->orWhere('name', 'LIKE', '%walk-in%')
                      ->orWhere('name', 'LIKE', '%walk in%');
                })
                ->exists();

            if (!$hasWalkingCustomer) {
                \App\Models\Customer::create([
                    'branch_id'      => $branchId,
                    'name'           => 'Walking Customer',
                    'phone'          => '00000000000',
                    'address'        => 'Dhaka, Bangladesh',
                    'customer_type'  => 'regular',
                    'member_id'      => rand(100000000, 999999999),
                    'date'           => date('Y-m-d'),
                    'due_amount'     => 0,
                    'status'         => 1,
                ]);
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("Could not ensure defaults for branch {$branchId}: " . $e->getMessage());
        }
    }
}
