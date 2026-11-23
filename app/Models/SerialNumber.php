<?php

namespace App\Models;


use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SerialNumber extends Model
{
    use BelongsToBranch;
    protected $fillable = ['serial_number', 'purchase_id', 'branch_id', 'status'];

    public static function syncBranchIds()
    {
        // SQLite does not support JOINs in UPDATE statements directly.
        // We perform this via a subquery approach compatible with both MySQL and SQLite.
        DB::table('serial_numbers')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('purchases')
                    ->whereColumn('serial_numbers.purchase_id', 'purchases.id');
            })
            ->update(['branch_id' => DB::raw('(SELECT branch_id FROM purchases WHERE purchases.id = serial_numbers.purchase_id)')]);
    }
}