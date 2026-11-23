<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseCategory extends Model
{
    protected static bool $allowSharedTenantNull = true;

    use HasFactory;
    protected $guarded = [];
}
