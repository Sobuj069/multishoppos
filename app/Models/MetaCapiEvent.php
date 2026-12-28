<?php

namespace App\Models;



use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MetaCapiEvent extends Model
{
    use BelongsToBranch;
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'event_time' => 'datetime',
        'payload_json' => 'array',
        'response_json' => 'array',
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }
}