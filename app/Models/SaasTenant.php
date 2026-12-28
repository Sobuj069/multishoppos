<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class SaasTenant extends Model
{
    use HasFactory;

    protected $table = 'saas_tenants';

    protected $fillable = [
        'name',
        'company_name',
        'email',
        'phone',
        'domain_slug',
        'custom_domain',
        'plan_id',
        'status',
        'trial_ends_at',
        'subscription_ends_at',
        'db_name',
        'db_host',
        'db_username',
        'db_password',
        'settings_json',
        'ssl_permission',
        'ssl_store_id',
        'ssl_store_password',
        'ssl_mode',
    ];

    protected $casts = [
        'trial_ends_at' => 'datetime',
        'subscription_ends_at' => 'datetime',
        'settings_json' => 'array',
    ];

    public function plan()
    {
        return $this->belongsTo(SaasPlan::class, 'plan_id');
    }

    public function subscriptions()
    {
        return $this->hasMany(SaasSubscription::class, 'tenant_id');
    }

    public function payments()
    {
        return $this->hasMany(SaasPayment::class, 'tenant_id');
    }

    public function activeSubscription()
    {
        return $this->hasOne(SaasSubscription::class, 'tenant_id')
            ->where('payment_status', 'paid')
            ->where('ends_at', '>=', now())
            ->latestOfMany();
    }

    public function users()
    {
        return $this->hasMany(User::class, 'tenant_id');
    }

    public function ownerUser()
    {
        return $this->users()->orderBy('id', 'asc')->first();
    }

    public function isTrialExpired(): bool
    {
        // If superadmin activated the merchant, they are not on trial
        if ($this->status === 'active') {
            if ($this->subscription_ends_at && $this->subscription_ends_at->isPast()) {
                return true;
            }
            return false;
        }

        // Suspended or cancelled or expired
        if (in_array($this->status, ['suspended', 'cancelled', 'expired'])) {
            return true;
        }

        // Trial expiration check
        if ($this->trial_ends_at) {
            return $this->trial_ends_at->isPast();
        }

        if ($this->created_at) {
            return $this->created_at->copy()->addDays(14)->isPast();
        }

        return false;
    }

    public function isTrialing(): bool
    {
        if ($this->status === 'active') {
            return false;
        }

        if ($this->status === 'trial') {
            if ($this->trial_ends_at) {
                return $this->trial_ends_at->isFuture();
            }
            if ($this->created_at) {
                return $this->created_at->copy()->addDays(14)->isFuture();
            }
        }

        return false;
    }

    public function isActive(): bool
    {
        if ($this->status === 'active') {
            if ($this->subscription_ends_at && $this->subscription_ends_at->isPast()) {
                return false;
            }
            return true;
        }
        return $this->isTrialing();
    }

    public function isExpired(): bool
    {
        if ($this->status === 'active') {
            return $this->subscription_ends_at && $this->subscription_ends_at->isPast();
        }

        if (in_array($this->status, ['suspended', 'expired', 'cancelled'])) {
            return true;
        }

        return $this->isTrialExpired();
    }

    public function isLocked(): bool
    {
        return $this->isExpired() || $this->isTrialExpired() || in_array($this->status, ['suspended', 'cancelled', 'expired']);
    }

    public function trialDaysLeft(): int
    {
        if ($this->status === 'active') {
            return 999;
        }

        $endDate = $this->trial_ends_at ?: ($this->created_at ? $this->created_at->copy()->addDays(14) : null);
        if (!$endDate || $endDate->isPast()) {
            return 0;
        }

        return (int) max(0, ceil(now()->diffInHours($endDate, false) / 24));
    }

    public function getSubdomainUrlAttribute()
    {
        $appHost = parse_url(config('app.url', 'http://localhost'), PHP_URL_HOST) ?? request()->getHost();
        $scheme = parse_url(config('app.url', 'http://localhost'), PHP_URL_SCHEME) ?? request()->getScheme();
        $port = parse_url(config('app.url', 'http://localhost'), PHP_URL_PORT);
        $portStr = $port ? ':' . $port : '';

        return $scheme . '://' . $this->domain_slug . '.' . $appHost . $portStr;
    }

    /**
     * SuperAdmin-controlled permission: whether this merchant is allowed to have & manage a live website.
     * Stored in settings_json['website_permission'] (zero DB migration required).
     */
    public function hasWebsitePermission(): bool
    {
        $settings = is_array($this->settings_json) ? $this->settings_json : [];
        return !empty($settings['website_permission']);
    }

    public function setWebsitePermission(bool $allowed): void
    {
        $settings = is_array($this->settings_json) ? $this->settings_json : [];
        $settings['website_permission'] = $allowed;
        $this->settings_json = $settings;
    }

    /**
     * Dedicated live website URL for this merchant (custom domain if configured, otherwise /store/{slug}).
     */
    public function getStorefrontUrlAttribute(): string
    {
        if (!empty($this->custom_domain)) {
            $scheme = request()->getScheme() ?: 'https';
            return $scheme . '://' . $this->custom_domain;
        }
        return url('/store/' . $this->domain_slug);
    }

    /**
     * Intelligently sanitize domain slug from raw user inputs (URLs, store names, full domains)
     */
    public static function sanitizeSlug(?string $input, ?string $fallback = null): string
    {
        $input = trim((string)$input);
        if (empty($input) && !empty($fallback)) {
            $input = trim((string)$fallback);
        }

        // 1. Strip protocol (http://, https://, //)
        $input = preg_replace('#^https?://#i', '', $input);
        $input = preg_replace('#^//+#i', '', $input);

        // 2. Strip path or port (/pos, :8000, etc.)
        $input = explode('/', $input)[0];
        $input = explode(':', $input)[0];

        // 3. If domain format, extract subdomain
        if (strpos($input, '.') !== false) {
            $parts = explode('.', $input);
            if (strtolower($parts[0]) === 'www' && count($parts) > 2) {
                $input = $parts[1];
            } else {
                $input = $parts[0];
            }
        }

        // 4. Clean characters: letters, numbers, hyphens
        $slug = \Illuminate\Support\Str::slug($input);

        // 5. Fallback if empty
        if (empty($slug) && !empty($fallback)) {
            $slug = \Illuminate\Support\Str::slug($fallback);
        }

        if (empty($slug)) {
            $slug = 'shop-' . strtolower(\Illuminate\Support\Str::random(5));
        }

        return strtolower($slug);
    }

    /**
     * Clean custom domain inputs (strip http://, https://, trailing slashes)
     */
    public static function sanitizeCustomDomain(?string $input): ?string
    {
        if (empty($input)) {
            return null;
        }
        $input = trim($input);
        $input = preg_replace('#^https?://#i', '', $input);
        $input = preg_replace('#^//+#i', '', $input);
        $input = explode('/', $input)[0];
        $input = explode(':', $input)[0];
        return strtolower(trim($input)) ?: null;
    }
}