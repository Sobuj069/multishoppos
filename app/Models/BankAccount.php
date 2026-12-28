<?php

namespace App\Models;

use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    use BelongsToBranch;
    use HasFactory;

    // Preserve visibility of default shared Cash account (branch_id = NULL) while strictly isolating tenant-created bank accounts
    public static bool $allowSharedBranchNull = true;

    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function bank_transactions()
    {
        return $this->hasMany(BankTransaction::class, 'bank_id', 'id');
    }
}
