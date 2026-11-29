@extends('backend.layouts.master')
@section('page-title', __('Command Center Dashboard'))

@php
    $userBranchId = auth()->user()->branch_id;
    $filterBranchId = session('branch_filter_id', null);
    $branchIdForQuery = ($userBranchId == 1 && $filterBranchId) ? $filterBranchId : ($userBranchId == 1 ? null : $userBranchId);

    $invoiceQuery = App\Models\Invoice::query();
    $total_return_query = App\Models\ReturnTbl::query();
    $total_purchase_query = App\Models\Purchase::query();
    $return_purchase_query = App\Models\ReturnPurchase::query();
    $baseQuery = App\Models\Invoice::where('sale_type', 'Online');
    $top_selling_query = App\Models\InvoiceItem::select('product_id', \DB::raw('SUM(main_qty) as total_qty'));

    if ($branchIdForQuery) {
        $invoiceQuery->where('branch_id', $branchIdForQuery);
        $total_return_query->where('branch_id', $branchIdForQuery);
        $total_purchase_query->where('branch_id', $branchIdForQuery);
        $return_purchase_query->where('branch_id', $branchIdForQuery);
        $baseQuery->where('branch_id', $branchIdForQuery);
        $top_selling_query->where('branch_id', $branchIdForQuery);
    }

    $total_invoice = App\Models\Invoice::getFakeSum($invoiceQuery, 'total_amount');
    $total_return = $total_return_query->sum('total_return');
    $total_purchase = $total_purchase_query->sum('total_amount');
    $return_purchase = $return_purchase_query->sum('total_return');
    $currency = '৳';

    // Order Summary Counts
    $total_orders_count = (clone $baseQuery)->count();
    $pending_orders_count = (clone $baseQuery)->whereIn('order_status', ['pending', 'in_review', 'hold', 'unknown'])->count();
    $cancelled_orders_count = (clone $baseQuery)->whereIn('order_status', ['cancelled', 'cancelled_approval_pending'])->count();
    $completed_delivered_count = (clone $baseQuery)->whereIn('order_status', ['delivered', 'partial_delivered', 'delivered_approval_pending'])->count();
    $shipped_orders_count = (clone $baseQuery)->whereNotNull('consignment_id')->where('consignment_id', '!=', '')
        ->whereNotIn('order_status', ['pending', 'in_review', 'hold', 'unknown', 'delivered', 'partial_delivered', 'delivered_approval_pending', 'cancelled', 'cancelled_approval_pending', 'returned'])->count();
    $courier_pending_count = (clone $baseQuery)->where('order_status', 'Failed to place order')->count();
    $returned_orders_count = (clone $baseQuery)->where(function($q) {
        $q->where('status', 2)->orWhereIn('order_status', ['returned']);
    })->count();

    // Top Selling Products Query
    $top_selling_products = $top_selling_query->groupBy('product_id')
        ->orderBy('total_qty', 'desc')
        ->limit(6)
        ->with('product')
        ->get();

    // Summary & Operations Financial Data
    $totalSalesVal = (float)($total_sale ?? $total_invoice ?? 0);
    $totalSalesDueVal = (float)($total_sale_due ?? 0);
    $totalPurchaseVal = (float)($total_pur_amount ?? $total_purchase ?? 0);
    $totalPurchaseDueVal = (float)($total_pur_due ?? 0);
    $stockCostVal = (float)($totalPrice ?? 0);
    $stockSaleVal = (float)($available_stock_sale_val ?? 0);
    $salesReturnVal = (float)($total_return_amount ?? 0);
    $invoicesCountVal = (int)($total_invoice_count ?? 0);
    $productsCountVal = (int)($total_product ?? 0);
    $customersCountVal = (int)($total_customer ?? 0);

    // Calculated Executive Insights
    $salesCollectedVal = max(0, $totalSalesVal - $totalSalesDueVal);
    $salesCollectionRate = $totalSalesVal > 0 ? round(($salesCollectedVal / $totalSalesVal) * 100, 1) : 0;
    $salesDueRate = $totalSalesVal > 0 ? round(($totalSalesDueVal / $totalSalesVal) * 100, 1) : 0;

    $purchasePaidVal = max(0, $totalPurchaseVal - $totalPurchaseDueVal);
    $purchasePaidRate = $totalPurchaseVal > 0 ? round(($purchasePaidVal / $totalPurchaseVal) * 100, 1) : 0;
    $purchaseDueRate = $totalPurchaseVal > 0 ? round(($totalPurchaseDueVal / $totalPurchaseVal) * 100, 1) : 0;

    $potentialStockProfit = max(0, $stockSaleVal - $stockCostVal);
    $stockMarkupRate = $stockCostVal > 0 ? round(($potentialStockProfit / $stockCostVal) * 100, 1) : 0;

    $aovVal = $invoicesCountVal > 0 ? round($totalSalesVal / $invoicesCountVal, 0) : 0;
    $returnRate = $totalSalesVal > 0 ? round(($salesReturnVal / $totalSalesVal) * 100, 1) : 0;

    // Delivery Success Rate
    $delRate = $total_orders_count > 0 ? round(($completed_delivered_count / $total_orders_count) * 100, 1) : 95.5;

    // JSON chart data
    $statusCounts = $data['status_counts'] ?? ['approved' => 0, 'processing' => 0, 'delivered' => 0, 'cancelled' => 0];
    $sourcesData = $data['sources'] ?? ['web' => 0, 'pos' => 0];
    $monthlySalesData = $monthly_sales ?? array_fill(0, 12, 0);
    $monthlyPurchasesData = $monthly_purchases ?? array_fill(0, 12, 0);

    $last7DaysLabelsData = $last7_days_labels ?? ['Day 1', 'Day 2', 'Day 3', 'Day 4', 'Day 5', 'Day 6', 'Day 7'];
    $last7DaysSalesData = $last7_days_sales ?? [0, 0, 0, 0, 0, 0, 0];
    $last7DaysOrdersData = $last7_days_orders ?? [0, 0, 0, 0, 0, 0, 0];
    $stockHealthData = $stock_health ?? ['adequate' => 0, 'low' => 0, 'out' => 0];

    $topCustLabels = [];
    $topCustSpends = [];
    if (!empty($top_customers)) {
        foreach ($top_customers as $tc) {
            $topCustLabels[] = $tc->customer->name ?? ('Customer #'.$tc->customer_id);
            $topCustSpends[] = (float)($tc->total_spent ?? 0);
        }
    }
    if (empty($topCustLabels)) {
        $topCustLabels = ['No Data'];
        $topCustSpends = [0];
    }

    $topCatLabels = [];
    $topCatCounts = [];
    if (!empty($top_categories)) {
        foreach ($top_categories as $cat) {
            $topCatLabels[] = $cat->name ?? 'Category';
            $topCatCounts[] = (int)($cat->products_count ?? 0);
        }
    }
    if (empty($topCatLabels)) {
        $topCatLabels = ['General'];
        $topCatCounts = [0];
    }
@endphp

