<?php

namespace App\Models;


use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Damage extends Model
{
    use BelongsToBranch;
    use HasFactory;
    protected $guarded = [];
    public function damageItems()
    {
        return $this->hasMany(DamageItem::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
