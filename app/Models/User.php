<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    protected $fillable = [
        'tenant_id',
        'name',
        'email',
        'password',
        'branch_id',
        'role_id',
        'custom_permissions',
        'phone',
        'address',
        'status',
        'fake_sale_percentage',
        'image',
    ];
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];
    protected $casts = [
        'email_verified_at' => 'datetime',
        'custom_permissions' => 'array',
    ];


    public function role()
    {
        return $this->belongsTo(Role::class);
    }
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
    public function tenant()
    {
        return $this->belongsTo(SaasTenant::class, 'tenant_id');
    }

    public function isSuperAdmin()
    {
        // System & Platform Owner emails have permanent SuperAdmin access
        $systemEmails = [
            'demopos@smcloud.com',
            'superadmin@smcloud.com',
            'admin@smcloud.com',
            'demouser@gmail.com',
            'dreampos@smcloud.com',
            'demopos@smcloudit.top',
            'johirulsobuj03@gmail.com',
            'johirulsobuj341@gmail.com',
        ];

        if (in_array(strtolower(trim($this->email)), $systemEmails)) {
            return true;
        }

        if ($this->id === 1) {
            return true;
        }

        if (empty($this->tenant_id) && in_array((int)$this->role_id, [1, 2])) {
            return true;
        }

        return (int)$this->role_id === 2 || ($this->role && in_array(strtolower(trim($this->role->slug)), ['superadmin', 'super-admin', 'super_admin']));
    }

    public function isAdmin()
    {
        return $this->role_id == 1 || ($this->role && in_array(strtolower(trim($this->role->slug)), ['admin']));
    }

    public function isAdminOrSuperAdmin()
    {
        return $this->isSuperAdmin() || $this->isAdmin();
    }

    /**
     * Check if user has direct custom permissions assigned.
     */
    public function hasCustomPermissions(): bool
    {
        $perms = $this->custom_permissions;
        return !empty($perms) && is_array($perms);
    }

    /**
     * Get effective permission matrix for this user.
     * Prioritizes custom_permissions over role permissions.
     */
    public function getEffectivePermissions(): array
    {
        if ($this->hasCustomPermissions()) {
            return $this->custom_permissions;
        }

        if ($this->role && $this->role->permission) {
            $perms = $this->role->permission;
            return is_string($perms) ? (json_decode($perms, true) ?: []) : (array)$perms;
        }

        return [];
    }

    public function getBranchIdAttribute($value)
    {
        $tenantId = $this->attributes['tenant_id'] ?? null;
        if (!empty($tenantId)) {
            return $value ? (int)$value : null;
        }

        // For platform superadmin
        if ($this->isSuperAdmin()) {
            return (int)($value ?: 1);
        }

        return $value ? (int)$value : null;
    }

    /**
     * Get array of branch IDs that this user is authorized to access.
     * Empty array indicates platform superadmin viewing all branches.
     */
    public function getScopedBranchIds(): array
    {
        $filterBranchId = session('branch_filter_id', null);

        // 1. SaaS Tenant user
        $tenantId = $this->attributes['tenant_id'] ?? null;
        if (empty($tenantId)) {
            $rawBranchId = $this->getRawOriginal('branch_id');
            if ($rawBranchId) {
                $tenantId = \Illuminate\Support\Facades\DB::table('branches')->where('id', $rawBranchId)->value('tenant_id');
            }
        }

        if (!empty($tenantId)) {
            $tenantBranches = Branch::withoutGlobalScopes()
                ->where('tenant_id', $tenantId)
                ->pluck('id')
                ->map(fn($id) => (int)$id)
                ->toArray();

            if (empty($tenantBranches)) {
                $tenantBranches = [(int)($this->getRawOriginal('branch_id') ?: 1)];
            }

            if ($filterBranchId && in_array((int)$filterBranchId, $tenantBranches, true)) {
                return [(int)$filterBranchId];
            }

            return $tenantBranches;
        }

        // 2. Global Platform Superadmin (Tenant-less master admin)
        if (empty($tenantId) && ($this->isSuperAdmin() || $this->id == 1)) {
            if ($filterBranchId) {
                return [(int)$filterBranchId];
            }
            return []; // Platform-wide unfiltered
        }

        // 3. Regular branch employee
        $branchId = (int)($this->getRawOriginal('branch_id') ?: 1);
        return [$branchId];
    }

    /**
     * Send Password Reset Notification using resilient multi-tier mailer
     */
    public function sendPasswordResetNotification($token)
    {
        $resetUrl = url(route('password.reset', [
            'token' => $token,
            'email' => $this->getEmailForPasswordReset(),
        ], false));

        \App\Services\RegistrationMailService::sendPasswordResetLink(
            $this->getEmailForPasswordReset(),
            $this->name,
            $resetUrl
        );
    }
}


