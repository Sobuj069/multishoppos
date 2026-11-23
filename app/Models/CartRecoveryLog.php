<?php

namespace App\Models;


use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartRecoveryLog extends Model
{
    use BelongsToTenant;
    use HasFactory;

    protected $guarded = ['id'];

    public function cart()
    {
        return $this->belongsTo(AbandonedCart::class, 'abandoned_cart_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sent_by');
    }
}