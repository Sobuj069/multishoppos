<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaasSubscription extends Model
{
    use HasFactory;

    protected $table = 'saas_subscriptions';

    protected $fillable = [
        'tenant_id',
        'plan_id',
        'starts_at',
        'ends_at',
        'billing_cycle',
        'amount',
        'payment_status',
        'payment_method',
        'sender_number',
        'transaction_id',
        'invoice_no',
        'notes',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'amount' => 'float',
    ];

    public function tenant()
    {
        return $this->belongsTo(SaasTenant::class, 'tenant_id');
    }

    public function plan()
    {
        return $this->belongsTo(SaasPlan::class, 'plan_id');
    }

    public function payments()
    {
        return $this->hasMany(SaasPayment::class, 'subscription_id');
    }
}