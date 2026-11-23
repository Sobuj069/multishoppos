<?php

namespace App\Models;


use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use BelongsToBranch;
    use HasFactory;

    protected $guarded = [];  

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Check if this supplier is a Walking / Walk-in default supplier
     */
    public function isWalkingSupplier(): bool
    {
        return $this->id == 1 
            || stripos($this->name, 'walking') !== false 
            || stripos($this->name, 'walk-in') !== false;
    }

    /**
     * Prevent deletion of Walking Suppliers across the entire system
     */
    protected static function booted()
    {
        static::deleting(function ($supplier) {
            if ($supplier->isWalkingSupplier()) {
                throw new \Exception(__('Walking Supplier is a required core system entity and cannot be deleted.'));
            }
        });
    }
}
