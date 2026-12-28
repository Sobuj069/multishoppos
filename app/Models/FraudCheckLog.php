<?php

namespace App\Models;



use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FraudCheckLog extends Model
{
    use BelongsToBranch;
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'sources_json' => 'array',
    ];
}