<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class Role extends Model
{
    use HasFactory;

    public static $allowSharedTenantNull = true;
    protected static ?bool $hasTenantColumn = null;
    protected $guarded = [];

    protected static function booted(): void
    {
        static::addGlobalScope('tenantRoleScope', function (Builder $builder) {
            if (!Auth::check()) {
                return;
            }
            if (self::$hasTenantColumn === null) {
                try {
                    self::$hasTenantColumn = Schema::hasColumn('roles', 'tenant_id');
                } catch (\Throwable $e) {
                    self::$hasTenantColumn = false;
                }
            }
            if (!self::$hasTenantColumn) {
                return;
            }

            $user = Auth::user();
            $tenantId = $user->tenant_id ?? session('saas_active_tenant_id');

            // Global Platform SuperAdmin (no tenant) sees all roles
            if (empty($tenantId) && ($user->isSuperAdmin() || (int) $user->id === 1)) {
                return;
            }

            if (!empty($tenantId)) {
                $builder->where(function ($q) use ($tenantId) {
                    $q->where('roles.tenant_id', (int) $tenantId)
                      ->orWhereNull('roles.tenant_id');
                });
            }
        });

        static::creating(function ($model) {
            if (!Auth::check()) {
                return;
            }
            if (self::$hasTenantColumn === null) {
                try {
                    self::$hasTenantColumn = Schema::hasColumn('roles', 'tenant_id');
                } catch (\Throwable $e) {
                    self::$hasTenantColumn = false;
                }
            }
            if (self::$hasTenantColumn && empty($model->tenant_id)) {
                $tenantId = Auth::user()->tenant_id ?? session('saas_active_tenant_id');
                if (!empty($tenantId)) {
                    $model->tenant_id = (int) $tenantId;
                }
            }
        });
    }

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
