<?php

namespace App\Models;



use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{
    use BelongsToBranch;
    public static bool $allowSharedBranchNull = true;

    use HasFactory;
    protected $fillable = [
        'tenant_id',
        'branch_id','name', 'days', 'status'];
}
