<?php

namespace App\Http\Controllers\Backend\CRM;

use App\Http\Controllers\Controller;
use App\Models\CrmDeal;
use App\Models\CrmSalesTarget;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CrmSalesTargetController extends Controller
{
    use \App\Traits\EnsuresCrmTables;

    public function index(Request $request)
    {
        $this->ensureCrmTablesExist();
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId != 1 ? $userBranchId : null);

        $selectedMonth = (int)($request->get('month', date('m')));
        $selectedYear = (int)($request->get('year', date('Y')));

        $users = User::scopedStaff();

        $targets = CrmSalesTarget::with('user')
            ->where('month', $selectedMonth)
            ->where('year', $selectedYear)
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->get();

        // Calculate Leaderboard metrics per sales rep for this month/year
        $leaderboard = $users->map(function ($u) use ($selectedMonth, $selectedYear, $targets) {
            $userTarget = $targets->firstWhere('user_id', $u->id);
            $targetAmt = $userTarget ? (float)$userTarget->target_amount : 100000;
            $commRate = $userTarget ? (float)$userTarget->commission_rate : 2.0;

            // Compute won deals in this month
            $wonDeals = CrmDeal::where('assigned_to', $u->id)
                ->where('stage', 'Won')
                ->whereMonth('updated_at', $selectedMonth)
                ->whereYear('updated_at', $selectedYear)
                ->get();

            $achievedAmt = (float)$wonDeals->sum('amount');
            $achievedDealsCount = $wonDeals->count();
            $progressPct = $targetAmt > 0 ? min(100, round(($achievedAmt / $targetAmt) * 100, 1)) : 0;
            $commissionEarned = round(($achievedAmt * $commRate) / 100, 2);

            return (object)[
                'user'               => $u,
                'target_id'          => $userTarget?->id,
                'target_amount'      => $targetAmt,
                'achieved_amount'    => $achievedAmt,
                'achieved_deals'     => $achievedDealsCount,
                'progress_pct'       => $progressPct,
                'commission_rate'    => $commRate,
                'commission_earned'  => $commissionEarned,
            ];
        })->sortByDesc('achieved_amount')->values();

        $totalTeamTarget = $leaderboard->sum('target_amount');
        $totalTeamAchieved = $leaderboard->sum('achieved_amount');
        $teamProgressPct = $totalTeamTarget > 0 ? round(($totalTeamAchieved / $totalTeamTarget) * 100, 1) : 0;

        return view('backend.pages.crm.sales_targets.index', compact(
            'leaderboard',
            'users',
            'selectedMonth',
            'selectedYear',
            'totalTeamTarget',
            'totalTeamAchieved',
            'teamProgressPct'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'       => 'required|exists:users,id',
            'month'         => 'required|integer|min:1|max:12',
            'year'          => 'required|integer',
            'target_amount' => 'required|numeric|min:0',
        ]);

        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : $userBranchId;

        CrmSalesTarget::updateOrCreate(
            [
                'user_id' => $request->user_id,
                'month'   => $request->month,
                'year'    => $request->year,
            ],
            [
                'branch_id'       => $branchId,
                'target_amount'   => $request->target_amount,
                'target_deals'    => $request->target_deals ?: 5,
                'commission_rate' => $request->commission_rate ?: 2.0,
                'notes'           => $request->notes,
            ]
        );

        return redirect()->back()->with('success', __('Sales Target assigned successfully!'));
    }
}
