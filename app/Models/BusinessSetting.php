<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessSetting extends Model
{
    use BelongsToTenant;
    use HasFactory;

    public static $allowSharedTenantNull = true;
    protected $guarded = [];
}
