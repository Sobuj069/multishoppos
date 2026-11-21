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

    /**
     * Built-in System-Generated Avatar Presets
     */
    public static function systemAvatarPresets(): array
    {
        return [
            'avatar:royal-navy' => [
                'key'    => 'avatar:royal-navy',
                'label'  => 'Executive Navy & Gold',
                'bg1'    => '#14181f',
                'bg2'    => '#1e293b',
                'accent' => '#dfb76c',
                'style'  => 'executive',
            ],
            'avatar:brand-copper' => [
                'key'    => 'avatar:brand-copper',
                'label'  => 'SM Cloud Copper Pro',
                'bg1'    => '#872c00',
                'bg2'    => '#c2410c',
                'accent' => '#fed7aa',
                'style'  => 'suit',
            ],
            'avatar:emerald-fintech' => [
                'key'    => 'avatar:emerald-fintech',
                'label'  => 'Emerald Fintech Leader',
                'bg1'    => '#065f46',
                'bg2'    => '#059669',
                'accent' => '#a7f3d0',
                'style'  => 'shield',
            ],
            'avatar:royal-blue' => [
                'key'    => 'avatar:royal-blue',
                'label'  => 'Corporate Sapphire',
                'bg1'    => '#1e3a8a',
                'bg2'    => '#2563eb',
                'accent' => '#bfdbfe',
                'style'  => 'suit',
            ],
            'avatar:violet-founder' => [
                'key'    => 'avatar:violet-founder',
                'label'  => 'Modern Tech Founder',
                'bg1'    => '#4c1d95',
                'bg2'    => '#7c3aed',
                'accent' => '#ddd6fe',
                'style'  => 'glasses',
            ],
            'avatar:crimson-director' => [
                'key'    => 'avatar:crimson-director',
                'label'  => 'Crimson Director',
                'bg1'    => '#881337',
                'bg2'    => '#e11d48',
                'accent' => '#fecdd3',
                'style'  => 'executive',
            ],
            'avatar:teal-merchant' => [
                'key'    => 'avatar:teal-merchant',
                'label'  => 'Teal Store Manager',
                'bg1'    => '#115e59',
                'bg2'    => '#0d9488',
                'accent' => '#99f6e4',
                'style'  => 'glasses',
            ],
            'avatar:slate-minimal' => [
                'key'    => 'avatar:slate-minimal',
                'label'  => 'Slate Monogram Pro',
                'bg1'    => '#1e293b',
                'bg2'    => '#334155',
                'accent' => '#f8fafc',
                'style'  => 'monogram',
            ],
        ];
    }

    /**
     * Build a self-contained SVG Data URI for a system-generated avatar preset.
     */
    public static function buildSystemAvatarSvgDataUri(string $presetKey, string $userName = 'U'): string
    {
        $presets = self::systemAvatarPresets();
        $preset = $presets[$presetKey] ?? $presets['avatar:royal-navy'];

        $cleanName = trim($userName ?: 'User');
        $words = preg_split('/\s+/', $cleanName);
        $initials = strtoupper(mb_substr($words[0] ?? 'U', 0, 1));
        if (count($words) > 1 && mb_strlen($words[1]) > 0) {
            $initials .= strtoupper(mb_substr($words[1], 0, 1));
        }
        $initials = htmlspecialchars($initials, ENT_QUOTES, 'UTF-8');

        $bg1 = $preset['bg1'];
        $bg2 = $preset['bg2'];
        $accent = $preset['accent'];
        $style = $preset['style'];

        if ($style === 'monogram') {
            $centerGraphic = '<circle cx="60" cy="60" r="46" fill="none" stroke="' . $accent . '" stroke-width="2" stroke-opacity="0.35" stroke-dasharray="6 4"/>'
                . '<text x="60" y="68" text-anchor="middle" fill="#ffffff" font-family="Plus Jakarta Sans, Arial, sans-serif" font-weight="800" font-size="36" letter-spacing="1">' . $initials . '</text>';
        } elseif ($style === 'glasses') {
            $centerGraphic = '<circle cx="60" cy="43" r="17" fill="#ffffff" fill-opacity="0.95"/>'
                . '<rect x="46" y="39" width="11" height="8" rx="2.5" fill="' . $bg1 . '"/>'
                . '<rect x="63" y="39" width="11" height="8" rx="2.5" fill="' . $bg1 . '"/>'
                . '<line x1="57" y1="43" x2="63" y2="43" stroke="' . $bg1 . '" stroke-width="2"/>'
                . '<path d="M28 104 C28 78 42 66 60 66 C78 66 92 78 92 104 Z" fill="#ffffff" fill-opacity="0.92"/>'
                . '<path d="M51 66 L60 82 L69 66 Z" fill="' . $accent . '"/>'
                . '<circle cx="92" cy="28" r="14" fill="' . $bg1 . '" stroke="' . $accent . '" stroke-width="2"/>'
                . '<text x="92" y="32.5" text-anchor="middle" fill="' . $accent . '" font-family="Plus Jakarta Sans, Arial, sans-serif" font-weight="800" font-size="11">' . $initials . '</text>';
        } elseif ($style === 'shield') {
            $centerGraphic = '<circle cx="60" cy="42" r="16.5" fill="#ffffff" fill-opacity="0.95"/>'
                . '<path d="M28 104 C28 77 42 66 60 66 C78 66 92 77 92 104 Z" fill="#ffffff" fill-opacity="0.92"/>'
                . '<path d="M55 67 L60 92 L65 67 Z" fill="' . $bg1 . '"/>'
                . '<circle cx="92" cy="28" r="14" fill="' . $bg1 . '" stroke="' . $accent . '" stroke-width="2"/>'
                . '<text x="92" y="32.5" text-anchor="middle" fill="#ffffff" font-family="Plus Jakarta Sans, Arial, sans-serif" font-weight="800" font-size="11">' . $initials . '</text>';
        } elseif ($style === 'suit') {
            $centerGraphic = '<circle cx="60" cy="42" r="17" fill="#ffffff" fill-opacity="0.95"/>'
                . '<path d="M27 104 C27 77 41 65 60 65 C79 65 93 77 93 104 Z" fill="#ffffff" fill-opacity="0.93"/>'
                . '<path d="M48 66 L60 88 L72 66 Z" fill="' . $bg1 . '"/>'
                . '<path d="M58 72 L60 95 L62 72 Z" fill="' . $accent . '"/>'
                . '<circle cx="92" cy="28" r="14" fill="' . $bg1 . '" stroke="' . $accent . '" stroke-width="2"/>'
                . '<text x="92" y="32.5" text-anchor="middle" fill="#ffffff" font-family="Plus Jakarta Sans, Arial, sans-serif" font-weight="800" font-size="11">' . $initials . '</text>';
        } else {
            // executive
            $centerGraphic = '<circle cx="60" cy="60" r="53" fill="none" stroke="' . $accent . '" stroke-width="2" stroke-opacity="0.45"/>'
                . '<circle cx="60" cy="42" r="17" fill="#ffffff" fill-opacity="0.95"/>'
                . '<path d="M27 104 C27 77 41 65 60 65 C79 65 93 77 93 104 Z" fill="#ffffff" fill-opacity="0.93"/>'
                . '<path d="M49 66 L60 86 L71 66 Z" fill="' . $accent . '"/>'
                . '<circle cx="92" cy="28" r="14" fill="' . $bg1 . '" stroke="' . $accent . '" stroke-width="2"/>'
                . '<text x="92" y="32.5" text-anchor="middle" fill="' . $accent . '" font-family="Plus Jakarta Sans, Arial, sans-serif" font-weight="800" font-size="11">' . $initials . '</text>';
        }

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120" width="120" height="120">'
            . '<defs><linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="100%">'
            . '<stop offset="0%" stop-color="' . $bg1 . '"/>'
            . '<stop offset="100%" stop-color="' . $bg2 . '"/>'
            . '</linearGradient></defs>'
            . '<rect width="120" height="120" rx="60" fill="url(#g)"/>'
            . $centerGraphic
            . '</svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    public function hasUploadedImage(): bool
    {
        return !empty($this->image)
            && !str_starts_with($this->image, 'avatar:')
            && $this->image !== 'profile.svg'
            && file_exists(public_path('uploads/users/' . $this->image));
    }

    public function hasAvatarConfigured(): bool
    {
        return $this->hasUploadedImage()
            || (!empty($this->image) && str_starts_with($this->image, 'avatar:'));
    }

    public function getAvatarUrl(?string $presetOverride = null): string
    {
        if (!empty($presetOverride)) {
            return self::buildSystemAvatarSvgDataUri($presetOverride, $this->name ?: 'User');
        }

        if ($this->hasUploadedImage()) {
            return asset('uploads/users/' . $this->image);
        }

        if (!empty($this->image) && str_starts_with($this->image, 'avatar:')) {
            return self::buildSystemAvatarSvgDataUri($this->image, $this->name ?: 'User');
        }

        return self::buildSystemAvatarSvgDataUri('avatar:royal-navy', $this->name ?: 'User');
    }
}


