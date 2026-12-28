<?php

namespace App\Http\Controllers\Backend\CRM;

use App\Http\Controllers\Controller;
use App\Models\CrmDeal;
use App\Models\CrmLead;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;

class CrmDealController extends Controller
{
    use \App\Traits\EnsuresCrmTables;

    public function index(Request $request)
    {
        $this->ensureCrmTablesExist();
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId != 1 ? $userBranchId : null);

        $query = CrmDeal::with('customer', 'lead', 'assignedUser')
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId));

        if ($request->filled('stage') && $request->stage != 'all') {
            $query->where('stage', $request->stage);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('title', 'like', "%$s%")
                  ->orWhereHas('customer', fn($cq) => $cq->where('name', 'like', "%$s%"))
                  ->orWhereHas('lead', fn($lq) => $lq->where('name', 'like', "%$s%"));
            });
        }

        $deals = (clone $query)->latest()->paginate(25)->appends($request->all());
        
        $totalPipeline = (clone $query)->whereNotIn('stage', ['Won', 'Lost'])->sum('amount');
        $wonAmount = (clone $query)->where('stage', 'Won')->sum('amount');
        $activeCount = (clone $query)->whereNotIn('stage', ['Won', 'Lost'])->count();

        $customers = Customer::when($branchId, fn($q) => $q->where('branch_id', $branchId))->get();
        $leads = CrmLead::when($branchId, fn($q) => $q->where('branch_id', $branchId))->get();
        $users = User::scopedStaff();

        return view('backend.pages.crm.deals.index', compact(
            'deals',
            'totalPipeline',
            'wonAmount',
            'activeCount',
            'customers',
            'leads',
            'users'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'  => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
        ]);

        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : $userBranchId;

        CrmDeal::create([
            'branch_id'           => $branchId,
            'customer_id'         => $request->customer_id ?: null,
            'lead_id'             => $request->lead_id ?: null,
            'assigned_to'         => $request->assigned_to ?: auth()->id(),
            'title'               => $request->title,
            'stage'               => $request->stage ?: 'Discovery',
            'amount'              => $request->amount,
            'probability'         => $request->probability ?: 50,
            'expected_close_date' => $request->expected_close_date,
            'notes'               => $request->notes,
        ]);

        return redirect()->back()->with('success', __('Deal created successfully!'));
    }

    public function update(Request $request, $id)
    {
        $deal = CrmDeal::findOrFail($id);

        $request->validate([
            'title'  => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
        ]);

        $deal->update([
            'customer_id'         => $request->customer_id ?: null,
            'lead_id'             => $request->lead_id ?: null,
            'assigned_to'         => $request->assigned_to,
            'title'               => $request->title,
            'stage'               => $request->stage,
            'amount'              => $request->amount,
            'probability'         => $request->probability ?: 50,
            'expected_close_date' => $request->expected_close_date,
            'notes'               => $request->notes,
        ]);

        return redirect()->back()->with('success', __('Deal updated successfully!'));
    }

    public function destroy($id)
    {
        $deal = CrmDeal::findOrFail($id);
        $deal->delete();

        return redirect()->back()->with('success', __('Deal deleted successfully!'));
    }

    public function create()
    {
        return redirect()->route('crm.deals.index');
    }

}
