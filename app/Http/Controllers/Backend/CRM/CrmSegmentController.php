<?php

namespace App\Http\Controllers\Backend\CRM;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CrmSegmentController extends Controller
{
    use \App\Traits\EnsuresCrmTables;

    public function index(Request $request)
    {
        $this->ensureCrmTablesExist();
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId != 1 ? $userBranchId : null);

        $selectedSegment = $request->get('segment', 'all');

        $customers = Customer::when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->withCount('invoices')
            ->withSum('invoices as total_spent', 'total_amount')
            ->with(['invoices' => fn($q) => $q->latest()->limit(1)])
            ->get();

        $sixtyDaysAgo = Carbon::now()->subDays(60);

        // Classify each customer into segments
        $segmentedList = $customers->map(function ($c) use ($sixtyDaysAgo) {
            $lastInvoice = $c->invoices->first();
            $lastPurchaseDate = $lastInvoice ? Carbon::parse($lastInvoice->date) : null;
            $daysSinceLast = $lastPurchaseDate ? $lastPurchaseDate->diffInDays(Carbon::now()) : 999;
            $totalSpent = (float)($c->total_spent ?? 0);
            $orderCount = (int)($c->invoices_count ?? 0);

            if ($totalSpent >= 50000 || $orderCount >= 8) {
                $segment = 'VIP';
                $badgeClass = 'badge-success';
            } elseif ($c->customer_type == 'Wholesale' || $c->discount_group_id) {
                $segment = 'Wholesale';
                $badgeClass = 'badge-primary';
            } elseif ($daysSinceLast <= 60 && $orderCount > 0) {
                $segment = 'Regular';
                $badgeClass = 'badge-info';
            } else {
                $segment = 'Inactive';
                $badgeClass = 'badge-warning';
            }

            $c->computed_segment = $segment;
            $c->badge_class = $badgeClass;
            $c->last_purchase_date = $lastPurchaseDate;
            $c->days_since_last = $daysSinceLast;

            return $c;
        });

        // Segment Counts
        $vipCount = $segmentedList->where('computed_segment', 'VIP')->count();
        $wholesaleCount = $segmentedList->where('computed_segment', 'Wholesale')->count();
        $regularCount = $segmentedList->where('computed_segment', 'Regular')->count();
        $inactiveCount = $segmentedList->where('computed_segment', 'Inactive')->count();

        // Filter if segment selected
        if ($selectedSegment != 'all') {
            $filteredCustomers = $segmentedList->where('computed_segment', $selectedSegment);
        } else {
            $filteredCustomers = $segmentedList;
        }

        return view('backend.pages.crm.segments.index', compact(
            'filteredCustomers',
            'selectedSegment',
            'vipCount',
            'wholesaleCount',
            'regularCount',
            'inactiveCount'
        ));
    }
}
