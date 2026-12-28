<?php

namespace App\Models;

use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplierClaim extends Model
{
    use BelongsToBranch;
    use HasFactory;

    protected $guarded = [];

    public function supplier() { return $this->belongsTo(Supplier::class); }
    public function items() { return $this->hasMany(SupplierClaimItem::class); }
}
