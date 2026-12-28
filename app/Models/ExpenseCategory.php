<?php

namespace App\Models;



use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseCategory extends Model
{
    use BelongsToBranch;
    public static bool $allowSharedBranchNull = true;

    protected static bool $allowSharedTenantNull = true;

    use HasFactory;
    protected $guarded = [];
}
