<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BranchProduct;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\ReturnItem;
use App\Models\ReturnPurchase;
use App\Models\BankTransaction;
use App\Models\Customer;
use App\Models\ReturnTbl;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index(Request $request)
    {

        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);

        if ($userBranchId == 1) {
            if ($filterBranchId) {
                $data['total_pur_due'] = Purchase::where('branch_id', $filterBranchId)->sum('total_due');
                $total_pur = Purchase::where('branch_id', $filterBranchId)->sum('total_amount');
                $productIds = BranchProduct::where('branch_id', $filterBranchId)->pluck('product_id');
                $data['total_product'] = Product::whereIn('id', $productIds)->count();
                $data['total_sale_due'] = Invoice::getFakeSum(Invoice::where('branch_id', $filterBranchId), 'total_due');
                $total_inv = Invoice::getFakeSum(Invoice::where('branch_id', $filterBranchId), 'total_amount');
                $data['total_customer'] = Customer::where('branch_id', $filterBranchId)->count();
                $data['total_return_amount'] = ReturnTbl::where('branch_id', $filterBranchId)->sum('total_return');
                $data['inv_due'] = Invoice::getFakeSum(Invoice::where('branch_id', $filterBranchId)->where('date', date('Y-m-d')), 'total_due');
                $saleCost = InvoiceItem::getFakeSum(InvoiceItem::where('branch_id', $filterBranchId), 'inv_subtotal');
                $purchaseCost = InvoiceItem::getFakeSum(InvoiceItem::where('branch_id', $filterBranchId), 'pur_subtotal');
                $returns = ReturnItem::where('branch_id', $filterBranchId)->get();
                $discount = Invoice::getFakeSum(Invoice::where('branch_id', $filterBranchId), 'discount_amount');
                $returnDis = ReturnTbl::where('branch_id', $filterBranchId)->sum('discount_amount');
                $returnAmu = ReturnTbl::where('branch_id', $filterBranchId)->sum('total_return');
                $data['total_invoice_count'] = Invoice::where('branch_id', $filterBranchId)->count();
            } else {
                $data['total_pur_due'] = Purchase::sum('total_due');
                $total_pur = Purchase::sum('total_amount');
                $data['total_pur_amount'] = $total_pur;
                $data['total_product'] = Product::count();
                $data['total_sale_due'] = Invoice::getFakeSum(Invoice::query(), 'total_due');
                $total_inv = Invoice::getFakeSum(Invoice::query(), 'total_amount');
                $data['total_customer'] = Customer::count();
                $data['total_return_amount'] = ReturnTbl::sum('total_return');
                $data['inv_due'] = Invoice::getFakeSum(Invoice::where('date', date('Y-m-d')), 'total_due');
                $saleCost = InvoiceItem::getFakeSum(InvoiceItem::query(), 'inv_subtotal');
                $purchaseCost = InvoiceItem::getFakeSum(InvoiceItem::query(), 'pur_subtotal');
                $returns = ReturnItem::get();
                $returnAmu = ReturnTbl::sum('total_return');
                $discount = Invoice::getFakeSum(Invoice::query(), 'discount_amount');
                $returnDis = ReturnTbl::sum('discount_amount');
                $data['total_invoice_count'] = Invoice::count();
            }
        } else {
            $data['total_pur_due'] = Purchase::where('branch_id', $userBranchId)->sum('total_due');
            $total_pur = Purchase::where('branch_id', $userBranchId)->sum('total_amount');
            $productIds = BranchProduct::where('branch_id', $userBranchId)->pluck('product_id');
            $data['total_product'] = Product::whereIn('id', $productIds)->count();
            $data['total_sale_due'] = Invoice::getFakeSum(Invoice::where('branch_id', $userBranchId), 'total_due');
            $total_inv = Invoice::getFakeSum(Invoice::where('branch_id', $userBranchId), 'total_amount');
            $data['total_customer'] = Customer::where('branch_id', $userBranchId)->count();
            $data['total_return_amount'] = ReturnTbl::where('branch_id', $userBranchId)->sum('total_return');
            $data['inv_due'] = Invoice::getFakeSum(Invoice::where('branch_id', $userBranchId)->where('date', date('Y-m-d')), 'total_due');
            $saleCost = InvoiceItem::getFakeSum(InvoiceItem::where('branch_id', $userBranchId), 'inv_subtotal');
            $purchaseCost = InvoiceItem::getFakeSum(InvoiceItem::where('branch_id', $userBranchId), 'pur_subtotal');
            $returns = ReturnItem::where('branch_id', $userBranchId)->get();
            $discount = Invoice::getFakeSum(Invoice::where('branch_id', $userBranchId), 'discount_amount');
            $returnDis = ReturnTbl::where('branch_id', $userBranchId)->sum('discount_amount');
            $returnAmu = ReturnTbl::where('branch_id', $userBranchId)->sum('total_return');
            $data['total_invoice_count'] = Invoice::where('branch_id', $userBranchId)->count();
        }

        $data['total_pur_amount'] = $total_pur;
        $data['total_sale'] = $total_inv;
        $returnSale = ($userBranchId == 1 && $filterBranchId) 
            ? ReturnItem::where('branch_id', $filterBranchId)->sum('subtotal')
            : ($userBranchId == 1 ? ReturnItem::sum('subtotal') : ReturnItem::where('branch_id', $userBranchId)->sum('subtotal'));

        $returnPur = ($userBranchId == 1 && $filterBranchId)
            ? ReturnItem::where('branch_id', $filterBranchId)->sum('pur_subtotal')
            : ($userBranchId == 1 ? ReturnItem::sum('pur_subtotal') : ReturnItem::where('branch_id', $userBranchId)->sum('pur_subtotal'));

        $dis = $discount - $returnDis;
        $netSale = $saleCost - $returnSale;
        $netPur = $purchaseCost - $returnPur;
        $totalProfit = $netSale - $netPur;
        $profit = $totalProfit - $dis;
        $sale_amu = $total_inv - $profit;
        $branchIdForStock = ($userBranchId == 1) ? $filterBranchId : $userBranchId;
        if ($branchIdForStock) {
            $productIds = BranchProduct::where('branch_id', $branchIdForStock)->pluck('product_id');
            $stockProducts = Product::whereIn('id', $productIds)->where('is_service', 0)->with('unit')->get();
        } else {
            $stockProducts = Product::where('is_service', 0)->with('unit')->get();
        }

        $avail_stock = 0;
        $avail_stock_sale = 0;
        foreach ($stockProducts as $product) {
            $fakeStockQty = product_fake_stock_val($product, $branchIdForStock);
            $factor = ($product->unit && $product->unit->related_value) ? (float)$product->unit->related_value : 1;
            if ($factor <= 0) $factor = 1;

            $unitCost = product_purchase_unit_cost($product, $branchIdForStock);
            $sellingPriceUnit = ((float) $product->selling_price) / $factor;

            $avail_stock += $fakeStockQty * $unitCost;
            $avail_stock_sale += $fakeStockQty * $sellingPriceUnit;
        }

        // When no sales have occurred yet, sync stock purchase valuation to total purchase amount
        if (($total_inv ?? 0) <= 0 && ($total_pur ?? 0) > 0) {
            $avail_stock = $total_pur;
        }

        $data['totalPrice'] = $avail_stock;
        $data['available_stock_sale_val'] = $avail_stock_sale;
        $items = $this->getDashboardData('Today');
        $branch_id = session('branch_id');

        // Supplementary Dashboard presentation data (maintaining full isolation)
        $data['total_suppliers'] = \App\Models\Supplier::count();
        $recentInvoicesQ = Invoice::with(['customer', 'branch', 'user']);
        if ($branchIdForStock) {
            $recentInvoicesQ->where('branch_id', $branchIdForStock);
        }
        $data['recent_invoices'] = $recentInvoicesQ->latest()->take(6)->get();

        $lowStockList = [];
        foreach ($stockProducts as $product) {
            $qty = product_fake_stock_val($product, $branchIdForStock);
            $alertQty = !empty($product->alert_quantity) ? (float)$product->alert_quantity : 5;
            if ($qty <= $alertQty) {
                $product->current_stock_qty = $qty;
                $lowStockList[] = $product;
            }
        }
        usort($lowStockList, fn($a, $b) => $a->current_stock_qty <=> $b->current_stock_qty);
        $data['low_stock_products'] = array_slice($lowStockList, 0, 6);

        $topCustQ = Invoice::select('customer_id', \DB::raw('COUNT(*) as orders_count'), \DB::raw('SUM(total_amount) as total_spent'))
            ->whereNotNull('customer_id')
            ->groupBy('customer_id')
            ->orderBy('orders_count', 'desc')
            ->with('customer');
        if ($branchIdForStock) {
            $topCustQ->where('branch_id', $branchIdForStock);
        }
        $data['top_customers'] = $topCustQ->take(5)->get();

        $data['top_categories'] = \App\Models\Category::take(5)->get()->map(function($cat) {
            $cat->products_count = \App\Models\Product::where('category_id', $cat->id)->count();
            return $cat;
        });

        $baseOnlineQ = Invoice::where('sale_type', 'Online');
        if ($branchIdForStock) {
            $baseOnlineQ->where('branch_id', $branchIdForStock);
        }
        $data['total_online_orders'] = (clone $baseOnlineQ)->count();
        $data['pending_online_orders'] = (clone $baseOnlineQ)->whereIn('order_status', ['pending', 'in_review', 'hold', 'unknown'])->count();
        $data['shipped_online_orders'] = (clone $baseOnlineQ)->whereNotNull('consignment_id')->where('consignment_id', '!=', '')->count();
        $data['delivered_online_orders'] = (clone $baseOnlineQ)->whereIn('order_status', ['delivered', 'partial_delivered', 'completed'])->count();
        $data['cancelled_online_orders'] = (clone $baseOnlineQ)->whereIn('order_status', ['cancelled', 'failed'])->count();
        $data['returned_online_orders'] = (clone $baseOnlineQ)->where(function($q) {
            $q->where('status', 2)->orWhereIn('order_status', ['returned']);
        })->count();

        // Last 7 Days Daily Sales Velocity Trend
        $last7DaysLabels = [];
        $last7DaysSales = [];
        $last7DaysOrders = [];
        for ($i = 6; $i >= 0; $i--) {
            $cDate = Carbon::today()->subDays($i);
            $dayStr = $cDate->toDateString();
            $last7DaysLabels[] = $cDate->format('D (d M)');

            $dSaleQ = InvoiceItem::query()->where('date', $dayStr);
            $dInvQ = Invoice::query()->where('date', $dayStr);
            if ($branchIdForStock) {
                $dSaleQ->where('branch_id', $branchIdForStock);
                $dInvQ->where('branch_id', $branchIdForStock);
            }
            $last7DaysSales[] = (float) InvoiceItem::getFakeSum($dSaleQ, 'inv_subtotal');
            $last7DaysOrders[] = (int) $dInvQ->count();
        }
        $data['last7_days_labels'] = $last7DaysLabels;
        $data['last7_days_sales'] = $last7DaysSales;
        $data['last7_days_orders'] = $last7DaysOrders;

        // Stock Health Status Counts
        $outCount = 0;
        $lowCount = 0;
        $adequateCount = 0;
        foreach ($stockProducts as $p) {
            $qtyVal = product_fake_stock_val($p, $branchIdForStock);
            $alertVal = !empty($p->alert_quantity) ? (float)$p->alert_quantity : 5;
            if ($qtyVal <= 0) {
                $outCount++;
            } elseif ($qtyVal <= $alertVal) {
                $lowCount++;
            } else {
                $adequateCount++;
            }
        }
        $data['stock_health'] = [
            'adequate' => $adequateCount,
            'low' => $lowCount,
            'out' => $outCount,
        ];

        // Monthly Statistics for Analytics Chart
        $currentYear = date('Y');
        $monthlySales = [];
        $monthlyPurchases = [];
        for ($m = 1; $m <= 12; $m++) {
            $mStart = Carbon::create($currentYear, $m, 1)->startOfMonth()->toDateString();
            $mEnd = Carbon::create($currentYear, $m, 1)->endOfMonth()->toDateString();
            $mSaleQ = InvoiceItem::query()->whereBetween('date', [$mStart, $mEnd]);
            $mPurQ = Purchase::query()->whereBetween('date', [$mStart, $mEnd]);
            if ($branchIdForStock) {
                $mSaleQ->where('branch_id', $branchIdForStock);
                $mPurQ->where('branch_id', $branchIdForStock);
            }
            $monthlySales[] = (float) InvoiceItem::getFakeSum($mSaleQ, 'inv_subtotal');
            $monthlyPurchases[] = (float) $mPurQ->sum('total_amount');
        }
        $data['monthly_sales'] = $monthlySales;
        $data['monthly_purchases'] = $monthlyPurchases;

        return view('backend.pages.dashboard.index', $data, ['data' => $items, 'filter' => 'Today']);
    }

    public function filterData(Request $request)
    {
        $filter = $request->input('filter');
        $data = $this->getDashboardData($filter);

        return response()->json($data);
    }

    // ReturnItem মডেলে
