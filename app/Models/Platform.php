<?php

namespace App\Models;

use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Platform extends Model
{
    use BelongsToBranch;
    use HasFactory;

    public static bool $allowSharedBranchNull = true;

    protected $guarded = [];
}
