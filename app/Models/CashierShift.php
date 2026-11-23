<?php

namespace App\Models;


use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashierShift extends Model
{
    use BelongsToBranch;
    use HasFactory;

    protected $table = 'cashier_shifts';

    protected $guarded = [];

    protected $casts = [
        'opening_time' => 'datetime',
        'closing_time' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function calculateExpectedCash()
    {
        return (float)$this->opening_float 
            + (float)$this->total_cash_sales 
            - (float)$this->total_expense_paid 
            - (float)$this->total_cash_refunds;
    }
}
