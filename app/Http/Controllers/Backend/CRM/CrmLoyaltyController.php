<?php

namespace App\Http\Controllers\Backend\CRM;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CrmLoyaltyController extends Controller
{
    use \App\Traits\EnsuresCrmTables;

    public function index(Request $request)
    {
        $this->ensureCrmTablesExist();
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId != 1 ? $userBranchId : null);

        $query = Customer::when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->where('total_point', '>', 0);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('name', 'like', "%$s%")
                  ->orWhere('phone', 'like', "%$s%")
                  ->orWhere('member_id', 'like', "%$s%");
            });
        }

        $customers = (clone $query)->orderBy('total_point', 'desc')->paginate(25)->appends($request->all());

        $totalPointsOutstanding = Customer::when($branchId, fn($q) => $q->where('branch_id', $branchId))->sum('total_point');
        $rewardedMembersCount = Customer::when($branchId, fn($q) => $q->where('branch_id', $branchId))->where('total_point', '>', 0)->count();

        return view('backend.pages.crm.loyalty.index', compact(
            'customers',
            'totalPointsOutstanding',
            'rewardedMembersCount'
        ));
    }

    public function adjust(Request $request, $id)
    {
        $request->validate([
            'points' => 'required|numeric',
            'type'   => 'required|in:add,deduct',
        ]);

        $customer = Customer::findOrFail($id);
        $current = (float)$customer->total_point;

        if ($request->type == 'add') {
            $newTotal = $current + (float)$request->points;
        } else {
            $newTotal = max(0, $current - (float)$request->points);
        }

        $customer->update(['total_point' => $newTotal]);

        return redirect()->back()->with('success', __('Customer loyalty points updated successfully!'));
    }
}
