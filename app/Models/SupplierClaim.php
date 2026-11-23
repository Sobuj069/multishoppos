<?php

namespace App\Models;


use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplierClaim extends Model
{
    use BelongsToTenant;
    use HasFactory;
    protected $guarded = [];

    public function supplier() { return $this->belongsTo(Supplier::class); }
    public function items() { return $this->hasMany(SupplierClaimItem::class); }
}

// Separate file for SupplierClaimItem
