<?php

namespace App\Http\Controllers\Backend\CRM;

use App\Http\Controllers\Controller;
use App\Models\CrmActivity;
use App\Models\CrmLead;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CrmActivityController extends Controller
{
    use \App\Traits\EnsuresCrmTables;

    public function index(Request $request)
    {
        $this->ensureCrmTablesExist();
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId != 1 ? $userBranchId : null);

        $query = CrmActivity::with('customer', 'lead', 'user')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId));

        if ($request->filled('type') && $request->type != 'all') {
            $query->where('type', $request->type);
        }

        if ($request->filled('filter')) {
            if ($request->filter == 'today') {
                $query->whereDate('due_date', Carbon::today())->whereNull('completed_at');
            } elseif ($request->filter == 'overdue') {
                $query->whereDate('due_date', '<', Carbon::today())->whereNull('completed_at');
            } elseif ($request->filter == 'completed') {
                $query->whereNotNull('completed_at');
            } elseif ($request->filter == 'pending') {
                $query->whereNull('completed_at');
            }
        }

        $activities = (clone $query)->orderBy('due_date', 'asc')->paginate(25)->appends($request->all());

        // Overview counts
        $todayCount = (clone $query)->whereDate('due_date', Carbon::today())->whereNull('completed_at')->count();
        $overdueCount = (clone $query)->whereDate('due_date', '<', Carbon::today())->whereNull('completed_at')->count();
        $completedCount = (clone $query)->whereNotNull('completed_at')->count();

        $customers = Customer::when($branchId, fn($q) => $q->where('branch_id', $branchId))->get();
        $leads = CrmLead::when($branchId, fn($q) => $q->where('branch_id', $branchId))->get();

        return view('backend.pages.crm.activities.index', compact(
            'activities',
            'todayCount',
            'overdueCount',
            'completedCount',
            'customers',
            'leads'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'type'    => 'required|string',
        ]);

        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : $userBranchId;

        CrmActivity::create([
            'branch_id'    => $branchId,
            'customer_id'  => $request->customer_id ?: null,
            'lead_id'      => $request->lead_id ?: null,
            'user_id'      => auth()->id(),
            'type'         => $request->type ?: 'Call',
            'subject'      => $request->subject,
            'description'  => $request->description,
            'due_date'     => $request->due_date ? Carbon::parse($request->due_date) : null,
            'priority'     => $request->priority ?: 'Medium',
        ]);

        return redirect()->back()->with('success', __('Activity logged successfully!'));
    }

    public function toggleComplete($id)
    {
        $activity = CrmActivity::findOrFail($id);
        if ($activity->completed_at) {
            $activity->update(['completed_at' => null]);
        } else {
            $activity->update(['completed_at' => Carbon::now()]);
        }

        return redirect()->back()->with('success', __('Activity status updated!'));
    }

    public function destroy($id)
    {
        $activity = CrmActivity::findOrFail($id);
        $activity->delete();

        return redirect()->back()->with('success', __('Activity deleted successfully!'));
    }

    public function create()
    {
        return redirect()->route('crm.activities.index');
    }

}
