<?php

namespace App\Models;


use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrmFeedback extends Model
{
    use BelongsToBranch;
    use HasFactory;

    protected $table = 'crm_feedback';
    protected $guarded = [];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
