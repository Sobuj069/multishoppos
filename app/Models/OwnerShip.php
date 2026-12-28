<?php

namespace App\Models;



use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OwnerShip extends Model
{
    use BelongsToBranch;
    use HasFactory;
    
    protected $guarded = [];
}
