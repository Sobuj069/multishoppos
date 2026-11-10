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
use App\Models\BankAccount;
use App\Models\Customer;
use App\Models\ReturnTbl;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $scopedBranchIds = get_scoped_branch_ids();
        $isGlobalSuperAdmin = empty($scopedBranchIds);

        if (!$isGlobalSuperAdmin) {
            $purQ = Purchase::whereIn('branch_id', $scopedBranchIds);
            $data['total_pur_due'] = (clone $purQ)->sum('total_due');
            $total_pur = (clone $purQ)->sum('total_amount');
            $productIds = BranchProduct::whereIn('branch_id', $scopedBranchIds)->pluck('product_id');
            $data['total_product'] = Product::whereIn('id', $productIds)->count();
            $invQ = Invoice::whereIn('branch_id', $scopedBranchIds);
            $data['total_sale_due'] = Invoice::getFakeSum(clone $invQ, 'total_due');
            $total_inv = Invoice::getFakeSum(clone $invQ, 'total_amount');
            $data['total_customer'] = Customer::whereIn('branch_id', $scopedBranchIds)->count();
            $data['total_return_amount'] = ReturnTbl::whereIn('branch_id', $scopedBranchIds)->sum('total_return');
            $data['inv_due'] = Invoice::getFakeSum(Invoice::whereIn('branch_id', $scopedBranchIds)->where('date', date('Y-m-d')), 'total_due');
            $saleCost = InvoiceItem::getFakeSum(InvoiceItem::whereIn('branch_id', $scopedBranchIds), 'inv_subtotal');
            $purchaseCost = InvoiceItem::getFakeSum(InvoiceItem::whereIn('branch_id', $scopedBranchIds), 'pur_subtotal');
            $returns = ReturnItem::whereIn('branch_id', $scopedBranchIds)->get();
            $discount = Invoice::getFakeSum(Invoice::whereIn('branch_id', $scopedBranchIds), 'discount_amount');
            $returnDis = ReturnTbl::whereIn('branch_id', $scopedBranchIds)->sum('discount_amount');
            $returnAmu = ReturnTbl::whereIn('branch_id', $scopedBranchIds)->sum('total_return');
            $data['total_invoice_count'] = Invoice::whereIn('branch_id', $scopedBranchIds)->count();
            $returnSale = ReturnItem::whereIn('branch_id', $scopedBranchIds)->sum('subtotal');
            $returnPur = ReturnItem::whereIn('branch_id', $scopedBranchIds)->sum('pur_subtotal');
        } else {
            $data['total_pur_due'] = Purchase::sum('total_due');
            $total_pur = Purchase::sum('total_amount');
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
            $returnSale = ReturnItem::sum('subtotal');
            $returnPur = ReturnItem::sum('pur_subtotal');
        }

        $data['total_pur_amount'] = max(0, (float)$total_pur);
        $data['total_sale'] = $total_inv;

        $dis = $discount - $returnDis;
        $netSale = $saleCost - $returnSale;
        $netPur = $purchaseCost - $returnPur;
        $totalProfit = $netSale - $netPur;
        $profit = $totalProfit - $dis;
        $sale_amu = $total_inv - $profit;

        $branchIdForStock = (!$isGlobalSuperAdmin && count($scopedBranchIds) === 1) ? $scopedBranchIds[0] : null;

        // Unified High-Performance Stock Metrics (Cached for 180s to maintain superfast response for 50,000+ items)
        $stockCacheKey = 'dashboard_stock_metrics_' . ($isGlobalSuperAdmin ? 'global' : implode('_', $scopedBranchIds));
        $stockMetrics = Cache::remember($stockCacheKey, 180, function() use ($scopedBranchIds, $isGlobalSuperAdmin, $branchIdForStock, $total_inv, $total_pur) {
            if (!$isGlobalSuperAdmin) {
                $productIds = BranchProduct::whereIn('branch_id', $scopedBranchIds)->pluck('product_id');
                $stockProducts = Product::whereIn('id', $productIds)->where('is_service', 0)->with('unit.related_unit')->get();
            } else {
                $stockProducts = Product::where('is_service', 0)->with('unit.related_unit')->get();
            }

            $avail_stock = 0;
            $avail_stock_sale = 0;
            $lowStockList = [];
            $outCount = 0;
            $lowCount = 0;
            $adequateCount = 0;

            foreach ($stockProducts as $product) {
                $fakeStockQty = product_fake_stock_val($product, $branchIdForStock);
                $factor = ($product->unit && $product->unit->related_value) ? (float)$product->unit->related_value : 1;
                if ($factor <= 0) $factor = 1;

                $unitCost = product_purchase_unit_cost($product, $branchIdForStock);
                $sellingPriceUnit = ((float) $product->selling_price) / $factor;

                $avail_stock += $fakeStockQty * $unitCost;
                $avail_stock_sale += $fakeStockQty * $sellingPriceUnit;

                $alertQty = !empty($product->alert_quantity) ? (float)$product->alert_quantity : 5;
                if ($fakeStockQty <= 0) {
                    $outCount++;
                    $product->current_stock_qty = $fakeStockQty;
                    $lowStockList[] = $product;
                } elseif ($fakeStockQty <= $alertQty) {
                    $lowCount++;
                    $product->current_stock_qty = $fakeStockQty;
                    $lowStockList[] = $product;
                } else {
                    $adequateCount++;
                }
            }

            if (($total_inv ?? 0) <= 0 && ($total_pur ?? 0) > 0) {
                $avail_stock = $total_pur;
            }

            usort($lowStockList, fn($a, $b) => $a->current_stock_qty <=> $b->current_stock_qty);

            return [
                'totalPrice' => $avail_stock,
                'available_stock_sale_val' => $avail_stock_sale,
                'low_stock_products' => array_slice($lowStockList, 0, 6),
                'stock_health' => [
                    'adequate' => $adequateCount,
                    'low' => $lowCount,
                    'out' => $outCount,
                ],
            ];
        });

        $data['totalPrice'] = $stockMetrics['totalPrice'];
        $data['available_stock_sale_val'] = $stockMetrics['available_stock_sale_val'];
        $data['low_stock_products'] = $stockMetrics['low_stock_products'];
        $data['stock_health'] = $stockMetrics['stock_health'];

        $items = $this->getDashboardData('Today');
        $branch_id = session('branch_id');

        // Supplementary Dashboard presentation data (maintaining full isolation)
        $suppQ = \App\Models\Supplier::query();
        if (!$isGlobalSuperAdmin) {
            $suppQ->whereIn('branch_id', $scopedBranchIds);
        }
        $data['total_suppliers'] = $suppQ->count();

        $recentInvoicesQ = Invoice::with(['customer', 'branch', 'user']);
        if (!$isGlobalSuperAdmin) {
            $recentInvoicesQ->whereIn('branch_id', $scopedBranchIds);
        }
        $data['recent_invoices'] = $recentInvoicesQ->latest()->take(6)->get();

        $topCustQ = Invoice::select('customer_id', \DB::raw('COUNT(*) as orders_count'), \DB::raw('SUM(total_amount) as total_spent'))
            ->whereNotNull('customer_id')
            ->groupBy('customer_id')
            ->orderBy('orders_count', 'desc')
            ->with('customer');
        if (!$isGlobalSuperAdmin) {
            $topCustQ->whereIn('branch_id', $scopedBranchIds);
        }
        $data['top_customers'] = $topCustQ->take(5)->get();

        $data['top_categories'] = \App\Models\Category::take(5)->get()->map(function($cat) use ($scopedBranchIds, $isGlobalSuperAdmin) {
            $catProductQ = \App\Models\Product::where('category_id', $cat->id);
            if (!$isGlobalSuperAdmin) {
                $pIds = \App\Models\BranchProduct::whereIn('branch_id', $scopedBranchIds)->pluck('product_id');
                $catProductQ->whereIn('id', $pIds);
            }
            $cat->products_count = $catProductQ->count();
            return $cat;
        });

        $baseOnlineQ = Invoice::where('sale_type', 'Online');
        if (!$isGlobalSuperAdmin) {
            $baseOnlineQ->whereIn('branch_id', $scopedBranchIds);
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
            if (!$isGlobalSuperAdmin) {
                $dSaleQ->whereIn('branch_id', $scopedBranchIds);
                $dInvQ->whereIn('branch_id', $scopedBranchIds);
            }
            $last7DaysSales[] = (float) InvoiceItem::getFakeSum($dSaleQ, 'inv_subtotal');
            $last7DaysOrders[] = (int) $dInvQ->count();
        }
        $data['last7_days_labels'] = $last7DaysLabels;
        $data['last7_days_sales'] = $last7DaysSales;
        $data['last7_days_orders'] = $last7DaysOrders;

        // Monthly Statistics for Analytics Chart
        $currentYear = date('Y');
        $monthlySales = [];
        $monthlyPurchases = [];
        for ($m = 1; $m <= 12; $m++) {
            $mStart = Carbon::create($currentYear, $m, 1)->startOfMonth()->toDateString();
            $mEnd = Carbon::create($currentYear, $m, 1)->endOfMonth()->toDateString();
            $mSaleQ = InvoiceItem::query()->whereBetween('date', [$mStart, $mEnd]);
            $mPurQ = Purchase::query()->whereBetween('date', [$mStart, $mEnd]);
            if (!$isGlobalSuperAdmin) {
                $mSaleQ->whereIn('branch_id', $scopedBranchIds);
                $mPurQ->whereIn('branch_id', $scopedBranchIds);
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
            case '1d':
            case 'today':
                $sdate = Carbon::today()->toDateString();
                $edate = Carbon::today()->toDateString();
                $prevSdate = Carbon::yesterday()->toDateString();
                $prevEdate = Carbon::yesterday()->toDateString();
                break;
            case '2d':
            case 'yesterday':
                $sdate = Carbon::yesterday()->toDateString();
                $edate = Carbon::yesterday()->toDateString();
                $prevSdate = Carbon::yesterday()->subDay()->toDateString();
                $prevEdate = Carbon::yesterday()->subDay()->toDateString();
                break;
            case '7d':
            case '7-days':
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
            case '30d':
            case 'this-month':
                $sdate = Carbon::now()->startOfMonth()->toDateString();
                $edate = Carbon::now()->endOfMonth()->toDateString();
                $prevSdate = Carbon::now()->subMonth()->startOfMonth()->toDateString();
                $prevEdate = Carbon::now()->subMonth()->endOfMonth()->toDateString();
                break;
            case '365d':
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
        $scopedBranchIds = get_scoped_branch_ids();
        $isGlobalSuperAdmin = empty($scopedBranchIds);

        $total_sale_today = 0;
        $totalpurchase = 0;
        $totalExpense = 0;

        $grossSaleQ = InvoiceItem::whereBetween('date', $dateRange);
        $returnSaleQ = ReturnItem::whereBetween('date', $dateRange);
        $purchaseQ = Purchase::whereBetween('date', $dateRange);
        $expenseQ = Expense::whereBetween('date', $dateRange);

        $prevGrossSaleQ = InvoiceItem::whereBetween('date', $prevDateRange);
        $prevReturnSaleQ = ReturnItem::whereBetween('date', $prevDateRange);

        if (!$isGlobalSuperAdmin) {
            $grossSaleQ->whereIn('branch_id', $scopedBranchIds);
            $returnSaleQ->whereIn('branch_id', $scopedBranchIds);
            $purchaseQ->whereIn('branch_id', $scopedBranchIds);
            $expenseQ->whereIn('branch_id', $scopedBranchIds);
            $prevGrossSaleQ->whereIn('branch_id', $scopedBranchIds);
            $prevReturnSaleQ->whereIn('branch_id', $scopedBranchIds);
        }

        $grossSale = InvoiceItem::getFakeSum($grossSaleQ, 'inv_subtotal');
        $returnSale = $returnSaleQ->sum('subtotal');
        $total_sale_today = max(0, $grossSale - $returnSale);
        $totalpurchase = max(0, (float) $purchaseQ->sum('total_amount'));
        $totalExpense = $expenseQ->sum('amount');

        $prevGrossSale = InvoiceItem::getFakeSum($prevGrossSaleQ, 'inv_subtotal');
        $prevReturnSale = $prevReturnSaleQ->sum('subtotal');
        $prev_sale = max(0, $prevGrossSale - $prevReturnSale);

        $prevPurchaseQ = Purchase::whereBetween('date', $prevDateRange);
        $prevExpenseQ = Expense::whereBetween('date', $prevDateRange);
        if (!$isGlobalSuperAdmin) {
            $prevPurchaseQ->whereIn('branch_id', $scopedBranchIds);
            $prevExpenseQ->whereIn('branch_id', $scopedBranchIds);
        }
        $prev_purchase = max(0, (float) $prevPurchaseQ->sum('total_amount'));
        $prev_expense = (float) $prevExpenseQ->sum('amount');

        $profit = $this->calculateProfit($dateRange);
        $prev_profit = $this->calculateProfit($prevDateRange);

        // Orders metrics
        $invQ = Invoice::whereBetween('date', $dateRange);
        $prevInvQ = Invoice::whereBetween('date', $prevDateRange);
        if (!$isGlobalSuperAdmin) {
            $invQ->whereIn('branch_id', $scopedBranchIds);
            $prevInvQ->whereIn('branch_id', $scopedBranchIds);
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
        $purchase_growth = $prev_purchase > 0 ? round((($totalpurchase - $prev_purchase) / $prev_purchase) * 100, 1) : 0;
        $expense_growth = $prev_expense > 0 ? round((($totalExpense - $prev_expense) / $prev_expense) * 100, 1) : 0;

        // Bank & Payment Channel Sales Breakdown for selected date range
        $bankAccounts = BankAccount::where('status', 1)->orderBy('id', 'asc')->get();
        if ($bankAccounts->isEmpty()) {
            $bankAccounts = collect([
                (object)[
                    'id' => 1,
                    'bank_name' => 'Cash in Hand (Default)',
                    'account_number' => 'CASH-001',
                    'status' => 1,
                ]
            ]);
        }

        $bankSalesQ = BankTransaction::whereBetween('date', $dateRange)
            ->where('trans_type', 'deposit')
            ->where(function($q) {
                $q->whereNotNull('invoice_id')
                  ->orWhereNotNull('actual_pay_id')
                  ->orWhereIn('pay_type', ['invpay', 'duepay', 'pos', 'sslcommerz', 'customer_pay']);
            });

        $bankReturnQ = BankTransaction::whereBetween('date', $dateRange)
            ->where('trans_type', 'withdraw')
            ->where(function($q) {
                $q->whereNotNull('return_id')
                  ->orWhere('pay_type', 'rtn_pay');
            });

        if (!$isGlobalSuperAdmin) {
            $bankSalesQ->whereIn('branch_id', $scopedBranchIds);
            $bankReturnQ->whereIn('branch_id', $scopedBranchIds);
        }

        $salesItems = BankTransaction::filterByFakeSale($bankSalesQ);
        $returnItems = BankTransaction::filterByFakeSale($bankReturnQ);

        // Include any accounts that have transactions in this period even if marked inactive
        $txBankIds = $salesItems->pluck('bank_id')->filter()->unique();
        $missingBankIds = $txBankIds->diff($bankAccounts->pluck('id'));
        if ($missingBankIds->isNotEmpty()) {
            $extraAccounts = BankAccount::whereIn('id', $missingBankIds)->get();
            $bankAccounts = $bankAccounts->concat($extraAccounts);
        }

        $totalCollectedAll = 0;
        $bankCollections = [];

        foreach ($bankAccounts as $account) {
            $isCash = ($account->id == 1 || stripos($account->bank_name, 'cash') !== false);

            if ($isCash) {
                $accSales = $salesItems->filter(fn($t) => $t->bank_id == $account->id || empty($t->bank_id));
                $accReturns = $returnItems->filter(fn($t) => $t->bank_id == $account->id || empty($t->bank_id));
            } else {
                $accSales = $salesItems->filter(fn($t) => $t->bank_id == $account->id);
                $accReturns = $returnItems->filter(fn($t) => $t->bank_id == $account->id);
            }

            $depositAmt = (float)$accSales->sum('amount');
            $refundAmt = (float)$accReturns->sum('amount');
            $netSales = max(0, $depositAmt - $refundAmt);
            $invCount = $accSales->pluck('invoice_id')->filter()->unique()->count();
            $totalCollectedAll += $netSales;

            $nameLower = strtolower($account->bank_name);
            $channelType = 'bank';
            $icon = 'fas fa-building-columns';
            $themeColor = '#0284c7';
            $themeBg = 'rgba(2, 132, 199, 0.08)';
            $themeBorder = 'rgba(2, 132, 199, 0.25)';

            if (str_contains($nameLower, 'cash')) {
                $channelType = 'cash';
                $icon = 'fas fa-money-bill-wave';
                $themeColor = '#10b981';
                $themeBg = 'rgba(16, 185, 129, 0.08)';
                $themeBorder = 'rgba(16, 185, 129, 0.25)';
            } elseif (str_contains($nameLower, 'bkash')) {
                $channelType = 'bkash';
                $icon = 'fas fa-mobile-screen-button';
                $themeColor = '#d12053';
                $themeBg = 'rgba(209, 32, 83, 0.08)';
                $themeBorder = 'rgba(209, 32, 83, 0.25)';
            } elseif (str_contains($nameLower, 'nagad')) {
                $channelType = 'nagad';
                $icon = 'fas fa-wallet';
                $themeColor = '#ea580c';
                $themeBg = 'rgba(234, 88, 12, 0.08)';
                $themeBorder = 'rgba(234, 88, 12, 0.25)';
            } elseif (str_contains($nameLower, 'ssl') || str_contains($nameLower, 'gateway') || str_contains($nameLower, 'online')) {
                $channelType = 'gateway';
                $icon = 'fas fa-shield-halved';
                $themeColor = '#6366f1';
                $themeBg = 'rgba(99, 102, 241, 0.08)';
                $themeBorder = 'rgba(99, 102, 241, 0.25)';
            }

            $bankCollections[] = [
                'id'             => $account->id,
                'bank_name'      => $account->bank_name,
                'account_number' => $account->account_number ?? ('A/C-' . $account->id),
                'channel_type'   => $channelType,
                'icon'           => $icon,
                'theme_color'    => $themeColor,
                'theme_bg'       => $themeBg,
                'theme_border'   => $themeBorder,
                'amount'         => $netSales,
                'amount_fmt'     => number_format($netSales, 2),
                'invoices_count' => $invCount,
            ];
        }

        // Consolidate duplicate accounts by channel (e.g. merge multiple cash or SSLCommerz accounts)
        $consolidated = [];
        foreach ($bankCollections as $col) {
            $key = $col['channel_type'] . '_' . strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $col['bank_name']));
            if ($col['channel_type'] === 'cash') {
                $key = 'channel_cash';
                $col['bank_name'] = 'Cash in Hand';
                $col['account_number'] = 'Counter Cash';
            } elseif ($col['channel_type'] === 'gateway') {
                $key = 'channel_gateway';
                $col['bank_name'] = 'SSLCommerz Gateway';
                $col['account_number'] = 'Online / Cards / MFS';
            } elseif ($col['channel_type'] === 'bkash') {
                $key = 'channel_bkash';
                $col['bank_name'] = 'bKash Merchant';
                $col['account_number'] = 'BKASH-001';
            } elseif ($col['channel_type'] === 'nagad') {
                $key = 'channel_nagad';
                $col['bank_name'] = 'Nagad Merchant';
                $col['account_number'] = 'NAGAD-001';
            }

            if (!isset($consolidated[$key])) {
                $consolidated[$key] = $col;
            } else {
                $consolidated[$key]['amount'] += $col['amount'];
                $consolidated[$key]['invoices_count'] += $col['invoices_count'];
                $consolidated[$key]['amount_fmt'] = number_format($consolidated[$key]['amount'], 2);
            }
        }
        $bankCollections = array_values($consolidated);

        // Failsafe: If bank transactions were omitted in legacy data but invoices were directly marked paid
        if ($totalCollectedAll == 0 && (clone $invQ)->sum('total_paid') > 0) {
            $directPaid = (float)(clone $invQ)->sum('total_paid');
            foreach ($bankCollections as &$bCol) {
                if ($bCol['channel_type'] === 'cash' || $bCol['id'] == 1) {
                    $bCol['amount'] = $directPaid;
                    $bCol['amount_fmt'] = number_format($directPaid, 2);
                    $bCol['invoices_count'] = (clone $invQ)->where('total_paid', '>', 0)->count();
                    $totalCollectedAll = $directPaid;
                    break;
                }
            }
            unset($bCol);
        }

        foreach ($bankCollections as &$col) {
            $col['share_pct'] = $totalCollectedAll > 0 ? round(($col['amount'] / $totalCollectedAll) * 100, 1) : 0;
            $col['has_sales'] = ($col['amount'] ?? 0) > 0;
        }
        unset($col);

        // Sort so channels with active sales appear first
        usort($bankCollections, function($a, $b) {
            if ($b['amount'] == $a['amount']) return 0;
            return ($b['amount'] > $a['amount']) ? 1 : -1;
        });

        // Filter active collections (amount > 0) so empty cards do not clutter the dashboard
        $activeBankCollections = array_values(array_filter($bankCollections, fn($c) => ($c['amount'] ?? 0) > 0));

        return [
            'sale'                  => $total_sale_today,
            'purchase'              => $totalpurchase,
            'expense'               => $totalExpense,
            'profit'                => $profit,
            'bank_collections'      => $activeBankCollections,
            'all_bank_collections'  => $bankCollections,
            'total_bank_collected'  => $totalCollectedAll,
            'total_orders'          => $total_orders,
            'prev_orders'           => $prev_orders,
            'orders_growth'         => $orders_growth,
            'prev_sale'             => $prev_sale,
            'revenue_growth'        => $revenue_growth,
            'prev_purchase'         => $prev_purchase,
            'purchase_growth'       => $purchase_growth,
            'prev_expense'          => $prev_expense,
            'expense_growth'        => $expense_growth,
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
        $scopedBranchIds = get_scoped_branch_ids();
        $isGlobalSuperAdmin = empty($scopedBranchIds);

        $saleCostQ = InvoiceItem::whereBetween('date', $dateRange);
        $purchaseCostQ = InvoiceItem::whereBetween('date', $dateRange);
        $returnSaleQ = ReturnItem::whereBetween('date', $dateRange);
        $returnPurQ = ReturnItem::whereBetween('date', $dateRange);
        $discountQ = Invoice::query()->whereBetween('date', $dateRange);
        $returnDisQ = ReturnTbl::whereBetween('date', $dateRange);

        if (!$isGlobalSuperAdmin) {
            $saleCostQ->whereIn('branch_id', $scopedBranchIds);
            $purchaseCostQ->whereIn('branch_id', $scopedBranchIds);
            $returnSaleQ->whereIn('branch_id', $scopedBranchIds);
            $returnPurQ->whereIn('branch_id', $scopedBranchIds);
            $discountQ->whereIn('branch_id', $scopedBranchIds);
            $returnDisQ->whereIn('branch_id', $scopedBranchIds);
        }

        $saleCost = InvoiceItem::getFakeSum($saleCostQ, 'inv_subtotal');
        $purchaseCost = InvoiceItem::getFakeSum($purchaseCostQ, 'pur_subtotal');
        $returnSale = $returnSaleQ->sum('subtotal');
        $returnPur = $returnPurQ->sum('pur_subtotal');
        $discount = Invoice::getFakeSum($discountQ, 'discount_amount');
        $returnDis = $returnDisQ->sum('discount_amount');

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

        $scopedBranchIds = get_scoped_branch_ids();
        $isGlobalSuperAdmin = empty($scopedBranchIds);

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
            if (!$isGlobalSuperAdmin) {
                $itemsQuery->whereIn('branch_id', $scopedBranchIds);
                $returnsQuery->whereIn('branch_id', $scopedBranchIds);
                $invDiscountQuery->whereIn('branch_id', $scopedBranchIds);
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

        $scopedBranchIds = get_scoped_branch_ids();
        $isGlobalSuperAdmin = empty($scopedBranchIds);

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
            if (!$isGlobalSuperAdmin) {
                $itemsQuery->whereIn('branch_id', $scopedBranchIds);
                $returnsQuery->whereIn('branch_id', $scopedBranchIds);
                $invDiscountQuery->whereIn('branch_id', $scopedBranchIds);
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

        $branch = (!$isGlobalSuperAdmin && count($scopedBranchIds) === 1) ? \App\Models\Branch::find($scopedBranchIds[0]) : null;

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

        $scopedBranchIds = get_scoped_branch_ids();
        $isGlobalSuperAdmin = empty($scopedBranchIds);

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
            if (!$isGlobalSuperAdmin) {
                $itemsQuery->whereIn('branch_id', $scopedBranchIds);
                $returnsQuery->whereIn('branch_id', $scopedBranchIds);
                $invDiscountQuery->whereIn('branch_id', $scopedBranchIds);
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

        $branch = (!$isGlobalSuperAdmin && count($scopedBranchIds) === 1) ? \App\Models\Branch::find($scopedBranchIds[0]) : null;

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
