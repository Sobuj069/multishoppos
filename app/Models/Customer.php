<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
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
}
