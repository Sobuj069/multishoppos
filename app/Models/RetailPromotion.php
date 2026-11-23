<?php

namespace App\Models;


use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RetailPromotion extends Model
{
    use BelongsToBranch;
    use HasFactory;

    protected $table = 'retail_promotions';

    protected $guarded = [];

    protected $casts = [
        'days_of_week' => 'array',
        'is_active'    => 'boolean',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function items()
    {
        return $this->hasMany(RetailPromotionItem::class, 'promotion_id');
    }
}
