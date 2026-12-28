<?php

namespace App\Models;



use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    use BelongsToBranch;
    use HasFactory;
    protected $fillable = [
        'tenant_id',
        'branch_id','name', 'status'];
}
