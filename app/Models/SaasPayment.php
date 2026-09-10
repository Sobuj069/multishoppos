<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaasPayment extends Model
{
    use HasFactory;

    protected $table = 'saas_payments';

    protected $fillable = [
        'tenant_id',
        'subscription_id',
        'amount',
        'payment_method',
        'sender_number',
        'gateway_trx_id',
        'status',
        'paid_at',
        'response_data',
    ];

    protected $casts = [
        'amount' => 'float',
        'paid_at' => 'datetime',
        'response_data' => 'array',
    ];

    public function tenant()
    {
        return $this->belongsTo(SaasTenant::class, 'tenant_id');
    }

    public function subscription()
    {
        return $this->belongsTo(SaasSubscription::class, 'subscription_id');
    }
}