<?php

namespace App\Models;


use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RetailCoupon extends Model
{
    use BelongsToBranch;
    use HasFactory;

    protected $table = 'retail_coupons';

    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function isValidForAmount($orderAmount)
    {
        if (!$this->is_active) return false;
        
        $today = date('Y-m-d');
        if ($this->start_date && $this->start_date > $today) return false;
        if ($this->end_date && $this->end_date < $today) return false;
        
        if ($this->usage_limit_total && $this->used_count >= $this->usage_limit_total) return false;
        if ($this->min_order_amount && $orderAmount < $this->min_order_amount) return false;

        return true;
    }

    public function calculateDiscount($orderAmount)
    {
        if ($this->discount_type === 'percent') {
            $discount = ($orderAmount * (float)$this->discount_value) / 100;
            if ($this->max_discount_amount && $discount > (float)$this->max_discount_amount) {
                $discount = (float)$this->max_discount_amount;
            }
            return round($discount, 2);
        }
        return min((float)$this->discount_value, (float)$orderAmount);
    }
}
