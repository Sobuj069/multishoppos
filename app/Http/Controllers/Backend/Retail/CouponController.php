<?php

namespace App\Http\Controllers\Backend\Retail;

use App\Http\Controllers\Controller;
use App\Models\RetailCoupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index(Request $request)
    {
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId != 1 ? $userBranchId : null);

        $coupons = RetailCoupon::when($branchId, fn($q) => $q->where(fn($sq) => $sq->where('branch_id', $branchId)->orWhereNull('branch_id')))
            ->latest()
            ->paginate(20);

        $activeCouponsCount = RetailCoupon::where('is_active', true)->count();
        $totalRedeemedCount = RetailCoupon::sum('used_count');

        return view('backend.pages.retail.coupons.index', compact(
            'coupons',
            'activeCouponsCount',
            'totalRedeemedCount'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code'           => 'required|string|uppercase|max:50|unique:retail_coupons,code',
            'title'          => 'required|string|max:255',
            'discount_type'  => 'required|in:fixed,percent',
            'discount_value' => 'required|numeric|min:0.01',
        ]);

        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId != 1 ? $userBranchId : null);

        RetailCoupon::create([
            'branch_id'                => $branchId,
            'code'                     => strtoupper(trim($request->code)),
            'title'                    => $request->title,
            'discount_type'            => $request->discount_type,
            'discount_value'           => $request->discount_value,
            'min_order_amount'         => $request->min_order_amount ?: 0,
            'max_discount_amount'      => $request->max_discount_amount ?: null,
            'start_date'               => $request->start_date ?: null,
            'end_date'                 => $request->end_date ?: null,
            'usage_limit_total'        => $request->usage_limit_total ?: null,
            'usage_limit_per_customer' => $request->usage_limit_per_customer ?: 1,
            'is_active'                => true,
        ]);

        return redirect()->back()->with('success', __('Voucher Coupon created successfully!'));
    }

    public function destroy($id)
    {
        $coupon = RetailCoupon::findOrFail($id);
        $coupon->delete();

        return redirect()->back()->with('success', __('Coupon deleted successfully!'));
    }

    /**
     * AJAX validation for POS Cart
     */
    public function applyCoupon(Request $request)
    {
        $code = strtoupper(trim($request->get('code', '')));
        $orderAmount = (float)$request->get('order_amount', 0);
        $userBranchId = auth()->user()?->branch_id;
        $filterBranchId = $request->get('branch_id', session('branch_filter_id', null));
        $activeBranchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : $userBranchId;

        $coupon = RetailCoupon::where('code', $code)->first();

        if (!$coupon) {
            return response()->json(['success' => false, 'message' => __('Invalid Coupon Code!')], 404);
        }

        // Branch validity check
        if ($coupon->branch_id && $activeBranchId && $coupon->branch_id != $activeBranchId && $activeBranchId != 1) {
            return response()->json(['success' => false, 'message' => __('This coupon is only valid for another branch.')], 422);
        }

        if (!$coupon->isValidForAmount($orderAmount)) {
            if ($coupon->min_order_amount && $orderAmount < $coupon->min_order_amount) {
                return response()->json([
                    'success' => false, 
                    'message' => __('Minimum order amount for this coupon is ৳:min', ['min' => number_format($coupon->min_order_amount, 2)])
                ], 422);
            }
            if ($coupon->usage_limit_total && $coupon->used_count >= $coupon->usage_limit_total) {
                return response()->json(['success' => false, 'message' => __('This coupon has reached its usage limit.')], 422);
            }
            return response()->json(['success' => false, 'message' => __('This coupon is expired or inactive.')], 422);
        }

        $discount = $coupon->calculateDiscount($orderAmount);

        return response()->json([
            'success'        => true,
            'coupon_id'      => $coupon->id,
            'code'           => $coupon->code,
            'title'          => $coupon->title,
            'discount_type'  => $coupon->discount_type,
            'discount_value' => (float)$coupon->discount_value,
            'discount'       => $discount,
            'message'        => __('Coupon applied! You saved ৳:amt', ['amt' => number_format($discount, 2)]),
        ]);
    }
}
