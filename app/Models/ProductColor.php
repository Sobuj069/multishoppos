<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductColor extends Model
{
    protected static bool $allowSharedTenantNull = true;

    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'branch_id','color'];
    
}
