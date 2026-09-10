<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaasPlan extends Model
{
    use HasFactory;

    protected $table = 'saas_plans';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price_monthly',
        'price_yearly',
        'max_branches',
        'max_products',
        'max_invoices_per_month',
        'max_users',
        'has_online_store',
        'has_courier_booking',
        'has_crm',
        'has_fraud_check',
        'has_custom_domain',
        'is_active',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'price_monthly' => 'float',
        'price_yearly' => 'float',
        'max_branches' => 'integer',
        'max_products' => 'integer',
        'max_invoices_per_month' => 'integer',
        'max_users' => 'integer',
        'has_online_store' => 'boolean',
        'has_courier_booking' => 'boolean',
        'has_crm' => 'boolean',
        'has_fraud_check' => 'boolean',
        'has_custom_domain' => 'boolean',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function tenants()
    {
        return $this->hasMany(SaasTenant::class, 'plan_id');
    }

    public function subscriptions()
    {
        return $this->hasMany(SaasSubscription::class, 'plan_id');
    }
}