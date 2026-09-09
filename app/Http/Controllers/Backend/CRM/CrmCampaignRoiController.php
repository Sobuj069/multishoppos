<?php

namespace App\Http\Controllers\Backend\CRM;

use App\Http\Controllers\Controller;
use App\Models\CrmDeal;
use App\Models\CrmLead;
use Illuminate\Http\Request;

class CrmCampaignRoiController extends Controller
{
    use \App\Traits\EnsuresCrmTables;

    public function index(Request $request)
    {
        $this->ensureCrmTablesExist();
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId != 1 ? $userBranchId : null);

        $leads = CrmLead::when($branchId, fn($q) => $q->where('branch_id', $branchId))->get();
        $deals = CrmDeal::when($branchId, fn($q) => $q->where('branch_id', $branchId))->get();

        $sources = ['Social', 'Walk-in', 'Website', 'Call', 'Referral', 'Campaign'];

        $sourceAnalytics = collect($sources)->map(function ($src) use ($leads, $deals) {
            $srcLeads = $leads->where('source', $src);
            $totalLeads = $srcLeads->count();
            $wonLeads = $srcLeads->where('status', 'Won')->count();
            $convRate = $totalLeads > 0 ? round(($wonLeads / $totalLeads) * 100, 1) : 0;
            $estValue = (float)$srcLeads->sum('estimated_value');

            // Won revenue
            $leadIds = $srcLeads->pluck('id')->toArray();
            $wonRevenue = (float)$deals->whereIn('lead_id', $leadIds)->where('stage', 'Won')->sum('amount');
            if ($wonRevenue == 0 && $wonLeads > 0) {
                $wonRevenue = (float)$srcLeads->where('status', 'Won')->sum('estimated_value');
            }

            return (object)[
                'source'          => $src,
                'total_leads'     => $totalLeads,
                'won_leads'       => $wonLeads,
                'conversion_rate' => $convRate,
                'pipeline_value'  => $estValue,
                'won_revenue'     => $wonRevenue,
            ];
        })->sortByDesc('won_revenue')->values();

        $totalLeadsCount = $leads->count();
        $totalWonRevenue = $sourceAnalytics->sum('won_revenue');
        $topChannel = $sourceAnalytics->first();

        return view('backend.pages.crm.campaign_roi.index', compact(
            'sourceAnalytics',
            'totalLeadsCount',
            'totalWonRevenue',
            'topChannel'
        ));
    }
}
