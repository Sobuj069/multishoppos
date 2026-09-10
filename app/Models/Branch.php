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
}
