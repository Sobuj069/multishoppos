<?php

namespace App\Models;


use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{
    use BelongsToTenant;
    use HasFactory;
    protected $fillable = [
        'tenant_id',
        'branch_id','name', 'days', 'status'];
}
