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

        // A SaaS tenant user must NEVER escalate to global SuperAdmin
        if (!empty($this->tenant_id)) {
            return false;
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
                $userBranch = (int)($this->branch_id ?? $this->getRawOriginal('branch_id'));
                if ($userBranch > 0) {
                    $belongsToTenant = Branch::withoutGlobalScopes()
                        ->where('id', $userBranch)
                        ->where('tenant_id', $tenantId)
                        ->exists();
                    if ($belongsToTenant) {
                        $tenantBranches = [$userBranch];
                    }
                }
            }

            if (empty($tenantBranches)) {
                return [0]; // Fail closed: tenant has no branches, cannot view other tenants' data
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
        $branchId = (int)($this->branch_id ?? $this->getRawOriginal('branch_id') ?: 1);
        return [$branchId];
    }

    /**
     * Return staff users strictly scoped to the authenticated user's tenant/branch context.
     * Prevents cross-tenant staff disclosure in CRM/assignment dropdowns.
     */
    public static function scopedStaff()
    {
        $authUser = auth()->user();
        $query = self::query()->where('status', 1)->where('id', '!=', 2)->orderBy('name', 'asc');

        if ($authUser) {
            $tenantId = $authUser->tenant_id ?? session('saas_active_tenant_id');
            if (!empty($tenantId)) {
                $query->where('tenant_id', (int) $tenantId);
            } else {
                $scopedBranchIds = $authUser->getScopedBranchIds();
                if (!empty($scopedBranchIds)) {
                    $query->whereIn('branch_id', $scopedBranchIds);
                }
            }
        }

        return $query->get();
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
     * Built-in System-Generated Human Cartoon Avatar Presets
     */
    public static function systemAvatarPresets(): array
    {
        return [
            'avatar:royal-navy' => [
                'key'    => 'avatar:royal-navy',
                'label'  => 'Alex (Executive)',
                'bg1'    => '#dbeafe',
                'bg2'    => '#93c5fd',
                'style'  => 'alex',
            ],
            'avatar:brand-copper' => [
                'key'    => 'avatar:brand-copper',
                'label'  => 'Maya (Manager)',
                'bg1'    => '#ffedd5',
                'bg2'    => '#fdba74',
                'style'  => 'maya',
            ],
            'avatar:emerald-fintech' => [
                'key'    => 'avatar:emerald-fintech',
                'label'  => 'Rafiq (Founder)',
                'bg1'    => '#d1fae5',
                'bg2'    => '#6ee7b7',
                'style'  => 'rafiq',
            ],
            'avatar:royal-blue' => [
                'key'    => 'avatar:royal-blue',
                'label'  => 'Sara (Specialist)',
                'bg1'    => '#e0f2fe',
                'bg2'    => '#7dd3fc',
                'style'  => 'sara',
            ],
            'avatar:violet-founder' => [
                'key'    => 'avatar:violet-founder',
                'label'  => 'Leo (Tech Pro)',
                'bg1'    => '#ede9fe',
                'bg2'    => '#c4b5fd',
                'style'  => 'leo',
            ],
            'avatar:crimson-director' => [
                'key'    => 'avatar:crimson-director',
                'label'  => 'Nadia (Director)',
                'bg1'    => '#ffe4e6',
                'bg2'    => '#fda4af',
                'style'  => 'nadia',
            ],
            'avatar:teal-merchant' => [
                'key'    => 'avatar:teal-merchant',
                'label'  => 'Tariq (Merchant)',
                'bg1'    => '#ccfbf1',
                'bg2'    => '#5eead4',
                'style'  => 'tariq',
            ],
            'avatar:slate-minimal' => [
                'key'    => 'avatar:slate-minimal',
                'label'  => 'Zara (Creative)',
                'bg1'    => '#fef3c7',
                'bg2'    => '#fcd34d',
                'style'  => 'zara',
            ],
        ];
    }

    /**
     * Build a self-contained Human Cartoon SVG Data URI for a system-generated avatar preset.
     */
    public static function buildSystemAvatarSvgDataUri(string $presetKey, string $userName = 'U'): string
    {
        $presets = self::systemAvatarPresets();
        $preset = $presets[$presetKey] ?? $presets['avatar:royal-navy'];

        $bg1 = $preset['bg1'];
        $bg2 = $preset['bg2'];
        $style = $preset['style'];

        switch ($style) {
            case 'maya':
                // Friendly female cartoon manager: wavy dark brown hair, copper blazer
                $character =
                    // Back hair
                    '<path d="M29 52 C27 30 42 18 60 18 C78 18 93 30 91 52 C92 70 95 85 88 94 L32 94 C25 85 28 70 29 52 Z" fill="#3b2314"/>'
                    // Shoulders & copper blazer
                    . '<path d="M18 122 C20 94 36 84 60 84 C84 84 100 94 102 122 Z" fill="#9a3412"/>'
                    . '<path d="M47 84 L60 106 L73 84 Z" fill="#fff7ed"/>'
                    // Neck & chin shadow
                    . '<rect x="52" y="70" width="16" height="17" rx="7" fill="#e8b48a"/>'
                    . '<path d="M52 74 Q60 80 68 74 L68 79 Q60 83 52 79 Z" fill="#d1986c" opacity="0.5"/>'
                    // Ears & gold studs
                    . '<circle cx="38" cy="55" r="4.5" fill="#e8b48a"/>'
                    . '<circle cx="82" cy="55" r="4.5" fill="#e8b48a"/>'
                    . '<circle cx="38" cy="59" r="1.8" fill="#fbbf24"/>'
                    . '<circle cx="82" cy="59" r="1.8" fill="#fbbf24"/>'
                    // Face
                    . '<rect x="39" y="29" width="42" height="47" rx="21" fill="#e8b48a"/>'
                    // Front swept bangs
                    . '<path d="M37 47 C38 28 52 21 67 24 C79 26 83 36 83 47 C76 37 68 34 58 34 C49 34 43 39 37 47 Z" fill="#3b2314"/>'
                    // Eyebrows
                    . '<path d="M46 46 Q50 43 55 45" stroke="#2a180d" stroke-width="2" stroke-linecap="round" fill="none"/>'
                    . '<path d="M65 45 Q70 43 74 46" stroke="#2a180d" stroke-width="2" stroke-linecap="round" fill="none"/>'
                    // Eyes with catchlights
                    . '<circle cx="50.5" cy="52" r="3.1" fill="#1c1917"/><circle cx="51.6" cy="50.9" r="1.1" fill="#ffffff"/>'
                    . '<circle cx="69.5" cy="52" r="3.1" fill="#1c1917"/><circle cx="70.6" cy="50.9" r="1.1" fill="#ffffff"/>'
                    // Cheeks, nose, warm smile
                    . '<ellipse cx="45" cy="58.5" rx="4" ry="2.2" fill="#f43f5e" opacity="0.28"/>'
                    . '<ellipse cx="75" cy="58.5" rx="4" ry="2.2" fill="#f43f5e" opacity="0.28"/>'
                    . '<path d="M60 54 Q62 58 59.5 59.5" stroke="#c2855a" stroke-width="1.6" stroke-linecap="round" fill="none"/>'
                    . '<path d="M53 64 Q60 70 67 64" stroke="#9f1239" stroke-width="2.3" stroke-linecap="round" fill="none"/>';
                break;

            case 'rafiq':
                // Friendly South-Asian founder: trimmed beard, round glasses, emerald collar shirt
                $character =
                    // Shoulders & emerald polo/shirt
                    '<path d="M18 122 C20 94 36 84 60 84 C84 84 100 94 102 122 Z" fill="#047857"/>'
                    . '<path d="M48 84 L60 100 L72 84 Z" fill="#ecfdf5"/>'
                    . '<path d="M48 84 L55 96 L44 93 Z" fill="#065f46"/>'
                    . '<path d="M72 84 L65 96 L76 93 Z" fill="#065f46"/>'
                    // Neck
                    . '<rect x="52" y="70" width="16" height="17" rx="7" fill="#d99b6c"/>'
                    // Ears
                    . '<circle cx="37.5" cy="54" r="4.8" fill="#d99b6c"/>'
                    . '<circle cx="82.5" cy="54" r="4.8" fill="#d99b6c"/>'
                    // Face
                    . '<rect x="38.5" y="28" width="43" height="48" rx="21.5" fill="#d99b6c"/>'
                    // Neat short black hair
                    . '<path d="M37 46 C36 26 48 18 62 19 C76 20 84 29 83 46 C79 36 72 32 60 32 C49 32 42 36 37 46 Z" fill="#18181b"/>'
                    // Trimmed beard
                    . '<path d="M39 58 C39 72 48 79 60 79 C72 79 81 72 81 58 C78 65 71 69 60 69 C49 69 42 65 39 58 Z" fill="#18181b" opacity="0.92"/>'
                    // Eyebrows
                    . '<path d="M45 45 Q50 42.5 55 44.5" stroke="#18181b" stroke-width="2.2" stroke-linecap="round" fill="none"/>'
                    . '<path d="M65 44.5 Q70 42.5 75 45" stroke="#18181b" stroke-width="2.2" stroke-linecap="round" fill="none"/>'
                    // Round glasses + eyes
                    . '<circle cx="50.5" cy="52" r="2.8" fill="#18181b"/><circle cx="51.4" cy="51" r="1" fill="#ffffff"/>'
                    . '<circle cx="69.5" cy="52" r="2.8" fill="#18181b"/><circle cx="70.4" cy="51" r="1" fill="#ffffff"/>'
                    . '<circle cx="50.5" cy="52" r="7" fill="none" stroke="#1e293b" stroke-width="2"/>'
                    . '<circle cx="69.5" cy="52" r="7" fill="none" stroke="#1e293b" stroke-width="2"/>'
                    . '<line x1="57.5" y1="52" x2="62.5" y2="52" stroke="#1e293b" stroke-width="2"/>'
                    // Nose & friendly grin inside beard
                    . '<path d="M60 54 Q61.5 58 59.5 59.5" stroke="#b57a4f" stroke-width="1.6" stroke-linecap="round" fill="none"/>'
                    . '<path d="M53.5 64 Q60 69.5 66.5 64 Z" fill="#ffffff"/>';
                break;

            case 'sara':
                // Friendly female specialist: sleek bob hair, glasses, royal-blue cardigan
                $character =
                    // Sleek dark bob back hair
                    '<path d="M31 48 C30 27 44 18 60 18 C76 18 90 27 89 48 C90 64 87 74 82 78 L38 78 C33 74 30 64 31 48 Z" fill="#1f2937"/>'
                    // Cardigan & white top
                    . '<path d="M18 122 C20 94 36 84 60 84 C84 84 100 94 102 122 Z" fill="#1d4ed8"/>'
                    . '<path d="M49 84 L60 107 L71 84 Z" fill="#ffffff"/>'
                    // Neck
                    . '<rect x="52.5" y="70" width="15" height="17" rx="7" fill="#f7cfb4"/>'
                    // Ears
                    . '<circle cx="38.5" cy="55" r="4.3" fill="#f7cfb4"/>'
                    . '<circle cx="81.5" cy="55" r="4.3" fill="#f7cfb4"/>'
                    // Face
                    . '<rect x="39.5" y="29" width="41" height="46" rx="20.5" fill="#f7cfb4"/>'
                    // Side bangs
                    . '<path d="M38 45 C39 27 52 21 67 23 C78 25 83 34 82 45 C75 36 63 32 50 37 C44 39 41 42 38 45 Z" fill="#1f2937"/>'
                    // Eyebrows & eyes + glasses
                    . '<path d="M46 46 Q50 43.5 55 45" stroke="#1f2937" stroke-width="1.9" stroke-linecap="round" fill="none"/>'
                    . '<path d="M65 45 Q70 43.5 74 46" stroke="#1f2937" stroke-width="1.9" stroke-linecap="round" fill="none"/>'
                    . '<circle cx="50.5" cy="52" r="2.8" fill="#111827"/><circle cx="51.4" cy="51" r="1" fill="#ffffff"/>'
                    . '<circle cx="69.5" cy="52" r="2.8" fill="#111827"/><circle cx="70.4" cy="51" r="1" fill="#ffffff"/>'
                    . '<rect x="43" y="47" width="15" height="10" rx="4" fill="none" stroke="#1e3a8a" stroke-width="1.9"/>'
                    . '<rect x="62" y="47" width="15" height="10" rx="4" fill="none" stroke="#1e3a8a" stroke-width="1.9"/>'
                    . '<line x1="58" y1="52" x2="62" y2="52" stroke="#1e3a8a" stroke-width="1.9"/>'
                    // Blush & smile
                    . '<ellipse cx="45" cy="59" rx="3.8" ry="2" fill="#fb7185" opacity="0.32"/>'
                    . '<ellipse cx="75" cy="59" rx="3.8" ry="2" fill="#fb7185" opacity="0.32"/>'
                    . '<path d="M53.5 64 Q60 69.5 66.5 64" stroke="#be123c" stroke-width="2.2" stroke-linecap="round" fill="none"/>';
                break;

            case 'leo':
                // Modern tech male: messy chestnut hair, violet hoodie with strings
                $character =
                    // Violet hoodie
                    '<path d="M18 122 C20 93 36 83 60 83 C84 83 100 93 102 122 Z" fill="#6d28d9"/>'
                    . '<path d="M44 85 Q60 98 76 85" fill="none" stroke="#5b21b6" stroke-width="4" stroke-linecap="round"/>'
                    . '<line x1="53" y1="91" x2="53" y2="108" stroke="#ede9fe" stroke-width="2.2" stroke-linecap="round"/>'
                    . '<line x1="67" y1="91" x2="67" y2="108" stroke="#ede9fe" stroke-width="2.2" stroke-linecap="round"/>'
                    // Neck
                    . '<rect x="52" y="70" width="16" height="17" rx="7" fill="#f1bfa0"/>'
                    // Ears
                    . '<circle cx="37.5" cy="54" r="4.8" fill="#f1bfa0"/>'
                    . '<circle cx="82.5" cy="54" r="4.8" fill="#f1bfa0"/>'
                    // Face
                    . '<rect x="38.5" y="28" width="43" height="47" rx="21.5" fill="#f1bfa0"/>'
                    // Trendy messy chestnut hair
                    . '<path d="M36 46 C34 29 44 17 61 17 C75 17 85 26 84 46 C80 35 74 30 67 33 C62 28 52 29 45 36 C41 39 38 42 36 46 Z" fill="#5c3a21"/>'
                    // Eyebrows & bright eyes
                    . '<path d="M45 45 Q50 42 55 44.5" stroke="#422816" stroke-width="2.2" stroke-linecap="round" fill="none"/>'
                    . '<path d="M65 44.5 Q70 42 75 45" stroke="#422816" stroke-width="2.2" stroke-linecap="round" fill="none"/>'
                    . '<circle cx="50.5" cy="52" r="3.2" fill="#1c1917"/><circle cx="51.6" cy="50.8" r="1.2" fill="#ffffff"/>'
                    . '<circle cx="69.5" cy="52" r="3.2" fill="#1c1917"/><circle cx="70.6" cy="50.8" r="1.2" fill="#ffffff"/>'
                    // Nose & big friendly grin
                    . '<path d="M60 54 Q61.8 58 59.5 59.5" stroke="#d09775" stroke-width="1.6" stroke-linecap="round" fill="none"/>'
                    . '<path d="M52 63.5 Q60 71 68 63.5 Z" fill="#ffffff" stroke="#9a3412" stroke-width="1.3"/>';
                break;

            case 'nadia':
                // Friendly female director with stylish crimson hijab & clean collar
                $character =
                    // Hijab outer wrap
                    '<path d="M26 60 C25 30 40 18 60 18 C80 18 95 30 94 60 C94 82 98 98 102 122 L18 122 C22 98 26 82 26 60 Z" fill="#be123c"/>'
                    // Hijab inner fold accent
                    . '<path d="M35 84 Q60 100 85 84 L92 122 L28 122 Z" fill="#9f1239"/>'
                    // Hijab face framing inner cap
                    . '<ellipse cx="60" cy="51" rx="22" ry="25" fill="#881337"/>'
                    // Face
                    . '<ellipse cx="60" cy="53" rx="19.5" ry="22.5" fill="#e4b28d"/>'
                    // Eyebrows & bright eyes
                    . '<path d="M47 46.5 Q51.5 44 56 46" stroke="#2a180d" stroke-width="1.9" stroke-linecap="round" fill="none"/>'
                    . '<path d="M64 46 Q68.5 44 73 46.5" stroke="#2a180d" stroke-width="1.9" stroke-linecap="round" fill="none"/>'
                    . '<circle cx="51.5" cy="52.5" r="2.9" fill="#1c1917"/><circle cx="52.5" cy="51.4" r="1" fill="#ffffff"/>'
                    . '<circle cx="68.5" cy="52.5" r="2.9" fill="#1c1917"/><circle cx="69.5" cy="51.4" r="1" fill="#ffffff"/>'
                    // Blush, nose & warm smile
                    . '<ellipse cx="46" cy="58.5" rx="3.5" ry="2" fill="#f43f5e" opacity="0.28"/>'
                    . '<ellipse cx="74" cy="58.5" rx="3.5" ry="2" fill="#f43f5e" opacity="0.28"/>'
                    . '<path d="M60 54.5 Q61.5 58 59.5 59.5" stroke="#be8862" stroke-width="1.5" stroke-linecap="round" fill="none"/>'
                    . '<path d="M53.5 64 Q60 69.5 66.5 64" stroke="#881337" stroke-width="2.2" stroke-linecap="round" fill="none"/>'
                    // Gold brooch pin on scarf
                    . '<circle cx="60" cy="88" r="3" fill="#fbbf24" stroke="#fef3c7" stroke-width="1"/>';
                break;

            case 'tariq':
                // Friendly merchant / shop owner: curly dark hair, neat mustache, teal vest + white shirt
                $character =
                    // White shirt + teal vest
                    '<path d="M18 122 C20 94 36 84 60 84 C84 84 100 94 102 122 Z" fill="#0f766e"/>'
                    . '<path d="M46 84 L60 112 L74 84 Z" fill="#ffffff"/>'
                    . '<path d="M58 92 L60 114 L62 92 Z" fill="#14b8a6"/>'
                    // Neck
                    . '<rect x="52" y="70" width="16" height="17" rx="7" fill="#d89a6e"/>'
                    // Ears
                    . '<circle cx="37.5" cy="54" r="4.8" fill="#d89a6e"/>'
                    . '<circle cx="82.5" cy="54" r="4.8" fill="#d89a6e"/>'
                    // Face
                    . '<rect x="38.5" y="29" width="43" height="47" rx="21.5" fill="#d89a6e"/>'
                    // Curly dark hair puffs
                    . '<g fill="#1c1917">'
                    . '<circle cx="44" cy="30" r="8"/><circle cx="54" cy="24" r="9"/><circle cx="66" cy="24" r="9"/><circle cx="76" cy="30" r="8"/>'
                    . '<circle cx="39" cy="39" r="6"/><circle cx="81" cy="39" r="6"/>'
                    . '</g>'
                    // Eyebrows & eyes
                    . '<path d="M45.5 46 Q50.5 43.5 55.5 45.5" stroke="#1c1917" stroke-width="2.2" stroke-linecap="round" fill="none"/>'
                    . '<path d="M64.5 45.5 Q69.5 43.5 74.5 46" stroke="#1c1917" stroke-width="2.2" stroke-linecap="round" fill="none"/>'
                    . '<circle cx="50.5" cy="52" r="3" fill="#1c1917"/><circle cx="51.5" cy="51" r="1.1" fill="#ffffff"/>'
                    . '<circle cx="69.5" cy="52" r="3" fill="#1c1917"/><circle cx="70.5" cy="51" r="1.1" fill="#ffffff"/>'
                    // Nose, neat mustache & warm smile
                    . '<path d="M60 54 Q61.6 58 59.5 59.5" stroke="#b0764d" stroke-width="1.6" stroke-linecap="round" fill="none"/>'
                    . '<path d="M51 62.5 Q55.5 59.5 60 62 Q64.5 59.5 69 62.5 Q64.5 64 60 63.2 Q55.5 64 51 62.5 Z" fill="#1c1917"/>'
                    . '<path d="M54 66 Q60 70.5 66 66" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" fill="none"/>';
                break;

            case 'zara':
                // Creative female: high bun hairstyle, gold hoop earrings, warm mustard sweater
                $character =
                    // High bun + back hair
                    '<circle cx="60" cy="21" r="13" fill="#18181b"/>'
                    . '<path d="M36 46 C36 27 46 21 60 21 C74 21 84 27 84 46 Z" fill="#18181b"/>'
                    // Warm mustard top
                    . '<path d="M18 122 C20 94 36 84 60 84 C84 84 100 94 102 122 Z" fill="#b45309"/>'
                    . '<path d="M48 84 Q60 94 72 84" fill="none" stroke="#fef3c7" stroke-width="3"/>'
                    // Neck
                    . '<rect x="52.5" y="70" width="15" height="17" rx="7" fill="#c68658"/>'
                    // Ears + gold hoops
                    . '<circle cx="38" cy="55" r="4.5" fill="#c68658"/>'
                    . '<circle cx="82" cy="55" r="4.5" fill="#c68658"/>'
                    . '<circle cx="37" cy="62" r="4.2" fill="none" stroke="#fbbf24" stroke-width="1.8"/>'
                    . '<circle cx="83" cy="62" r="4.2" fill="none" stroke="#fbbf24" stroke-width="1.8"/>'
                    // Face
                    . '<rect x="39" y="29" width="42" height="47" rx="21" fill="#c68658"/>'
                    // Front hairline
                    . '<path d="M39 45 C40 31 49 27 60 27 C71 27 80 31 81 45 C75 36 68 33 60 33 C52 33 45 36 39 45 Z" fill="#18181b"/>'
                    // Eyebrows & joyful eyes
                    . '<path d="M46 46 Q50.5 43 55 45" stroke="#18181b" stroke-width="2" stroke-linecap="round" fill="none"/>'
                    . '<path d="M65 45 Q69.5 43 74 46" stroke="#18181b" stroke-width="2" stroke-linecap="round" fill="none"/>'
                    . '<circle cx="50.5" cy="52" r="3" fill="#18181b"/><circle cx="51.6" cy="50.9" r="1.1" fill="#ffffff"/>'
                    . '<circle cx="69.5" cy="52" r="3" fill="#18181b"/><circle cx="70.6" cy="50.9" r="1.1" fill="#ffffff"/>'
                    // Nose & big bright smile
                    . '<path d="M60 54.5 Q61.8 58 59.5 59.5" stroke="#9e633b" stroke-width="1.5" stroke-linecap="round" fill="none"/>'
                    . '<path d="M52.5 64 Q60 70.5 67.5 64 Z" fill="#ffffff"/>';
                break;

            case 'alex':
            default:
                // Friendly male executive: swept dark hair, crisp navy suit + gold tie
                $character =
                    // Navy suit jacket + white shirt + gold tie
                    '<path d="M18 122 C20 93 36 83 60 83 C84 83 100 93 102 122 Z" fill="#14181f"/>'
                    . '<path d="M46 83 L60 112 L74 83 Z" fill="#ffffff"/>'
                    . '<path d="M57 86 L63 86 L62 111 L60 115 L58 111 Z" fill="#dfb76c"/>'
                    . '<path d="M46 83 L55 104 L41 97 Z" fill="#1e293b"/>'
                    . '<path d="M74 83 L65 104 L79 97 Z" fill="#1e293b"/>'
                    // Neck
                    . '<rect x="52" y="70" width="16" height="17" rx="7" fill="#f4c29f"/>'
                    . '<path d="M52 74 Q60 79 68 74 L68 79 Q60 83 52 79 Z" fill="#dca47f" opacity="0.5"/>'
                    // Ears
                    . '<circle cx="37.5" cy="54" r="4.8" fill="#f4c29f"/>'
                    . '<circle cx="82.5" cy="54" r="4.8" fill="#f4c29f"/>'
                    // Face
                    . '<rect x="38.5" y="28" width="43" height="48" rx="21.5" fill="#f4c29f"/>'
                    // Swept executive hair
                    . '<path d="M36 47 C35 26 48 17 64 19 C77 20 85 30 84 47 C80 35 72 31 61 31 C50 31 42 36 36 47 Z" fill="#1e293b"/>'
                    . '<path d="M43 26 C52 20 68 19 77 27" fill="none" stroke="#334155" stroke-width="2" stroke-linecap="round"/>'
                    // Eyebrows & bright eyes
                    . '<path d="M45 45.5 Q50 43 55 45" stroke="#1e293b" stroke-width="2.1" stroke-linecap="round" fill="none"/>'
                    . '<path d="M65 45 Q70 43 75 45.5" stroke="#1e293b" stroke-width="2.1" stroke-linecap="round" fill="none"/>'
                    . '<circle cx="50.5" cy="52" r="3" fill="#0f172a"/><circle cx="51.6" cy="50.9" r="1.1" fill="#ffffff"/>'
                    . '<circle cx="69.5" cy="52" r="3" fill="#0f172a"/><circle cx="70.6" cy="50.9" r="1.1" fill="#ffffff"/>'
                    // Subtle blush, nose, confident smile
                    . '<ellipse cx="44.5" cy="58.5" rx="3.5" ry="2" fill="#f43f5e" opacity="0.22"/>'
                    . '<ellipse cx="75.5" cy="58.5" rx="3.5" ry="2" fill="#f43f5e" opacity="0.22"/>'
                    . '<path d="M60 54 Q61.8 58 59.5 59.5" stroke="#cc9572" stroke-width="1.6" stroke-linecap="round" fill="none"/>'
                    . '<path d="M52.5 64 Q60 70 67.5 64" stroke="#872c00" stroke-width="2.3" stroke-linecap="round" fill="none"/>';
                break;
        }

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120" width="120" height="120">'
            . '<defs>'
            . '<linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">'
            . '<stop offset="0%" stop-color="' . $bg1 . '"/>'
            . '<stop offset="100%" stop-color="' . $bg2 . '"/>'
            . '</linearGradient>'
            . '<clipPath id="c"><circle cx="60" cy="60" r="60"/></clipPath>'
            . '</defs>'
            . '<g clip-path="url(#c)">'
            . '<rect width="120" height="120" fill="url(#bg)"/>'
            . '<circle cx="60" cy="56" r="46" fill="#ffffff" fill-opacity="0.22"/>'
            . $character
            . '</g>'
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


