<?php

namespace App\Models;


use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Variation extends Model
{
    use BelongsToTenant;
    protected static bool $allowSharedTenantNull = true;

    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'branch_id','size_id', 'color_id'];

    public function size()
    {
        return $this->belongsTo('App\Models\ProductSize','size_id','id');
    }

    public function color()
    {
        return $this->belongsTo('App\Models\ProductColor','color_id','id');
    }
}
