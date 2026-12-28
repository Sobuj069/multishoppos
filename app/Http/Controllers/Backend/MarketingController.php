<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\AdCost;
use App\Models\Platform;
use App\Models\Branch;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MarketingController extends Controller
{
    private function getScopedProducts()
    {
        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
        if (empty($scopedBranchIds)) {
            return Product::orderBy('name', 'asc')->get();
        }
        $validIds = function_exists('get_valid_branch_product_ids') ? get_valid_branch_product_ids() : [];
        return Product::whereIn('id', !empty($validIds) ? $validIds : [0])->orderBy('name', 'asc')->get();
    }

    public function index()
    {
        $adCosts = AdCost::with(['platform', 'product'])->orderBy('date', 'desc')->paginate(20);
        return view('backend.pages.marketing.ad-cost.index', compact('adCosts'));
    }

    public function create()
    {
        $platforms = Platform::all();
        $products = $this->getScopedProducts();
        $branches = Branch::forCurrentTenant()->get();
        return view('backend.pages.marketing.ad-cost.create', compact('platforms', 'products', 'branches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'platform_id' => 'nullable|exists:platforms,id',
            'product_id' => 'nullable|exists:products,id',
            'campaign_name' => 'nullable|string|max:255',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        AdCost::create([
            'platform_id' => $request->platform_id,
            'product_id' => $request->product_id,
            'campaign_name' => $request->campaign_name,
            'amount' => $request->amount,
            'date' => $request->date,
            'notes' => $request->notes,
        ]);

        session()->flash('success', __('Ad cost added successfully'));
        return redirect()->route('ad-cost.index');
    }

    public function destroy($id)
    {
        $adCost = AdCost::findOrFail($id);
        $adCost->delete();

        session()->flash('success', __('Ad cost deleted successfully'));
        return redirect()->route('ad-cost.index');
    }

    public function roi(Request $request)
    {
        $scopedBranchIds = function_exists('get_scoped_branch_ids') ? array_map('intval', get_scoped_branch_ids()) : [];
        $filterBranchId = session('branch_filter_id', null);
        $activeBranchIds = !empty($scopedBranchIds)
            ? $scopedBranchIds
            : ($filterBranchId ? [(int) $filterBranchId] : []);

        $products = $this->getScopedProducts();
        $selectedProductId = $request->get('product_id');

        $roiData = [];
        $overallData = null;
        $selectedProduct = null;

        if ($selectedProductId) {
            $selectedProduct = $products->firstWhere('id', (int) $selectedProductId);

            if ($selectedProduct) {
                $adCostsHasBranch = Schema::hasColumn('ad_costs', 'branch_id');
                $platforms = Platform::all();

                foreach ($platforms as $platform) {
                    // Sales of this product on this platform (strictly branch-scoped)
                    $salesQ = DB::table('invoice_items')
                        ->join('invoices', 'invoice_items.invoice_id', '=', 'invoices.id')
                        ->where('invoice_items.product_id', $selectedProduct->id)
                        ->where('invoices.platform_id', $platform->id);
                    if (!empty($activeBranchIds)) {
                        $salesQ->whereIn('invoices.branch_id', $activeBranchIds);
                    }
                    $totalSales = (float) $salesQ->sum('invoice_items.subtotal');

                    // Ad cost of this product on this platform (strictly branch-scoped)
                    $adQ = DB::table('ad_costs')
                        ->where('product_id', $selectedProduct->id)
                        ->where('platform_id', $platform->id);
                    if ($adCostsHasBranch && !empty($activeBranchIds)) {
                        $adQ->whereIn('branch_id', $activeBranchIds);
                    }
                    $totalAdCost = (float) $adQ->sum('amount');

                    $netProfit = $totalSales - $totalAdCost;
                    $roiPercentage = $totalAdCost > 0 ? ($netProfit / $totalAdCost) * 100 : 0;

                    $roiData[] = (object) [
                        'platform' => $platform,
                        'total_sales' => $totalSales,
                        'total_ad_cost' => $totalAdCost,
                        'net_profit' => $netProfit,
                        'roi_percentage' => $roiPercentage,
                    ];
                }

                // Offline/No Platform sales for this product (strictly branch-scoped)
                $noPlatSalesQ = DB::table('invoice_items')
                    ->join('invoices', 'invoice_items.invoice_id', '=', 'invoices.id')
                    ->where('invoice_items.product_id', $selectedProduct->id)
                    ->whereNull('invoices.platform_id');
                if (!empty($activeBranchIds)) {
                    $noPlatSalesQ->whereIn('invoices.branch_id', $activeBranchIds);
                }
                $noPlatformSales = (float) $noPlatSalesQ->sum('invoice_items.subtotal');

                $noPlatAdQ = DB::table('ad_costs')
                    ->where('product_id', $selectedProduct->id)
                    ->whereNull('platform_id');
                if ($adCostsHasBranch && !empty($activeBranchIds)) {
                    $noPlatAdQ->whereIn('branch_id', $activeBranchIds);
                }
                $noPlatformAdCost = (float) $noPlatAdQ->sum('amount');

                $noPlatformNet = $noPlatformSales - $noPlatformAdCost;
                $noPlatformRoi = $noPlatformAdCost > 0 ? ($noPlatformNet / $noPlatformAdCost) * 100 : 0;

                $overallData = (object) [
                    'total_sales' => $noPlatformSales,
                    'total_ad_cost' => $noPlatformAdCost,
                    'net_profit' => $noPlatformNet,
                    'roi_percentage' => $noPlatformRoi,
                ];
            }
        }

        return view('backend.pages.marketing.roi.index', compact('products', 'selectedProduct', 'roiData', 'overallData'));
    }
}
