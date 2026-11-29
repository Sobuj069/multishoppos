<?php

namespace App\Http\Controllers\Backend\CRM;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\BusinessSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CrmLoyaltyController extends Controller
{
    use \App\Traits\EnsuresCrmTables;

    public function index(Request $request)
    {
        if (!is_loyalty_enabled()) {
            abort(403, __('Customer Loyalty & Rewards module is disabled by Super Admin.'));
        }

        $this->ensureCrmTablesExist();
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId != 1 ? $userBranchId : null);

        $query = Customer::when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->where('id', '!=', 1)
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

        $totalPointsOutstanding = Customer::when($branchId, fn($q) => $q->where('branch_id', $branchId))->where('id', '!=', 1)->sum('total_point');
        $rewardedMembersCount = Customer::when($branchId, fn($q) => $q->where('branch_id', $branchId))->where('id', '!=', 1)->where('total_point', '>', 0)->count();

        $loyaltySettings = get_loyalty_settings();

        return view('backend.pages.crm.loyalty.index', compact(
            'customers',
            'totalPointsOutstanding',
            'rewardedMembersCount',
            'loyaltySettings'
        ));
    }

    public function updateSettings(Request $request)
    {
        if (!is_loyalty_enabled()) {
            abort(403, __('Customer Loyalty & Rewards module is disabled by Super Admin.'));
        }

        $request->validate([
            'loyalty_spend_amount' => 'required|numeric|min:1',
            'loyalty_earn_points'  => 'required|numeric|min:0.01',
            'loyalty_point_value'  => 'required|numeric|min:0.01',
            'loyalty_min_redeem'   => 'nullable|numeric|min:0',
            'loyalty_max_percent'  => 'nullable|numeric|min:1|max:100',
            'loyalty_status'       => 'required|in:active,inactive',
        ]);

        $settings = [
            'loyalty_spend_amount' => $request->loyalty_spend_amount,
            'loyalty_earn_points'  => $request->loyalty_earn_points,
            'loyalty_point_value'  => $request->loyalty_point_value,
            'loyalty_min_redeem'   => $request->loyalty_min_redeem ?? 0,
            'loyalty_max_percent'  => $request->loyalty_max_percent ?? 100,
            'loyalty_status'       => $request->loyalty_status,
        ];

        foreach ($settings as $type => $value) {
            BusinessSetting::updateOrCreate(
                ['type' => $type],
                ['value' => $value]
            );
        }

        Cache::forget('business_settings');

        return redirect()->back()->with('success', __('Customer Loyalty & Rewards configuration updated successfully!'));
    }

    public function adjust(Request $request, $id)
    {
        if (!is_loyalty_enabled()) {
            abort(403, __('Customer Loyalty & Rewards module is disabled by Super Admin.'));
        }

        $request->validate([
            'points' => 'required|numeric|min:0.01',
            'type'   => 'required|in:add,deduct',
        ]);

        $customer = Customer::findOrFail($id);
        if ($customer->id == 1) {
            return redirect()->back()->with('error', __('Points cannot be adjusted for Unknown Customer.'));
        }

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
