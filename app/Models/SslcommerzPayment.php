<?php

namespace App\Models;


use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SslcommerzPayment extends Model
{
    use BelongsToBranch;
    use HasFactory;

    protected $table = 'sslcommerz_payments';

    protected $fillable = [
        'branch_id',
        'invoice_id',
        'customer_id',
        'tran_id',
        'val_id',
        'amount',
        'currency',
        'card_type',
        'card_brand',
        'card_issuer',
        'bank_tran_id',
        'status',
        'payment_channel',
        'validated_at',
        'raw_init_response',
        'raw_payload',
        'error_message',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'float',
        'raw_init_response' => 'array',
        'raw_payload' => 'array',
        'validated_at' => 'datetime',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
