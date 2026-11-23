<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use BelongsToTenant;
    use HasFactory;

    public static $allowSharedTenantNull = true;
    protected $guarded = [];

    // All users relationship (unscoped)
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Users for this role scoped to current tenant or active branch context
     */
    public function scopedUsers(?int $tenantId = null)
    {
        $authUser = auth()->user();
        $targetTenantId = $tenantId ?? ($authUser?->tenant_id ?? session('saas_active_tenant_id'));

        $query = $this->hasMany(User::class)->where('status', 1)->where('id', '!=', 2);

        if ($targetTenantId) {
            $query->where('tenant_id', $targetTenantId);
        } elseif ($authUser && !$authUser->isSuperAdmin() && $authUser->branch_id != 1) {
            $query->where('branch_id', $authUser->branch_id);
        }

        return $query;
    }

    /**
     * Get the count of assigned staff users in the current active context
     */
    public function getScopedUsersCountAttribute(): int
    {
        if (array_key_exists('users_count', $this->attributes)) {
            return (int) $this->attributes['users_count'];
        }
        return $this->scopedUsers()->count();
    }
}
