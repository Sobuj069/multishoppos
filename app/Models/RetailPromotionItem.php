<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RetailPromotionItem extends Model
{
    use HasFactory;

    protected $table = 'retail_promotion_items';

    protected $guarded = [];

    public function promotion()
    {
        return $this->belongsTo(RetailPromotion::class, 'promotion_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
