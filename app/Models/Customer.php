<?php

namespace App\Models;


use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use BelongsToBranch;
    use HasFactory;
    protected $guarded = [];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    public function discountGroup()
    {
        return $this->belongsTo(DiscountGroup::class, 'discount_group_id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'customer_id');
    }

    public function deals()
    {
        return $this->hasMany(CrmDeal::class, 'customer_id');
    }

    public function activities()
    {
        return $this->hasMany(CrmActivity::class, 'customer_id');
    }

    public function tickets()
    {
        return $this->hasMany(CrmTicket::class, 'customer_id');
    }

    /**
     * Check if this customer is a Walking / Walk-in default customer
     */
    public function isWalkingCustomer(): bool
    {
        return $this->id == 1 
            || stripos($this->name, 'walking') !== false 
            || stripos($this->name, 'walk-in') !== false
            || stripos($this->name, 'unknown') !== false;
    }

    /**
     * Prevent deletion of Unknown Customers across the entire system
     */
    protected static function booted()
    {
        static::deleting(function ($customer) {
            if ($customer->isWalkingCustomer()) {
                throw new \Exception(__('Unknown Customer is a required core system entity and cannot be deleted.'));
            }
        });
    }
}
