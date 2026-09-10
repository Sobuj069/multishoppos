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
        $appHost = parse_url(config('app.url', 'http://localhost'), PHP_URL_HOST) ?? 'localhost';
        $scheme = parse_url(config('app.url', 'http://localhost'), PHP_URL_SCHEME) ?? 'http';
        $port = parse_url(config('app.url', 'http://localhost'), PHP_URL_PORT);
        $portStr = $port ? ':' . $port : '';

        return $scheme . '://' . $this->domain_slug . '.' . $appHost . $portStr;
    }
}