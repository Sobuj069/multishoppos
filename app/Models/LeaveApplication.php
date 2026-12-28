<?php

namespace App\Models;



use App\Traits\BelongsToBranch;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveApplication extends Model
{
    use BelongsToBranch;
    use HasFactory;
    protected $fillable = [
        'tenant_id',
        'branch_id',
        'employee_id', 'leave_type_id', 'start_date', 'end_date', 
        'total_days', 'reason', 'status', 'approved_by'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function leave_type()
    {
        return $this->belongsTo(LeaveType::class);
    }
}
