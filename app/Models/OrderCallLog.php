<?php

namespace App\Models;



use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderCallLog extends Model
{
    use BelongsToBranch;
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'followup_date' => 'datetime',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}