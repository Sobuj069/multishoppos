<?php

namespace App\Http\Controllers\Backend\CRM;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CrmDueRecoveryController extends Controller
{
    use \App\Traits\EnsuresCrmTables;

    public function index(Request $request)
    {
        $this->ensureCrmTablesExist();
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId != 1 ? $userBranchId : null);

        $query = Customer::when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->where('due_amount', '>', 0)
            ->with(['invoices' => fn($q) => $q->where('total_due', '>', 0)->latest()]);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%$s%")
                  ->orWhere('phone', 'like', "%$s%");
            });
        }

        $allDebtors = (clone $query)->orderBy('due_amount', 'desc')->get();

        // Calculate Aging Buckets based on oldest pending invoice date or customer date
        $allDebtors = $allDebtors->map(function ($c) {
            $oldestPending = $c->invoices->sortBy('date')->first();
            $dueDate = $oldestPending ? Carbon::parse($oldestPending->date) : ($c->date ? Carbon::parse($c->date) : Carbon::today());
            $daysOverdue = max(0, $dueDate->diffInDays(Carbon::today()));

            if ($daysOverdue <= 15) {
                $bucket = '1-15 Days';
                $bucketClass = 'badge-info';
            } elseif ($daysOverdue <= 30) {
                $bucket = '16-30 Days';
                $bucketClass = 'badge-warning';
            } elseif ($daysOverdue <= 60) {
                $bucket = '31-60 Days';
                $bucketClass = 'badge-primary';
            } else {
                $bucket = '60+ Days (Critical)';
                $bucketClass = 'badge-danger';
            }

            $c->days_overdue = $daysOverdue;
            $c->aging_bucket = $bucket;
            $c->aging_class = $bucketClass;
            $c->oldest_due_date = $dueDate;

            return $c;
        });

        // Filter by bucket if requested
        $selectedBucket = $request->get('bucket', 'all');
        if ($selectedBucket != 'all') {
            $filteredDebtors = $allDebtors->filter(fn($c) => str_starts_with($c->aging_bucket, $selectedBucket));
        } else {
            $filteredDebtors = $allDebtors;
        }

        // Metrics
        $totalDueSum = $allDebtors->sum('due_amount');
        $criticalDueSum = $allDebtors->filter(fn($c) => $c->days_overdue > 60)->sum('due_amount');
        $totalDebtorsCount = $allDebtors->count();

        return view('backend.pages.crm.due_recovery.index', compact(
            'filteredDebtors',
            'selectedBucket',
            'totalDueSum',
            'criticalDueSum',
            'totalDebtorsCount'
        ));
    }
}