@push('css')
<style>
    /* ==========================================================================
       COMPLETE ECOMDRIVE COMMAND CENTER & BUSINESS INTELLIGENCE
       ========================================================================== */
    :root {
        --cc-brand-orange: #872c00;
        --cc-accent-orange: #ff6b00;
        --cc-orange-hover: #9e3602;
        --cc-orange-light: #fff7ed;
        --cc-emerald: #10b981;
        --cc-emerald-light: #ecfdf5;
        --cc-bg-card: #ffffff;
        --cc-border: #d8e0e8;
        --cc-text-dark: #0f172a;
        --cc-text-muted: #475569;
        --cc-subnav-bg: #f5f7fa;
    }

    .dark-theme {
        --cc-brand-orange: #ff6b00;
        --cc-accent-orange: #ff8c3a;
        --cc-orange-hover: #872c00;
        --cc-orange-light: rgba(255, 107, 0, 0.12);
        --cc-emerald: #10b981;
        --cc-emerald-light: rgba(16, 185, 129, 0.15);
        --cc-bg-card: #181c24;
        --cc-border: #2c3445;
        --cc-text-dark: #f8fafc;
        --cc-text-muted: #94a3b8;
        --cc-subnav-bg: #14181f;
    }

    .cc-dashboard-wrapper {
        color: var(--cc-text-dark);
        padding-bottom: 2.5rem;
    }

    /* Flush Sub-Header Command Strip (Zoho Books / Vyapar White Bar) */
    .cc-command-strip {
        background: #ffffff;
        border: none;
        border-bottom: 1px solid #d8e0e8;
        border-radius: 0;
        padding: 0 20px;
        margin: 0 -20px 1.15rem -20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }
    .dark-theme .cc-command-strip {
        background: #181c24;
        border-bottom-color: #2c3445;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.35);
    }
    .cc-nav-tabs {
        display: flex !important;
        flex-wrap: nowrap !important;
        align-items: center;
        gap: 2px;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
        touch-action: pan-x !important;
        padding: 0;
        margin: 0;
        list-style: none !important;
        max-width: 100%;
        scrollbar-width: thin;
        scrollbar-color: var(--cc-border) transparent;
    }
    .cc-nav-tabs::-webkit-scrollbar { height: 4px; }
    .cc-nav-tabs::-webkit-scrollbar-thumb { background: var(--cc-border); border-radius: 4px; }
    .cc-nav-tabs li {
        flex-shrink: 0 !important;
        list-style: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    .cc-nav-tab-btn {
        font-size: 0.79rem;
        font-weight: 600;
        color: #475569;
        background: transparent;
        border: none;
        border-bottom: 2.5px solid transparent;
        padding: 11px 13px;
        border-radius: 0;
        cursor: pointer;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
        transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        user-select: none;
    }
    .cc-nav-tab-btn:hover { color: #0f172a; background: #f8fafc; }
    .dark-theme .cc-nav-tab-btn { color: #94a3b8; }
    .dark-theme .cc-nav-tab-btn:hover { background: rgba(255, 107, 0, 0.12); color: #ffffff; }
    .cc-nav-tab-btn.active {
        background: #f1f5f9;
        color: #0f172a !important;
        font-weight: 700;
        border: none;
        border-bottom: 2.5px solid #872c00;
        border-radius: 0;
        box-shadow: none;
    }
    .cc-nav-tab-btn.active i { color: #872c00; }
    .dark-theme .cc-nav-tab-btn.active {
        background: rgba(255, 107, 0, 0.14);
        border: none;
        border-bottom: 2.5px solid #ff6b00;
        color: #ffffff !important;
        box-shadow: none;
    }
    .dark-theme .cc-nav-tab-btn.active i { color: #ff8c3a; }

    .cc-strip-controls { display: flex; align-items: center; gap: 8px; flex-shrink: 0; padding: 6px 0; }

    .cc-perm-btn {
        background: #fffbeb;
        color: #92400e !important;
        border: 1px solid #fde68a;
        border-radius: 6px;
        font-size: 0.74rem;
        font-weight: 700;
        padding: 5px 10px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        text-decoration: none !important;
        white-space: nowrap;
        transition: background-color 0.18s ease, border-color 0.18s ease;
    }
    .cc-perm-btn:hover {
        background: #fef3c7;
        border-color: #fcd34d;
        color: #78350f !important;
    }
    .dark-theme .cc-perm-btn {
        background: rgba(245, 158, 11, 0.14);
        color: #fbbf24 !important;
        border-color: rgba(245, 158, 11, 0.3);
    }

    .cc-filter-dropdown-box {
        display: inline-flex; align-items: center; gap: 6px;
        background: #ffffff; border: 1px solid #cbd5e1;
        border-radius: 6px; padding: 4px 10px; font-size: 0.78rem; font-weight: 700;
        height: 32px;
    }
    .dark-theme .cc-filter-dropdown-box { background: #1e2430; border-color: var(--cc-border); }
    .cc-filter-select,
    body:not(.dark-theme) select.cc-filter-select,
    body.dark-theme select.cc-filter-select {
        background: transparent !important;
        background-color: transparent !important;
        border: none !important;
        border-radius: 0 !important;
        padding: 0 2px !important;
        margin: 0 !important;
        outline: none !important;
        box-shadow: none !important;
        font-size: 0.78rem !important;
        font-weight: 700 !important;
        color: var(--cc-text-dark) !important;
        cursor: pointer;
        height: auto !important;
    }
    .cc-filter-select:focus,
    body:not(.dark-theme) select.cc-filter-select:focus,
    body.dark-theme select.cc-filter-select:focus {
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
    }
    .dark-theme .cc-filter-select option { background: #14181f; color: #ffffff; }

    /* ==========================================================================
       BANK & PAYMENT CHANNEL SALES LEDGER CARD (#f5f7fa Table Style)
       ========================================================================== */
    .bank-collections-card {
        background: var(--cc-bg-card);
        border: 1px solid var(--cc-border);
        border-radius: 8px;
        padding: 0;
        overflow: hidden;
        margin-bottom: 1.25rem;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }
    .dark-theme .bank-collections-card {
        background: #181c24;
        border-color: #2c3445;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
    }
    .bank-collections-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        background: #f5f7fa;
        margin-bottom: 0;
        padding: 12px 16px;
        border-bottom: 1px solid #d8e0e8;
        gap: 10px;
    }
    .dark-theme .bank-collections-header {
        background: #14181f;
        border-bottom-color: #2c3445;
    }
    .bank-collections-title {
        font-size: 0.88rem;
        font-weight: 800;
        color: var(--cc-text-dark);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .bank-header-icon {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        background: #e2e8f0;
        border: 1px solid #cbd5e1;
        color: #14181f;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
    }
    .dark-theme .bank-header-icon {
        background: #1e2430;
        border-color: #2c3445;
        color: #dfb76c;
    }
    .bank-subtitle-pill {
        font-size: 0.7rem;
        font-weight: 600;
        color: #475569;
        background: #ffffff;
        border: 1px solid #d8e0e8;
        padding: 2px 8px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
    }
    .dark-theme .bank-subtitle-pill {
        background: #1e2430;
        border-color: #2c3445;
        color: #cbd5e1;
    }
    .bank-header-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: nowrap;
    }
    .bank-total-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 6px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #047857;
        font-size: 0.76rem;
        white-space: nowrap;
    }
    .dark-theme .bank-total-badge {
        background: rgba(16, 185, 129, 0.15);
        border-color: rgba(16, 185, 129, 0.3);
        color: #34d399;
    }
    .bank-total-label {
        font-weight: 600;
        color: #047857;
    }
    .dark-theme .bank-total-label {
        color: #6ee7b7;
    }
    .bank-total-val {
        font-weight: 800;
        letter-spacing: -0.2px;
        font-variant-numeric: tabular-nums;
    }
    .btn-bank-quicklink {
        width: 30px;
        height: 30px;
        border-radius: 6px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #1e293b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .btn-bank-quicklink:hover {
        background: #14181f;
        border-color: #14181f;
        color: #ffffff;
    }
    .dark-theme .btn-bank-quicklink {
        background: #1e2430;
        border-color: #2c3445;
        color: #cbd5e1;
    }
    .dark-theme .btn-bank-quicklink:hover {
        background: #872c00;
        border-color: #9a3412;
        color: #ffffff;
    }
    .btn-toggle-all-banks {
        font-size: 0.72rem;
        font-weight: 700;
        color: #1e293b;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 4px 9px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .btn-toggle-all-banks:hover {
        background: #14181f;
        border-color: #14181f;
        color: #ffffff;
    }
    .dark-theme .btn-toggle-all-banks {
        background: #1e2430;
        border-color: #2c3445;
        color: #cbd5e1;
    }
    .dark-theme .btn-toggle-all-banks:hover {
        background: #872c00;
        border-color: #9a3412;
        color: #ffffff;
    }

    /* Structured Table-Style Ledger List */
    .bank-channel-grid {
        display: grid;
        grid-template-columns: 1fr !important;
        gap: 0 !important;
    }
    .bank-ledger-thead {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 7px 16px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        font-size: 0.69rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        color: #64748b;
    }
    .dark-theme .bank-ledger-thead {
        background: #14181f;
        border-bottom-color: #2c3445;
        color: #94a3b8;
    }
    .bank-channel-item {
        border: none;
        border-bottom: 1px solid #e2e8f0;
        border-radius: 0;
        padding: 11px 16px;
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        transition: background-color 0.15s ease;
        position: relative;
        min-height: auto;
        background: #ffffff !important;
    }
    .bank-channel-item:last-child {
        border-bottom: none;
    }
    .bank-channel-item:hover {
        background: #f8fafc !important;
        transform: none;
        box-shadow: none;
    }
    .dark-theme .bank-channel-item {
        background: #181c24 !important;
        border-bottom-color: #2c3445;
    }
    .dark-theme .bank-channel-item:hover {
        background: #232a38 !important;
    }
    .bank-ledger-left {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
        flex: 1;
    }
    .bank-ledger-right {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }
    .bank-channel-icon {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        flex-shrink: 0;
        border: 1px solid rgba(15, 23, 42, 0.08);
    }
    .bank-channel-badge {
        font-size: 0.7rem;
        font-weight: 700;
        color: #475569;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 2px 7px;
        border-radius: 4px;
        line-height: 1.2;
    }
    .dark-theme .bank-channel-badge {
        background: #1e2430;
        color: #cbd5e1;
        border-color: #2c3445;
    }
    .bank-channel-body {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }
    .bank-channel-name {
        font-size: 0.83rem;
        font-weight: 700;
        color: var(--cc-text-dark);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.25;
    }
    .bank-channel-acc {
        font-size: 0.72rem;
        font-weight: 500;
        color: var(--cc-text-muted);
        margin-top: 2px;
        margin-bottom: 0;
        letter-spacing: 0.1px;
    }
    .bank-channel-amount {
        font-size: 0.94rem;
        font-weight: 800;
        letter-spacing: -0.2px;
        line-height: 1.2;
        margin-bottom: 0;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }
    .bank-active-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #10b981;
        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
        display: inline-block;
        flex-shrink: 0;
    }
    .bank-empty-ledger {
        padding: 22px 16px;
        text-align: center;
        color: #64748b;
        font-size: 0.84rem;
        font-weight: 500;
        background: var(--cc-bg-card);
    }
    .dark-theme .bank-empty-ledger {
        color: #94a3b8;
    }

    @media (max-width: 576px) {
        .bank-collections-card {
            padding: 0 !important;
            margin-bottom: 0.85rem !important;
        }
        .bank-collections-header {
            padding: 10px 12px !important;
            gap: 8px !important;
        }
        .bank-header-actions {
            width: 100%;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 6px;
        }
        .bank-channel-grid {
            grid-template-columns: 1fr !important;
            gap: 0 !important;
        }
        .bank-ledger-thead {
            padding: 6px 12px !important;
        }
        .bank-channel-item {
            padding: 10px 12px !important;
            min-height: auto !important;
        }
        .bank-channel-amount {
            font-size: 0.88rem !important;
        }
        .bank-channel-name {
            font-size: 0.78rem !important;
        }
    }

    /* ==========================================================================
       bKash / Nagad Style Core Services & Quick Navigation Grid
       ========================================================================== */
    .bkash-services-card {
        background: var(--cc-bg-card);
        border: 1px solid var(--cc-border);
        border-radius: 8px;
        padding: 16px 18px;
        margin-bottom: 1.25rem;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }
    .dark-theme .bkash-services-card {
        background: #181c24;
        border-color: #2c3445;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
    }
    .bkash-services-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--cc-border);
    }
    .bkash-services-title {
        font-size: 0.88rem;
        font-weight: 800;
        color: var(--cc-text-dark);
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
    }
    .bkash-services-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 12px 8px;
    }
    .bkash-service-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-decoration: none !important;
        padding: 8px 4px;
        border-radius: 12px;
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        cursor: pointer;
        position: relative;
    }
    .bkash-service-item:hover {
        transform: translateY(-3px);
        background: rgba(135, 44, 0, 0.04);
    }
    .dark-theme .bkash-service-item:hover {
        background: rgba(255, 107, 0, 0.1);
    }
    .bkash-icon-circle {
        width: 50px;
        height: 50px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 7px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.04);
        border: 1px solid transparent;
        transition: all 0.25s ease;
        flex-shrink: 0;
    }
    .bkash-service-item:hover .bkash-icon-circle {
        transform: scale(1.08);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
    }
    .bkash-icon-circle svg {
        width: 23px;
        height: 23px;
        transition: transform 0.2s ease;
    }
    .bkash-service-label {
        font-size: 0.74rem;
        font-weight: 700;
        color: var(--cc-text-dark);
        text-align: center;
        line-height: 1.2;
        max-width: 90px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Color variations for bKash style icons */
    .bk-icon-orange  { background: #fff7ed; border-color: #ffedd5; color: #872c00; }
    .bk-icon-blue    { background: #eff6ff; border-color: #dbeafe; color: #2563eb; }
    .bk-icon-emerald { background: #ecfdf5; border-color: #d1fae5; color: #059669; }
    .bk-icon-amber   { background: #fef3c7; border-color: #fde68a; color: #d97706; }
    .bk-icon-purple  { background: #faf5ff; border-color: #f3e8ff; color: #7c3aed; }
    .bk-icon-cyan    { background: #ecfeff; border-color: #cffafe; color: #0891b2; }
    .bk-icon-indigo  { background: #eef2ff; border-color: #e0e7ff; color: #4f46e5; }
    .bk-icon-rose    { background: #fff1f2; border-color: #ffe4e6; color: #e11d48; }
    .bk-icon-slate   { background: #f8fafc; border-color: #e2e8f0; color: #334155; }
    .bk-icon-teal    { background: #f0fdfa; border-color: #ccfbf1; color: #0d9488; }
    .bk-icon-red     { background: #fef2f2; border-color: #fee2e2; color: #dc2626; }
    .bk-icon-violet  { background: #f5f3ff; border-color: #ede9fe; color: #6d28d9; }

    .dark-theme .bk-icon-orange  { background: rgba(255, 107, 0, 0.16); border-color: rgba(255, 107, 0, 0.3); color: #ff8c3a; }
    .dark-theme .bk-icon-blue    { background: rgba(37, 99, 235, 0.16); border-color: rgba(37, 99, 235, 0.3); color: #60a5fa; }
    .dark-theme .bk-icon-emerald { background: rgba(16, 185, 129, 0.16); border-color: rgba(16, 185, 129, 0.3); color: #34d399; }
    .dark-theme .bk-icon-amber   { background: rgba(245, 158, 11, 0.16); border-color: rgba(245, 158, 11, 0.3); color: #fbbf24; }
    .dark-theme .bk-icon-purple  { background: rgba(124, 58, 237, 0.16); border-color: rgba(124, 58, 237, 0.3); color: #a78bfa; }
    .dark-theme .bk-icon-cyan    { background: rgba(8, 145, 178, 0.16); border-color: rgba(8, 145, 178, 0.3); color: #22d3ee; }
    .dark-theme .bk-icon-indigo  { background: rgba(79, 70, 229, 0.16); border-color: rgba(79, 70, 229, 0.3); color: #818cf8; }
    .dark-theme .bk-icon-rose    { background: rgba(225, 29, 72, 0.16); border-color: rgba(225, 29, 72, 0.3); color: #fb7185; }
    .dark-theme .bk-icon-slate   { background: rgba(148, 163, 184, 0.16); border-color: rgba(148, 163, 184, 0.3); color: #cbd5e1; }
    .dark-theme .bk-icon-teal    { background: rgba(13, 148, 136, 0.16); border-color: rgba(13, 148, 136, 0.3); color: #2dd4bf; }
    .dark-theme .bk-icon-red     { background: rgba(220, 38, 38, 0.16); border-color: rgba(220, 38, 38, 0.3); color: #f87171; }
    .dark-theme .bk-icon-violet  { background: rgba(109, 40, 217, 0.16); border-color: rgba(109, 40, 217, 0.3); color: #c4b5fd; }

    @media (max-width: 991.98px) {
        .bkash-services-grid {
            grid-template-columns: repeat(4, 1fr) !important;
            gap: 10px 6px;
        }
        .bkash-icon-circle {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            margin-bottom: 6px;
        }
        .bkash-icon-circle svg {
            width: 21px;
            height: 21px;
        }
        .bkash-service-label {
            font-size: 0.68rem;
        }
    }
    @media (max-width: 575.98px) {
        .bkash-services-card {
            padding: 14px 10px !important;
            border-radius: 14px !important;
            margin-bottom: 0.85rem !important;
        }
        .bkash-services-grid {
            grid-template-columns: repeat(4, 1fr) !important;
            gap: 10px 4px !important;
        }
        .bkash-icon-circle {
            width: 45px !important;
            height: 45px !important;
            border-radius: 13px !important;
            margin-bottom: 4px !important;
        }
        .bkash-icon-circle svg {
            width: 20px !important;
            height: 20px !important;
        }
        .bkash-service-label {
            font-size: 0.66rem !important;
            max-width: 74px !important;
        }
    }

    .btn-dash-refresh {
        width: 32px; height: 32px; border-radius: 6px;
        background: #ffffff; border: 1px solid #cbd5e1;
        color: #475569; display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.85rem; cursor: pointer; transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }
    .dark-theme .btn-dash-refresh { background: #1e2430; border-color: var(--cc-border); color: #cbd5e1; }
    .btn-dash-refresh:hover { background: #f1f5f9; border-color: #94a3b8; color: #0f172a; transform: none; }
    .dark-theme .btn-dash-refresh:hover { background: #872c00; border-color: #ff6b00; color: #ffffff; }

    /* Executive Identity Strip */
    .exec-pulse-card {
        background: #ffffff; border: 1px solid var(--cc-border);
        border-radius: 14px; padding: 1.1rem 1.25rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        position: relative; overflow: hidden;
    }
    .dark-theme .exec-pulse-card { background: #181c24; border-color: #2c3445; }
    .exec-avatar-ring { position: relative; flex-shrink: 0; }
    .exec-avatar-inner {
        width: 44px; height: 44px; border-radius: 12px;
        background: #872c00;
        color: #ffffff; display: flex; align-items: center; justify-content: center;
        font-size: 1.25rem; box-shadow: 0 3px 10px rgba(135, 44, 0, 0.3);
    }
    .exec-online-ping {
        position: absolute; bottom: -2px; right: -2px;
        width: 12px; height: 12px; border-radius: 50%;
        background: #10b981; border: 2px solid #ffffff;
    }
    .dark-theme .exec-online-ping { border-color: #181c24; }
    .exec-greeting-chip {
        font-size: 0.7rem; font-weight: 800; text-transform: uppercase;
        color: #872c00; background: #fff7ed; padding: 0.15rem 0.5rem;
        border-radius: 6px; border: 1px solid #fed7aa;
    }
    .dark-theme .exec-greeting-chip { background: rgba(255, 107, 0, 0.15); color: #ff8c3a; border-color: rgba(255, 107, 0, 0.3); }
    .exec-title { font-size: 1.2rem; font-weight: 800; color: var(--cc-text-dark); letter-spacing: -0.3px; }
    .btn-exec-pos-launch {
        display: flex; align-items: center; justify-content: space-between;
        background: #872c00 !important;
        color: #ffffff !important; padding: 0.65rem 1.1rem; border-radius: 12px;
        text-decoration: none !important; box-shadow: 0 3px 12px rgba(135, 44, 0, 0.3);
        transition: all 0.25s ease;
    }
    .btn-exec-pos-launch:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(135, 44, 0, 0.45); background: #702400 !important; }

    /* 4-Tier KPI Cards */
    .cc-kpi-card {
        background: var(--cc-bg-card); border: 1px solid var(--cc-border);
        border-radius: 14px; padding: 1.15rem 1.25rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        height: 100%; display: flex; flex-direction: column; justify-content: space-between;
    }
    .cc-kpi-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(135, 44, 0, 0.08); border-color: #fed7aa; }
    .dark-theme .cc-kpi-card:hover { border-color: #872c00; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5); }
    .kpi-card-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.4rem; }
    .kpi-card-title { font-size: 0.82rem; font-weight: 700; color: var(--cc-text-muted); }
    .kpi-mini-period-select {
        font-size: 0.72rem; font-weight: 700; color: var(--cc-text-muted);
        background: var(--cc-subnav-bg); border: 1px solid var(--cc-border);
        border-radius: 6px; padding: 2px 6px; outline: none; cursor: pointer;
    }
    .dark-theme .kpi-mini-period-select { background: #231913; color: #cbd5e1; }
    .kpi-metric-val { font-size: 1.6rem; font-weight: 900; color: var(--cc-text-dark); letter-spacing: -0.5px; line-height: 1.15; margin: 0.35rem 0 0.65rem 0; }
    .kpi-growth-row { display: flex; align-items: center; gap: 8px; font-size: 0.74rem; font-weight: 600; }
    .kpi-growth-pill { display: inline-flex; align-items: center; gap: 4px; padding: 2px 8px; border-radius: 6px; font-size: 0.72rem; font-weight: 800; }
    .kpi-growth-pill.positive { background: var(--cc-emerald-light); color: #047857; border: 1px solid #a7f3d0; }
    .dark-theme .kpi-growth-pill.positive { background: rgba(16, 185, 129, 0.2); color: #34d399; border-color: rgba(16, 185, 129, 0.35); }

    /* 4-Tier Colorful KPI Cards */
    .cc-kpi-card.cc-kpi-sale {
        background: linear-gradient(135deg, #059669 0%, #065f46 100%) !important;
        border: 1px solid #047857 !important;
        box-shadow: 0 6px 18px rgba(5, 150, 105, 0.28) !important;
    }
    .cc-kpi-card.cc-kpi-sale .kpi-card-title { color: rgba(255, 255, 255, 0.92) !important; }
    .cc-kpi-card.cc-kpi-sale .kpi-card-title i { color: #a7f3d0 !important; }
    .cc-kpi-card.cc-kpi-sale .kpi-metric-val { color: #ffffff !important; }
    .cc-kpi-card.cc-kpi-sale .kpi-growth-pill { background: rgba(255, 255, 255, 0.2) !important; color: #ffffff !important; border: 1px solid rgba(255, 255, 255, 0.34) !important; box-shadow: none; }
    .cc-kpi-card.cc-kpi-sale .kpi-prev-text { color: rgba(255, 255, 255, 0.85) !important; }
    .cc-kpi-card.cc-kpi-sale:hover { transform: translateY(-3px) !important; box-shadow: 0 10px 26px rgba(5, 150, 105, 0.4) !important; border-color: #10b981 !important; }

    .cc-kpi-card.cc-kpi-purchase {
        background: linear-gradient(135deg, #2563eb 0%, #1e3a8a 100%) !important;
        border: 1px solid #1d4ed8 !important;
        box-shadow: 0 6px 18px rgba(37, 99, 235, 0.28) !important;
    }
    .cc-kpi-card.cc-kpi-purchase .kpi-card-title { color: rgba(255, 255, 255, 0.92) !important; }
    .cc-kpi-card.cc-kpi-purchase .kpi-card-title i { color: #bfdbfe !important; }
    .cc-kpi-card.cc-kpi-purchase .kpi-metric-val { color: #ffffff !important; }
    .cc-kpi-card.cc-kpi-purchase .kpi-growth-pill { background: rgba(255, 255, 255, 0.2) !important; color: #ffffff !important; border: 1px solid rgba(255, 255, 255, 0.34) !important; box-shadow: none; }
    .cc-kpi-card.cc-kpi-purchase .kpi-prev-text { color: rgba(255, 255, 255, 0.85) !important; }
    .cc-kpi-card.cc-kpi-purchase:hover { transform: translateY(-3px) !important; box-shadow: 0 10px 26px rgba(37, 99, 235, 0.4) !important; border-color: #3b82f6 !important; }

    .cc-kpi-card.cc-kpi-expense {
        background: linear-gradient(135deg, #e11d48 0%, #881337 100%) !important;
        border: 1px solid #be123c !important;
        box-shadow: 0 6px 18px rgba(225, 29, 72, 0.28) !important;
    }
    .cc-kpi-card.cc-kpi-expense .kpi-card-title { color: rgba(255, 255, 255, 0.92) !important; }
    .cc-kpi-card.cc-kpi-expense .kpi-card-title i { color: #fecdd3 !important; }
    .cc-kpi-card.cc-kpi-expense .kpi-metric-val { color: #ffffff !important; }
    .cc-kpi-card.cc-kpi-expense .kpi-growth-pill { background: rgba(255, 255, 255, 0.2) !important; color: #ffffff !important; border: 1px solid rgba(255, 255, 255, 0.34) !important; box-shadow: none; }
    .cc-kpi-card.cc-kpi-expense .kpi-prev-text { color: rgba(255, 255, 255, 0.85) !important; }
    .cc-kpi-card.cc-kpi-expense:hover { transform: translateY(-3px) !important; box-shadow: 0 10px 26px rgba(225, 29, 72, 0.4) !important; border-color: #f43f5e !important; }

    .cc-kpi-card.cc-kpi-profit {
        background: linear-gradient(135deg, #7c3aed 0%, #4c1d95 100%) !important;
        border: 1px solid #6d28d9 !important;
        box-shadow: 0 6px 18px rgba(124, 58, 237, 0.28) !important;
    }
    .cc-kpi-card.cc-kpi-profit .kpi-card-title { color: rgba(255, 255, 255, 0.92) !important; }
    .cc-kpi-card.cc-kpi-profit .kpi-card-title i { color: #e9d5ff !important; }
    .cc-kpi-card.cc-kpi-profit .kpi-metric-val { color: #ffffff !important; }
    .cc-kpi-card.cc-kpi-profit .kpi-growth-pill { background: rgba(255, 255, 255, 0.2) !important; color: #ffffff !important; border: 1px solid rgba(255, 255, 255, 0.34) !important; box-shadow: none; }
    .cc-kpi-card.cc-kpi-profit .kpi-prev-text { color: rgba(255, 255, 255, 0.85) !important; }
    .cc-kpi-card.cc-kpi-profit:hover { transform: translateY(-3px) !important; box-shadow: 0 10px 26px rgba(124, 58, 237, 0.4) !important; border-color: #8b5cf6 !important; }

    /* Dark Mode Variants for 4-Tier KPI */
    .dark-theme .cc-kpi-card.cc-kpi-sale {
        background: linear-gradient(135deg, #065f46 0%, #022c22 100%) !important;
        border-color: rgba(16, 185, 129, 0.5) !important;
    }
    .dark-theme .cc-kpi-card.cc-kpi-sale .kpi-card-title { color: #d1fae5 !important; }
    .dark-theme .cc-kpi-card.cc-kpi-sale .kpi-card-title i { color: #6ee7b7 !important; }
    .dark-theme .cc-kpi-card.cc-kpi-sale .kpi-metric-val { color: #ffffff !important; }
    .dark-theme .cc-kpi-card.cc-kpi-sale .kpi-growth-pill { background: rgba(255, 255, 255, 0.15) !important; color: #d1fae5 !important; border-color: rgba(16, 185, 129, 0.45) !important; }
    .dark-theme .cc-kpi-card.cc-kpi-sale .kpi-prev-text { color: #6ee7b7 !important; }

    .dark-theme .cc-kpi-card.cc-kpi-purchase {
        background: linear-gradient(135deg, #1e40af 0%, #172554 100%) !important;
        border-color: rgba(59, 130, 246, 0.5) !important;
    }
    .dark-theme .cc-kpi-card.cc-kpi-purchase .kpi-card-title { color: #dbeafe !important; }
    .dark-theme .cc-kpi-card.cc-kpi-purchase .kpi-card-title i { color: #93c5fd !important; }
    .dark-theme .cc-kpi-card.cc-kpi-purchase .kpi-metric-val { color: #ffffff !important; }
    .dark-theme .cc-kpi-card.cc-kpi-purchase .kpi-growth-pill { background: rgba(255, 255, 255, 0.15) !important; color: #dbeafe !important; border-color: rgba(59, 130, 246, 0.45) !important; }
    .dark-theme .cc-kpi-card.cc-kpi-purchase .kpi-prev-text { color: #93c5fd !important; }

    .dark-theme .cc-kpi-card.cc-kpi-expense {
        background: linear-gradient(135deg, #9f1239 0%, #4c0519 100%) !important;
        border-color: rgba(244, 63, 94, 0.5) !important;
    }
    .dark-theme .cc-kpi-card.cc-kpi-expense .kpi-card-title { color: #ffe4e6 !important; }
    .dark-theme .cc-kpi-card.cc-kpi-expense .kpi-card-title i { color: #fda4af !important; }
    .dark-theme .cc-kpi-card.cc-kpi-expense .kpi-metric-val { color: #ffffff !important; }
    .dark-theme .cc-kpi-card.cc-kpi-expense .kpi-growth-pill { background: rgba(255, 255, 255, 0.15) !important; color: #ffe4e6 !important; border-color: rgba(244, 63, 94, 0.45) !important; }
    .dark-theme .cc-kpi-card.cc-kpi-expense .kpi-prev-text { color: #fda4af !important; }

    .dark-theme .cc-kpi-card.cc-kpi-profit {
        background: linear-gradient(135deg, #6b21a8 0%, #3b0764 100%) !important;
        border-color: rgba(168, 85, 247, 0.5) !important;
    }
    .dark-theme .cc-kpi-card.cc-kpi-profit .kpi-card-title { color: #f3e8ff !important; }
    .dark-theme .cc-kpi-card.cc-kpi-profit .kpi-card-title i { color: #d8b4fe !important; }
    .dark-theme .cc-kpi-card.cc-kpi-profit .kpi-metric-val { color: #ffffff !important; }
    .dark-theme .cc-kpi-card.cc-kpi-profit .kpi-growth-pill { background: rgba(255, 255, 255, 0.15) !important; color: #f3e8ff !important; border-color: rgba(168, 85, 247, 0.45) !important; }
    .dark-theme .cc-kpi-card.cc-kpi-profit .kpi-prev-text { color: #d8b4fe !important; }

    /* Bento Donut Cards */
    .cc-bento-card {
        background: var(--cc-bg-card); border: 1px solid var(--cc-border);
        border-radius: 14px; padding: 1.25rem; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        height: 100%; display: flex; flex-direction: column;
    }
    .cc-bento-header { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; padding-bottom: 0.85rem; border-bottom: 1px solid var(--cc-border); margin-bottom: 0.9rem; }
    .cc-bento-title { font-size: 0.9rem; font-weight: 800; color: var(--cc-text-dark); display: flex; align-items: center; gap: 6px; }
    .bento-subtab-group { display: inline-flex; background: var(--cc-subnav-bg); border: 1px solid var(--cc-border); border-radius: 8px; padding: 3px; gap: 3px; }
    .dark-theme .bento-subtab-group { background: #140e0b; }
    .bento-subtab-btn { font-size: 0.74rem; font-weight: 700; color: var(--cc-text-muted); background: transparent; border: none; padding: 4px 10px; border-radius: 6px; cursor: pointer; transition: all 0.2s ease; }
    .bento-subtab-btn.active { background: #ffffff; color: #872c00; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06); }
    .dark-theme .bento-subtab-btn.active { background: #231913; color: #ff8c3a; }

    .bento-view-toggle { display: inline-flex; align-items: center; gap: 6px; font-size: 0.72rem; font-weight: 700; color: var(--cc-text-muted); }
    .view-toggle-pill-wrap { display: inline-flex; background: var(--cc-subnav-bg); border: 1px solid var(--cc-border); border-radius: 8px; padding: 2px; gap: 2px; }
    .dark-theme .view-toggle-pill-wrap { background: #140e0b; }
    .view-toggle-btn { font-size: 0.72rem; font-weight: 700; color: var(--cc-text-muted); background: transparent; border: none; padding: 3px 8px; border-radius: 6px; cursor: pointer; transition: all 0.2s ease; }
    .view-toggle-btn.active { background: #872c00; color: #ffffff; }
    .dark-theme .view-toggle-btn.active { background: #ff6b00; color: #ffffff; }

    .donut-chart-container { position: relative; height: 210px; display: flex; align-items: center; justify-content: center; }
    .donut-center-info { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; pointer-events: none; }
    .donut-center-count { font-size: 1.45rem; font-weight: 900; color: var(--cc-text-dark); line-height: 1; letter-spacing: -0.5px; }
    .donut-center-label { font-size: 0.68rem; font-weight: 700; color: var(--cc-text-muted); text-transform: uppercase; letter-spacing: 0.4px; margin-top: 3px; }

    .bento-legend-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; margin-top: 0.9rem; padding-top: 0.8rem; border-top: 1px dashed var(--cc-border); }
    .bento-legend-item { display: flex; align-items: center; justify-content: space-between; font-size: 0.75rem; font-weight: 600; color: var(--cc-text-muted); padding: 4px 8px; border-radius: 6px; background: var(--cc-subnav-bg); }
    .dark-theme .bento-legend-item { background: #140e0b; }
    .legend-color-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; margin-right: 6px; }
    .legend-color-dot.approved { background: #10b981; }
    .legend-color-dot.processing { background: #ff6b00; }
    .legend-color-dot.delivered { background: #3b82f6; }
    .legend-color-dot.cancelled { background: #ef4444; }
    .legend-color-dot.web { background: #872c00; }
    .legend-color-dot.pos { background: #10b981; }

    /* Orders by Source Table */
    .bento-table-view { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 0.8rem; }
    .bento-table-view th { font-size: 0.72rem; font-weight: 800; color: var(--cc-text-muted); text-transform: uppercase; padding: 8px 10px; border-bottom: 1px solid var(--cc-border); }
    .bento-table-view td { padding: 9px 10px; border-bottom: 1px solid var(--cc-border); font-weight: 600; }

    /* Modern General Cards */
    .modern-card {
        background: var(--cc-bg-card); border: 1px solid var(--cc-border);
        border-radius: 14px; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        margin-bottom: 1.25rem; overflow: hidden;
    }
    .modern-card-header { padding: 1rem 1.25rem; border-bottom: 1px solid var(--cc-border); display: flex; align-items: center; justify-content: space-between; }
    .modern-card-title { font-size: 0.92rem; font-weight: 800; color: var(--cc-text-dark); margin: 0; display: flex; align-items: center; gap: 0.5rem; }
    .modern-card-subtitle { font-size: 0.72rem; color: var(--cc-text-muted); margin: 0; font-weight: 500; }
    .modern-card-body { padding: 1.25rem; }

    /* Online Orders Stat Tiles */
    .dash-order-stat-tile { padding: 0.75rem 0.5rem; border-radius: 10px; border: 1px solid var(--cc-border); text-align: center; text-decoration: none !important; display: block; transition: all 0.2s ease; }
    .dash-order-stat-tile:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(135, 44, 0, 0.08); }
    .dash-order-stat-tile.orange { background: #fff7ed; border-color: #fed7aa; color: #872c00; }
    .dash-order-stat-tile.green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
    .dash-order-stat-tile.blue { background: #eff6ff; border-color: #bfdbfe; color: #1d4ed8; }
    .dash-order-stat-tile.red { background: #fef2f2; border-color: #fecaca; color: #dc2626; }
    .dash-order-stat-tile.slate { background: #f8fafc; border-color: #e2e8f0; color: #475569; }
    .dark-theme .dash-order-stat-tile.orange { background: rgba(255, 107, 0, 0.12); color: #ff8c3a; border-color: rgba(255, 107, 0, 0.3); }
    .dark-theme .dash-order-stat-tile.green { background: rgba(16, 185, 129, 0.15); color: #34d399; border-color: rgba(16, 185, 129, 0.3); }
    .dark-theme .dash-order-stat-tile.blue { background: rgba(59, 130, 246, 0.15); color: #60a5fa; border-color: rgba(59, 130, 246, 0.3); }
    .dark-theme .dash-order-stat-tile.red { background: rgba(239, 68, 68, 0.15); color: #f87171; border-color: rgba(239, 68, 68, 0.3); }
    .dark-theme .dash-order-stat-tile.slate { background: #231913; color: #cbd5e1; border-color: #3a281d; }


    /* Summary Operations Hub Toggle */
    .sum-view-toggle-wrap {
        display: flex;
        align-items: center;
        width: 100%;
        background: var(--cc-subnav-bg);
        border: 1px solid var(--cc-border);
        border-radius: 9px;
        padding: 3px;
        gap: 4px;
    }
    .dark-theme .sum-view-toggle-wrap {
        background: #140e0b;
    }
    .sum-view-btn {
        flex: 1 1 0%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap !important;
        text-align: center;
        background: transparent;
        border: none;
        padding: 0.45rem 0.75rem;
        border-radius: 7px;
        font-size: 0.76rem;
        font-weight: 700;
        color: var(--cc-text-muted);
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .sum-view-btn.active {
        background: #872c00;
        color: #ffffff !important;
        box-shadow: 0 1px 4px rgba(135, 44, 0, 0.25);
    }
    .dark-theme .sum-view-btn.active {
        background: #ff6b00;
        color: #ffffff !important;
    }
    .modern-op-card { display: flex; align-items: center; justify-content: space-between; padding: 0.75rem 0.9rem; background: var(--cc-bg-card); border: 1px solid var(--cc-border); border-radius: 11px; text-decoration: none !important; transition: all 0.2s ease; height: 100%; color: var(--cc-text-dark); }
    .modern-op-card:hover { transform: translateY(-2px); border-color: #872c00; color: #872c00; box-shadow: 0 4px 12px rgba(135, 44, 0, 0.08); }
    .summary-op-icon { width: 38px; height: 38px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 1rem; margin-right: 10px; flex-shrink: 0; }
    .summary-op-icon.green { background: #ecfdf5; color: #059669; }
    .summary-op-icon.rose { background: #fef2f2; color: #e11d48; }
    .summary-op-icon.slate { background: #f1f5f9; color: #1e293b; }
    .summary-op-icon.red { background: #fef2f2; color: #dc2626; }
    .summary-op-icon.purple { background: #fff7ed; color: #872c00; }
    .summary-op-icon.indigo { background: #eef2ff; color: #4f46e5; }
    .summary-op-icon.amber { background: #fffbeb; color: #d97706; }
    .summary-op-icon.cyan { background: #f0f9ff; color: #0284c7; }
    .summary-op-icon.orange { background: #fff7ed; color: #ff6b00; }
    .summary-op-icon.fuchsia { background: #fae8ff; color: #c026d3; }

    /* Operations Summary Colorful Cards (Flow Matrix) */
    .modern-op-card.op-card-sale {
        background: linear-gradient(135deg, #059669 0%, #065f46 100%) !important;
        border: 1px solid #047857 !important;
        box-shadow: 0 4px 14px rgba(5, 150, 105, 0.25) !important;
    }
    .modern-op-card.op-card-sale:hover {
        transform: translateY(-3px) !important;
        border-color: #10b981 !important;
        box-shadow: 0 8px 22px rgba(5, 150, 105, 0.36) !important;
    }

    .modern-op-card.op-card-custdue {
        background: linear-gradient(135deg, #b45309 0%, #78350f 100%) !important;
        border: 1px solid #92400e !important;
        box-shadow: 0 4px 14px rgba(180, 83, 9, 0.25) !important;
    }
    .modern-op-card.op-card-custdue:hover {
        transform: translateY(-3px) !important;
        border-color: #d97706 !important;
        box-shadow: 0 8px 22px rgba(180, 83, 9, 0.36) !important;
    }

    .modern-op-card.op-card-purchase {
        background: linear-gradient(135deg, #2563eb 0%, #1e3a8a 100%) !important;
        border: 1px solid #1d4ed8 !important;
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25) !important;
    }
    .modern-op-card.op-card-purchase:hover {
        transform: translateY(-3px) !important;
        border-color: #3b82f6 !important;
        box-shadow: 0 8px 22px rgba(37, 99, 235, 0.36) !important;
    }

    .modern-op-card.op-card-suppdue {
        background: linear-gradient(135deg, #e11d48 0%, #881337 100%) !important;
        border: 1px solid #be123c !important;
        box-shadow: 0 4px 14px rgba(225, 29, 72, 0.25) !important;
    }
    .modern-op-card.op-card-suppdue:hover {
        transform: translateY(-3px) !important;
        border-color: #f43f5e !important;
        box-shadow: 0 8px 22px rgba(225, 29, 72, 0.36) !important;
    }

    .modern-op-card.op-card-stock {
        background: linear-gradient(135deg, #7c3aed 0%, #4c1d95 100%) !important;
        border: 1px solid #6d28d9 !important;
        box-shadow: 0 4px 14px rgba(124, 58, 237, 0.25) !important;
    }
    .modern-op-card.op-card-stock:hover {
        transform: translateY(-3px) !important;
        border-color: #8b5cf6 !important;
        box-shadow: 0 8px 22px rgba(124, 58, 237, 0.36) !important;
    }

    .modern-op-card.op-card-return {
        background: linear-gradient(135deg, #0e7490 0%, #164e63 100%) !important;
        border: 1px solid #0891b2 !important;
        box-shadow: 0 4px 14px rgba(14, 116, 144, 0.25) !important;
    }
    .modern-op-card.op-card-return:hover {
        transform: translateY(-3px) !important;
        border-color: #06b6d4 !important;
        box-shadow: 0 8px 22px rgba(14, 116, 144, 0.36) !important;
    }

    /* High-contrast white typography & frosted icon badges for Flow Matrix cards */
    .modern-op-card[class*="op-card-"],
    .modern-op-card[class*="op-card-"]:hover {
        color: #ffffff !important;
    }
    .modern-op-card[class*="op-card-"] .summary-op-icon {
        background: rgba(255, 255, 255, 0.2) !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.28) !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.14) !important;
    }
    .modern-op-card[class*="op-card-"] .card-title-text { color: rgba(255, 255, 255, 0.92) !important; }
    .modern-op-card[class*="op-card-"] .card-val-text { color: #ffffff !important; }
    .modern-op-card[class*="op-card-"] .card-sub-text { color: rgba(255, 255, 255, 0.84) !important; }
    .modern-op-card[class*="op-card-"] .fa-chevron-right { color: rgba(255, 255, 255, 0.85) !important; }

    /* Dark Mode Variants for Flow Matrix */
    .dark-theme .modern-op-card.op-card-sale {
        background: linear-gradient(135deg, #065f46 0%, #022c22 100%) !important;
        border-color: rgba(16, 185, 129, 0.5) !important;
    }
    .dark-theme .modern-op-card.op-card-sale .summary-op-icon { background: rgba(255, 255, 255, 0.14) !important; color: #6ee7b7 !important; border-color: rgba(16, 185, 129, 0.35) !important; }

    .dark-theme .modern-op-card.op-card-custdue {
        background: linear-gradient(135deg, #92400e 0%, #451a03 100%) !important;
        border-color: rgba(245, 158, 11, 0.5) !important;
    }
    .dark-theme .modern-op-card.op-card-custdue .summary-op-icon { background: rgba(255, 255, 255, 0.14) !important; color: #fde68a !important; border-color: rgba(245, 158, 11, 0.35) !important; }

    .dark-theme .modern-op-card.op-card-purchase {
        background: linear-gradient(135deg, #1e40af 0%, #172554 100%) !important;
        border-color: rgba(59, 130, 246, 0.5) !important;
    }
    .dark-theme .modern-op-card.op-card-purchase .summary-op-icon { background: rgba(255, 255, 255, 0.14) !important; color: #93c5fd !important; border-color: rgba(59, 130, 246, 0.35) !important; }

    .dark-theme .modern-op-card.op-card-suppdue {
        background: linear-gradient(135deg, #9f1239 0%, #4c0519 100%) !important;
        border-color: rgba(244, 63, 94, 0.5) !important;
    }
    .dark-theme .modern-op-card.op-card-suppdue .summary-op-icon { background: rgba(255, 255, 255, 0.14) !important; color: #fda4af !important; border-color: rgba(244, 63, 94, 0.35) !important; }

    .dark-theme .modern-op-card.op-card-stock {
        background: linear-gradient(135deg, #6b21a8 0%, #3b0764 100%) !important;
        border-color: rgba(168, 85, 247, 0.5) !important;
    }
    .dark-theme .modern-op-card.op-card-stock .summary-op-icon { background: rgba(255, 255, 255, 0.14) !important; color: #d8b4fe !important; border-color: rgba(168, 85, 247, 0.35) !important; }

    .dark-theme .modern-op-card.op-card-return {
        background: linear-gradient(135deg, #155e75 0%, #083344 100%) !important;
        border-color: rgba(6, 182, 212, 0.5) !important;
    }
    .dark-theme .modern-op-card.op-card-return .summary-op-icon { background: rgba(255, 255, 255, 0.14) !important; color: #67e8f9 !important; border-color: rgba(6, 182, 212, 0.35) !important; }

    .dark-theme .modern-op-card.op-card-sale .card-title-text { color: #d1fae5 !important; }
    .dark-theme .modern-op-card.op-card-sale .card-val-text { color: #ffffff !important; }
    .dark-theme .modern-op-card.op-card-sale .card-sub-text { color: #6ee7b7 !important; }

    .dark-theme .modern-op-card.op-card-custdue .card-title-text { color: #fef3c7 !important; }
    .dark-theme .modern-op-card.op-card-custdue .card-val-text { color: #ffffff !important; }
    .dark-theme .modern-op-card.op-card-custdue .card-sub-text { color: #fde68a !important; }

    .dark-theme .modern-op-card.op-card-purchase .card-title-text { color: #dbeafe !important; }
    .dark-theme .modern-op-card.op-card-purchase .card-val-text { color: #ffffff !important; }
    .dark-theme .modern-op-card.op-card-purchase .card-sub-text { color: #93c5fd !important; }

    .dark-theme .modern-op-card.op-card-suppdue .card-title-text { color: #ffe4e6 !important; }
    .dark-theme .modern-op-card.op-card-suppdue .card-val-text { color: #ffffff !important; }
    .dark-theme .modern-op-card.op-card-suppdue .card-sub-text { color: #fda4af !important; }

    .dark-theme .modern-op-card.op-card-stock .card-title-text { color: #f3e8ff !important; }
    .dark-theme .modern-op-card.op-card-stock .card-val-text { color: #ffffff !important; }
    .dark-theme .modern-op-card.op-card-stock .card-sub-text { color: #d8b4fe !important; }

    .dark-theme .modern-op-card.op-card-return .card-title-text { color: #cffafe !important; }
    .dark-theme .modern-op-card.op-card-return .card-val-text { color: #ffffff !important; }
    .dark-theme .modern-op-card.op-card-return .card-sub-text { color: #67e8f9 !important; }

    /* Tables & Lists */
    .dash-list-item { display: flex; align-items: center; justify-content: space-between; padding: 0.65rem 0.75rem; background: var(--cc-subnav-bg); border: 1px solid var(--cc-border); border-radius: 10px; margin-bottom: 0.6rem; transition: background 0.15s ease; }
    .dash-list-item:hover { background: #fff7ed; border-color: #fed7aa; }
    .dark-theme .dash-list-item:hover { background: #231913; border-color: #872c00; }
    .dash-thumb { width: 36px; height: 36px; border-radius: 8px; object-fit: contain; background: #ffffff; border: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; flex-shrink: 0; }
    .dash-pill { font-size: 0.68rem; font-weight: 700; padding: 0.2rem 0.6rem; border-radius: 6px; display: inline-block; }
    .dash-pill-green { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
    .dash-pill-amber { background: #fff7ed; color: #c2410c; border: 1px solid #fed7aa; }
    .dash-pill-rose { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

    /* Quick Action Tiles & Interactive Analytics Graph Drawer */
    .dash-quick-tile { 
        position: relative; 
        display: flex; 
        flex-direction: column; 
        align-items: center; 
        justify-content: center; 
        padding: 0.95rem 0.5rem; 
        border-radius: 10px; 
        border: 1.5px solid var(--cc-border); 
        text-decoration: none !important; 
        font-size: 0.76rem; 
        font-weight: 700; 
        transition: all 0.2s ease; 
        text-align: center; 
        height: 100%; 
        width: 100%;
        background: var(--cc-bg-card);
        cursor: pointer;
        outline: none !important;
    }
    .dash-quick-tile.orange { background: #fff7ed; border-color: #fed7aa; color: #872c00; }
    .dash-quick-tile.orange:hover, .dash-quick-tile.orange.active { background: #872c00; border-color: #872c00; color: #ffffff !important; transform: translateY(-2px); box-shadow: 0 4px 14px rgba(135, 44, 0, 0.25); }
    
    .dash-quick-tile.green { background: #ecfdf5; border-color: #a7f3d0; color: #059669; }
    .dash-quick-tile.green:hover, .dash-quick-tile.green.active { background: #059669; border-color: #059669; color: #ffffff !important; transform: translateY(-2px); box-shadow: 0 4px 14px rgba(5, 150, 105, 0.25); }
    
    .dash-quick-tile.slate { background: #f8fafc; border-color: #e2e8f0; color: #334155; }
    .dash-quick-tile.slate:hover, .dash-quick-tile.slate.active { background: #1e293b; border-color: #1e293b; color: #ffffff !important; transform: translateY(-2px); box-shadow: 0 4px 14px rgba(30, 41, 59, 0.25); }
    
    .dash-quick-tile.red { background: #fef2f2; border-color: #fecaca; color: #ef4444; }
    .dash-quick-tile.red:hover, .dash-quick-tile.red.active { background: #ef4444; border-color: #ef4444; color: #ffffff !important; transform: translateY(-2px); }

    /* Active Arrow Indicator on Launcher */
    .dash-quick-tile .launcher-active-arrow {
        display: none;
        position: absolute;
        bottom: -9px;
        left: 50%;
        transform: translateX(-50%);
        width: 0; 
        height: 0; 
        border-left: 8px solid transparent;
        border-right: 8px solid transparent;
        border-top: 8px solid currentColor;
        z-index: 5;
    }
    .dash-quick-tile.active .launcher-active-arrow {
        display: block;
    }
    .dash-quick-tile.orange.active .launcher-active-arrow { border-top-color: #872c00; }
    .dash-quick-tile.green.active .launcher-active-arrow { border-top-color: #059669; }
    .dash-quick-tile.slate.active .launcher-active-arrow { border-top-color: #1e293b; }

    /* Launcher Analytics Drawer */
    .launcher-analytics-drawer {
        margin-top: 14px;
        background: var(--cc-bg-card);
        border: 1px solid var(--cc-border);
        border-radius: 12px;
        padding: 18px 20px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.04);
        transition: all 0.3s ease;
    }
    .dark-theme .launcher-analytics-drawer {
        background: #140e0b;
        border-color: #2e2118;
    }
    .launcher-pane {
        display: none;
        animation: fadeInTab 0.25s ease-in-out;
    }
    .launcher-pane.active {
        display: block;
    }
    .launcher-pane-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 12px;
        margin-bottom: 14px;
        border-bottom: 1px solid var(--cc-border);
        flex-wrap: wrap;
        gap: 8px;
    }
    .launcher-pane-title {
        font-size: 0.95rem;
        font-weight: 800;
        color: var(--cc-text-dark);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .launcher-chart-wrapper {
        position: relative;
        height: 240px;
        width: 100%;
    }
    .launcher-kpi-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        height: 100%;
    }
    .launcher-kpi-item {
        border-radius: 10px;
        padding: 10px 14px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .launcher-kpi-item:hover {
        transform: translateY(-2px);
    }
    .launcher-kpi-grid .launcher-kpi-item:nth-child(1) {
        background: linear-gradient(135deg, #059669 0%, #065f46 100%) !important;
        border: 1px solid #047857 !important;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.24);
    }
    .launcher-kpi-grid .launcher-kpi-item:nth-child(1) .launcher-kpi-label { color: rgba(255, 255, 255, 0.88) !important; }
    .launcher-kpi-grid .launcher-kpi-item:nth-child(1) .launcher-kpi-val { color: #ffffff !important; }

    .launcher-kpi-grid .launcher-kpi-item:nth-child(2) {
        background: linear-gradient(135deg, #b45309 0%, #78350f 100%) !important;
        border: 1px solid #92400e !important;
        box-shadow: 0 4px 12px rgba(180, 83, 9, 0.24);
    }
    .launcher-kpi-grid .launcher-kpi-item:nth-child(2) .launcher-kpi-label { color: rgba(255, 255, 255, 0.88) !important; }
    .launcher-kpi-grid .launcher-kpi-item:nth-child(2) .launcher-kpi-val { color: #ffffff !important; }

    .launcher-kpi-grid .launcher-kpi-item:nth-child(3) {
        background: linear-gradient(135deg, #2563eb 0%, #1e3a8a 100%) !important;
        border: 1px solid #1d4ed8 !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.24);
    }
    .launcher-kpi-grid .launcher-kpi-item:nth-child(3) .launcher-kpi-label { color: rgba(255, 255, 255, 0.88) !important; }
    .launcher-kpi-grid .launcher-kpi-item:nth-child(3) .launcher-kpi-val { color: #ffffff !important; }

    .launcher-kpi-grid .launcher-kpi-item:nth-child(4) {
        background: linear-gradient(135deg, #7c3aed 0%, #4c1d95 100%) !important;
        border: 1px solid #6d28d9 !important;
        box-shadow: 0 4px 12px rgba(124, 58, 237, 0.24);
    }
    .launcher-kpi-grid .launcher-kpi-item:nth-child(4) .launcher-kpi-label { color: rgba(255, 255, 255, 0.88) !important; }
    .launcher-kpi-grid .launcher-kpi-item:nth-child(4) .launcher-kpi-val { color: #ffffff !important; }

    .dark-theme .launcher-kpi-grid .launcher-kpi-item:nth-child(1) {
        background: linear-gradient(135deg, #065f46 0%, #022c22 100%) !important;
        border-color: rgba(16, 185, 129, 0.5) !important;
    }
    .dark-theme .launcher-kpi-grid .launcher-kpi-item:nth-child(1) .launcher-kpi-label { color: #6ee7b7 !important; }
    .dark-theme .launcher-kpi-grid .launcher-kpi-item:nth-child(1) .launcher-kpi-val { color: #ffffff !important; }

    .dark-theme .launcher-kpi-grid .launcher-kpi-item:nth-child(2) {
        background: linear-gradient(135deg, #92400e 0%, #451a03 100%) !important;
        border-color: rgba(245, 158, 11, 0.5) !important;
    }
    .dark-theme .launcher-kpi-grid .launcher-kpi-item:nth-child(2) .launcher-kpi-label { color: #fde68a !important; }
    .dark-theme .launcher-kpi-grid .launcher-kpi-item:nth-child(2) .launcher-kpi-val { color: #ffffff !important; }

    .dark-theme .launcher-kpi-grid .launcher-kpi-item:nth-child(3) {
        background: linear-gradient(135deg, #1e40af 0%, #172554 100%) !important;
        border-color: rgba(59, 130, 246, 0.5) !important;
    }
    .dark-theme .launcher-kpi-grid .launcher-kpi-item:nth-child(3) .launcher-kpi-label { color: #93c5fd !important; }
    .dark-theme .launcher-kpi-grid .launcher-kpi-item:nth-child(3) .launcher-kpi-val { color: #ffffff !important; }

    .dark-theme .launcher-kpi-grid .launcher-kpi-item:nth-child(4) {
        background: linear-gradient(135deg, #6b21a8 0%, #3b0764 100%) !important;
        border-color: rgba(168, 85, 247, 0.5) !important;
    }
    .dark-theme .launcher-kpi-grid .launcher-kpi-item:nth-child(4) .launcher-kpi-label { color: #d8b4fe !important; }
    .dark-theme .launcher-kpi-grid .launcher-kpi-item:nth-child(4) .launcher-kpi-val { color: #ffffff !important; }
    .launcher-kpi-label {
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--cc-text-muted);
        margin-bottom: 3px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .launcher-kpi-val {
        font-size: 1.05rem;
        font-weight: 900;
        color: var(--cc-text-dark);
        line-height: 1.2;
    }
    .launcher-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.75rem;
        font-weight: 800;
        padding: 6px 14px;
        border-radius: 8px;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }
    .launcher-action-btn.btn-orange {
        background: #872c00;
        color: #ffffff !important;
    }
    .launcher-action-btn.btn-orange:hover {
        background: #9e3602;
        box-shadow: 0 4px 10px rgba(135,44,0,0.3);
    }
    .launcher-action-btn.btn-slate {
        background: #1e293b;
        color: #ffffff !important;
    }
    .launcher-action-btn.btn-slate:hover {
        background: #334155;
        box-shadow: 0 4px 10px rgba(30,41,59,0.3);
    }
    .launcher-action-btn.btn-green {
        background: #059669;
        color: #ffffff !important;
    }
    .launcher-action-btn.btn-green:hover {
        background: #047857;
        box-shadow: 0 4px 10px rgba(5,150,105,0.3);
    }

    /* EcomDrive Specific Feature Cards (Courier, Funnel, Retention) */
    .ecom-stat-row { display: flex; align-items: center; justify-content: space-between; padding: 8px 12px; border-radius: 8px; background: var(--cc-subnav-bg); margin-bottom: 6px; }
    .ecom-stat-label { font-size: 0.75rem; font-weight: 700; color: var(--cc-text-muted); display: flex; align-items: center; gap: 6px; }
    .ecom-stat-val { font-size: 0.88rem; font-weight: 900; color: var(--cc-text-dark); }

    /* Tab Transitions */
    .tab-content-panel { display: none; animation: fadeInTab 0.2s ease-in-out; }
    .tab-content-panel.active { display: block; }
    @keyframes fadeInTab { from { opacity: 0; transform: translateY(4px); } to { opacity: 1; transform: translateY(0); } }

    /* ==========================================================================
       RESPONSIVE MOBILE DASHBOARD ADJUSTMENTS (2-COLUMN CARDS & COMPACT FIT)
       ========================================================================== */
    @media (max-width: 991px) {
        .cc-command-strip {
            margin: 0 -10px 1rem -10px !important;
            padding: 0 10px !important;
        }
    }

    @media (max-width: 767.98px) {
        .cc-dashboard-wrapper {
            padding: 0 0 1.5rem 0 !important;
        }
        .cc-dashboard-wrapper .row {
            margin-left: -4px !important;
            margin-right: -4px !important;
        }
        .cc-dashboard-wrapper .row > [class*="col"] {
            padding-left: 4px !important;
            padding-right: 4px !important;
        }
        .cc-command-strip {
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            margin: 0 -8px 0.85rem -8px !important;
            padding: 0 10px 8px 10px !important;
            gap: 6px !important;
            overflow: hidden !important;
            border-radius: 0 !important;
            border-bottom: 1px solid #d8e0e8 !important;
        }
        .cc-nav-tabs {
            display: flex !important;
            flex-wrap: nowrap !important;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch !important;
            touch-action: pan-x !important;
            scrollbar-width: none !important;
            -ms-overflow-style: none !important;
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 !important;
            border-bottom: 1px solid #e2e8f0;
            margin: 0 !important;
        }
        .dark-theme .cc-nav-tabs {
            border-bottom-color: #2e2118;
        }
        .cc-nav-tabs::-webkit-scrollbar {
            display: none !important;
        }
        .cc-nav-tabs li {
            flex-shrink: 0 !important;
            list-style: none !important;
        }
        .cc-nav-tab-btn {
            padding: 9px 11px !important;
            font-size: 0.75rem !important;
            flex-shrink: 0 !important;
            white-space: nowrap !important;
            border-radius: 0 !important;
        }
        .cc-strip-controls {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            width: 100% !important;
            gap: 6px !important;
            padding: 2px 0 0 0 !important;
        }
        .cc-filter-dropdown-box {
            flex: 1 !important;
            min-width: 0 !important;
            border-radius: 6px !important;
        }
        .cc-filter-select {
            width: 100% !important;
            font-size: 0.74rem !important;
        }
        .btn-dash-refresh {
            flex-shrink: 0 !important;
            width: 32px !important;
            height: 32px !important;
            border-radius: 6px !important;
        }
        .exec-pulse-card {
            padding: 0.85rem 0.95rem !important;
            border-radius: 14px !important;
        }
        .exec-title {
            font-size: 1.05rem !important;
        }

        /* 4-Tier Top KPI Cards (Revenue, Profit, Invoices) */
        .cc-kpi-card {
            padding: 0.75rem 0.85rem !important;
            border-radius: 14px !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04) !important;
        }
        .kpi-card-header {
            margin-bottom: 0.25rem !important;
        }
        .kpi-card-title {
            font-size: 0.72rem !important;
        }
        .kpi-mini-period-select {
            font-size: 0.65rem !important;
            padding: 1px 4px !important;
            border-radius: 6px !important;
        }
        .kpi-metric-val {
            font-size: 1.15rem !important;
            margin: 0.2rem 0 0.35rem 0 !important;
        }
        .kpi-growth-row {
            font-size: 0.66rem !important;
            flex-wrap: wrap !important;
            gap: 4px !important;
        }
        .kpi-growth-pill {
            font-size: 0.64rem !important;
            padding: 1px 6px !important;
            border-radius: 6px !important;
        }


        /* Operations Summary Cards (Total Sale, Customer Due, Purchase, Supplier Due, Stock, Sales Return) */
        .modern-op-card {
            padding: 0.6rem 0.65rem !important;
            border-radius: 12px !important;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03) !important;
        }
        .summary-op-icon {
            width: 32px !important;
            height: 32px !important;
            border-radius: 8px !important;
            font-size: 0.8rem !important;
            margin-right: 8px !important;
        }
        .modern-op-card .text-truncate > div:nth-child(1) {
            font-size: 0.66rem !important;
        }
        .modern-op-card .text-truncate > div:nth-child(2) {
            font-size: 0.92rem !important;
        }
        .modern-op-card .text-truncate > div:nth-child(3) {
            font-size: 0.62rem !important;
        }
        .modern-op-card .fa-chevron-right {
            font-size: 0.68rem !important;
        }

        /* Quick Launchers */
        .dash-quick-tile {
            padding: 0.75rem 0.45rem !important;
            font-size: 0.72rem !important;
            border-radius: 12px !important;
        }
        .dash-quick-tile i {
            font-size: 1.35rem !important;
            margin-bottom: 0.35rem !important;
        }

        /* Modern general cards & Bento */
        .modern-card, .cc-bento-card {
            margin-bottom: 0.85rem !important;
            border-radius: 14px !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04) !important;
        }
        .modern-card-header, .cc-bento-header {
            padding: 0.75rem 0.85rem !important;
        }
        .modern-card-body {
            padding: 0.85rem !important;
        }
        .dash-list-item {
            padding: 0.55rem 0.65rem !important;
            border-radius: 10px !important;
        }
        .launcher-analytics-drawer {
            border-radius: 14px !important;
            padding: 12px 14px !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $isStorefrontActive = function_exists('is_storefront_online_enabled') ? is_storefront_online_enabled() : true;
    $canSeeStorefront = $isStorefrontActive && (function_exists('check_dashboard_permission') ? check_dashboard_permission('storefront_banner') : true);
    $canSeeKpi = function_exists('check_dashboard_permission') ? check_dashboard_permission('kpi_metrics') : true;
    $canSeeServices = function_exists('check_dashboard_permission') ? check_dashboard_permission('quick_services') : true;
    $canSeeOrderStatus = function_exists('check_dashboard_permission') ? check_dashboard_permission('order_status_chart') : true;
    $canSeeOrderSources = function_exists('check_dashboard_permission') ? check_dashboard_permission('order_sources_chart') : true;
    $canSeePipeline = function_exists('check_dashboard_permission') ? check_dashboard_permission('online_orders_pipeline') : true;
    $canSeeTrend = function_exists('check_dashboard_permission') ? check_dashboard_permission('sales_purchase_trend') : true;
    $canSeeSnapshot = function_exists('check_dashboard_permission') ? check_dashboard_permission('overall_snapshot') : true;
    $canSeeOperations = function_exists('check_dashboard_permission') ? check_dashboard_permission('summary_operations') : true;
    $canSeeTopProducts = function_exists('check_dashboard_permission') ? check_dashboard_permission('top_selling_products') : true;
    $canSeeLowStock = function_exists('check_dashboard_permission') ? check_dashboard_permission('low_stock_alert') : true;
    $canSeeRecentInvoices = function_exists('check_dashboard_permission') ? check_dashboard_permission('recent_sales_orders') : true;
    $canSeeLaunchers = function_exists('check_dashboard_permission') ? check_dashboard_permission('quick_launchers') : true;

    $canSeeMyDashboard = $canSeeKpi || $canSeeServices || $canSeeOrderStatus || $canSeeOrderSources || 
                         $canSeePipeline || $canSeeTrend || $canSeeSnapshot || $canSeeOperations || 
                         $canSeeTopProducts || $canSeeLowStock || $canSeeRecentInvoices || $canSeeLaunchers;

    $canSeeTabOverview = function_exists('check_dashboard_permission') ? check_dashboard_permission('tab_overview') : true;
    $canSeeTabDecision = function_exists('check_dashboard_permission') ? check_dashboard_permission('tab_decision') : true;
    $canSeeTabOperations = function_exists('check_dashboard_permission') ? check_dashboard_permission('tab_operations') : true;
    $canSeeTabProducts = function_exists('check_dashboard_permission') ? check_dashboard_permission('tab_products') : true;
    $canSeeTabMarketing = function_exists('check_dashboard_permission') ? check_dashboard_permission('tab_marketing') : true;
    $canSeeTabCustomers = function_exists('check_dashboard_permission') ? check_dashboard_permission('tab_customers') : true;
    $canSeeTabActivity = function_exists('check_dashboard_permission') ? check_dashboard_permission('tab_activity') : true;

    $hasAnyDashboardAccess = $canSeeMyDashboard || $canSeeTabOverview || $canSeeTabDecision || 
                            $canSeeTabOperations || $canSeeTabProducts || $canSeeTabMarketing || 
                            $canSeeTabCustomers || $canSeeTabActivity;

    $activeTabKey = $canSeeMyDashboard ? 'mydashboard' : 
                    ($canSeeTabOverview ? 'overview' : 
                    ($canSeeTabDecision ? 'decision' : 
                    ($canSeeTabOperations ? 'operations' : 
                    ($canSeeTabProducts ? 'products' : 
                    ($canSeeTabMarketing ? 'marketing' : 
                    ($canSeeTabCustomers ? 'customers' : 
                    ($canSeeTabActivity ? 'activity' : 'none')))))));
@endphp
<div class="pos-dash-wrapper cc-dashboard-wrapper">
    
    {{-- Merchant Storefront Quick Access Banner --}}
    @if($canSeeStorefront && (function_exists('is_storefront_online_enabled') ? is_storefront_online_enabled() : true))
    @php
        $dashShopSlug = function_exists('get_active_shop_slug') ? get_active_shop_slug() : 'demo-store';
    @endphp
    <div class="mt-3 mb-3 p-3 rounded-xl d-flex align-items-center justify-content-between flex-wrap gap-2 shadow-xs" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 60%, #4338ca 100%); color: #ffffff; border: 1px solid rgba(255,255,255,0.12); border-radius: 14px;">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-lg d-flex align-items-center justify-content-center" style="background: rgba(255,255,255,0.15); width: 42px; height: 42px; border-radius: 12px;">
                <i class="fas fa-store text-warning" style="font-size: 20px;"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2">
                    <span class="font-weight-extrabold text-white" style="font-size: 0.96rem;">{{ __('অনলাইন শপ ও ওয়েবসাইট বিল্ডার (Content Module)') }}</span>
                    <span class="badge badge-warning text-dark font-weight-bold" style="font-size: 10px; border-radius: 6px;">READY</span>
                </div>
                <div class="text-white-50" style="font-size: 0.8rem; margin-top: 1px;">
                    {{ __('আপনার লাইভ স্টোর লিংক:') }} <code class="text-warning font-weight-bold" style="background: rgba(0,0,0,0.25); padding: 2px 6px; border-radius: 4px;">{{ url('/store/' . $dashShopSlug) }}</code>
                </div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-outline-light font-weight-bold" onclick="navigator.clipboard.writeText('{{ url('/store/' . $dashShopSlug) }}'); alert('স্টোর লিংক কপি করা হয়েছে!');" style="border-radius: 8px;">
                <i class="fas fa-copy mr-1"></i> {{ __('লিংক কপি') }}
            </button>
            <a href="{{ url('/store/' . $dashShopSlug) }}" target="_blank" class="btn btn-sm btn-warning font-weight-bold" style="border-radius: 8px;">
                <i class="fas fa-external-link-alt mr-1"></i> {{ __('স্টোর ভিজিট ↗') }}
            </a>
            <a href="{{ route('content.index') }}" class="btn btn-sm font-weight-bold text-white" style="border-radius: 8px; background: #6366f1; border: 1px solid #818cf8;">
                <i class="fas fa-sliders-h mr-1"></i> {{ __('পেজ কাস্টমাইজ করুন') }}
            </a>
        </div>
    </div>
    @endif

    @if(!$hasAnyDashboardAccess)
        {{-- Restricted Dashboard Access Empty-State Card --}}
        <div class="card p-5 text-center my-4" style="border-radius: 14px; background: var(--cc-bg-card); border: 1px dashed var(--cc-border);">
            <div class="mb-3 text-warning">
                <i class="feather icon-lock" style="font-size: 48px;"></i>
            </div>
            <h5 class="font-weight-bold text-dark">{{ __('Dashboard Access Restricted') }}</h5>
            <p class="text-muted mb-0">{{ __('আপনার অ্যাকাউন্টে ড্যাশবোর্ডের কোনো সেকশন দেখার অনুমতি প্রদান করা হয়নি। অনুগ্রহ করে অ্যাডমিনের সাথে যোগাযোগ করুন।') }}</p>
        </div>
    @else

    {{-- ==========================================================================
         1. SUB-HEADER COMMAND STRIP (TABS, DHAKA TIME, PERIOD SELECTOR, REFRESH)
         ========================================================================== --}}
    <div class="cc-command-strip">
        {{-- Left: Sub-Navigation Tabs --}}
        <ul class="cc-nav-tabs" id="commandTabs">
            @if($canSeeMyDashboard)
            <li><button class="cc-nav-tab-btn {{ $activeTabKey === 'mydashboard' ? 'active' : '' }}" onclick="switchMainTab('mydashboard', this)"><i class="fas fa-gauge-high"></i> {{ __('My Dashboard') }}</button></li>
            @endif
            @if($canSeeTabOverview)
            <li><button class="cc-nav-tab-btn {{ $activeTabKey === 'overview' ? 'active' : '' }}" onclick="switchMainTab('overview', this)"><i class="fas fa-chart-line"></i> {{ __('Overview') }}</button></li>
            @endif
            @if($canSeeTabDecision)
            <li><button class="cc-nav-tab-btn {{ $activeTabKey === 'decision' ? 'active' : '' }}" onclick="switchMainTab('decision', this)"><i class="fas fa-brain"></i> {{ __('Decision') }}</button></li>
            @endif
            @if($canSeeTabOperations)
            <li><button class="cc-nav-tab-btn {{ $activeTabKey === 'operations' ? 'active' : '' }}" onclick="switchMainTab('operations', this)"><i class="fas fa-sliders"></i> {{ __('Operations') }}</button></li>
            @endif
            @if($canSeeTabProducts)
            <li><button class="cc-nav-tab-btn {{ $activeTabKey === 'products' ? 'active' : '' }}" onclick="switchMainTab('products', this)"><i class="fas fa-boxes-stacked"></i> {{ __('Products') }}</button></li>
            @endif
            @if($canSeeTabMarketing && is_online_enabled())
            <li><button class="cc-nav-tab-btn {{ $activeTabKey === 'marketing' ? 'active' : '' }}" onclick="switchMainTab('marketing', this)"><i class="fas fa-bullhorn"></i> {{ __('Marketing') }}</button></li>
            @endif
            @if($canSeeTabCustomers)
            <li><button class="cc-nav-tab-btn {{ $activeTabKey === 'customers' ? 'active' : '' }}" onclick="switchMainTab('customers', this)"><i class="fas fa-users"></i> {{ __('Customers & Team') }}</button></li>
            @endif
            @if($canSeeTabActivity)
            <li><button class="cc-nav-tab-btn {{ $activeTabKey === 'activity' ? 'active' : '' }}" onclick="switchMainTab('activity', this)"><i class="fas fa-clock-rotate-left"></i> {{ __('Activity') }}</button></li>
            @endif
        </ul>

        {{-- Right: Global Period Filter & Refresh --}}
        <div class="cc-strip-controls">
            @if(auth()->check() && (auth()->user()->isSuperAdmin() || auth()->user()->isAdmin() || auth()->user()->id == 1 || check_permission('role.edit') || check_permission('user.permissions')))
                <a href="{{ route('roles-permission.index') }}" class="cc-perm-btn d-none d-md-inline-flex mr-1" title="{{ __('Manage Dashboard Permissions') }}">
                    <i class="feather icon-shield"></i> {{ __('ড্যাশবোর্ড পারমিশন') }}
                </a>
            @endif

            <div class="cc-filter-dropdown-box">
                <i class="fas fa-calendar-days" style="color: #872c00; font-size: 0.8rem;"></i>
                <select id="globalPeriodSelect" class="cc-filter-select" onchange="changeGlobalFilter(this.value)">
                    <option value="1D" {{ in_array(($filter ?? '1D'), ['1D', 'Today', 'today']) ? 'selected' : '' }}>1D</option>
                    <option value="2D" {{ in_array(($filter ?? ''), ['2D', 'Yesterday', 'yesterday']) ? 'selected' : '' }}>2D</option>
                    <option value="7D" {{ in_array(($filter ?? ''), ['7D', '7-days', 'last-7-days']) ? 'selected' : '' }}>7D</option>
                    <option value="30D" {{ in_array(($filter ?? ''), ['30D', 'This-month', 'this-month']) ? 'selected' : '' }}>30D</option>
                    <option value="365D" {{ in_array(($filter ?? ''), ['365D', 'This-year', 'this-year']) ? 'selected' : '' }}>365D</option>
                </select>
            </div>

            <button onclick="refreshDashboardAJAX()" class="btn-dash-refresh" title="{{ __('Refresh Dashboard Data') }}">
                <i class="fas fa-rotate" id="refreshSpinIcon"></i>
            </button>
        </div>
    </div>

    {{-- ==========================================================================
         PANEL 1: MY DASHBOARD (MAIN COMPREHENSIVE VIEW)
         ========================================================================== --}}
    @if($canSeeMyDashboard)
    <div id="tab-panel-mydashboard" class="tab-content-panel {{ $activeTabKey === 'mydashboard' ? 'active' : '' }}">
        
        {{-- 3. ECOMDRIVE 4-TIER KPI METRIC CARDS (SALE, PURCHASE, EXPENSE, PROFIT) --}}
        @if($canSeeKpi)
        <div class="row row-deck mb-2">
            {{-- 1. Total Sale --}}
            <div class="col-6 col-md-6 col-lg-3 mb-2 px-1 px-sm-2">
                <div class="cc-kpi-card cc-kpi-sale">
                    <div class="kpi-card-header">
                        <span class="kpi-card-title"><i class="fas fa-sack-dollar mr-1"></i> {{ __('Total Sale') }}</span>
                    </div>
                    <div class="kpi-metric-val" id="kpiSale">৳ {{ number_format($data['sale'] ?? 0, 2) }}</div>
                    <div class="kpi-growth-row">
                        <span class="kpi-growth-pill" id="kpiSaleGrowth">
                            <i class="fas fa-arrow-trend-up"></i> {{ $data['revenue_growth'] ?? 100 }}%
                        </span>
                        <span class="kpi-prev-text" style="font-size: 0.72rem;" id="kpiPrevSale">{{ __('Previous') }} ৳ {{ number_format($data['prev_sale'] ?? 0, 2) }}</span>
                    </div>
                </div>
            </div>

            {{-- 2. Total Purchase --}}
            <div class="col-6 col-md-6 col-lg-3 mb-2 px-1 px-sm-2">
                <div class="cc-kpi-card cc-kpi-purchase">
                    <div class="kpi-card-header">
                        <span class="kpi-card-title"><i class="fas fa-cart-shopping mr-1"></i> {{ __('Total Purchase') }}</span>
                    </div>
                    <div class="kpi-metric-val" id="kpiPurchase">৳ {{ number_format($data['purchase'] ?? 0, 2) }}</div>
                    <div class="kpi-growth-row">
                        <span class="kpi-growth-pill" id="kpiPurchaseGrowth">
                            <i class="fas fa-arrow-trend-up"></i> {{ $data['purchase_growth'] ?? 100 }}%
                        </span>
                        <span class="kpi-prev-text" style="font-size: 0.72rem;" id="kpiPrevPurchase">{{ __('Previous') }} ৳ {{ number_format($data['prev_purchase'] ?? 0, 2) }}</span>
                    </div>
                </div>
            </div>

            {{-- 3. Total Expense --}}
            <div class="col-6 col-md-6 col-lg-3 mb-2 px-1 px-sm-2">
                <div class="cc-kpi-card cc-kpi-expense">
                    <div class="kpi-card-header">
                        <span class="kpi-card-title"><i class="fas fa-file-invoice-dollar mr-1"></i> {{ __('Total Expense') }}</span>
                    </div>
                    <div class="kpi-metric-val" id="kpiExpense">৳ {{ number_format($data['expense'] ?? 0, 2) }}</div>
                    <div class="kpi-growth-row">
                        <span class="kpi-growth-pill" id="kpiExpenseGrowth">
                            <i class="fas fa-arrow-trend-up"></i> {{ $data['expense_growth'] ?? 100 }}%
                        </span>
                        <span class="kpi-prev-text" style="font-size: 0.72rem;" id="kpiPrevExpense">{{ __('Previous') }} ৳ {{ number_format($data['prev_expense'] ?? 0, 2) }}</span>
                    </div>
                </div>
            </div>

            {{-- 4. Net Profit --}}
            <div class="col-6 col-md-6 col-lg-3 mb-2 px-1 px-sm-2">
                <div class="cc-kpi-card cc-kpi-profit">
                    <div class="kpi-card-header">
                        <span class="kpi-card-title"><i class="fas fa-chart-line mr-1"></i> {{ __('Net Profit') }}</span>
                    </div>
                    <div class="kpi-metric-val" id="kpiProfit">৳ {{ number_format($data['profit'] ?? 0, 2) }}</div>
                    <div class="kpi-growth-row">
                        <span class="kpi-growth-pill" id="kpiProfitGrowth">
                            <i class="fas fa-arrow-trend-up"></i> {{ $data['profit_growth'] ?? 100 }}%
                        </span>
                        <span class="kpi-prev-text" style="font-size: 0.72rem;" id="kpiPrevProfit">{{ __('Previous') }} ৳ {{ number_format($data['prev_profit'] ?? 0, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- ==========================================================================
             3.1 BANK & PAYMENT CHANNEL SALES BREAKDOWN (ACTIVE TODAY)
             ========================================================================== --}}
        @php
            $activeBankCollections = $data['bank_collections'] ?? [];
            $allBankCollections = $data['all_bank_collections'] ?? $activeBankCollections;
            $totalBankCollectedVal = $data['total_bank_collected'] ?? 0;
            $activeCount = count($activeBankCollections);
            $allCount = count($allBankCollections);
        @endphp
        <div class="bank-collections-card mb-3">
            <div class="bank-collections-header">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h6 class="bank-collections-title mb-0">
                        <span class="bank-header-icon"><i class="fas fa-building-columns"></i></span>
                        <span>{{ __('Sales by Payment Channel & Bank') }}</span>
                    </h6>
                    <span class="bank-subtitle-pill d-none d-sm-inline-flex">
                        <i class="fas fa-layer-group mr-1"></i> {{ __('Live Collection Breakdown') }}
                    </span>
                    @if($activeCount > 0)
                        <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.7rem; border-radius: 6px;">
                            <span id="activeChannelsCountBadge">{{ $activeCount }}</span> {{ $activeCount == 1 ? __('Active Channel') : __('Active Channels') }}
                        </span>
                    @endif
                </div>
                <div class="bank-header-actions">
                    <div class="bank-total-badge">
                        <span class="bank-total-label">{{ __('Total Collected') }}:</span>
                        <strong class="bank-total-val" id="bankTotalCollectedVal">৳ {{ number_format($totalBankCollectedVal, 2) }}</strong>
                    </div>

                    @if($allCount > $activeCount)
                    <button type="button" class="btn-toggle-all-banks" id="btnToggleAllBanks" onclick="toggleAllBankChannels()" title="{{ __('Toggle all accounts including ৳0 balance') }}">
                        <i class="fas fa-eye" id="toggleBanksIcon"></i>
                        <span id="toggleBanksText">{{ __('Show All') }} ({{ $allCount }})</span>
                    </button>
                    @endif

                    @if(check_permission('bank-account.index') || main_menu_permission('bank-account') || main_menu_permission('financial'))
                    <a href="{{ url('bank-account') }}" class="btn-bank-quicklink" title="{{ __('Bank Accounts & Capital') }}">
                        <i class="fas fa-arrow-up-right-from-square"></i>
                    </a>
                    @endif
                </div>
            </div>

            {{-- 1. Active Channels with Sales (Default View: Table-Style Ledger) --}}
            <div class="bank-channel-grid" id="bankChannelGrid">
                @if($activeCount > 0)
                    <div class="bank-ledger-thead">
                        <span>{{ __('Payment Channel / Account') }}</span>
                        <span>{{ __('Collected Amount') }}</span>
                    </div>
                @endif
                @forelse($activeBankCollections as $b)
                    <div class="bank-channel-item">
                        <div class="bank-ledger-left">
                            <div class="bank-channel-icon" style="background: {{ $b['theme_bg'] }}; color: {{ $b['theme_color'] }};">
                                <i class="{{ $b['icon'] }}"></i>
                            </div>
                            <div class="bank-channel-body">
                                <div class="bank-channel-name" title="{{ $b['bank_name'] }}">{{ $b['bank_name'] }}</div>
                                <div class="bank-channel-acc">
                                    {{ $b['account_number'] }} &bull; {{ $b['invoices_count'] }} {{ $b['invoices_count'] == 1 ? __('Sale') : __('Sales') }}
                                </div>
                            </div>
                        </div>
                        <div class="bank-ledger-right">
                            <span class="bank-channel-badge">
                                {{ ($b['share_pct'] ?? 0) > 0 ? $b['share_pct'].'%' : '100%' }}
                            </span>
                            <div class="bank-channel-amount" style="color: {{ $b['theme_color'] }};">
                                ৳ {{ $b['amount_fmt'] }}
                            </div>
                            <span class="bank-active-dot" title="{{ __('Active Inflow') }}"></span>
                        </div>
                    </div>
                @empty
                    <div class="bank-empty-ledger" id="bankEmptyMsg">
                        <i class="fas fa-wallet mr-2" style="color: #94a3b8;"></i>{{ __('No payment collections recorded for this period yet.') }}
                    </div>
                @endforelse
            </div>

            {{-- 2. Hidden All Channels (Toggled by Show All button) --}}
            <div class="bank-channel-grid" id="bankChannelGridAll" style="display: none;">
                @if($allCount > 0)
                    <div class="bank-ledger-thead">
                        <span>{{ __('Payment Channel / Account') }}</span>
                        <span>{{ __('Collected Amount') }}</span>
                    </div>
                @endif
                @foreach($allBankCollections as $b)
                    @php
                        $hasSales = ($b['amount'] ?? 0) > 0;
                        $amountColor = $hasSales ? ($b['theme_color'] ?? '#0f172a') : 'var(--cc-text-muted)';
                        $sharePct = ($b['share_pct'] ?? 0) > 0 ? $b['share_pct'].'%' : ($hasSales ? '100%' : '0%');
                    @endphp
                    <div class="bank-channel-item">
                        <div class="bank-ledger-left">
                            <div class="bank-channel-icon" style="background: {{ $b['theme_bg'] }}; color: {{ $b['theme_color'] }};">
                                <i class="{{ $b['icon'] }}"></i>
                            </div>
                            <div class="bank-channel-body">
                                <div class="bank-channel-name" title="{{ $b['bank_name'] }}">{{ $b['bank_name'] }}</div>
                                <div class="bank-channel-acc">
                                    {{ $b['account_number'] }} &bull; {{ $b['invoices_count'] }} {{ $b['invoices_count'] == 1 ? __('Sale') : __('Sales') }}
                                </div>
                            </div>
                        </div>
                        <div class="bank-ledger-right">
                            <span class="bank-channel-badge">{{ $sharePct }}</span>
                            <div class="bank-channel-amount" style="color: {{ $amountColor }};">
                                ৳ {{ $b['amount_fmt'] }}
                            </div>
                            @if($hasSales)
                                <span class="bank-active-dot" title="{{ __('Active Inflow') }}"></span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ==========================================================================
             bKash / Nagad Style Core Services & Quick Navigation Grid
             ========================================================================== --}}
        @if($canSeeServices)
        <div class="bkash-services-card">
            <div class="bkash-services-header">
                <h6 class="bkash-services-title">
                    <span style="color: #872c00;"><i class="fas fa-cubes-stacked"></i></span>
                    <span>{{ __('Quick Services & Direct Actions') }}</span>
                </h6>
                <span class="text-muted" style="font-size: 0.7rem; font-weight: 700;">
                    {{ __('Click to Open Module') }}
                </span>
            </div>

            <div class="bkash-services-grid">
                {{-- 1. POS Sale --}}
                @if(check_permission('invoice.create'))
                <a href="{{ route('invoice.create') }}" class="bkash-service-item" title="{{ __('POS Terminal') }}">
                    <div class="bkash-icon-circle bk-icon-orange">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5M5.25 3.75v16.5m13.5-16.5v16.5" />
                        </svg>
                    </div>
                    <span class="bkash-service-label">{{ __('POS Sale') }}</span>
                </a>
                @endif

                {{-- 2. Purchase --}}
                @if(check_permission('purchase.create') || check_permission('purchase.index'))
                <a href="{{ route('purchase.create') }}" class="bkash-service-item" title="{{ __('Purchase Entry') }}">
                    <div class="bkash-icon-circle bk-icon-blue">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>
                    </div>
                    <span class="bkash-service-label">{{ __('Purchase') }}</span>
                </a>
                @endif

                {{-- 3. Products --}}
                @if(check_permission('product.index'))
                <a href="{{ route('product.index') }}" class="bkash-service-item" title="{{ __('Product List') }}">
                    <div class="bkash-icon-circle bk-icon-emerald">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                        </svg>
                    </div>
                    <span class="bkash-service-label">{{ __('Products') }}</span>
                </a>
                @endif

                {{-- 4. Live Stock --}}
                @if(check_permission('report.stock') || check_permission('product.index'))
                <a href="{{ route('report.stock') }}" class="bkash-service-item" title="{{ __('Live Stock Inventory') }}">
                    <div class="bkash-icon-circle bk-icon-amber">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                        </svg>
                    </div>
                    <span class="bkash-service-label">{{ __('Stock') }}</span>
                </a>
                @endif

                {{-- 5. Bank & Accounts --}}
                @if(check_permission('bank-account.index') || main_menu_permission('bank-account') || main_menu_permission('financial'))
                <a href="{{ url('bank-account') }}" class="bkash-service-item" title="{{ __('Bank Accounts & Capital') }}">
                    <div class="bkash-icon-circle bk-icon-purple">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.5m-15 10.5V10.5m-1.5 0h18" />
                        </svg>
                    </div>
                    <span class="bkash-service-label">{{ __('Bank & Acc') }}</span>
                </a>
                @endif

                {{-- 6. Customers --}}
                @if(check_permission('customer.index'))
                <a href="{{ route('customer.index') }}" class="bkash-service-item" title="{{ __('Customer Management') }}">
                    <div class="bkash-icon-circle bk-icon-cyan">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                    </div>
                    <span class="bkash-service-label">{{ __('Customers') }}</span>
                </a>
                @endif

                {{-- 7. Suppliers --}}
                @if(check_permission('supplier.index'))
                <a href="{{ route('supplier.index') }}" class="bkash-service-item" title="{{ __('Supplier Directory') }}">
                    <div class="bkash-icon-circle bk-icon-indigo">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.25V4.125C14.25 3.504 13.746 3 13.125 3h-9.75C2.754 3 2.25 3.504 2.25 4.125v10.125c0 .621.504 1.125 1.125 1.125h.375m10.5-7.5h2.625c.621 0 1.125.504 1.125 1.125v3.375H14.25V7.875z" />
                        </svg>
                    </div>
                    <span class="bkash-service-label">{{ __('Suppliers') }}</span>
                </a>
                @endif

                {{-- 8. Expenses --}}
                @if(check_permission('expense.index'))
                <a href="{{ route('expense.index') }}" class="bkash-service-item" title="{{ __('Expense Tracker') }}">
                    <div class="bkash-icon-circle bk-icon-rose">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                        </svg>
                    </div>
                    <span class="bkash-service-label">{{ __('Expenses') }}</span>
                </a>
                @endif

                {{-- 9. Sales History --}}
                @if(check_permission('invoice.index'))
                <a href="{{ route('invoice.index') }}" class="bkash-service-item" title="{{ __('Sales Orders History') }}">
                    <div class="bkash-icon-circle bk-icon-slate">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                    </div>
                    <span class="bkash-service-label">{{ __('Sales List') }}</span>
                </a>
                @endif

                {{-- 10. Quotations --}}
                @if(check_permission('quotation.index'))
                <a href="{{ route('quotation.index') }}" class="bkash-service-item" title="{{ __('Quotations & Estimates') }}">
                    <div class="bkash-icon-circle bk-icon-teal">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="bkash-service-label">{{ __('Quotations') }}</span>
                </a>
                @endif

                {{-- 11. Reports --}}
                @if(check_permission('report.sale') || check_permission('report.index'))
                <a href="{{ route('report.sale') }}" class="bkash-service-item" title="{{ __('Sales Reports & Analytics') }}">
                    <div class="bkash-icon-circle bk-icon-red">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                        </svg>
                    </div>
                    <span class="bkash-service-label">{{ __('Reports') }}</span>
                </a>
                @endif

                {{-- 12. Settings --}}
                @if(check_permission('setting.index'))
                <a href="{{ route('setting.index') }}" class="bkash-service-item" title="{{ __('Settings & Configurations') }}">
                    <div class="bkash-icon-circle bk-icon-violet">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                        </svg>
                    </div>
                    <span class="bkash-service-label">{{ __('Settings') }}</span>
                </a>
                @endif
            </div>
        </div>
        @endif

        {{-- 4. ECOMDRIVE BENTO DONUT CHARTS ROW --}}
        @if(is_online_enabled() && ($canSeeOrderStatus || $canSeeOrderSources))
        <div class="row mb-3">
            {{-- Status Breakdown --}}
            @if($canSeeOrderStatus)
            <div class="{{ $canSeeOrderSources ? 'col-12 col-lg-6 mb-3 mb-lg-0' : 'col-12' }}">
                <div class="cc-bento-card">
                    <div class="cc-bento-header">
                        <div class="bento-subtab-group">
                            <button class="bento-subtab-btn active" onclick="switchOrderStatusTab('web', this)">{{ __('Web Orders') }}</button>
                            <button class="bento-subtab-btn" onclick="switchOrderStatusTab('all', this)">{{ __('All Orders') }}</button>
                        </div>
                        <span class="text-muted font-weight-bold" style="font-size: 0.74rem;">
                            <i class="fas fa-chart-donut mr-1" style="color: #872c00;"></i> {{ __('Status Breakdown') }}
                        </span>
                    </div>

                    <div class="donut-chart-container">
                        <canvas id="orderStatusDonutChart" width="200" height="200"></canvas>
                        <div class="donut-center-info">
                            <div class="donut-center-count" id="donutStatusTotalCount">{{ $data['total_orders'] ?? 0 }}</div>
                            <div class="donut-center-label">{{ __('Total Orders') }}</div>
                        </div>
                    </div>

                    <div class="bento-legend-grid">
                        <div class="bento-legend-item">
                            <span><span class="legend-color-dot approved"></span> {{ __('Approved') }}</span>
                            <b id="legendApprovedVal">{{ $statusCounts['approved'] ?? 0 }}</b>
                        </div>
                        <div class="bento-legend-item">
                            <span><span class="legend-color-dot processing"></span> {{ __('Processing') }}</span>
                            <b id="legendProcessingVal">{{ $statusCounts['processing'] ?? 0 }}</b>
                        </div>
                        <div class="bento-legend-item">
                            <span><span class="legend-color-dot delivered"></span> {{ __('Delivered') }}</span>
                            <b id="legendDeliveredVal">{{ $statusCounts['delivered'] ?? 0 }}</b>
                        </div>
                        <div class="bento-legend-item">
                            <span><span class="legend-color-dot cancelled"></span> {{ __('Cancelled') }}</span>
                            <b id="legendCancelledVal">{{ $statusCounts['cancelled'] ?? 0 }}</b>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Orders by Source --}}
            @if($canSeeOrderSources)
            <div class="{{ $canSeeOrderStatus ? 'col-12 col-lg-6' : 'col-12' }}">
                <div class="cc-bento-card">
                    <div class="cc-bento-header">
                        <span class="cc-bento-title">
                            <i class="fas fa-pie-chart" style="color: #872c00;"></i> {{ __('Orders by Source') }}
                        </span>
                        <div class="bento-view-toggle">
                            <span>VIEW</span>
                            <div class="view-toggle-pill-wrap">
                                <button class="view-toggle-btn active" id="btnViewChart" onclick="switchSourceView('chart', this)">
                                    <i class="fas fa-chart-pie mr-1"></i> {{ __('Chart') }}
                                </button>
                                <button class="view-toggle-btn" id="btnViewTable" onclick="switchSourceView('table', this)">
                                    <i class="fas fa-table mr-1"></i> {{ __('Table') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="sourceChartView" class="donut-chart-container">
                        <canvas id="orderSourceDonutChart" width="200" height="200"></canvas>
                        <div class="donut-center-info">
                            <div class="donut-center-count" id="donutSourceTotalVal">{{ $data['total_orders'] ?? 0 }}</div>
                            <div class="donut-center-label">{{ __('Total Source') }}</div>
                        </div>
                    </div>

                    <div id="sourceTableView" style="display: none; height: 210px; overflow-y: auto;">
                        <table class="bento-table-view">
                            <thead>
                                <tr>
                                    <th>{{ __('Source') }}</th>
                                    <th>{{ __('Orders') }}</th>
                                    <th>{{ __('Amount') }}</th>
                                    <th>{{ __('Share') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="legend-color-dot web"></span> {{ __('Web Online Store') }}</td>
                                    <td id="tblWebOrdersCount">{{ $sourcesData['web'] ?? 0 }}</td>
                                    <td>৳ {{ number_format(($data['sale'] ?? 0) * 0.4, 2) }}</td>
                                    <td id="tblWebShare">
                                        {{ ($data['total_orders'] ?? 0) > 0 ? round((($sourcesData['web'] ?? 0) / $data['total_orders']) * 100) : 0 }}%
                                    </td>
                                </tr>
                                <tr>
                                    <td><span class="legend-color-dot pos"></span> {{ __('Direct POS Counter') }}</td>
                                    <td id="tblPosOrdersCount">{{ $sourcesData['pos'] ?? 0 }}</td>
                                    <td>৳ {{ number_format(($data['sale'] ?? 0) * 0.6, 2) }}</td>
                                    <td id="tblPosShare">
                                        {{ ($data['total_orders'] ?? 0) > 0 ? round((($sourcesData['pos'] ?? 0) / $data['total_orders']) * 100) : 0 }}%
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="bento-legend-grid">
                        <div class="bento-legend-item">
                            <span><span class="legend-color-dot web"></span> {{ __('Web Orders') }}</span>
                            <b id="legendWebSourceVal">{{ $sourcesData['web'] ?? 0 }}</b>
                        </div>
                        <div class="bento-legend-item">
                            <span><span class="legend-color-dot pos"></span> {{ __('POS Counter') }}</span>
                            <b id="legendPosSourceVal">{{ $sourcesData['pos'] ?? 0 }}</b>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
        @endif



        {{-- 6. ONLINE PIPELINE QUICK COUNTERS STRIP --}}
        @if(is_online_enabled() && $canSeePipeline)
        <div class="modern-card mb-3">
            <div class="modern-card-header py-2.5">
                <span class="modern-card-title" style="font-size: 0.85rem;">
                    <i class="fas fa-truck-fast" style="color: #872c00;"></i> {{ __('Online Web Orders Fulfillment Pipeline') }}
                </span>
                <a href="{{ route('invoice.online.sale') }}" class="font-weight-bold" style="color: #872c00; font-size: 0.75rem;">
                    {{ __('Web Order List') }} &rarr;
                </a>
            </div>
            <div class="modern-card-body p-2.5">
                <div class="row no-gutters" style="gap: 8px;">
                    <div class="col">
                        <a href="{{ route('invoice.online.sale') }}?status=all" class="dash-order-stat-tile orange">
                            <div style="font-size: 0.65rem; font-weight: 800; text-transform: uppercase;">{{ __('Total Web') }}</div>
                            <div style="font-size: 1.25rem; font-weight: 900;">{{ $total_orders_count }}</div>
                        </a>
                    </div>
                    <div class="col">
                        <a href="{{ route('invoice.online.sale') }}?status=pending" class="dash-order-stat-tile orange">
                            <div style="font-size: 0.65rem; font-weight: 800; text-transform: uppercase;">{{ __('Pending') }}</div>
                            <div style="font-size: 1.25rem; font-weight: 900;">{{ $pending_orders_count }}</div>
                        </a>
                    </div>
                    <div class="col">
                        <a href="{{ route('invoice.online.sale') }}?status=shipped" class="dash-order-stat-tile blue">
                            <div style="font-size: 0.65rem; font-weight: 800; text-transform: uppercase;">{{ __('Shipped') }}</div>
                            <div style="font-size: 1.25rem; font-weight: 900;">{{ $shipped_orders_count }}</div>
                        </a>
                    </div>
                    <div class="col">
                        <a href="{{ route('invoice.online.sale') }}?status=delivered" class="dash-order-stat-tile green">
                            <div style="font-size: 0.65rem; font-weight: 800; text-transform: uppercase;">{{ __('Delivered') }}</div>
                            <div style="font-size: 1.25rem; font-weight: 900;">{{ $completed_delivered_count }}</div>
                        </a>
                    </div>
                    <div class="col">
                        <a href="{{ route('invoice.online.sale') }}?status=cancelled" class="dash-order-stat-tile red">
                            <div style="font-size: 0.65rem; font-weight: 800; text-transform: uppercase;">{{ __('Cancelled') }}</div>
                            <div style="font-size: 1.25rem; font-weight: 900;">{{ $cancelled_orders_count }}</div>
                        </a>
                    </div>
                    <div class="col">
                        <a href="{{ route('invoice.online.sale') }}?status=returned" class="dash-order-stat-tile slate">
                            <div style="font-size: 0.65rem; font-weight: 800; text-transform: uppercase;">{{ __('Returned') }}</div>
                            <div style="font-size: 1.25rem; font-weight: 900;">{{ $returned_orders_count }}</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif


        {{-- 8. SALES & PURCHASE BAR CHART + OVERALL INFO SNAPSHOT --}}
        @if($canSeeTrend || $canSeeSnapshot)
        <div class="row mb-3">
            @if($canSeeTrend)
            <div class="{{ $canSeeSnapshot ? 'col-xl-8 col-lg-8 mb-3 mb-lg-0' : 'col-12' }}">
                <div class="modern-card h-100 mb-0 d-flex flex-column justify-content-between">
                    <div class="modern-card-header">
                        <div>
                            <h5 class="modern-card-title">
                                <i class="fas fa-chart-bar" style="color: #872c00;"></i> {{ __('Sales & Purchase Performance') }}
                            </h5>
                            <p class="modern-card-subtitle">{{ __('Annual monthly revenue vs procurement trend') }}</p>
                        </div>
                        <div class="d-flex align-items-center" style="gap: 12px; font-size: 0.74rem; font-weight: 700;">
                            <span style="color: #872c00;"><i class="fas fa-square mr-1"></i> {{ __('Sales') }}</span>
                            <span style="color: #475569;"><i class="fas fa-square mr-1"></i> {{ __('Purchase') }}</span>
                        </div>
                    </div>
                    <div class="modern-card-body" style="height: 280px; position: relative;">
                        <canvas id="monthlyTrendChart"></canvas>
                    </div>
                </div>
            </div>
            @endif

            @if($canSeeSnapshot)
            <div class="{{ $canSeeTrend ? 'col-xl-4 col-lg-4' : 'col-12' }}">
                <div class="modern-card h-100 mb-0 d-flex flex-column justify-content-between">
                    <div class="modern-card-header">
                        <div>
                            <h5 class="modern-card-title">
                                <i class="fas fa-pie-chart" style="color: #872c00;"></i> {{ __('Overall Snapshot') }}
                            </h5>
                            <p class="modern-card-subtitle">{{ __('Real-time counter records') }}</p>
                        </div>
                    </div>
                    <div class="modern-card-body">
                        <div class="row no-gutters mb-3" style="gap: 6px;">
                            <div class="col p-2 text-center border rounded" style="background: var(--cc-subnav-bg);">
                                <i class="fas fa-truck mb-1" style="color: #872c00;"></i>
                                <div style="font-size: 0.65rem; font-weight: 800; color: var(--cc-text-muted);">{{ __('Suppliers') }}</div>
                                <div style="font-size: 1.1rem; font-weight: 900;">{{ $total_suppliers ?? 0 }}</div>
                            </div>
                            <div class="col p-2 text-center border rounded" style="background: var(--cc-subnav-bg);">
                                <i class="fas fa-users mb-1" style="color: #10b981;"></i>
                                <div style="font-size: 0.65rem; font-weight: 800; color: var(--cc-text-muted);">{{ __('Customers') }}</div>
                                <div style="font-size: 1.1rem; font-weight: 900;">{{ $total_customer ?? 0 }}</div>
                            </div>
                            <div class="col p-2 text-center border rounded" style="background: var(--cc-subnav-bg);">
                                <i class="fas fa-file-invoice mb-1" style="color: #ff6b00;"></i>
                                <div style="font-size: 0.65rem; font-weight: 800; color: var(--cc-text-muted);">{{ __('Invoices') }}</div>
                                <div style="font-size: 1.1rem; font-weight: 900;">{{ $total_invoice_count ?? 0 }}</div>
                            </div>
                        </div>

                        <div class="p-2.5 rounded border" style="background: var(--cc-subnav-bg);">
                            <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 0.75rem;">
                                <span class="text-muted font-weight-bold">{{ __('Stock Expected Sale Value') }}</span>
                                <span class="font-weight-bold text-success">{{ $currency }} {{ number_format($available_stock_sale_val ?? 0, 0) }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center" style="font-size: 0.75rem;">
                                <span class="text-muted font-weight-bold">{{ __('Total Stock Cost') }}</span>
                                <span class="font-weight-bold" style="color: #872c00;">{{ $currency }} {{ number_format($totalPrice ?? 0, 0) }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="px-3 py-2 border-top d-flex justify-content-between align-items-center" style="font-size: 0.72rem; border-color: var(--cc-border);">
                        <span class="text-muted font-weight-bold">{{ __('Potential Markup') }}</span>
                        <span class="font-weight-bold text-success">+{{ $stockMarkupRate }}% Margin</span>
                    </div>
                </div>
            </div>
            @endif
        </div>
        @endif

        {{-- 9. SUMMARY & OPERATIONS INTELLIGENCE HUB --}}
        @if($canSeeOperations)
        <div class="modern-card mb-3">
            <div class="modern-card-header p-2 border-bottom-0">
                <div class="sum-view-toggle-wrap">
                    <button type="button" class="sum-view-btn active" id="btnSumAnalytics" onclick="switchSummaryView('analytics')">
                        <i class="fas fa-chart-line mr-1.5"></i> {{ __('Flow Matrix') }}
                    </button>
                    <button type="button" class="sum-view-btn" id="btnSumGrid" onclick="switchSummaryView('grid')">
                        <i class="fas fa-th-large mr-1.5"></i> {{ __('10-Metric Cards') }}
                    </button>
                </div>
            </div>

            <div class="modern-card-body">
                <div id="summaryViewAnalytics">
                    <div class="row">
                        <div class="col-6 col-md-6 col-lg-4 mb-2 px-1 px-sm-2">
                            <a href="{{ route('invoice.index') }}" class="modern-op-card op-card-sale">
                                <div class="d-flex align-items-center overflow-hidden mr-2">
                                    <div class="summary-op-icon green"><i class="fas fa-sack-dollar"></i></div>
                                    <div class="text-truncate">
                                        <div class="card-title-text" style="font-size: 0.72rem; color: #047857; font-weight: 600;">{{ __('Total Sale Amount') }}</div>
                                        <div class="card-val-text font-weight-bold" style="font-size: 1.05rem; color: #065f46;">{{ $currency }} {{ number_format($totalSalesVal, 0) }}</div>
                                        <div class="card-sub-text" style="font-size: 0.67rem; color: #059669;">{{ $invoicesCountVal }} Invoices</div>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right" style="color: #10b981; font-size: 0.8rem;"></i>
                            </a>
                        </div>

                        <div class="col-6 col-md-6 col-lg-4 mb-2 px-1 px-sm-2">
                            <a href="{{ route('report.customer-due') }}" class="modern-op-card op-card-custdue">
                                <div class="d-flex align-items-center overflow-hidden mr-2">
                                    <div class="summary-op-icon rose"><i class="fas fa-hand-holding-usd"></i></div>
                                    <div class="text-truncate">
                                        <div class="card-title-text" style="font-size: 0.72rem; color: #b45309; font-weight: 600;">{{ __('Total Customer Due') }}</div>
                                        <div class="card-val-text font-weight-bold" style="font-size: 1.05rem; color: #92400e;">{{ $currency }} {{ number_format($totalSalesDueVal, 0) }}</div>
                                        <div class="card-sub-text" style="font-size: 0.67rem; color: #d97706;">{{ $salesDueRate }}% Uncollected</div>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right" style="color: #f59e0b; font-size: 0.8rem;"></i>
                            </a>
                        </div>

                        <div class="col-6 col-md-6 col-lg-4 mb-2 px-1 px-sm-2">
                            <a href="{{ route('purchase.index') }}" class="modern-op-card op-card-purchase">
                                <div class="d-flex align-items-center overflow-hidden mr-2">
                                    <div class="summary-op-icon slate"><i class="fas fa-shopping-cart"></i></div>
                                    <div class="text-truncate">
                                        <div class="card-title-text" style="font-size: 0.72rem; color: #1d4ed8; font-weight: 600;">{{ __('Total Purchase Amount') }}</div>
                                        <div class="card-val-text font-weight-bold" style="font-size: 1.05rem; color: #1e3a8a;">{{ $currency }} {{ number_format($totalPurchaseVal, 0) }}</div>
                                        <div class="card-sub-text" style="font-size: 0.67rem; color: #2563eb;">{{ __('Procurement Cost') }}</div>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right" style="color: #3b82f6; font-size: 0.8rem;"></i>
                            </a>
                        </div>

                        <div class="col-6 col-md-6 col-lg-4 mb-2 px-1 px-sm-2">
                            <a href="{{ route('report.supplier-due') }}" class="modern-op-card op-card-suppdue">
                                <div class="d-flex align-items-center overflow-hidden mr-2">
                                    <div class="summary-op-icon red"><i class="fas fa-history"></i></div>
                                    <div class="text-truncate">
                                        <div class="card-title-text" style="font-size: 0.72rem; color: #be123c; font-weight: 600;">{{ __('Total Supplier Due') }}</div>
                                        <div class="card-val-text font-weight-bold" style="font-size: 1.05rem; color: #9f1239;">{{ $currency }} {{ number_format($totalPurchaseDueVal, 0) }}</div>
                                        <div class="card-sub-text" style="font-size: 0.67rem; color: #e11d48;">{{ $purchaseDueRate }}% Payable</div>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right" style="color: #f43f5e; font-size: 0.8rem;"></i>
                            </a>
                        </div>

                        <div class="col-6 col-md-6 col-lg-4 mb-2 px-1 px-sm-2">
                            <a href="{{ route('report.stock') }}" class="modern-op-card op-card-stock">
                                <div class="d-flex align-items-center overflow-hidden mr-2">
                                    <div class="summary-op-icon purple"><i class="fas fa-layer-group"></i></div>
                                    <div class="text-truncate">
                                        <div class="card-title-text" style="font-size: 0.72rem; color: #7e22ce; font-weight: 600;">{{ __('Stock (Cost Value)') }}</div>
                                        <div class="card-val-text font-weight-bold" style="font-size: 1.05rem; color: #581c87;">{{ $currency }} {{ number_format($stockCostVal, 0) }}</div>
                                        <div class="card-sub-text" style="font-size: 0.67rem; color: #9333ea;">{{ $productsCountVal }} Products</div>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right" style="color: #a855f7; font-size: 0.8rem;"></i>
                            </a>
                        </div>

                        <div class="col-6 col-md-6 col-lg-4 mb-2 px-1 px-sm-2">
                            <a href="{{ route('return.sale') }}" class="modern-op-card op-card-return">
                                <div class="d-flex align-items-center overflow-hidden mr-2">
                                    <div class="summary-op-icon amber"><i class="fas fa-undo"></i></div>
                                    <div class="text-truncate">
                                        <div class="card-title-text" style="font-size: 0.72rem; color: #0e7490; font-weight: 600;">{{ __('Sales Return') }}</div>
                                        <div class="card-val-text font-weight-bold" style="font-size: 1.05rem; color: #155e75;">{{ $currency }} {{ number_format($salesReturnVal, 0) }}</div>
                                        <div class="card-sub-text" style="font-size: 0.67rem; color: #0891b2;">{{ __('Returned Products') }}</div>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right" style="color: #06b6d4; font-size: 0.8rem;"></i>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- 10-Metric Grid --}}
                <div id="summaryViewGrid" style="display: none;">
                    <div class="row">
                        <div class="col-6 col-md-6 col-lg-4 mb-2 px-1 px-sm-2"><div class="p-2.5 border rounded"><b>{{ __('Total Sales') }}:</b> <span class="text-success font-weight-bold float-right">{{ $currency }} {{ number_format($totalSalesVal, 0) }}</span></div></div>
                        <div class="col-6 col-md-6 col-lg-4 mb-2 px-1 px-sm-2"><div class="p-2.5 border rounded"><b>{{ __('Customer Dues') }}:</b> <span class="text-danger font-weight-bold float-right">{{ $currency }} {{ number_format($totalSalesDueVal, 0) }}</span></div></div>
                        <div class="col-6 col-md-6 col-lg-4 mb-2 px-1 px-sm-2"><div class="p-2.5 border rounded"><b>{{ __('Purchases') }}:</b> <span class="font-weight-bold float-right">{{ $currency }} {{ number_format($totalPurchaseVal, 0) }}</span></div></div>
                        <div class="col-6 col-md-6 col-lg-4 mb-2 px-1 px-sm-2"><div class="p-2.5 border rounded"><b>{{ __('Supplier Due') }}:</b> <span class="text-danger font-weight-bold float-right">{{ $currency }} {{ number_format($totalPurchaseDueVal, 0) }}</span></div></div>
                        <div class="col-6 col-md-6 col-lg-4 mb-2 px-1 px-sm-2"><div class="p-2.5 border rounded"><b>{{ __('Stock at Cost') }}:</b> <span class="font-weight-bold float-right" style="color: #872c00;">{{ $currency }} {{ number_format($stockCostVal, 0) }}</span></div></div>
                        <div class="col-6 col-md-6 col-lg-4 mb-2 px-1 px-sm-2"><div class="p-2.5 border rounded"><b>{{ __('Stock at Sale') }}:</b> <span class="text-success font-weight-bold float-right">{{ $currency }} {{ number_format($stockSaleVal, 0) }}</span></div></div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- 10. TOP PRODUCTS, LOW STOCK & RECENT INVOICES (3 COLS) --}}
        @php
            $feedCount = ($canSeeTopProducts ? 1 : 0) + ($canSeeLowStock ? 1 : 0) + ($canSeeRecentInvoices ? 1 : 0);
            $feedColClass = $feedCount === 3 ? 'col-12 col-md-6 col-xl-4' : ($feedCount === 2 ? 'col-12 col-md-6' : 'col-12');
        @endphp
        @if($feedCount > 0)
        <div class="row mb-2">
            {{-- Top Selling Products --}}
            @if($canSeeTopProducts)
            <div class="{{ $feedColClass }} mb-2 px-1 px-sm-2">
                <div class="modern-card h-100 mb-0">
                    <div class="modern-card-header">
                        <h5 class="modern-card-title">
                            <i class="fas fa-fire text-danger"></i> {{ __('Top Selling Products') }}
                        </h5>
                        <a href="{{ route('product.index') }}" class="font-weight-bold" style="color: #872c00; font-size: 0.74rem;">{{ __('View All') }}</a>
                    </div>
                    <div class="modern-card-body p-2.5">
                        @forelse($top_selling_products->take(5) as $item)
                            @php $product = $item->product; @endphp
                            <div class="dash-list-item">
                                <div class="d-flex align-items-center overflow-hidden mr-2">
                                    <div class="dash-thumb mr-2" style="color: #872c00;"><i class="fas fa-box"></i></div>
                                    <div class="text-truncate">
                                        <div class="font-weight-bold text-truncate" style="font-size: 0.8rem;">{{ $product?->name ?? __('Product') }}</div>
                                        <span class="text-muted" style="font-size: 0.68rem;">{{ $product?->barcode ?: 'Code: N/A' }}</span>
                                    </div>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <span class="dash-pill dash-pill-green mb-1">{{ number_format($item->total_qty, 0) }} sold</span>
                                    <div class="font-weight-bold" style="font-size: 0.78rem;">{{ $currency }}{{ number_format($product?->selling_price ?? 0, 0) }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-3 text-muted small">{{ __('No sales data recorded yet.') }}</div>
                        @endforelse
                    </div>
                </div>
            </div>
            @endif

            {{-- Low Stock Products --}}
            @if($canSeeLowStock)
            <div class="{{ $feedColClass }} mb-2 px-1 px-sm-2">
                <div class="modern-card h-100 mb-0">
                    <div class="modern-card-header">
                        <h5 class="modern-card-title">
                            <i class="fas fa-triangle-exclamation text-danger"></i> {{ __('Low Stock Alert') }}
                        </h5>
                        <a href="{{ route('report.stock') }}" class="font-weight-bold" style="color: #872c00; font-size: 0.74rem;">{{ __('All Stock') }}</a>
                    </div>
                    <div class="modern-card-body p-2.5">
                        @forelse($low_stock_products ?? [] as $product)
                            <div class="dash-list-item">
                                <div class="d-flex align-items-center overflow-hidden mr-2">
                                    <div class="dash-thumb mr-2" style="color: #ef4444;"><i class="fas fa-cubes"></i></div>
                                    <div class="text-truncate">
                                        <div class="font-weight-bold text-truncate" style="font-size: 0.8rem;">{{ $product->name }}</div>
                                        <span class="text-muted" style="font-size: 0.68rem;">{{ $product->barcode ?: 'Code: N/A' }}</span>
                                    </div>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <span class="dash-pill {{ $product->current_stock_qty <= 0 ? 'dash-pill-rose' : 'dash-pill-amber' }}">
                                        {{ $product->current_stock_qty <= 0 ? 'Out of Stock' : $product->current_stock_qty . ' left' }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-3 text-success small font-weight-bold">
                                <i class="fas fa-check-circle mr-1"></i> {{ __('All products are adequately stocked!') }}
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
            @endif

            {{-- Recent Invoices --}}
            @if($canSeeRecentInvoices)
            <div class="{{ $feedColClass }} mb-2 px-1 px-sm-2">
                <div class="modern-card h-100 mb-0">
                    <div class="modern-card-header">
                        <h5 class="modern-card-title">
                            <i class="fas fa-receipt" style="color: #872c00;"></i> {{ __('Recent Sales Orders') }}
                        </h5>
                        <a href="{{ route('invoice.index') }}" class="font-weight-bold" style="color: #872c00; font-size: 0.74rem;">{{ __('View All') }}</a>
                    </div>
                    <div class="modern-card-body p-2.5">
                        @forelse($recent_invoices ?? [] as $inv)
                            <div class="dash-list-item">
                                <div class="d-flex align-items-center overflow-hidden mr-2">
                                    <div class="dash-thumb mr-2 font-weight-bold" style="background: #fff7ed; color: #872c00;">
                                        #
                                    </div>
                                    <div class="text-truncate">
                                        <div class="font-weight-bold text-truncate" style="font-size: 0.8rem;">
                                            <a href="{{ route('invoice.show', $inv->id) }}" style="color: inherit;">{{ $inv->invoice_no }}</a>
                                        </div>
                                        <span class="text-muted" style="font-size: 0.68rem;">{{ $inv->customer?->name ?? __('Unknown Customer') }}</span>
                                    </div>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <span class="dash-pill {{ $inv->total_due > 0 ? 'dash-pill-amber' : 'dash-pill-green' }}">
                                        {{ $inv->total_due > 0 ? 'Due: ' . number_format($inv->total_due, 0) : 'Paid' }}
                                    </span>
                                    <div class="font-weight-bold" style="font-size: 0.78rem;">{{ $currency }}{{ number_format($inv->total_amount, 0) }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-3 text-muted small">{{ __('No recent invoices recorded.') }}</div>
                        @endforelse
                    </div>
                </div>
            </div>
            @endif
        </div>
        @endif

        {{-- 11. QUICK OPERATION LAUNCHERS WITH INTERACTIVE LIVE ANALYTICS DRAWER --}}
        @if($canSeeLaunchers)
        <div class="modern-card mb-0">
            <div class="modern-card-header py-2.5">
                <div class="d-flex align-items-center justify-content-between w-100 flex-wrap" style="gap: 8px;">
                    <span class="modern-card-title" style="font-size: 0.85rem;">
                        <i class="fas fa-bolt" style="color: #872c00;"></i> {{ __('Quick Operation Launchers') }}
                    </span>
                    <span class="badge badge-light border text-muted" style="font-size: 0.68rem; font-weight: 700;">
                        <i class="fas fa-arrow-pointer mr-1 text-warning"></i> {{ __('Click any launcher to preview live analytics') }}
                    </span>
                </div>
            </div>
            <div class="modern-card-body p-3">
                {{-- 6 Interactive Launcher Buttons --}}
                <div class="row" style="gap: 10px 0;">
                    <div class="col-6 col-sm-4 col-md-2">
                        <button type="button" class="dash-quick-tile orange active" onclick="selectLauncherAnalytics('pos', this)">
                            <i class="fas fa-cash-register fa-2x mb-1.5"></i>
                            <span>{{ __('POS Billing') }}</span>
                            <div class="launcher-active-arrow"></div>
                        </button>
                    </div>
                    <div class="col-6 col-sm-4 col-md-2">
                        <button type="button" class="dash-quick-tile slate" onclick="selectLauncherAnalytics('purchase', this)">
                            <i class="fas fa-truck-ramp-box fa-2x mb-1.5"></i>
                            <span>{{ __('New Purchase') }}</span>
                            <div class="launcher-active-arrow"></div>
                        </button>
                    </div>
                    <div class="col-6 col-sm-4 col-md-2">
                        <button type="button" class="dash-quick-tile green" onclick="selectLauncherAnalytics('customers', this)">
                            <i class="fas fa-users fa-2x mb-1.5"></i>
                            <span>{{ __('Customers') }}</span>
                            <div class="launcher-active-arrow"></div>
                        </button>
                    </div>
                    <div class="col-6 col-sm-4 col-md-2">
                        <button type="button" class="dash-quick-tile orange" onclick="selectLauncherAnalytics('inventory', this)">
                            <i class="fas fa-boxes-stacked fa-2x mb-1.5"></i>
                            <span>{{ __('Inventory') }}</span>
                            <div class="launcher-active-arrow"></div>
                        </button>
                    </div>
                    <div class="col-6 col-sm-4 col-md-2">
                        <button type="button" class="dash-quick-tile slate" onclick="selectLauncherAnalytics('stock', this)">
                            <i class="fas fa-file-lines fa-2x mb-1.5"></i>
                            <span>{{ __('Stock Report') }}</span>
                            <div class="launcher-active-arrow"></div>
                        </button>
                    </div>
                    <div class="col-6 col-sm-4 col-md-2">
                        <button type="button" class="dash-quick-tile green" onclick="selectLauncherAnalytics('profit', this)">
                            <i class="fas fa-chart-pie fa-2x mb-1.5"></i>
                            <span>{{ __('Profit / Loss') }}</span>
                            <div class="launcher-active-arrow"></div>
                        </button>
                    </div>
                </div>

                {{-- Interactive Analytics Drawer Underneath --}}
                <div class="launcher-analytics-drawer" id="launcherAnalyticsDrawer">
                    
                    {{-- PANE 1: POS Billing --}}
                    <div class="launcher-pane active" id="pane-launcher-pos">
                        <div class="launcher-pane-header">
                            <div>
                                <span class="launcher-pane-title">
                                    <i class="fas fa-cash-register" style="color: #872c00;"></i> {{ __('POS Billing & Sales Velocity (7-Day Performance)') }}
                                </span>
                                <span class="text-muted" style="font-size: 0.74rem;">{{ __('Daily counter sales velocity and transaction frequency') }}</span>
                            </div>
                            <a href="{{ route('invoice.create') }}" class="launcher-action-btn btn-orange">
                                <i class="fas fa-arrow-up-right-from-square"></i> {{ __('Open POS Terminal') }}
                            </a>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-lg-8 col-md-7 mb-3 mb-md-0">
                                <div class="launcher-chart-wrapper">
                                    <canvas id="chartLauncherPos"></canvas>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-5">
                                <div class="launcher-kpi-grid">
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __("Today's Sale") }}</span>
                                        <span class="launcher-kpi-val text-success">৳ {{ number_format($data['sale'] ?? 0, 2) }}</span>
                                    </div>
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Average Order') }}</span>
                                        <span class="launcher-kpi-val" style="color: #872c00;">৳ {{ number_format($aovVal, 0) }}</span>
                                    </div>
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Total Invoices') }}</span>
                                        <span class="launcher-kpi-val">{{ number_format($invoicesCountVal) }}</span>
                                    </div>
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Collected Rate') }}</span>
                                        <span class="launcher-kpi-val text-success">{{ $salesCollectionRate }}%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- PANE 2: New Purchase --}}
                    <div class="launcher-pane" id="pane-launcher-purchase">
                        <div class="launcher-pane-header">
                            <div>
                                <span class="launcher-pane-title">
                                    <i class="fas fa-truck-ramp-box" style="color: #475569;"></i> {{ __('Procurement & Supplier Purchase Trajectory') }}
                                </span>
                                <span class="text-muted" style="font-size: 0.74rem;">{{ __('Monthly restocking expenditure and supplier balance overview') }}</span>
                            </div>
                            <a href="{{ route('purchase.create') }}" class="launcher-action-btn btn-slate">
                                <i class="fas fa-plus"></i> {{ __('New Purchase Order') }}
                            </a>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-lg-8 col-md-7 mb-3 mb-md-0">
                                <div class="launcher-chart-wrapper">
                                    <canvas id="chartLauncherPurchase"></canvas>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-5">
                                <div class="launcher-kpi-grid">
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Total Purchases') }}</span>
                                        <span class="launcher-kpi-val">৳ {{ number_format($totalPurchaseVal, 0) }}</span>
                                    </div>
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Supplier Dues') }}</span>
                                        <span class="launcher-kpi-val text-danger">৳ {{ number_format($totalPurchaseDueVal, 0) }}</span>
                                    </div>
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Suppliers Count') }}</span>
                                        <span class="launcher-kpi-val">{{ $total_suppliers ?? 0 }}</span>
                                    </div>
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Today Purchase') }}</span>
                                        <span class="launcher-kpi-val">৳ {{ number_format($data['purchase'] ?? 0, 0) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- PANE 3: Customers --}}
                    <div class="launcher-pane" id="pane-launcher-customers">
                        <div class="launcher-pane-header">
                            <div>
                                <span class="launcher-pane-title">
                                    <i class="fas fa-users" style="color: #059669;"></i> {{ __('Customer Spending & Account Insights') }}
                                </span>
                                <span class="text-muted" style="font-size: 0.74rem;">{{ __('Top contributing customer portfolio and receivables analysis') }}</span>
                            </div>
                            <a href="{{ route('customer.index') }}" class="launcher-action-btn btn-green">
                                <i class="fas fa-users"></i> {{ __('Manage Customers') }}
                            </a>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-lg-8 col-md-7 mb-3 mb-md-0">
                                <div class="launcher-chart-wrapper">
                                    <canvas id="chartLauncherCustomers"></canvas>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-5">
                                <div class="launcher-kpi-grid">
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Total Customers') }}</span>
                                        <span class="launcher-kpi-val">{{ number_format($customersCountVal) }}</span>
                                    </div>
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Customer Dues') }}</span>
                                        <span class="launcher-kpi-val text-danger">৳ {{ number_format($totalSalesDueVal, 0) }}</span>
                                    </div>
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Collection Rate') }}</span>
                                        <span class="launcher-kpi-val text-success">{{ $salesCollectionRate }}%</span>
                                    </div>
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Uncollected Due') }}</span>
                                        <span class="launcher-kpi-val text-warning">{{ $salesDueRate }}%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- PANE 4: Inventory --}}
                    <div class="launcher-pane" id="pane-launcher-inventory">
                        <div class="launcher-pane-header">
                            <div>
                                <span class="launcher-pane-title">
                                    <i class="fas fa-boxes-stacked" style="color: #872c00;"></i> {{ __('Category Inventory & Asset Distribution') }}
                                </span>
                                <span class="text-muted" style="font-size: 0.74rem;">{{ __('Stock spread across product categories and total asset evaluation') }}</span>
                            </div>
                            <a href="{{ route('product.index') }}" class="launcher-action-btn btn-orange">
                                <i class="fas fa-boxes-stacked"></i> {{ __('Product Catalog') }}
                            </a>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-lg-8 col-md-7 mb-3 mb-md-0">
                                <div class="launcher-chart-wrapper">
                                    <canvas id="chartLauncherInventory"></canvas>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-5">
                                <div class="launcher-kpi-grid">
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Total Products') }}</span>
                                        <span class="launcher-kpi-val">{{ number_format($productsCountVal) }}</span>
                                    </div>
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Stock Cost') }}</span>
                                        <span class="launcher-kpi-val" style="color: #872c00;">৳ {{ number_format($stockCostVal, 0) }}</span>
                                    </div>
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Stock Sale Value') }}</span>
                                        <span class="launcher-kpi-val text-success">৳ {{ number_format($stockSaleVal, 0) }}</span>
                                    </div>
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Potential Margin') }}</span>
                                        <span class="launcher-kpi-val text-success">+{{ $stockMarkupRate }}%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- PANE 5: Stock Report --}}
                    <div class="launcher-pane" id="pane-launcher-stock">
                        <div class="launcher-pane-header">
                            <div>
                                <span class="launcher-pane-title">
                                    <i class="fas fa-file-lines" style="color: #475569;"></i> {{ __('Stock Health & Shortage Warning Analytics') }}
                                </span>
                                <span class="text-muted" style="font-size: 0.74rem;">{{ __('Monitoring low stock thresholds and out-of-stock items') }}</span>
                            </div>
                            <a href="{{ route('report.stock') }}" class="launcher-action-btn btn-slate">
                                <i class="fas fa-file-lines"></i> {{ __('Full Stock Report') }}
                            </a>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-lg-8 col-md-7 mb-3 mb-md-0">
                                <div class="launcher-chart-wrapper">
                                    <canvas id="chartLauncherStock"></canvas>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-5">
                                <div class="launcher-kpi-grid">
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Adequate Stock') }}</span>
                                        <span class="launcher-kpi-val text-success">{{ $stock_health['adequate'] ?? 0 }} {{ __('Items') }}</span>
                                    </div>
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Low Stock Alert') }}</span>
                                        <span class="launcher-kpi-val text-warning">{{ $stock_health['low'] ?? 0 }} {{ __('Items') }}</span>
                                    </div>
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Out of Stock') }}</span>
                                        <span class="launcher-kpi-val text-danger">{{ $stock_health['out'] ?? 0 }} {{ __('Items') }}</span>
                                    </div>
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Health Ratio') }}</span>
                                        <span class="launcher-kpi-val text-success">{{ $productsCountVal > 0 ? round((($stock_health['adequate'] ?? 0) / $productsCountVal) * 100, 1) : 100 }}%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- PANE 6: Profit / Loss --}}
                    <div class="launcher-pane" id="pane-launcher-profit">
                        <div class="launcher-pane-header">
                            <div>
                                <span class="launcher-pane-title">
                                    <i class="fas fa-chart-pie" style="color: #059669;"></i> {{ __('Annual Profit & Revenue Trajectory') }}
                                </span>
                                <span class="text-muted" style="font-size: 0.74rem;">{{ __('Comparison of sales turnover against purchases and gross returns') }}</span>
                            </div>
                            <a href="{{ route('report.profit-loss') }}" class="launcher-action-btn btn-green">
                                <i class="fas fa-chart-pie"></i> {{ __('P&L Statement') }}
                            </a>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-lg-8 col-md-7 mb-3 mb-md-0">
                                <div class="launcher-chart-wrapper">
                                    <canvas id="chartLauncherProfit"></canvas>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-5">
                                <div class="launcher-kpi-grid">
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Total Revenue') }}</span>
                                        <span class="launcher-kpi-val" style="color: #872c00;">৳ {{ number_format($totalSalesVal, 0) }}</span>
                                    </div>
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Total Profit') }}</span>
                                        <span class="launcher-kpi-val text-success">৳ {{ number_format($data['profit'] ?? 0, 0) }}</span>
                                    </div>
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Profit Margin') }}</span>
                                        <span class="launcher-kpi-val text-success">+{{ $totalSalesVal > 0 ? round(($data['profit'] / $totalSalesVal) * 100, 1) : 0 }}%</span>
                                    </div>
                                    <div class="launcher-kpi-item">
                                        <span class="launcher-kpi-label">{{ __('Total Expense') }}</span>
                                        <span class="launcher-kpi-val text-danger">৳ {{ number_format($data['expense'] ?? 0, 0) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        @endif

    </div>
    @endif

    {{-- ==========================================================================
         PANEL 2: OVERVIEW (DETAILED FINANCIAL STATS)
         ========================================================================== --}}
    @if($canSeeTabOverview)
    <div id="tab-panel-overview" class="tab-content-panel {{ $activeTabKey === 'overview' ? 'active' : '' }}">
        <div class="row">
            <div class="col-12 col-md-4 mb-3">
                <div class="cc-kpi-card cc-kpi-purchase">
                    <span class="kpi-card-title"><i class="fas fa-boxes-stacked mr-1"></i> {{ __('Stock Purchase Value') }}</span>
                    <div class="kpi-metric-val">৳ {{ number_format($totalPrice ?? 0, 2) }}</div>
                    <span class="kpi-prev-text" style="font-size: 0.72rem;">{{ __('Current inventory valuation at purchase cost') }}</span>
                </div>
            </div>
            <div class="col-12 col-md-4 mb-3">
                <div class="cc-kpi-card cc-kpi-sale">
                    <span class="kpi-card-title"><i class="fas fa-tags mr-1"></i> {{ __('Stock Expected Sales Value') }}</span>
                    <div class="kpi-metric-val">৳ {{ number_format($available_stock_sale_val ?? 0, 2) }}</div>
                    <span class="kpi-prev-text" style="font-size: 0.72rem;">{{ __('Estimated revenue if all current inventory is sold') }}</span>
                </div>
            </div>
            <div class="col-12 col-md-4 mb-3">
                <div class="cc-kpi-card cc-kpi-expense">
                    <span class="kpi-card-title"><i class="fas fa-truck mr-1"></i> {{ __('Total Supplier Due / Payables') }}</span>
                    <div class="kpi-metric-val">৳ {{ number_format($total_pur_due ?? 0, 2) }}</div>
                    <span class="kpi-prev-text" style="font-size: 0.72rem;">{{ __('Pending payments owed to suppliers') }}</span>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ==========================================================================
         PANEL 3: DECISION (AI & STRATEGY)
         ========================================================================== --}}
    @if($canSeeTabDecision)
    <div id="tab-panel-decision" class="tab-content-panel {{ $activeTabKey === 'decision' ? 'active' : '' }}">
        <div class="dash-section-card modern-card p-4">
            <h5 class="font-weight-bold mb-2" style="color: var(--cc-text-dark); font-size: 0.95rem;">
                <i class="fas fa-brain mr-1" style="color: #872c00;"></i> {{ __('AI Strategic Business Insights') }}
            </h5>
            <p class="text-muted mb-4" style="font-size: 0.8rem;">
                {{ __('Real-time decision intelligence generated by SM Cloud AI Engine.') }}
            </p>
            <div class="row">
                <div class="col-12 col-md-6 mb-3">
                    <div class="modern-op-card p-3">
                        <div>
                            <div class="font-weight-bold text-success" style="font-size: 0.88rem;">🔥 {{ __('Fast Moving Products') }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ __('Items with the highest sales velocity this month.') }}</div>
                        </div>
                        <a href="{{ route('report.product.sale') }}" class="btn btn-sm text-white" style="background: #872c00; border-radius: 6px;">{{ __('Report') }}</a>
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-3">
                    <div class="modern-op-card p-3">
                        <div>
                            <div class="font-weight-bold text-warning" style="font-size: 0.88rem;">⚠️ {{ __('Slow Moving Stock') }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ __('Consider promotional discounts or bundles for these items.') }}</div>
                        </div>
                        <a href="{{ route('report.stock') }}" class="btn btn-sm text-white" style="background: #872c00; border-radius: 6px;">{{ __('Optimize') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ==========================================================================
         PANEL 4: OPERATIONS
         ========================================================================== --}}
    @if($canSeeTabOperations)
    <div id="tab-panel-operations" class="tab-content-panel {{ $activeTabKey === 'operations' ? 'active' : '' }}">
        <div class="modern-card p-4">
            <h5 class="font-weight-bold mb-3" style="color: var(--cc-text-dark); font-size: 0.95rem;">
                <i class="fas fa-sliders mr-1" style="color: #872c00;"></i> {{ __('Counter & Cashier Operations') }}
            </h5>
            <div class="row">
                <div class="col-12 col-md-4 mb-3">
                    <a href="{{ route('invoice.create') }}" class="modern-op-card p-3">
                        <div class="d-flex align-items-center" style="gap: 10px;">
                            <i class="fas fa-cash-register fa-2x" style="color: #872c00;"></i>
                            <div>
                                <div class="font-weight-bold">{{ __('Launch POS Terminal') }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">{{ __('Start instant billing & receipt printing') }}</div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-md-4 mb-3">
                    <a href="{{ route('invoice.index') }}" class="modern-op-card p-3">
                        <div class="d-flex align-items-center" style="gap: 10px;">
                            <i class="fas fa-file-invoice fa-2x" style="color: #10b981;"></i>
                            <div>
                                <div class="font-weight-bold">{{ __('Order Management') }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">{{ __('Track, return or exchange sales') }}</div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-12 col-md-4 mb-3">
                    <a href="{{ route('purchase.create') }}" class="modern-op-card p-3">
                        <div class="d-flex align-items-center" style="gap: 10px;">
                            <i class="fas fa-truck-ramp-box fa-2x" style="color: #ff6b00;"></i>
                            <div>
                                <div class="font-weight-bold">{{ __('New Purchase Entry') }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">{{ __('Receive items from suppliers') }}</div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ==========================================================================
         PANEL 5: PRODUCTS
         ========================================================================== --}}
    @if($canSeeTabProducts)
    <div id="tab-panel-products" class="tab-content-panel {{ $activeTabKey === 'products' ? 'active' : '' }}">
        <div class="modern-card p-4">
            <h5 class="font-weight-bold mb-3" style="color: var(--cc-text-dark); font-size: 0.95rem;">
                <i class="fas fa-boxes-stacked mr-1" style="color: #872c00;"></i> {{ __('Top Product Categories') }}
            </h5>
            <div class="row">
                @foreach($top_categories ?? [] as $cat)
                <div class="col-12 col-sm-6 col-md-4 mb-3">
                    <div class="modern-op-card p-3">
                        <div class="font-weight-bold">{{ $cat->name }}</div>
                        <span class="badge badge-primary" style="background: #872c00;">{{ $cat->products_count ?? 0 }} {{ __('Items') }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    @if(is_online_enabled() && $canSeeTabMarketing)
    {{-- ==========================================================================
         PANEL 6: MARKETING & CRM
         ========================================================================== --}}
    <div id="tab-panel-marketing" class="tab-content-panel {{ $activeTabKey === 'marketing' ? 'active' : '' }}">
        <div class="modern-card p-4">
            <h5 class="font-weight-bold mb-3" style="color: var(--cc-text-dark); font-size: 0.95rem;">
                <i class="fas fa-bullhorn mr-1" style="color: #872c00;"></i> {{ __('Marketing & Customer Engagement') }}
            </h5>
            <div class="row">
                <div class="col-12 col-md-6 mb-3">
                    <a href="{{ route('customer.index') }}" class="modern-op-card p-3">
                        <div>
                            <div class="font-weight-bold">💬 {{ __('Customer SMS & Messaging') }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ __('Broadcast offers, due alerts and greetings') }}</div>
                        </div>
                        <i class="fas fa-arrow-right" style="color: #872c00;"></i>
                    </a>
                </div>
                <div class="col-12 col-md-6 mb-3">
                    <a href="{{ route('discount-group.index') }}" class="modern-op-card p-3">
                        <div>
                            <div class="font-weight-bold">🏷️ {{ __('Discount Groups & Loyalty') }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ __('Manage customer discount tier policies') }}</div>
                        </div>
                        <i class="fas fa-arrow-right" style="color: #872c00;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ==========================================================================
         PANEL 7: CUSTOMERS & TEAM
         ========================================================================== --}}
    @if($canSeeTabCustomers)
    <div id="tab-panel-customers" class="tab-content-panel {{ $activeTabKey === 'customers' ? 'active' : '' }}">
        <div class="modern-card p-4">
            <h5 class="font-weight-bold mb-3" style="color: var(--cc-text-dark); font-size: 0.95rem;">
                <i class="fas fa-users mr-1" style="color: #872c00;"></i> {{ __('Top Spending Customers') }}
            </h5>
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 text-left" style="font-size: 0.8rem;">
                    <thead>
                        <tr>
                            <th>{{ __('Customer') }}</th>
                            <th>{{ __('Phone') }}</th>
                            <th>{{ __('Orders') }}</th>
                            <th>{{ __('Total Spent') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($top_customers ?? [] as $tc)
                        <tr>
                            <td class="font-weight-bold">{{ $tc->customer->name ?? __('Unknown') }}</td>
                            <td>{{ $tc->customer->phone ?? 'N/A' }}</td>
                            <td>{{ $tc->orders_count }}</td>
                            <td class="font-weight-bold text-success">৳ {{ number_format($tc->total_spent, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">{{ __('No customer spend data available') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- ==========================================================================
         PANEL 8: ACTIVITY
         ========================================================================== --}}
    @if($canSeeTabActivity)
    <div id="tab-panel-activity" class="tab-content-panel {{ $activeTabKey === 'activity' ? 'active' : '' }}">
        <div class="modern-card p-4">
            <h5 class="font-weight-bold mb-3" style="color: var(--cc-text-dark); font-size: 0.95rem;">
                <i class="fas fa-clock-rotate-left mr-1" style="color: #872c00;"></i> {{ __('Live System Audit Trail') }}
            </h5>
            <p class="text-muted" style="font-size: 0.8rem;">{{ __('Recent activities logged across all branches and users.') }}</p>
            <a href="{{ route('invoice.index') }}" class="btn btn-sm text-white" style="background: #872c00; border-radius: 6px;">{{ __('View Full Activity Stream') }}</a>
        </div>
    </div>
    @endif

    @endif {{-- end hasAnyDashboardAccess --}}

</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>


    // ==========================================================================
    // 2. SUB-NAVIGATION MAIN TAB SWITCHING
    // ==========================================================================
    function switchMainTab(tabKey, btn) {
        document.querySelectorAll('.cc-nav-tab-btn').forEach(b => b.classList.remove('active'));
        if (btn) {
            btn.classList.add('active');
            if (btn.scrollIntoView) {
                btn.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            }
        }

        document.querySelectorAll('.tab-content-panel').forEach(p => p.classList.remove('active'));
        const targetPanel = document.getElementById('tab-panel-' + tabKey);
        if (targetPanel) {
            targetPanel.classList.add('active');
        }
    }

    // ==========================================================================
    // 3. CHARTS INITIALIZATION
    // ==========================================================================
    let statusDonutChart = null;
    let sourceDonutChart = null;
    let trendChart = null;

    const initialStatusCounts = {!! json_encode($statusCounts) !!};
    const initialSources = {!! json_encode($sourcesData) !!};
    const initialMonthlySales = {!! json_encode($monthlySalesData) !!};
    const initialMonthlyPurchases = {!! json_encode($monthlyPurchasesData) !!};

    function initCharts() {
        // Status Donut
        const ctxStatus = document.getElementById('orderStatusDonutChart')?.getContext('2d');
        if (ctxStatus) {
            statusDonutChart = new Chart(ctxStatus, {
                type: 'doughnut',
                data: {
                    labels: ['Approved', 'Processing', 'Delivered', 'Cancelled'],
                    datasets: [{
                        data: [
                            initialStatusCounts.approved || 0,
                            initialStatusCounts.processing || 0,
                            initialStatusCounts.delivered || 0,
                            initialStatusCounts.cancelled || 0
                        ],
                        backgroundColor: ['#10b981', '#ff6b00', '#3b82f6', '#ef4444'],
                        borderWidth: 2,
                        borderColor: document.body.classList.contains('dark-theme') ? '#18120e' : '#ffffff',
                        cutout: '72%'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } }
                }
            });
        }

        // Source Donut
        const ctxSource = document.getElementById('orderSourceDonutChart')?.getContext('2d');
        if (ctxSource) {
            sourceDonutChart = new Chart(ctxSource, {
                type: 'doughnut',
                data: {
                    labels: ['Web Store', 'Direct POS'],
                    datasets: [{
                        data: [
                            initialSources.web || 0,
                            initialSources.pos || 0
                        ],
                        backgroundColor: ['#872c00', '#10b981'],
                        borderWidth: 2,
                        borderColor: document.body.classList.contains('dark-theme') ? '#18120e' : '#ffffff',
                        cutout: '72%'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } }
                }
            });
        }

        // Monthly Trend Bar Chart
        const ctxTrend = document.getElementById('monthlyTrendChart')?.getContext('2d');
        if (ctxTrend) {
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            trendChart = new Chart(ctxTrend, {
                type: 'bar',
                data: {
                    labels: months,
                    datasets: [
                        {
                            label: 'Sales Turnover',
                            data: initialMonthlySales,
                            backgroundColor: '#872c00',
                            borderRadius: 6,
                            barPercentage: 0.6,
                            categoryPercentage: 0.7
                        },
                        {
                            label: 'Purchases Cost',
                            data: initialMonthlyPurchases,
                            backgroundColor: '#475569',
                            borderRadius: 6,
                            barPercentage: 0.6,
                            categoryPercentage: 0.7
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) { return '৳ ' + value.toLocaleString(); },
                                font: { size: 10 }
                            },
                            grid: { color: 'rgba(0,0,0,0.04)' }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { font: { size: 10 } }
                        }
                    },
                    plugins: { legend: { display: false } }
                }
            });
        }
    }

    // ==========================================================================
    // 3.5. LAUNCHER INTERACTIVE ANALYTICS CHARTS (POS, PURCHASE, CUSTOMERS, INVENTORY, STOCK, PROFIT)
    // ==========================================================================
    const launcherCharts = {};
    const last7DaysLabels = {!! json_encode($last7DaysLabelsData) !!};
    const last7DaysSales = {!! json_encode($last7DaysSalesData) !!};
    const last7DaysOrders = {!! json_encode($last7DaysOrdersData) !!};
    const stockHealthStats = {!! json_encode($stockHealthData) !!};
    const topCustomerLabels = {!! json_encode($topCustLabels) !!};
    const topCustomerSpends = {!! json_encode($topCustSpends) !!};
    const topCategoryLabels = {!! json_encode($topCatLabels) !!};
    const topCategoryCounts = {!! json_encode($topCatCounts) !!};

    function renderLauncherChart(type) {
        const isDark = document.body.classList.contains('dark-theme');
        const gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.05)';
        const textColor = isDark ? '#cbd5e1' : '#64748b';

        if (type === 'pos') {
            const ctx = document.getElementById('chartLauncherPos')?.getContext('2d');
            if (ctx && !launcherCharts['pos']) {
                launcherCharts['pos'] = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: last7DaysLabels,
                        datasets: [
                            {
                                label: 'Daily Sales (৳)',
                                data: last7DaysSales,
                                borderColor: '#872c00',
                                backgroundColor: 'rgba(135, 44, 0, 0.12)',
                                fill: true,
                                tension: 0.35,
                                borderWidth: 2.5,
                                pointBackgroundColor: '#872c00',
                                pointRadius: 4,
                                yAxisID: 'y'
                            },
                            {
                                label: 'Invoices Count',
                                data: last7DaysOrders,
                                borderColor: '#10b981',
                                backgroundColor: 'transparent',
                                fill: false,
                                borderDash: [4, 4],
                                tension: 0.35,
                                borderWidth: 2,
                                pointBackgroundColor: '#10b981',
                                pointRadius: 3.5,
                                yAxisID: 'y1'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        scales: {
                            y: {
                                type: 'linear',
                                display: true,
                                position: 'left',
                                beginAtZero: true,
                                ticks: {
                                    callback: function(v) { return '৳ ' + v.toLocaleString(); },
                                    color: textColor,
                                    font: { size: 10 }
                                },
                                grid: { color: gridColor }
                            },
                            y1: {
                                type: 'linear',
                                display: true,
                                position: 'right',
                                beginAtZero: true,
                                grid: { drawOnChartArea: false },
                                ticks: {
                                    callback: function(v) { return v + ' inv'; },
                                    color: textColor,
                                    font: { size: 10 }
                                }
                            },
                            x: {
                                ticks: { color: textColor, font: { size: 10 } },
                                grid: { display: false }
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: { boxWidth: 12, color: textColor, font: { size: 11, weight: '600' } }
                            }
                        }
                    }
                });
            }
        } else if (type === 'purchase') {
            const ctx = document.getElementById('chartLauncherPurchase')?.getContext('2d');
            if (ctx && !launcherCharts['purchase']) {
                const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                launcherCharts['purchase'] = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'Monthly Procurement (৳)',
                            data: initialMonthlyPurchases,
                            backgroundColor: '#475569',
                            hoverBackgroundColor: '#1e293b',
                            borderRadius: 6,
                            barPercentage: 0.65
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(v) { return '৳ ' + v.toLocaleString(); },
                                    color: textColor,
                                    font: { size: 10 }
                                },
                                grid: { color: gridColor }
                            },
                            x: {
                                ticks: { color: textColor, font: { size: 10 } },
                                grid: { display: false }
                            }
                        },
                        plugins: {
                            legend: { display: false }
                        }
                    }
                });
            }
        } else if (type === 'customers') {
            const ctx = document.getElementById('chartLauncherCustomers')?.getContext('2d');
            if (ctx && !launcherCharts['customers']) {
                launcherCharts['customers'] = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: topCustomerLabels,
                        datasets: [{
                            label: 'Total Spend (৳)',
                            data: topCustomerSpends,
                            backgroundColor: ['#059669', '#10b981', '#34d399', '#6ee7b7', '#a7f3d0'],
                            borderRadius: 6,
                            barPercentage: 0.6
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(v) { return '৳ ' + v.toLocaleString(); },
                                    color: textColor,
                                    font: { size: 10 }
                                },
                                grid: { color: gridColor }
                            },
                            y: {
                                ticks: { color: textColor, font: { size: 10, weight: '600' } },
                                grid: { display: false }
                            }
                        },
                        plugins: { legend: { display: false } }
                    }
                });
            }
        } else if (type === 'inventory') {
            const ctx = document.getElementById('chartLauncherInventory')?.getContext('2d');
            if (ctx && !launcherCharts['inventory']) {
                launcherCharts['inventory'] = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: topCategoryLabels,
                        datasets: [{
                            data: topCategoryCounts,
                            backgroundColor: ['#872c00', '#ff6b00', '#f59e0b', '#10b981', '#6366f1', '#8b5cf6'],
                            borderWidth: 2,
                            borderColor: isDark ? '#18120e' : '#ffffff',
                            cutout: '60%'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: { color: textColor, font: { size: 11, weight: '600' }, boxWidth: 12 }
                            }
                        }
                    }
                });
            }
        } else if (type === 'stock') {
            const ctx = document.getElementById('chartLauncherStock')?.getContext('2d');
            if (ctx && !launcherCharts['stock']) {
                launcherCharts['stock'] = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Adequate Stock', 'Low Stock Warning', 'Out of Stock'],
                        datasets: [{
                            data: [
                                stockHealthStats.adequate || 0,
                                stockHealthStats.low || 0,
                                stockHealthStats.out || 0
                            ],
                            backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                            borderWidth: 2,
                            borderColor: isDark ? '#18120e' : '#ffffff',
                            cutout: '65%'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: { color: textColor, font: { size: 11, weight: '600' }, boxWidth: 12 }
                            }
                        }
                    }
                });
            }
        } else if (type === 'profit') {
            const ctx = document.getElementById('chartLauncherProfit')?.getContext('2d');
            if (ctx && !launcherCharts['profit']) {
                const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                const estimatedMonthlyProfit = initialMonthlySales.map((s, i) => Math.max(0, s - (initialMonthlyPurchases[i] || 0)));
                launcherCharts['profit'] = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: months,
                        datasets: [
                            {
                                label: 'Sales Revenue',
                                data: initialMonthlySales,
                                borderColor: '#872c00',
                                backgroundColor: 'transparent',
                                tension: 0.35,
                                borderWidth: 2,
                                pointRadius: 3
                            },
                            {
                                label: 'Purchase Cost',
                                data: initialMonthlyPurchases,
                                borderColor: '#475569',
                                backgroundColor: 'transparent',
                                tension: 0.35,
                                borderWidth: 2,
                                pointRadius: 3
                            },
                            {
                                label: 'Gross Margin',
                                data: estimatedMonthlyProfit,
                                borderColor: '#10b981',
                                backgroundColor: 'rgba(16, 185, 129, 0.12)',
                                fill: true,
                                tension: 0.35,
                                borderWidth: 2.5,
                                pointRadius: 4,
                                pointBackgroundColor: '#10b981'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(v) { return '৳ ' + v.toLocaleString(); },
                                    color: textColor,
                                    font: { size: 10 }
                                },
                                grid: { color: gridColor }
                            },
                            x: {
                                ticks: { color: textColor, font: { size: 10 } },
                                grid: { display: false }
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: { color: textColor, font: { size: 11, weight: '600' }, boxWidth: 12 }
                            }
                        }
                    }
                });
            }
        }
    }

    function selectLauncherAnalytics(key, btn) {
        document.querySelectorAll('.dash-quick-tile').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');

        document.querySelectorAll('.launcher-pane').forEach(p => p.classList.remove('active'));
        const target = document.getElementById('pane-launcher-' + key);
        if (target) {
            target.classList.add('active');
            renderLauncherChart(key);
            if (launcherCharts[key]) {
                setTimeout(() => launcherCharts[key].resize(), 50);
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Automatically activate first available tab if active button is hidden or missing
        const activeBtn = document.querySelector('.cc-nav-tabs .cc-nav-tab-btn.active');
        if (!activeBtn) {
            const firstBtn = document.querySelector('.cc-nav-tabs .cc-nav-tab-btn');
            if (firstBtn) {
                firstBtn.click();
            }
        }

        initCharts();
        renderLauncherChart('pos');

        // Mouse Drag to Scroll for Tab Bar
        const tabsSlider = document.getElementById('commandTabs');
        if (tabsSlider) {
            let isDown = false;
            let startX, scrollLeft;
            tabsSlider.addEventListener('mousedown', (e) => {
                isDown = true;
                tabsSlider.style.cursor = 'grabbing';
                startX = e.pageX - tabsSlider.offsetLeft;
                scrollLeft = tabsSlider.scrollLeft;
            });
            tabsSlider.addEventListener('mouseleave', () => { isDown = false; tabsSlider.style.cursor = 'default'; });
            tabsSlider.addEventListener('mouseup', () => { isDown = false; tabsSlider.style.cursor = 'default'; });
            tabsSlider.addEventListener('mousemove', (e) => {
                if (!isDown) return;
                e.preventDefault();
                const x = e.pageX - tabsSlider.offsetLeft;
                const walk = (x - startX) * 1.5;
                tabsSlider.scrollLeft = scrollLeft - walk;
            });
        }
    });

    // ==========================================================================
    // 4. BENTO VIEW TOGGLES
    // ==========================================================================
    function switchSourceView(viewType, btn) {
        document.querySelectorAll('.view-toggle-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        if (viewType === 'chart') {
            document.getElementById('sourceChartView').style.display = 'flex';
            document.getElementById('sourceTableView').style.display = 'none';
        } else {
            document.getElementById('sourceChartView').style.display = 'none';
            document.getElementById('sourceTableView').style.display = 'block';
        }
    }

    function switchOrderStatusTab(type, btn) {
        document.querySelectorAll('.bento-subtab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
    }

    function switchSummaryView(type) {
        document.querySelectorAll('.sum-view-btn').forEach(b => b.classList.remove('active'));
        if (type === 'analytics') {
            document.getElementById('btnSumAnalytics')?.classList.add('active');
            document.getElementById('summaryViewAnalytics').style.display = 'block';
            document.getElementById('summaryViewGrid').style.display = 'none';
        } else {
            document.getElementById('btnSumGrid')?.classList.add('active');
            document.getElementById('summaryViewAnalytics').style.display = 'none';
            document.getElementById('summaryViewGrid').style.display = 'block';
        }
    }

    // ==========================================================================
    // 5. DYNAMIC AJAX FILTERING
    // ==========================================================================
    function changeGlobalFilter(period) {
        const select = document.getElementById('globalPeriodSelect');
        if (select) select.value = period;

        const spinIcon = document.getElementById('refreshSpinIcon');
        if (spinIcon) spinIcon.classList.add('fa-spin');

        fetch("{{ route('dashboard.filter') }}?filter=" + encodeURIComponent(period))
            .then(res => res.json())
            .then(res => {
                if (spinIcon) spinIcon.classList.remove('fa-spin');

                document.querySelectorAll('.kpi-mini-period-select').forEach(s => s.value = period);

                // 1. Sale
                if (document.getElementById('kpiSale')) {
                    document.getElementById('kpiSale').innerText = '৳ ' + (res.sale || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                }
                if (document.getElementById('kpiPrevSale')) {
                    document.getElementById('kpiPrevSale').innerText = 'Previous ৳ ' + (res.prev_sale || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                }
                if (document.getElementById('kpiSaleGrowth')) {
                    document.getElementById('kpiSaleGrowth').innerHTML = '<i class="fas fa-arrow-trend-up"></i> ' + (res.revenue_growth || 0) + '%';
                }

                // 2. Purchase
                if (document.getElementById('kpiPurchase')) {
                    document.getElementById('kpiPurchase').innerText = '৳ ' + (res.purchase || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                }
                if (document.getElementById('kpiPrevPurchase')) {
                    document.getElementById('kpiPrevPurchase').innerText = 'Previous ৳ ' + (res.prev_purchase || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                }
                if (document.getElementById('kpiPurchaseGrowth')) {
                    document.getElementById('kpiPurchaseGrowth').innerHTML = '<i class="fas fa-arrow-trend-up"></i> ' + (res.purchase_growth || 0) + '%';
                }

                // 3. Expense
                if (document.getElementById('kpiExpense')) {
                    document.getElementById('kpiExpense').innerText = '৳ ' + (res.expense || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                }
                if (document.getElementById('kpiPrevExpense')) {
                    document.getElementById('kpiPrevExpense').innerText = 'Previous ৳ ' + (res.prev_expense || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                }
                if (document.getElementById('kpiExpenseGrowth')) {
                    document.getElementById('kpiExpenseGrowth').innerHTML = '<i class="fas fa-arrow-trend-up"></i> ' + (res.expense_growth || 0) + '%';
                }

                // 4. Profit
                if (document.getElementById('kpiProfit')) {
                    document.getElementById('kpiProfit').innerText = '৳ ' + (res.profit || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                }
                if (document.getElementById('kpiPrevProfit')) {
                    document.getElementById('kpiPrevProfit').innerText = 'Previous ৳ ' + (res.prev_profit || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                }
                if (document.getElementById('kpiProfitGrowth')) {
                    document.getElementById('kpiProfitGrowth').innerHTML = '<i class="fas fa-arrow-trend-up"></i> ' + (res.profit_growth || 0) + '%';
                }

                if (document.getElementById('donutStatusTotalCount')) {
                    document.getElementById('donutStatusTotalCount').innerText = (res.total_orders || 0).toLocaleString();
                }
                if (document.getElementById('donutSourceTotalVal')) {
                    document.getElementById('donutSourceTotalVal').innerText = (res.total_orders || 0).toLocaleString();
                }

                if (document.getElementById('aovMetricVal')) {
                    document.getElementById('aovMetricVal').innerText = (res.aov || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                }
                if (document.getElementById('shippedCountVal')) {
                    document.getElementById('shippedCountVal').innerText = res.shipped_orders || 0;
                }

                if (res.status_counts) {
                    if (document.getElementById('legendApprovedVal')) document.getElementById('legendApprovedVal').innerText = res.status_counts.approved || 0;
                    if (document.getElementById('legendProcessingVal')) document.getElementById('legendProcessingVal').innerText = res.status_counts.processing || 0;
                    if (document.getElementById('legendDeliveredVal')) document.getElementById('legendDeliveredVal').innerText = res.status_counts.delivered || 0;
                    if (document.getElementById('legendCancelledVal')) document.getElementById('legendCancelledVal').innerText = res.status_counts.cancelled || 0;

                    if (statusDonutChart) {
                        statusDonutChart.data.datasets[0].data = [
                            res.status_counts.approved || 0,
                            res.status_counts.processing || 0,
                            res.status_counts.delivered || 0,
                            res.status_counts.cancelled || 0
                        ];
                        statusDonutChart.update();
                    }
                }

                if (res.sources) {
                    if (document.getElementById('legendWebSourceVal')) document.getElementById('legendWebSourceVal').innerText = res.sources.web || 0;
                    if (document.getElementById('legendPosSourceVal')) document.getElementById('legendPosSourceVal').innerText = res.sources.pos || 0;
                    if (document.getElementById('tblWebOrdersCount')) document.getElementById('tblWebOrdersCount').innerText = res.sources.web || 0;
                    if (document.getElementById('tblPosOrdersCount')) document.getElementById('tblPosOrdersCount').innerText = res.sources.pos || 0;

                    const totalOrd = res.total_orders || 1;
                    if (document.getElementById('tblWebShare')) document.getElementById('tblWebShare').innerText = Math.round(((res.sources.web || 0) / totalOrd) * 100) + '%';
                    if (document.getElementById('tblPosShare')) document.getElementById('tblPosShare').innerText = Math.round(((res.sources.pos || 0) / totalOrd) * 100) + '%';

                    if (sourceDonutChart) {
                        sourceDonutChart.data.datasets[0].data = [
                            res.sources.web || 0,
                            res.sources.pos || 0
                        ];
                        sourceDonutChart.update();
                    }
                }

                // 5. Update Bank & Payment Channel Breakdown Ledger Rows
                const bankGrid = document.getElementById('bankChannelGrid');
                const bankGridAll = document.getElementById('bankChannelGridAll');
                const ledgerTheadHtml = `<div class="bank-ledger-thead"><span>{{ __('Payment Channel / Account') }}</span><span>{{ __('Collected Amount') }}</span></div>`;

                function renderBankItem(b) {
                    const hasSales = (b.amount || 0) > 0;
                    const amountColor = hasSales ? (b.theme_color || '#0f172a') : 'var(--cc-text-muted)';
                    const sharePct = b.share_pct > 0 ? b.share_pct + '%' : (hasSales ? '100%' : '0%');
                    const salesWord = b.invoices_count == 1 ? '{{ __('Sale') }}' : '{{ __('Sales') }}';

                    return `
                        <div class="bank-channel-item">
                            <div class="bank-ledger-left">
                                <div class="bank-channel-icon" style="background: ${b.theme_bg}; color: ${b.theme_color};">
                                    <i class="${b.icon}"></i>
                                </div>
                                <div class="bank-channel-body">
                                    <div class="bank-channel-name" title="${b.bank_name}">${b.bank_name}</div>
                                    <div class="bank-channel-acc">${b.account_number} &bull; ${b.invoices_count} ${salesWord}</div>
                                </div>
                            </div>
                            <div class="bank-ledger-right">
                                <span class="bank-channel-badge">${sharePct}</span>
                                <div class="bank-channel-amount" style="color: ${amountColor};">
                                    ৳ ${b.amount_fmt}
                                </div>
                                ${hasSales ? '<span class="bank-active-dot" title="{{ __('Active Inflow') }}"></span>' : ''}
                            </div>
                        </div>
                    `;
                }

                if (res.bank_collections && Array.isArray(res.bank_collections)) {
                    if (bankGrid) {
                        if (res.bank_collections.length === 0) {
                            bankGrid.innerHTML = `
                                <div class="bank-empty-ledger" id="bankEmptyMsg">
                                    <i class="fas fa-wallet mr-2" style="color: #94a3b8;"></i>{{ __('No payment collections recorded for this period yet.') }}
                                </div>
                            `;
                        } else {
                            let bHtml = ledgerTheadHtml;
                            res.bank_collections.forEach(b => bHtml += renderBankItem(b));
                            bankGrid.innerHTML = bHtml;
                        }
                    }
                    if (document.getElementById('activeChannelsCountBadge')) {
                        document.getElementById('activeChannelsCountBadge').innerText = res.bank_collections.length;
                    }
                }

                if (res.all_bank_collections && Array.isArray(res.all_bank_collections) && bankGridAll) {
                    let aHtml = res.all_bank_collections.length > 0 ? ledgerTheadHtml : '';
                    res.all_bank_collections.forEach(b => aHtml += renderBankItem(b));
                    bankGridAll.innerHTML = aHtml;
                }

                if (document.getElementById('bankTotalCollectedVal')) {
                    document.getElementById('bankTotalCollectedVal').innerText = '৳ ' + (res.total_bank_collected || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                }
            })
            .catch(err => {
                if (spinIcon) spinIcon.classList.remove('fa-spin');
                console.error("Dashboard refresh error:", err);
            });
    }

    function refreshDashboardAJAX() {
        const curFilter = document.getElementById('globalPeriodSelect')?.value || '1D';
        changeGlobalFilter(curFilter);
    }

    function toggleAllBankChannels() {
        const gridActive = document.getElementById('bankChannelGrid');
        const gridAll = document.getElementById('bankChannelGridAll');
        const toggleText = document.getElementById('toggleBanksText');
        const icon = document.getElementById('toggleBanksIcon');

        if (!gridAll) return;

        if (gridAll.style.display === 'none' || getComputedStyle(gridAll).display === 'none') {
            gridAll.style.display = 'grid';
            if (gridActive) gridActive.style.display = 'none';
            if (toggleText) toggleText.innerText = "{{ __('Only Active') }}";
            if (icon) { icon.classList.remove('fa-eye'); icon.classList.add('fa-eye-slash'); }
        } else {
            gridAll.style.display = 'none';
            if (gridActive) gridActive.style.display = 'grid';
            if (toggleText) {
                const totalCount = gridAll.querySelectorAll('.bank-channel-item').length;
                toggleText.innerText = "{{ __('Show All') }} (" + totalCount + ")";
            }
            if (icon) { icon.classList.remove('fa-eye-slash'); icon.classList.add('fa-eye'); }
        }
    }
</script>
@endpush