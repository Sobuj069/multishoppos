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

    public function isTrialing()
    {
        return $this->status === 'trial' && $this->trial_ends_at && $this->trial_ends_at->isFuture();
    }

    public function isActive()
    {
        if ($this->status === 'active') {
            if ($this->subscription_ends_at && $this->subscription_ends_at->isPast()) {
                return false;
            }
            return true;
        }
        return $this->isTrialing();
    }

    public function isExpired()
    {
        if ($this->isTrialing()) {
            return false;
        }
        return ($this->subscription_ends_at && $this->subscription_ends_at->isPast()) || $this->status === 'expired';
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