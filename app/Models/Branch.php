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
        'created_by',
    ];

    public function tenant()
    {
        return $this->belongsTo(SaasTenant::class, 'tenant_id');
    }

    public function scopeForCurrentTenant($query)
    {
        $user = auth()->user();
        if ($user && $user->tenant_id) {
            return $query->where('tenant_id', $user->tenant_id);
        }
        if ($user && $user->isSuperAdmin()) {
            return $query;
        }
        return $query->where('id', $user->branch_id ?? 1);
    }

    protected static function booted()
    {
        static::created(function ($branch) {
            static::ensureDefaultsForBranch($branch->id);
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
