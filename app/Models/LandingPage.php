<?php

namespace App\Models;



use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandingPage extends Model
{
    use BelongsToBranch;
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'additional_product_ids' => 'array',
        'features_json' => 'array',
        'reviews_json' => 'array',
        'is_active' => 'boolean',
    ];

    public function mainProduct()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}