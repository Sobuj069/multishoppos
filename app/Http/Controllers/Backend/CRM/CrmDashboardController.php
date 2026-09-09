<?php

namespace App\Http\Controllers\Backend\CRM;

use App\Http\Controllers\Controller;
use App\Models\CrmLead;
use App\Models\CrmDeal;
use App\Models\CrmActivity;
use App\Models\CrmTicket;
use App\Models\Customer;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CrmDashboardController extends Controller
{
    use \App\Traits\EnsuresCrmTables;

    public function index(Request $request)
    {
        $this->ensureCrmTablesExist();
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId != 1 ? $userBranchId : null);

        // Base Queries
        $leadsQuery = CrmLead::when($branchId, fn($q) => $q->where('branch_id', $branchId));
        $dealsQuery = CrmDeal::when($branchId, fn($q) => $q->where('branch_id', $branchId));
        $activitiesQuery = CrmActivity::when($branchId, fn($q) => $q->where('branch_id', $branchId));
        $ticketsQuery = CrmTicket::when($branchId, fn($q) => $q->where('branch_id', $branchId));
        $customersQuery = Customer::when($branchId, fn($q) => $q->where('branch_id', $branchId));

        // KPIs
        $totalLeads = (clone $leadsQuery)->count();
        $wonLeads = (clone $leadsQuery)->where('status', 'Won')->count();
        $conversionRate = $totalLeads > 0 ? round(($wonLeads / $totalLeads) * 100, 1) : 0;

        $activeDeals = (clone $dealsQuery)->whereNotIn('stage', ['Won', 'Lost'])->count();
        $pipelineValue = (clone $dealsQuery)->whereNotIn('stage', ['Won', 'Lost'])->sum('amount');
        $wonDealsValue = (clone $dealsQuery)->where('stage', 'Won')->sum('amount');

        $openTickets = (clone $ticketsQuery)->whereIn('status', ['Open', 'In Progress'])->count();
        $criticalTickets = (clone $ticketsQuery)->whereIn('status', ['Open', 'In Progress'])->where('priority', 'Critical')->count();

        // Today's Follow-ups
        $todayActivities = (clone $activitiesQuery)
            ->with('customer', 'lead', 'user')
            ->whereNull('completed_at')
            ->whereDate('due_date', '<=', Carbon::today())
            ->orderBy('due_date', 'asc')
            ->take(6)
            ->get();

        // Leads Pipeline Funnel
        $leadFunnel = [
            'New'        => (clone $leadsQuery)->where('status', 'New')->count(),
            'Contacted'  => (clone $leadsQuery)->where('status', 'Contacted')->count(),
            'Qualified'  => (clone $leadsQuery)->where('status', 'Qualified')->count(),
            'Proposal'   => (clone $leadsQuery)->where('status', 'Proposal')->count(),
            'Won'        => $wonLeads,
            'Lost'       => (clone $leadsQuery)->where('status', 'Lost')->count(),
        ];

        // Recent Leads & Activities
        $recentLeads = (clone $leadsQuery)->with('assignedUser')->latest()->take(5)->get();
        $recentActivities = (clone $activitiesQuery)->with('customer', 'lead', 'user')->latest()->take(6)->get();

        // Customer Segments count estimation
        $totalCustomers = (clone $customersQuery)->count();
        $sixtyDaysAgo = Carbon::now()->subDays(60);

        return view('backend.pages.crm.dashboard', compact(
            'totalLeads',
            'wonLeads',
            'conversionRate',
            'activeDeals',
            'pipelineValue',
            'wonDealsValue',
            'openTickets',
            'criticalTickets',
            'todayActivities',
            'leadFunnel',
            'recentLeads',
            'recentActivities',
            'totalCustomers'
        ));
    }
}
