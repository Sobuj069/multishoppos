<?php

namespace App\Http\Controllers\Backend\Retail;

use App\Http\Controllers\Controller;
use App\Models\BranchProduct;
use App\Models\Product;
use App\Models\PurchaseItem;
use App\Models\RetailPromotion;
use App\Models\RetailPromotionItem;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function index(Request $request)
    {
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId != 1 ? $userBranchId : null);

        $query = RetailPromotion::with(['items.product.unit.related_unit', 'branch'])
            ->when($branchId, fn($q) => $q->where(fn($sq) => $sq->where('branch_id', $branchId)->orWhereNull('branch_id')))
            ->latest();

        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        $promotions = $query->paginate(20);

        // Filter products for the active branch only
        $assignedProductIds = $branchId ? BranchProduct::where('branch_id', $branchId)->pluck('product_id')->toArray() : [];
        $purchasedProductIds = $branchId ? PurchaseItem::where('branch_id', $branchId)->pluck('product_id')->toArray() : [];
        $branchProductIds = array_values(array_unique(array_merge($assignedProductIds, $purchasedProductIds)));

        $productQuery = Product::with(['unit.related_unit'])->where('status', 1);

        if ($branchId) {
            $productQuery->where(function($q) use ($branchProductIds) {
                $q->whereIn('id', $branchProductIds)
                  ->orWhere('is_service', 1);
            });
        }

        $products = $productQuery->orderBy('name', 'asc')->get()->map(function ($product) use ($branchId) {
            $product->stock_qty_text = ($product->is_service == 1) ? __('Service Item') : product_stock($product, $branchId);
            $product->stock_qty = ($product->is_service == 1) ? 999999 : (float) product_fake_stock_val($product, $branchId);
            return $product;
        });

        $activePromosCount = RetailPromotion::where('is_active', true)->count();
        $bogoCount = RetailPromotion::where('type', 'bogo')->count();
        $comboCount = RetailPromotion::where('type', 'combo')->count();

        return view('backend.pages.retail.promotions.index', compact(
            'promotions',
            'products',
            'activePromosCount',
            'bogoCount',
            'comboCount',
            'branchId'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type'  => 'required|in:bogo,combo,volume,flash_deal',
        ]);

        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId != 1 ? $userBranchId : null);

        $promo = RetailPromotion::create([
            'branch_id'      => $branchId,
            'title'          => $request->title,
            'type'           => $request->type,
            'start_date'     => $request->start_date,
            'end_date'       => $request->end_date,
            'start_time'     => $request->start_time,
            'end_time'       => $request->end_time,
            'days_of_week'   => $request->days_of_week ?: null,
            'min_spend'      => $request->min_spend ?: 0,
            'discount_type'  => $request->discount_type ?: 'percent',
            'discount_value' => $request->discount_value ?: 0,
            'is_active'      => $request->has('is_active') ? true : true,
            'description'    => $request->description,
        ]);

        // If BOGO, save buy & get items
        if ($request->type === 'bogo' && $request->buy_product_id) {
            // Buy item
            RetailPromotionItem::create([
                'promotion_id' => $promo->id,
                'product_id'   => $request->buy_product_id,
                'role'         => 'buy',
                'required_qty' => $request->buy_qty ?: 1,
            ]);

            // Get free item
            $rewardProdId = $request->get_product_id ?: $request->buy_product_id;
            RetailPromotionItem::create([
                'promotion_id' => $promo->id,
                'product_id'   => $rewardProdId,
                'role'         => 'get_free',
                'reward_qty'   => $request->get_qty ?: 1,
                'discount_pct' => $request->get_discount_pct ?: 100,
            ]);
        }

        // If Combo, save bundle items
        if ($request->type === 'combo' && is_array($request->combo_product_ids)) {
            foreach ($request->combo_product_ids as $pid) {
                RetailPromotionItem::create([
                    'promotion_id' => $promo->id,
                    'product_id'   => $pid,
                    'role'         => 'bundle_item',
                    'required_qty' => 1,
                ]);
            }
        }

        return redirect()->back()->with('success', __('Retail Promotion created successfully!'));
    }

    public function toggle($id)
    {
        $promo = RetailPromotion::findOrFail($id);
        $promo->update(['is_active' => !$promo->is_active]);

        return redirect()->back()->with('success', __('Promotion status updated!'));
    }

    public function destroy($id)
    {
        $promo = RetailPromotion::findOrFail($id);
        $promo->items()->delete();
        $promo->delete();

        return redirect()->back()->with('success', __('Promotion deleted successfully!'));
    }
}
