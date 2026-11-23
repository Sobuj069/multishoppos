<?php

namespace App\Models;


use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use BelongsToTenant;
    protected static bool $allowSharedTenantNull = true;

    protected $guarded=[];

    public function related_unit()
    {
        return $this->belongsTo(Unit::class,'related_unit_id');
    }
}
