<?php

namespace App\Models;


use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductColor extends Model
{
    use BelongsToTenant;
    protected static bool $allowSharedTenantNull = true;

    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'branch_id','color'];
    
}
