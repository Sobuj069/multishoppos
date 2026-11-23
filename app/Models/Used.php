<?php

namespace App\Models;


use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Used extends Model
{
    use BelongsToTenant;
    use HasFactory;
    protected $guarded = [];
    public function usedItems()
    {
        return $this->hasMany(UsedItem::class);
    }
}