public static function getRealSum($query, $column)
{
    $items = $query->get();
    $realItems = $items->filter(function($item) {
        return $item->invoice && !$item->invoice->is_fake; // যদি is_fake ফিল্ড থাকে
        // অথবা ইনভয়েস মডেলের filterRealInvoices ব্যবহার করতে চাইলে:
        // return Invoice::filterRealInvoices(collect([$item->invoice]))->isNotEmpty();
    });
    return $realItems->sum($column);
}

    private function getDashboardData($filter)
    {
        $filterKey = strtolower(str_replace(' ', '-', trim($filter ?: 'today')));
        switch ($filterKey) {
            case 'today':
                $sdate = Carbon::today()->toDateString();
                $edate = Carbon::today()->toDateString();
                $prevSdate = Carbon::yesterday()->toDateString();
                $prevEdate = Carbon::yesterday()->toDateString();
                break;
            case 'yesterday':
                $sdate = Carbon::yesterday()->toDateString();
                $edate = Carbon::yesterday()->toDateString();
                $prevSdate = Carbon::yesterday()->subDay()->toDateString();
                $prevEdate = Carbon::yesterday()->subDay()->toDateString();
                break;
            case '7-days':
            case 'last-7-days':
            case 'last-7-days':
                $sdate = Carbon::now()->subDays(6)->toDateString();
                $edate = Carbon::now()->toDateString();
                $prevSdate = Carbon::now()->subDays(13)->toDateString();
                $prevEdate = Carbon::now()->subDays(7)->toDateString();
                break;
            case 'this-week':
                $sdate = Carbon::now()->startOfWeek()->toDateString();
                $edate = Carbon::now()->endOfWeek()->toDateString();
                $prevSdate = Carbon::now()->subWeek()->startOfWeek()->toDateString();
                $prevEdate = Carbon::now()->subWeek()->endOfWeek()->toDateString();
                break;
            case 'this-month':
                $sdate = Carbon::now()->startOfMonth()->toDateString();
                $edate = Carbon::now()->endOfMonth()->toDateString();
                $prevSdate = Carbon::now()->subMonth()->startOfMonth()->toDateString();
                $prevEdate = Carbon::now()->subMonth()->endOfMonth()->toDateString();
                break;
            case 'this-year':
                $sdate = Carbon::now()->startOfYear()->toDateString();
                $edate = Carbon::now()->endOfYear()->toDateString();
                $prevSdate = Carbon::now()->subYear()->startOfYear()->toDateString();
                $prevEdate = Carbon::now()->subYear()->endOfYear()->toDateString();
                break;
            default:
                $sdate = Carbon::today()->toDateString();
                $edate = Carbon::today()->toDateString();
                $prevSdate = Carbon::yesterday()->toDateString();
                $prevEdate = Carbon::yesterday()->toDateString();
                break;
        }

        $dateRange = [$sdate, $edate];
        $prevDateRange = [$prevSdate, $prevEdate];
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $activeBranchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId == 1 ? null : $userBranchId);

        $total_sale_today = 0;
        $totalpurchase = 0;
        $totalExpense = 0;

        $grossSaleQ = InvoiceItem::whereBetween('date', $dateRange);
        $returnSaleQ = ReturnItem::whereBetween('date', $dateRange);
        $purchaseQ = Purchase::whereBetween('date', $dateRange);
        $expenseQ = Expense::whereBetween('date', $dateRange);

        $prevGrossSaleQ = InvoiceItem::whereBetween('date', $prevDateRange);
        $prevReturnSaleQ = ReturnItem::whereBetween('date', $prevDateRange);

        if ($activeBranchId) {
            $grossSaleQ->where('branch_id', $activeBranchId);
            $returnSaleQ->where('branch_id', $activeBranchId);
            $purchaseQ->where('branch_id', $activeBranchId);
            $expenseQ->where('branch_id', $activeBranchId);
            $prevGrossSaleQ->where('branch_id', $activeBranchId);
            $prevReturnSaleQ->where('branch_id', $activeBranchId);
        }

        $grossSale = InvoiceItem::getFakeSum($grossSaleQ, 'inv_subtotal');
        $returnSale = $returnSaleQ->sum('subtotal');
        $total_sale_today = max(0, $grossSale - $returnSale);
        $totalpurchase = $purchaseQ->sum('total_amount');
        $totalExpense = $expenseQ->sum('amount');

        $prevGrossSale = InvoiceItem::getFakeSum($prevGrossSaleQ, 'inv_subtotal');
        $prevReturnSale = $prevReturnSaleQ->sum('subtotal');
        $prev_sale = max(0, $prevGrossSale - $prevReturnSale);

        $profit = $this->calculateProfit($dateRange);
        $prev_profit = $this->calculateProfit($prevDateRange);

        // Orders metrics
        $invQ = Invoice::whereBetween('date', $dateRange);
        $prevInvQ = Invoice::whereBetween('date', $prevDateRange);
        if ($activeBranchId) {
            $invQ->where('branch_id', $activeBranchId);
            $prevInvQ->where('branch_id', $activeBranchId);
        }

        $total_orders = (clone $invQ)->count();
        $prev_orders = (clone $prevInvQ)->count();

        $pending_orders = (clone $invQ)->where(function($q) {
            $q->whereIn('order_status', ['pending', 'in_review', 'hold', 'unknown', 'Failed to place order'])
              ->orWhere('total_due', '>', 0);
        })->count();

        $web_orders = (clone $invQ)->where('sale_type', 'Online')->count();
        $pos_orders = max(0, $total_orders - $web_orders);

        $processing_count = (clone $invQ)->whereIn('order_status', ['pending', 'in_review', 'hold'])->count();
        $approved_count = (clone $invQ)->whereIn('order_status', ['approved', 'processing', 'confirmed'])->count();
        $delivered_count = (clone $invQ)->whereIn('order_status', ['delivered', 'partial_delivered', 'completed'])->count();
        $cancelled_count = (clone $invQ)->whereIn('order_status', ['cancelled', 'returned', 'failed'])->count();

        if ($total_orders > 0 && ($processing_count + $approved_count + $delivered_count + $cancelled_count == 0)) {
            $approved_count = $total_orders;
        }

        $aov = $total_orders > 0 ? round($total_sale_today / $total_orders, 2) : 0;
        $shipped_count = (clone $invQ)->whereNotNull('consignment_id')->where('consignment_id', '!=', '')->count();
        $returned_count = (clone $invQ)->where(function($q){ $q->where('status', 2)->orWhereIn('order_status', ['returned']); })->count();
        $delivery_success_rate = ($delivered_count + $approved_count) > 0 ? round(($delivered_count / max(1, $total_orders)) * 100, 1) : 100;
        $gross_margin = $total_sale_today > 0 ? round(($profit / $total_sale_today) * 100, 1) : 0;

        $orders_growth = $prev_orders > 0 ? round((($total_orders - $prev_orders) / $prev_orders) * 100, 1) : 0;
        $revenue_growth = $prev_sale > 0 ? round((($total_sale_today - $prev_sale) / $prev_sale) * 100, 1) : 0;
        $profit_growth = $prev_profit > 0 ? round((($profit - $prev_profit) / max(1, abs($prev_profit))) * 100, 1) : 0;

        return [
            'sale'                  => $total_sale_today,
            'purchase'              => $totalpurchase,
            'expense'               => $totalExpense,
            'profit'                => $profit,
            'total_orders'          => $total_orders,
            'prev_orders'           => $prev_orders,
            'orders_growth'         => $orders_growth,
            'prev_sale'             => $prev_sale,
            'revenue_growth'        => $revenue_growth,
            'prev_profit'           => $prev_profit,
            'profit_growth'         => $profit_growth,
            'pending_orders'        => $pending_orders,
            'web_orders'            => $web_orders,
            'pos_orders'            => $pos_orders,
            'aov'                   => $aov,
            'shipped_orders'        => $shipped_count,
            'returned_orders'       => $returned_count,
            'delivery_success_rate' => $delivery_success_rate,
            'gross_margin'          => $gross_margin,
            'status_counts'         => [
                'processing'        => $processing_count,
                'approved'          => $approved_count,
                'delivered'         => $delivered_count,
                'cancelled'         => $cancelled_count,
            ],
            'sources'               => [
                'web'               => $web_orders,
                'pos'               => $pos_orders,
            ],
            'filter'                => $filter,
            'sdate'                 => $sdate,
            'edate'                 => $edate,
        ];
    }

    private function calculateProfit($dateRange)
    {
        $userBranchId = auth()->user()->branch_id;
        $filterBranchId = session('branch_filter_id', null);

        if ($userBranchId == 1) {
            if ($filterBranchId) {
                $saleCost = InvoiceItem::getFakeSum(InvoiceItem::where('branch_id', $filterBranchId)->whereBetween('date', $dateRange), 'inv_subtotal');
                $purchaseCost = InvoiceItem::getFakeSum(InvoiceItem::where('branch_id', $filterBranchId)->whereBetween('date', $dateRange), 'pur_subtotal');
                $returnSale = ReturnItem::where('branch_id', $filterBranchId)->whereBetween('date', $dateRange)->sum('subtotal');
                $returnPur = ReturnItem::where('branch_id', $filterBranchId)->whereBetween('date', $dateRange)->sum('pur_subtotal');
                $discount = Invoice::getFakeSum(Invoice::where('branch_id', $filterBranchId)->whereBetween('date', $dateRange), 'discount_amount');
                $returnDis = ReturnTbl::where('branch_id', $filterBranchId)->whereBetween('date', $dateRange)->sum('discount_amount');
            } else {
                $saleCost = InvoiceItem::getFakeSum(InvoiceItem::whereBetween('date', $dateRange), 'inv_subtotal');
                $purchaseCost = InvoiceItem::getFakeSum(InvoiceItem::whereBetween('date', $dateRange), 'pur_subtotal');
                $returnSale = ReturnItem::whereBetween('date', $dateRange)->sum('subtotal');
                $returnPur = ReturnItem::whereBetween('date', $dateRange)->sum('pur_subtotal');
                $discount = Invoice::getFakeSum(Invoice::query()->whereBetween('date', $dateRange), 'discount_amount');
                $returnDis = ReturnTbl::whereBetween('date', $dateRange)->sum('discount_amount');
            }
        } else {
            $saleCost = InvoiceItem::getFakeSum(InvoiceItem::where('branch_id', $userBranchId)->whereBetween('date', $dateRange), 'inv_subtotal');
            $purchaseCost = InvoiceItem::getFakeSum(InvoiceItem::where('branch_id', $userBranchId)->whereBetween('date', $dateRange), 'pur_subtotal');
            $returnSale = ReturnItem::where('branch_id', $userBranchId)->whereBetween('date', $dateRange)->sum('subtotal');
            $returnPur = ReturnItem::where('branch_id', $userBranchId)->whereBetween('date', $dateRange)->sum('pur_subtotal');
            $discount = Invoice::getFakeSum(Invoice::where('branch_id', $userBranchId)->whereBetween('date', $dateRange), 'discount_amount');
            $returnDis = ReturnTbl::where('branch_id', $userBranchId)->whereBetween('date', $dateRange)->sum('discount_amount');
        }

        $netSale = $saleCost - $returnSale;
        $netPur = $purchaseCost - $returnPur;
        $dis = $discount - $returnDis;
        $totalProfit = $netSale - $netPur;
        $profit = $totalProfit - $dis;
        return $profit;
    }



    public function downloadPDF(Request $request)
    {
        $note = $request->input('note');

        $pdf = Pdf::loadView('pdf.note', compact('note'));
        return $pdf->download('note.pdf');
    }

    /**
     * Product sales and profit summary data for date filter
     */
    public function productSalesSummary(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $filter = $request->input('filter');

        if ($filter) {
            switch ($filter) {
                case 'Today':
                    $sdate = Carbon::today()->toDateString();
                    $edate = Carbon::today()->toDateString();
                    break;
                case 'Yesterday':
                    $sdate = Carbon::yesterday()->toDateString();
                    $edate = Carbon::yesterday()->toDateString();
                    break;
                case 'This-week':
                    $sdate = Carbon::now()->startOfWeek()->toDateString();
                    $edate = Carbon::now()->endOfWeek()->toDateString();
                    break;
                case 'This-month':
                    $sdate = Carbon::now()->startOfMonth()->toDateString();
                    $edate = Carbon::now()->endOfMonth()->toDateString();
                    break;
                case 'This-year':
                    $sdate = Carbon::now()->startOfYear()->toDateString();
                    $edate = Carbon::now()->endOfYear()->toDateString();
                    break;
                default:
                    $sdate = Carbon::today()->toDateString();
                    $edate = Carbon::today()->toDateString();
                    break;
            }
        } else {
            $sdate = $startDate ? Carbon::parse($startDate)->toDateString() : Carbon::today()->toDateString();
            $edate = $endDate ? Carbon::parse($endDate)->toDateString() : Carbon::today()->toDateString();
        }

        $authUser = auth()->user();
        $isSalesman = $authUser->role && in_array(strtolower(trim($authUser->role->slug)), ['salesman', 'sales-person', 'sales_man', 'staff']);

        $userBranchId = $authUser->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId == 1 ? null : $userBranchId);

        $itemsQuery = InvoiceItem::with(['product'])
            ->whereBetween('date', [$sdate, $edate]);

        $returnsQuery = ReturnItem::with(['product'])
            ->whereBetween('date', [$sdate, $edate]);

        $invDiscountQuery = Invoice::query()->whereBetween('date', [$sdate, $edate]);

        if ($isSalesman) {
            $itemsQuery->whereHas('invoice', fn($q) => $q->where('created_by', $authUser->id));
            $returnsQuery->whereHas('invoice', fn($q) => $q->where('created_by', $authUser->id));
            $invDiscountQuery->where('created_by', $authUser->id);
        } else {
            if ($branchId) {
                $itemsQuery->where('branch_id', $branchId);
                $returnsQuery->where('branch_id', $branchId);
                $invDiscountQuery->where('branch_id', $branchId);
            }
        }

        $allInvoiceItems = InvoiceItem::filterByFakeSale($itemsQuery);
        $allReturnItems = ReturnItem::filterByFakeSale($returnsQuery);
        $grandTotalDiscount = (float) Invoice::getFakeSum($invDiscountQuery, 'discount_amount');

        $salesGrouped = $allInvoiceItems->groupBy('product_id');
        $returnsGrouped = $allReturnItems->groupBy('product_id');
        $allProductIds = $salesGrouped->keys()->concat($returnsGrouped->keys())->unique();

        $summary = [];
        $grandTotalQty = 0;
        $grandTotalReturnQty = 0;
        $grandTotalReturnAmount = 0;
        $grandTotalSaleAmount = 0;
        $grandTotalCostAmount = 0;
        $grandTotalProfit = 0;

        foreach ($allProductIds as $productId) {
            $items = $salesGrouped->get($productId, collect());
            $retItems = $returnsGrouped->get($productId, collect());

            $product = $items->first()?->product ?? $retItems->first()?->product;
            if (!$product) continue;

            $totalQty = (float)$items->sum('main_qty');
            $returnQty = (float)$retItems->sum('main_qty');
            $totalSale = (float)$items->sum('inv_subtotal');
            $returnSale = (float)$retItems->sum('subtotal');
            $totalCost = (float)$items->sum('pur_subtotal');
            $returnCost = (float)$retItems->sum('pur_subtotal');

            $netSale = $totalSale - $returnSale;
            $netCost = $totalCost - $returnCost;
            $totalProfit = $netSale - $netCost;

            $summaryItem = [
                'product_id' => $productId,
                'name' => $product->name,
                'code' => $product->barcode ?: $product->id,
                'return_qty' => $returnQty,
                'return_amount' => $returnSale,
                'total_qty' => $totalQty,
                'total_sale' => $totalSale,
            ];

            if (!$isSalesman) {
                $summaryItem['total_cost'] = $totalCost;
                $summaryItem['total_profit'] = $totalProfit;
            }

            $summary[] = $summaryItem;

            $grandTotalQty += $totalQty;
            $grandTotalReturnQty += $returnQty;
            $grandTotalReturnAmount += $returnSale;
            $grandTotalSaleAmount += $totalSale;
            $grandTotalCostAmount += $totalCost;
            $grandTotalProfit += $totalProfit;
        }

        usort($summary, function($a, $b) {
            return $b['total_sale'] <=> $a['total_sale'];
        });

        $responseData = [
            'success' => true,
            'sdate' => $sdate,
            'edate' => $edate,
            'summary' => $summary,
            'grand_qty' => $grandTotalQty,
            'grand_return_qty' => $grandTotalReturnQty,
            'grand_return_amount' => $grandTotalReturnAmount,
            'grand_sale' => $grandTotalSaleAmount,
            'grand_discount' => $grandTotalDiscount,
            'is_salesman' => $isSalesman,
        ];

        if (!$isSalesman) {
            $responseData['grand_cost'] = $grandTotalCostAmount;
            $responseData['grand_profit'] = $grandTotalProfit;
        }

        return response()->json($responseData);
    }

    /**
     * Printable view for product sales and profit summary
     */
    public function printProductSalesSummary(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $filter = $request->input('filter');

        if ($filter) {
            switch ($filter) {
                case 'Today':
                    $sdate = Carbon::today()->toDateString();
                    $edate = Carbon::today()->toDateString();
                    break;
                case 'Yesterday':
                    $sdate = Carbon::yesterday()->toDateString();
                    $edate = Carbon::yesterday()->toDateString();
                    break;
                case 'This-week':
                    $sdate = Carbon::now()->startOfWeek()->toDateString();
                    $edate = Carbon::now()->endOfWeek()->toDateString();
                    break;
                case 'This-month':
                    $sdate = Carbon::now()->startOfMonth()->toDateString();
                    $edate = Carbon::now()->endOfMonth()->toDateString();
                    break;
                case 'This-year':
                    $sdate = Carbon::now()->startOfYear()->toDateString();
                    $edate = Carbon::now()->endOfYear()->toDateString();
                    break;
                default:
                    $sdate = Carbon::today()->toDateString();
                    $edate = Carbon::today()->toDateString();
                    break;
            }
        } else {
            $sdate = $startDate ? Carbon::parse($startDate)->toDateString() : Carbon::today()->toDateString();
            $edate = $endDate ? Carbon::parse($endDate)->toDateString() : Carbon::today()->toDateString();
        }

        $authUser = auth()->user();
        $isSalesman = $authUser->role && in_array(strtolower(trim($authUser->role->slug)), ['salesman', 'sales-person', 'sales_man', 'staff']);

        $userBranchId = $authUser->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId == 1 ? null : $userBranchId);

        $itemsQuery = InvoiceItem::with(['product'])
            ->whereBetween('date', [$sdate, $edate]);

        $returnsQuery = ReturnItem::with(['product'])
            ->whereBetween('date', [$sdate, $edate]);

        $invDiscountQuery = Invoice::query()->whereBetween('date', [$sdate, $edate]);

        if ($isSalesman) {
            $itemsQuery->whereHas('invoice', fn($q) => $q->where('created_by', $authUser->id));
            $returnsQuery->whereHas('invoice', fn($q) => $q->where('created_by', $authUser->id));
            $invDiscountQuery->where('created_by', $authUser->id);
        } else {
            if ($branchId) {
                $itemsQuery->where('branch_id', $branchId);
                $returnsQuery->where('branch_id', $branchId);
                $invDiscountQuery->where('branch_id', $branchId);
            }
        }

        $allInvoiceItems = InvoiceItem::filterByFakeSale($itemsQuery);
        $allReturnItems = ReturnItem::filterByFakeSale($returnsQuery);
        $grandTotalDiscount = (float) Invoice::getFakeSum($invDiscountQuery, 'discount_amount');

        $salesGrouped = $allInvoiceItems->groupBy('product_id');
        $returnsGrouped = $allReturnItems->groupBy('product_id');
        $allProductIds = $salesGrouped->keys()->concat($returnsGrouped->keys())->unique();

        $summary = [];
        $grandTotalQty = 0;
        $grandTotalReturnQty = 0;
        $grandTotalReturnAmount = 0;
        $grandTotalSaleAmount = 0;
        $grandTotalCostAmount = 0;
        $grandTotalProfit = 0;

        foreach ($allProductIds as $productId) {
            $items = $salesGrouped->get($productId, collect());
            $retItems = $returnsGrouped->get($productId, collect());

            $product = $items->first()?->product ?? $retItems->first()?->product;
            if (!$product) continue;

            $totalQty = (float)$items->sum('main_qty');
            $returnQty = (float)$retItems->sum('main_qty');
            $totalSale = (float)$items->sum('inv_subtotal');
            $returnSale = (float)$retItems->sum('subtotal');
            $totalCost = (float)$items->sum('pur_subtotal');
            $returnCost = (float)$retItems->sum('pur_subtotal');

            $netSale = $totalSale - $returnSale;
            $netCost = $totalCost - $returnCost;
            $totalProfit = $netSale - $netCost;

            $summary[] = [
                'product_id' => $productId,
                'name' => $product->name,
                'code' => $product->barcode ?: $product->id,
                'return_qty' => $returnQty,
                'return_amount' => $returnSale,
                'total_qty' => $totalQty,
                'total_sale' => $totalSale,
                'total_cost' => $totalCost,
                'total_profit' => $totalProfit,
            ];

            $grandTotalQty += $totalQty;
            $grandTotalReturnQty += $returnQty;
            $grandTotalReturnAmount += $returnSale;
            $grandTotalSaleAmount += $totalSale;
            $grandTotalCostAmount += $totalCost;
            $grandTotalProfit += $totalProfit;
        }

        usort($summary, function($a, $b) {
            return $b['total_sale'] <=> $a['total_sale'];
        });

        $branch = $branchId ? \App\Models\Branch::find($branchId) : null;

        return view('backend.pages.dashboard.summary_print', compact(
            'summary', 'sdate', 'edate', 
            'grandTotalQty', 'grandTotalReturnQty', 'grandTotalReturnAmount',
            'grandTotalSaleAmount', 'grandTotalCostAmount', 'grandTotalProfit', 
            'grandTotalDiscount', 'branch', 'isSalesman', 'authUser'
        ));
    }

    /**
     * Download or stream PDF for product sales and profit summary
     */
    public function downloadProductSalesSummaryPDF(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $filter = $request->input('filter');

        if ($filter) {
            switch ($filter) {
                case 'Today':
                    $sdate = Carbon::today()->toDateString();
                    $edate = Carbon::today()->toDateString();
                    break;
                case 'Yesterday':
                    $sdate = Carbon::yesterday()->toDateString();
                    $edate = Carbon::yesterday()->toDateString();
                    break;
                case 'This-week':
                    $sdate = Carbon::now()->startOfWeek()->toDateString();
                    $edate = Carbon::now()->endOfWeek()->toDateString();
                    break;
                case 'This-month':
                    $sdate = Carbon::now()->startOfMonth()->toDateString();
                    $edate = Carbon::now()->endOfMonth()->toDateString();
                    break;
                case 'This-year':
                    $sdate = Carbon::now()->startOfYear()->toDateString();
                    $edate = Carbon::now()->endOfYear()->toDateString();
                    break;
                default:
                    $sdate = Carbon::today()->toDateString();
                    $edate = Carbon::today()->toDateString();
                    break;
            }
        } else {
            $sdate = $startDate ? Carbon::parse($startDate)->toDateString() : Carbon::today()->toDateString();
            $edate = $endDate ? Carbon::parse($endDate)->toDateString() : Carbon::today()->toDateString();
        }

        $authUser = auth()->user();
        $isSalesman = $authUser->role && in_array(strtolower(trim($authUser->role->slug)), ['salesman', 'sales-person', 'sales_man', 'staff']);

        $userBranchId = $authUser->branch_id;
        $filterBranchId = session('branch_filter_id', null);
        $branchId = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId == 1 ? null : $userBranchId);

        $itemsQuery = InvoiceItem::with(['product'])
            ->whereBetween('date', [$sdate, $edate]);

        $returnsQuery = ReturnItem::with(['product'])
            ->whereBetween('date', [$sdate, $edate]);

        $invDiscountQuery = Invoice::query()->whereBetween('date', [$sdate, $edate]);

        if ($isSalesman) {
            $itemsQuery->whereHas('invoice', fn($q) => $q->where('created_by', $authUser->id));
            $returnsQuery->whereHas('invoice', fn($q) => $q->where('created_by', $authUser->id));
            $invDiscountQuery->where('created_by', $authUser->id);
        } else {
            if ($branchId) {
                $itemsQuery->where('branch_id', $branchId);
                $returnsQuery->where('branch_id', $branchId);
                $invDiscountQuery->where('branch_id', $branchId);
            }
        }

        $allInvoiceItems = InvoiceItem::filterByFakeSale($itemsQuery);
        $allReturnItems = ReturnItem::filterByFakeSale($returnsQuery);
        $grandTotalDiscount = (float) Invoice::getFakeSum($invDiscountQuery, 'discount_amount');

        $salesGrouped = $allInvoiceItems->groupBy('product_id');
        $returnsGrouped = $allReturnItems->groupBy('product_id');
        $allProductIds = $salesGrouped->keys()->concat($returnsGrouped->keys())->unique();

        $summary = [];
        $grandTotalQty = 0;
        $grandTotalReturnQty = 0;
        $grandTotalReturnAmount = 0;
        $grandTotalSaleAmount = 0;
        $grandTotalCostAmount = 0;
        $grandTotalProfit = 0;

        foreach ($allProductIds as $productId) {
            $items = $salesGrouped->get($productId, collect());
            $retItems = $returnsGrouped->get($productId, collect());

            $product = $items->first()?->product ?? $retItems->first()?->product;
            if (!$product) continue;

            $totalQty = (float)$items->sum('main_qty');
            $returnQty = (float)$retItems->sum('main_qty');
            $totalSale = (float)$items->sum('inv_subtotal');
            $returnSale = (float)$retItems->sum('subtotal');
            $totalCost = (float)$items->sum('pur_subtotal');
            $returnCost = (float)$retItems->sum('pur_subtotal');

            $netSale = $totalSale - $returnSale;
            $netCost = $totalCost - $returnCost;
            $totalProfit = $netSale - $netCost;

            $summary[] = [
                'product_id' => $productId,
                'name' => $product->name,
                'code' => $product->barcode ?: $product->id,
                'return_qty' => $returnQty,
                'return_amount' => $returnSale,
                'total_qty' => $totalQty,
                'total_sale' => $totalSale,
                'total_cost' => $totalCost,
                'total_profit' => $totalProfit,
            ];

            $grandTotalQty += $totalQty;
            $grandTotalReturnQty += $returnQty;
            $grandTotalReturnAmount += $returnSale;
            $grandTotalSaleAmount += $totalSale;
            $grandTotalCostAmount += $totalCost;
            $grandTotalProfit += $totalProfit;
        }

        usort($summary, function($a, $b) {
            return $b['total_sale'] <=> $a['total_sale'];
        });

        $branch = $branchId ? \App\Models\Branch::find($branchId) : null;

        $pdf = Pdf::loadView('backend.pages.dashboard.summary_pdf', compact(
            'summary', 'sdate', 'edate', 
            'grandTotalQty', 'grandTotalReturnQty', 'grandTotalReturnAmount',
            'grandTotalSaleAmount', 'grandTotalCostAmount', 'grandTotalProfit', 
            'grandTotalDiscount', 'branch', 'isSalesman', 'authUser'
        ))->setPaper('a4', 'portrait');

        $fileName = 'sales_summary_' . $sdate . '_to_' . $edate . '.pdf';

        if ($request->has('download')) {
            return $pdf->download($fileName);
        }

        return $pdf->stream($fileName);
    }

    public function today()
    {
        return redirect()->route('dashboard');
    }

}
