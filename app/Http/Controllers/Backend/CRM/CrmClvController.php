<?php

namespace App\Http\Controllers\Backend\CRM;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CrmClvController extends Controller
{
    use \App\Traits\EnsuresCrmTables;

    public function index(Request $request)
    {
        $this->ensureCrmTablesExist();
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId != 1 ? $userBranchId : null);

        $query = Customer::when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->withCount('invoices')
            ->withSum('invoices as total_spent', 'total_amount')
            ->with(['invoices' => fn($q) => $q->latest()]);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%$s%")
                  ->orWhere('phone', 'like', "%$s%")
                  ->orWhere('member_id', 'like', "%$s%");
            });
        }

        $allCustomers = (clone $query)->get();

        // Compute CLV metrics per customer
        $clvList = $allCustomers->map(function ($c) {
            $orderCount = (int)($c->invoices_count ?? 0);
            $totalSpent = (float)($c->total_spent ?? 0);
            $aov = $orderCount > 0 ? round($totalSpent / $orderCount, 2) : 0;
            
            $firstInv = $c->invoices->sortBy('date')->first();
            $lastInv = $c->invoices->first();
            
            $firstDate = $firstInv ? Carbon::parse($firstInv->date) : Carbon::today();
            $lastDate = $lastInv ? Carbon::parse($lastInv->date) : Carbon::today();
            $lifespanMonths = max(1, $firstDate->diffInMonths(Carbon::today()) + 1);
            
            $purchaseFrequencyPerMonth = round($orderCount / $lifespanMonths, 2);
            // Simple Estimated 1-Year Projected CLV = AOV * Frequency/Mo * 12
            $projectedAnnualClv = round($aov * $purchaseFrequencyPerMonth * 12, 2);

            $c->aov = $aov;
            $c->purchase_frequency = $purchaseFrequencyPerMonth;
            $c->projected_clv = $projectedAnnualClv;
            $c->last_purchase_date = $lastInv ? $lastDate : null;

            return $c;
        })->sortByDesc('total_spent')->values();

        // High Level Metrics
        $totalSystemLtv = $clvList->sum('total_spent');
        $avgSystemAov = $clvList->where('aov', '>', 0)->avg('aov') ?: 0;
        $topSpender = $clvList->first();

        // Paginate manually
        $perPage = 25;
        $page = $request->get('page', 1);
        $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
            $clvList->forPage($page, $perPage),
            $clvList->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('backend.pages.crm.clv.index', compact(
            'paginated',
            'totalSystemLtv',
            'avgSystemAov',
            'topSpender'
        ));
    }
}
