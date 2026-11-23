<?php

namespace App\Models;


use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AbandonedCart extends Model
{
    use BelongsToTenant;
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'cart_items_json' => 'array',
        'recovered_at' => 'datetime',
    ];

    public function recoveryLogs()
    {
        return $this->hasMany(CartRecoveryLog::class, 'abandoned_cart_id');
    }

    public function recoveredInvoice()
    {
        return $this->belongsTo(Invoice::class, 'recovered_invoice_id');
    }
}