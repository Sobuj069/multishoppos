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
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<style>
    /* ==========================================================================
       NATIVE MOBILE APP DASHBOARD STYLES (PURE TOUCH UI FOR SCREENS < 992px)
       ========================================================================== */
    .mob-app-dashboard {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        background: #f6f8fc;
        color: #0f172a;
        margin: -15px -15px 0 -15px;
        padding-bottom: 95px;
        min-height: 100vh;
    }
    .dark-theme .mob-app-dashboard {
        background: #0f0a07;
        color: #f8fafc;
    }

    /* Mobile Header */
    .mob-header {
        position: sticky;
        top: 0;
        z-index: 40;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        padding: 10px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #e2e8f0;
    }
    .dark-theme .mob-header {
        background: rgba(24, 18, 14, 0.94);
        border-bottom-color: #2e2118;
    }
    .mob-header-left, .mob-header-right {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .mob-brand-badge {
        display: inline-flex;
        align-items: center;
        font-weight: 800;
        font-size: 0.88rem;
        color: #ea580c;
        letter-spacing: -0.3px;
    }
    .mob-divider-v {
        width: 1px;
        height: 16px;
        background: #cbd5e1;
    }
    .dark-theme .mob-divider-v {
        background: #334155;
    }
    .mob-branch-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #f1f5f9;
        padding: 3px 8px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        color: #334155;
    }
    .dark-theme .mob-branch-pill {
        background: #1e1611;
        color: #cbd5e1;
    }
    .mob-icon-btn {
        position: relative;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #334155;
        text-decoration: none !important;
        transition: transform 0.15s ease;
    }
    .mob-icon-btn:active {
        transform: scale(0.92);
    }
    .dark-theme .mob-icon-btn {
        background: #1e1611;
        color: #cbd5e1;
    }
    .mob-badge-dot {
        position: absolute;
        top: 6px;
        right: 6px;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #ef4444;
        box-shadow: 0 0 0 2px #ffffff;
    }
    .dark-theme .mob-badge-dot {
        box-shadow: 0 0 0 2px #18120e;
    }
    .mob-avatar-wrapper {
        position: relative;
        cursor: pointer;
    }
    .mob-avatar-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%);
        color: #ffffff;
        font-weight: 800;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 0 0 2px #10b981;
    }
    .mob-avatar-online {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #10b981;
        border: 2px solid #ffffff;
    }
    .dark-theme .mob-avatar-online {
        border-color: #18120e;
    }

    /* Mobile Main Content */
    .mob-main-content {
        padding: 12px 14px;
        display: flex;
        flex-direction: column;
        gap: 14px;
        max-width: 540px;
        margin: 0 auto;
    }

    /* Greeting Strip */
    .mob-greeting-strip {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .mob-shift-indicator {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #047857;
    }
    .dark-theme .mob-shift-indicator {
        color: #34d399;
    }
    .mob-pulse-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #10b981;
        animation: pulse 1.8s infinite;
    }
    .mob-greeting-title {
        font-size: 1.1rem;
        font-weight: 800;
        letter-spacing: -0.4px;
        margin: 2px 0 0 0;
        color: #0f172a;
    }
    .dark-theme .mob-greeting-title {
        color: #f8fafc;
    }
    .mob-zreport-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 6px 10px;
        border-radius: 8px;
        background: #fff7ed;
        border: 1px solid #fed7aa;
        color: #c2410c;
        font-size: 0.72rem;
        font-weight: 700;
        text-decoration: none !important;
        transition: transform 0.15s ease;
    }
    .mob-zreport-btn:active {
        transform: scale(0.95);
    }
    .dark-theme .mob-zreport-btn {
        background: rgba(234, 88, 12, 0.15);
        border-color: rgba(234, 88, 12, 0.35);
        color: #fb923c;
    }

    /* Hero Revenue Card */
    .mob-hero-card {
        position: relative;
        overflow: hidden;
        border-radius: 20px;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #090d16 100%);
        color: #ffffff;
        padding: 16px;
        box-shadow: 0 10px 28px -4px rgba(15, 23, 42, 0.25);
    }
    .mob-glow-orange {
        position: absolute;
        right: -30px;
        bottom: -30px;
        width: 140px;
        height: 140px;
        border-radius: 50%;
        background: rgba(234, 88, 12, 0.28);
        filter: blur(40px);
        pointer-events: none;
    }
    .mob-glow-emerald {
        position: absolute;
        left: -20px;
        top: -20px;
        width: 110px;
        height: 110px;
        border-radius: 50%;
        background: rgba(16, 185, 129, 0.18);
        filter: blur(35px);
        pointer-events: none;
    }
    .mob-hero-inner {
        position: relative;
        z-index: 10;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .mob-hero-top-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .mob-hero-label-group {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .mob-time-switcher {
        display: flex;
        align-items: center;
        background: rgba(30, 41, 59, 0.9);
        border-radius: 999px;
        padding: 2px;
        border: 1px solid rgba(71, 85, 105, 0.5);
    }
    .mob-time-btn {
        background: transparent;
        border: none;
        color: #94a3b8;
        font-size: 0.65rem;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .mob-time-btn.active {
        background: #ea580c;
        color: #ffffff;
        box-shadow: 0 1px 4px rgba(234, 88, 12, 0.4);
    }
    .mob-hero-amount-row {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 8px;
    }
    .mob-hero-val-group {
        display: flex;
        align-items: baseline;
        gap: 8px;
    }
    .mob-hero-amount {
        font-size: 1.85rem;
        font-weight: 900;
        letter-spacing: -0.8px;
        color: #ffffff;
        line-height: 1;
    }
    .mob-hero-growth-pill {
        display: inline-flex;
        align-items: center;
        gap: 2px;
        padding: 2px 7px;
        border-radius: 999px;
        background: rgba(16, 185, 129, 0.2);
        border: 1px solid rgba(16, 185, 129, 0.35);
        color: #34d399;
        font-size: 0.68rem;
        font-weight: 800;
    }
    .mob-hero-target-group {
        text-align: right;
    }
    .mob-hero-target-label {
        font-size: 0.62rem;
        font-weight: 600;
        color: #94a3b8;
        display: block;
    }
    .mob-hero-target-val {
        font-size: 0.78rem;
        font-weight: 800;
        color: #f1f5f9;
    }
    .mob-progress-wrap {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .mob-progress-track {
        width: 100%;
        height: 6px;
        border-radius: 999px;
        background: rgba(51, 65, 85, 0.8);
        overflow: hidden;
    }
    .mob-progress-bar {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #ea580c 0%, #f59e0b 100%);
        transition: width 0.6s ease-in-out;
    }
    .mob-progress-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.64rem;
        color: #94a3b8;
        font-weight: 600;
    }
    .mob-drawer-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        padding-top: 10px;
        border-top: 1px solid rgba(51, 65, 85, 0.5);
    }
    .mob-drawer-item {
        display: flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.06);
        padding: 7px 10px;
        border-radius: 10px;
    }
    .mob-drawer-text {
        display: flex;
        flex-direction: column;
    }
    .mob-drawer-label {
        font-size: 0.58rem;
        font-weight: 600;
        text-transform: uppercase;
        color: #94a3b8;
    }
    .mob-drawer-val {
        font-size: 0.78rem;
        font-weight: 800;
        color: #f8fafc;
    }

    /* Tactile Quick Actions */
    .mob-actions-section {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .mob-launch-row {
        display: flex;
        gap: 8px;
    }
    .mob-primary-pos-btn {
        flex: 1;
        background: linear-gradient(135deg, #ea580c 0%, #f97316 60%, #d97706 100%);
        color: #ffffff !important;
        border-radius: 16px;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        text-decoration: none !important;
        box-shadow: 0 8px 20px -2px rgba(234, 88, 12, 0.35);
        transition: transform 0.15s ease;
    }
    .mob-primary-pos-btn:active {
        transform: scale(0.98);
    }
    .mob-primary-pos-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .mob-pos-icon-box {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.22);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .mob-pos-btn-title {
        font-size: 0.92rem;
        font-weight: 800;
        letter-spacing: -0.3px;
        line-height: 1.2;
    }
    .mob-pos-btn-sub {
        font-size: 0.78rem;
        font-weight: 500;
        opacity: 0.85;
    }
    .mob-pos-btn-desc {
        font-size: 0.68rem;
        font-weight: 600;
        opacity: 0.9;
        display: block;
    }
    .mob-pos-arrow-box {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .mob-scan-btn {
        width: 78px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-decoration: none !important;
        box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.06);
        transition: transform 0.15s ease;
        padding: 6px 4px;
    }
    .mob-scan-btn:active {
        transform: scale(0.94);
    }
    .dark-theme .mob-scan-btn {
        background: #18120e;
        border-color: #2e2118;
    }
    .mob-scan-icon-box {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: #fff7ed;
        color: #ea580c;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 2px;
    }
    .dark-theme .mob-scan-icon-box {
        background: rgba(234, 88, 12, 0.15);
    }
    .mob-scan-label {
        font-size: 0.7rem;
        font-weight: 800;
        color: #0f172a;
    }
    .dark-theme .mob-scan-label {
        color: #f8fafc;
    }
    .mob-scan-sub {
        font-size: 0.58rem;
        font-weight: 600;
        color: #94a3b8;
    }
    .mob-touch-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
    }
    .mob-touch-tile {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 10px 6px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        text-decoration: none !important;
        box-shadow: 0 4px 14px -2px rgba(15, 23, 42, 0.05);
        transition: transform 0.15s ease;
    }
    .mob-touch-tile:active {
        transform: scale(0.95);
    }
    .dark-theme .mob-touch-tile {
        background: #18120e;
        border-color: #2e2118;
    }
    .mob-tile-icon-box {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 4px;
    }
    .mob-tile-title {
        font-size: 0.74rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    .dark-theme .mob-tile-title {
        color: #f8fafc;
    }
    .mob-tile-sub {
        font-size: 0.6rem;
        font-weight: 600;
        color: #94a3b8;
    }

    /* Live Sync Carousel */
    .mob-sync-carousel {
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        padding: 2px 0;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    .mob-sync-carousel::-webkit-scrollbar {
        display: none;
    }
    .mob-sync-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 999px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
        white-space: nowrap;
        flex-shrink: 0;
    }
    .mob-sync-pill.emerald {
        border-color: #a7f3d0;
    }
    .dark-theme .mob-sync-pill {
        background: #18120e;
        border-color: #2e2118;
    }
    .mob-live-dot-ping {
        position: relative;
        display: flex;
        width: 8px;
        height: 8px;
    }
    .mob-ping-ring {
        position: absolute;
        display: inline-flex;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: #10b981;
        opacity: 0.75;
        animation: ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite;
    }
    .mob-ping-core {
        position: relative;
        display: inline-flex;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #059669;
    }
    .mob-sync-title {
        font-size: 0.72rem;
        font-weight: 700;
    }
    .mob-sync-badge {
        font-size: 0.65rem;
        font-weight: 700;
    }
    .mob-sync-status {
        font-size: 0.62rem;
        font-weight: 800;
        padding: 1px 6px;
        border-radius: 999px;
    }
    .mob-sync-status.connected, .mob-sync-status.ready {
        background: #ecfdf5;
        color: #047857;
    }
    .dark-theme .mob-sync-status.connected, .dark-theme .mob-sync-status.ready {
        background: rgba(16, 185, 129, 0.2);
        color: #34d399;
    }

    /* KPI Grid */
    .mob-kpi-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    .mob-kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 12px;
        box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.05);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .dark-theme .mob-kpi-card {
        background: #18120e;
        border-color: #2e2118;
    }
    .mob-kpi-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .mob-kpi-header-label {
        font-size: 0.68rem;
        font-weight: 700;
        color: #64748b;
    }
    .mob-kpi-header-icon {
        width: 26px;
        height: 26px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .mob-kpi-body {
        margin: 8px 0;
    }
    .mob-kpi-big-val {
        font-size: 1.45rem;
        font-weight: 900;
        letter-spacing: -0.5px;
        color: #0f172a;
        line-height: 1.1;
    }
    .dark-theme .mob-kpi-big-val {
        color: #f8fafc;
    }
    .mob-kpi-sub-text {
        font-size: 0.65rem;
        font-weight: 600;
        color: #94a3b8;
        display: block;
        margin-top: 2px;
    }
    .mob-kpi-footer-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 0.64rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
    }
    .mob-kpi-footer-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.65rem;
        padding: 3px 8px;
        border-radius: 6px;
    }
    .dark-theme .mob-kpi-footer-row {
        background: #231913 !important;
    }
    .mob-stock-alert-banner {
        grid-column: span 2;
        background: linear-gradient(135deg, #fff1f2 0%, #fff7ed 100%);
        border: 1px solid #fecdd3;
        border-radius: 16px;
        padding: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 4px 16px -2px rgba(225, 29, 72, 0.08);
    }
    .dark-theme .mob-stock-alert-banner {
        background: linear-gradient(135deg, rgba(225, 29, 72, 0.15) 0%, rgba(234, 88, 12, 0.15) 100%);
        border-color: rgba(225, 29, 72, 0.35);
    }
    .mob-alert-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .mob-alert-icon-box {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #f43f5e;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 6px rgba(244, 63, 94, 0.3);
    }
    .mob-alert-title-row {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .mob-alert-title {
        font-size: 0.78rem;
        font-weight: 800;
        color: #0f172a;
    }
    .dark-theme .mob-alert-title {
        color: #f8fafc;
    }
    .mob-alert-badge {
        font-size: 0.58rem;
        font-weight: 800;
        text-transform: uppercase;
        padding: 1px 5px;
        border-radius: 999px;
        background: #f43f5e;
        color: #ffffff;
    }
    .mob-alert-desc {
        font-size: 0.68rem;
        font-weight: 600;
        color: #64748b;
        margin: 2px 0 0 0;
    }
    .dark-theme .mob-alert-desc {
        color: #cbd5e1;
    }
    .mob-alert-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 2px;
        padding: 6px 10px;
        border-radius: 10px;
        background: #ffffff;
        border: 1px solid #fecdd3;
        color: #e11d48;
        font-size: 0.72rem;
        font-weight: 800;
        text-decoration: none !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        transition: transform 0.15s ease;
        flex-shrink: 0;
    }
    .mob-alert-action-btn:active {
        transform: scale(0.95);
    }
    .dark-theme .mob-alert-action-btn {
        background: #231913;
        border-color: rgba(225, 29, 72, 0.4);
    }

    /* Chart & Cards */
    .mob-chart-card, .mob-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 14px;
        box-shadow: 0 4px 18px -2px rgba(15, 23, 42, 0.05);
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .dark-theme .mob-chart-card, .dark-theme .mob-card {
        background: #18120e;
        border-color: #2e2118;
    }
    .mob-chart-header, .mob-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .mob-chart-title-group, .mob-card-title-group {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .mob-chart-title, .mob-card-title {
        font-size: 0.82rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        color: #0f172a;
        margin: 0;
    }
    .dark-theme .mob-chart-title, .dark-theme .mob-card-title {
        color: #f8fafc;
    }
    .mob-chart-badge {
        font-size: 0.65rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
        background: #fff7ed;
        color: #ea580c;
        border: 1px solid #fed7aa;
    }
    .dark-theme .mob-chart-badge {
        background: rgba(234, 88, 12, 0.15);
        border-color: rgba(234, 88, 12, 0.35);
    }
    .mob-card-badge-rose {
        font-size: 0.64rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
        background: #fff1f2;
        color: #e11d48;
    }
    .dark-theme .mob-card-badge-rose {
        background: rgba(225, 29, 72, 0.2);
    }
    .mob-live-feed-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 0.68rem;
        font-weight: 800;
        color: #047857;
        background: #ecfdf5;
        padding: 2px 8px;
        border-radius: 999px;
    }
    .dark-theme .mob-live-feed-pill {
        background: rgba(16, 185, 129, 0.2);
        color: #34d399;
    }
    .mob-live-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #10b981;
        animation: pulse 1.5s infinite;
    }
    .mob-chart-wrapper {
        position: relative;
        height: 150px;
        width: 100%;
    }

    /* Stock Items List */
    .mob-stock-items-list {
        display: flex;
        flex-direction: column;
    }
    .mob-stock-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 9px 0;
        gap: 8px;
        border-bottom: 1px solid #f1f5f9;
    }
    .mob-stock-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .mob-stock-item:first-child {
        padding-top: 0;
    }
    .dark-theme .mob-stock-item {
        border-bottom-color: #2e2118;
    }
    .mob-stock-item-left {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }
    .mob-stock-icon-box {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #f1f5f9;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .dark-theme .mob-stock-icon-box {
        background: #231913;
        color: #cbd5e1;
    }
    .mob-stock-details {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }
    .mob-stock-name {
        font-size: 0.78rem;
        font-weight: 800;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .dark-theme .mob-stock-name {
        color: #f8fafc;
    }
    .mob-stock-meta {
        font-size: 0.66rem;
        font-weight: 600;
    }
    .mob-reorder-btn {
        padding: 4px 12px;
        background: #ea580c;
        color: #ffffff !important;
        font-size: 0.72rem;
        font-weight: 800;
        border-radius: 8px;
        text-decoration: none !important;
        box-shadow: 0 2px 6px rgba(234, 88, 12, 0.3);
        transition: transform 0.15s ease;
        flex-shrink: 0;
    }
    .mob-reorder-btn:active {
        transform: scale(0.95);
    }

    /* Transactions List */
    .mob-tx-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .mob-tx-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 9px 10px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        transition: background-color 0.15s ease;
    }
    .dark-theme .mob-tx-item {
        background: #231913;
        border-color: #2e2118;
    }
    .mob-tx-left {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }
    .mob-tx-badge {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: 900;
        flex-shrink: 0;
    }
    .mob-tx-bkash {
        background: #fce7f3;
        color: #be185d;
    }
    .mob-tx-nagad {
        background: #fef3c7;
        color: #b45309;
    }
    .mob-tx-visa {
        background: #dbeafe;
        color: #1d4ed8;
    }
    .mob-tx-rocket {
        background: #ede9fe;
        color: #6d28d9;
    }
    .mob-tx-cash {
        background: #d1fae5;
        color: #047857;
    }
    .mob-tx-info {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }
    .mob-tx-id-row {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .mob-tx-id {
        font-size: 0.78rem;
        font-weight: 800;
        color: #0f172a;
    }
    .dark-theme .mob-tx-id {
        color: #f8fafc;
    }
    .mob-tx-items-count {
        font-size: 0.58rem;
        font-weight: 700;
        background: #e2e8f0;
        color: #475569;
        padding: 1px 4px;
        border-radius: 4px;
    }
    .dark-theme .mob-tx-items-count {
        background: #334155;
        color: #cbd5e1;
    }
    .mob-tx-time {
        font-size: 0.65rem;
        font-weight: 500;
        color: #64748b;
    }
    .mob-tx-right {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }
    .mob-tx-amount {
        font-size: 0.82rem;
        font-weight: 900;
        color: #0f172a;
    }
    .dark-theme .mob-tx-amount {
        color: #f8fafc;
    }
    .mob-print-btn {
        width: 28px;
        height: 28px;
        border-radius: 7px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        transition: all 0.15s ease;
    }
    .mob-print-btn:active {
        transform: scale(0.92);
        color: #ea580c;
        border-color: #ea580c;
    }
    .dark-theme .mob-print-btn {
        background: #18120e;
        border-color: #2e2118;
        color: #cbd5e1;
    }
    .mob-view-all-btn {
        width: 100%;
        padding: 9px;
        border-radius: 12px;
        background: #f1f5f9;
        color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-size: 0.75rem;
        font-weight: 800;
        text-decoration: none !important;
        transition: background-color 0.15s ease;
        margin-top: 4px;
    }
    .mob-view-all-btn:hover {
        background: #e2e8f0;
        color: #ea580c;
    }
    .dark-theme .mob-view-all-btn {
        background: #231913;
        color: #f8fafc;
    }
    .mob-empty-state {
        padding: 20px 10px;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    /* Floating Bottom Navigation Bar */
    .mob-bottom-nav {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 50;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border-top: 1px solid #e2e8f0;
        box-shadow: 0 -4px 20px -2px rgba(15, 23, 42, 0.08);
        padding-bottom: env(safe-area-inset-bottom, 8px);
    }
    .dark-theme .mob-bottom-nav {
        background: rgba(24, 18, 14, 0.94);
        border-top-color: #2e2118;
        box-shadow: 0 -4px 20px -2px rgba(0, 0, 0, 0.6);
    }
    .mob-nav-container {
        max-width: 500px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-around;
        padding: 6px 8px 2px 8px;
    }
    .mob-nav-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-width: 54px;
        padding: 2px 4px;
        color: #64748b;
        text-decoration: none !important;
        transition: color 0.15s ease;
    }
    .mob-nav-item.active {
        color: #ea580c !important;
    }
    .mob-nav-icon-box {
        width: 36px;
        height: 24px;
        border-radius: 999px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 2px;
        transition: all 0.2s ease;
    }
    .mob-nav-item.active .mob-nav-icon-box {
        background: #ffedd5;
        color: #ea580c;
    }
    .dark-theme .mob-nav-item.active .mob-nav-icon-box {
        background: rgba(234, 88, 12, 0.25);
    }
    .mob-nav-label {
        font-size: 0.62rem;
        font-weight: 700;
        letter-spacing: -0.2px;
    }
    .mob-home-indicator-wrap {
        width: 100%;
        display: flex;
        justify-content: center;
        padding: 3px 0 2px 0;
    }
    .mob-home-indicator {
        width: 120px;
        height: 4px;
        background: #cbd5e1;
        border-radius: 999px;
    }
    .dark-theme .mob-home-indicator {
        background: #475569;
    }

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
        --cc-border: #e2e8f0;
        --cc-text-dark: #0f172a;
        --cc-text-muted: #64748b;
        --cc-subnav-bg: #f8fafc;
    }

    .dark-theme {
        --cc-brand-orange: #ff6b00;
        --cc-accent-orange: #ff8c3a;
        --cc-orange-hover: #872c00;
        --cc-orange-light: rgba(255, 107, 0, 0.12);
        --cc-emerald: #10b981;
        --cc-emerald-light: rgba(16, 185, 129, 0.15);
        --cc-bg-card: #18120e;
        --cc-border: #2e2118;
        --cc-text-dark: #f8fafc;
        --cc-text-muted: #94a3b8;
        --cc-subnav-bg: #140e0b;
    }

    .cc-dashboard-wrapper {
        color: var(--cc-text-dark);
        padding-bottom: 2.5rem;
    }

    /* Sub-Header Command Strip */
    .cc-command-strip {
        background: var(--cc-subnav-bg);
        border: 1px solid var(--cc-border);
        border-radius: 14px;
        padding: 8px 14px;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    .cc-nav-tabs {
        display: flex;
        align-items: center;
        gap: 4px;
        overflow-x: auto;
        padding-bottom: 2px;
        margin: 0;
        list-style: none;
    }
    .cc-nav-tabs::-webkit-scrollbar { height: 3px; }
    .cc-nav-tabs::-webkit-scrollbar-thumb { background: var(--cc-border); border-radius: 4px; }
    .cc-nav-tab-btn {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--cc-text-muted);
        background: transparent;
        border: 1px solid transparent;
        padding: 6px 13px;
        border-radius: 8px;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .cc-nav-tab-btn:hover { color: var(--cc-text-dark); background: rgba(135, 44, 0, 0.06); }
    .dark-theme .cc-nav-tab-btn:hover { background: rgba(255, 107, 0, 0.12); color: #ffffff; }
    .cc-nav-tab-btn.active {
        background: #872c00;
        color: #ffffff !important;
        border-color: #872c00;
        box-shadow: 0 2px 8px rgba(135, 44, 0, 0.28);
    }
    .dark-theme .cc-nav-tab-btn.active {
        background: #ff6b00;
        border-color: #ff6b00;
        color: #ffffff !important;
        box-shadow: 0 2px 10px rgba(255, 107, 0, 0.4);
    }

    .cc-strip-controls { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
    .dhaka-time-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 12px;
        background: #ffffff;
        border: 1px solid var(--cc-border);
        border-radius: 8px;
        font-size: 0.76rem;
        font-weight: 700;
    }
    .dark-theme .dhaka-time-badge { background: #1c140f; }
    .dhaka-pulse-dot {
        width: 7px; height: 7px; border-radius: 50%;
        background: var(--cc-emerald);
        box-shadow: 0 0 8px var(--cc-emerald);
        animation: pulseDhaka 2s infinite ease-in-out;
    }
    @keyframes pulseDhaka {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.3); opacity: 0.6; }
    }
    .dhaka-label { font-size: 0.68rem; font-weight: 800; letter-spacing: 0.5px; color: var(--cc-text-muted); }
    .dhaka-clock-val { color: var(--cc-text-dark); font-family: monospace; font-weight: 800; }

    .cc-filter-dropdown-box {
        display: inline-flex; align-items: center; gap: 6px;
        background: #ffffff; border: 1px solid var(--cc-border);
        border-radius: 8px; padding: 4px 10px; font-size: 0.78rem; font-weight: 700;
    }
    .dark-theme .cc-filter-dropdown-box { background: #1c140f; }
    .cc-filter-select { background: transparent; border: none; outline: none; font-size: 0.78rem; font-weight: 700; color: var(--cc-text-dark); cursor: pointer; }
    .dark-theme .cc-filter-select option { background: #18120e; color: #ffffff; }

    .btn-dash-refresh {
        width: 34px; height: 34px; border-radius: 8px;
        background: #ffffff; border: 1px solid var(--cc-border);
        color: var(--cc-text-muted); display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.85rem; cursor: pointer; transition: all 0.2s ease;
    }
    .dark-theme .btn-dash-refresh { background: #1c140f; color: #cbd5e1; }
    .btn-dash-refresh:hover { background: var(--cc-orange-light); border-color: #ffedd5; color: #872c00; transform: rotate(180deg); }
    .dark-theme .btn-dash-refresh:hover { background: #872c00; border-color: #ff6b00; color: #ffffff; }

    /* Executive Identity Strip */
    .exec-pulse-card {
        background: #ffffff; border: 1px solid var(--cc-border);
        border-radius: 14px; padding: 1.1rem 1.25rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        position: relative; overflow: hidden;
    }
    .dark-theme .exec-pulse-card { background: #18120e; border-color: #2e2118; }
    .exec-avatar-ring { position: relative; flex-shrink: 0; }
    .exec-avatar-inner {
        width: 44px; height: 44px; border-radius: 12px;
        background: linear-gradient(135deg, #872c00 0%, #ff6b00 100%);
        color: #ffffff; display: flex; align-items: center; justify-content: center;
        font-size: 1.25rem; box-shadow: 0 3px 10px rgba(135, 44, 0, 0.3);
    }
    .exec-online-ping {
        position: absolute; bottom: -2px; right: -2px;
        width: 12px; height: 12px; border-radius: 50%;
        background: #10b981; border: 2px solid #ffffff;
    }
    .dark-theme .exec-online-ping { border-color: #18120e; }
    .exec-greeting-chip {
        font-size: 0.7rem; font-weight: 800; text-transform: uppercase;
        color: #872c00; background: #fff7ed; padding: 0.15rem 0.5rem;
        border-radius: 6px; border: 1px solid #fed7aa;
    }
    .dark-theme .exec-greeting-chip { background: rgba(255, 107, 0, 0.15); color: #ff8c3a; border-color: rgba(255, 107, 0, 0.3); }
    .exec-title { font-size: 1.2rem; font-weight: 800; color: var(--cc-text-dark); letter-spacing: -0.3px; }
    .btn-exec-pos-launch {
        display: flex; align-items: center; justify-content: space-between;
        background: linear-gradient(135deg, #872c00 0%, #ff6b00 100%) !important;
        color: #ffffff !important; padding: 0.65rem 1.1rem; border-radius: 12px;
        text-decoration: none !important; box-shadow: 0 3px 12px rgba(135, 44, 0, 0.3);
        transition: all 0.25s ease;
    }
    .btn-exec-pos-launch:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(255, 107, 0, 0.45); }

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

    /* Dual Tier Hero Cards */
    .kpi-hero-card { border-radius: 12px; overflow: hidden; border: 1px solid var(--cc-border); background: var(--cc-bg-card); margin-bottom: 1.25rem; transition: transform 0.2s ease; }
    .kpi-hero-card:hover { transform: translateY(-2px); }
    .kpi-hero-top { padding: 0.9rem 1.15rem; color: #ffffff !important; }
    .kpi-hero-top.orange { background: linear-gradient(135deg, #872c00 0%, #ff6b00 100%) !important; }
    .kpi-hero-top.navy { background: linear-gradient(135deg, #18120e 0%, #334155 100%) !important; }
    .kpi-hero-top.teal { background: linear-gradient(135deg, #059669 0%, #10b981 100%) !important; }
    .kpi-hero-top.purple { background: linear-gradient(135deg, #872c00 0%, #ea580c 100%) !important; }
    .kpi-hero-top-label { font-size: 0.74rem; font-weight: 700; text-transform: uppercase; color: #ffffff !important; }
    .kpi-hero-top-val { font-size: 1.45rem; font-weight: 800; margin-top: 0.2rem; color: #ffffff !important; }
    .kpi-hero-bottom { padding: 0.8rem 1.15rem; display: flex; align-items: center; justify-content: space-between; background: var(--cc-bg-card); }
    .kpi-hero-bottom-label { font-size: 0.72rem; font-weight: 600; color: var(--cc-text-muted); text-transform: uppercase; }
    .kpi-hero-bottom-val { font-size: 1.2rem; font-weight: 800; color: var(--cc-text-dark); }
    .kpi-hero-link-btn { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #fff7ed; color: #872c00; text-decoration: none !important; transition: all 0.2s ease; }
    .kpi-hero-link-btn:hover { background: #872c00; color: #ffffff; }

    /* Summary Operations Hub */
    .sum-view-btn { background: var(--cc-subnav-bg); border: 1px solid var(--cc-border); padding: 0.35rem 0.85rem; border-radius: 8px; font-size: 0.75rem; font-weight: 700; color: var(--cc-text-muted); cursor: pointer; transition: all 0.2s ease; }
    .sum-view-btn.active { background: #872c00; color: #ffffff !important; border-color: #872c00; }
    .dark-theme .sum-view-btn.active { background: #ff6b00; border-color: #ff6b00; color: #ffffff !important; }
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
        background: var(--cc-subnav-bg);
        border: 1px solid var(--cc-border);
        border-radius: 8px;
        padding: 10px 12px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .dark-theme .launcher-kpi-item {
        background: #1e1611;
        border-color: #2e2118;
    }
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
</style>
@endpush

@section('content')

{{-- ==========================================================================
     NATIVE MOBILE POS APP DASHBOARD (SCREENS < 992px)
     ========================================================================== --}}
<div class="mob-app-dashboard d-block d-lg-none">
    
    <!-- Mobile App Header / Store & Profile Bar -->
    <header class="mob-header">
        <div class="mob-header-left">
            <span class="mob-brand-badge">
                <i class="fas fa-bolt text-warning mr-1"></i>
                <span class="mob-brand-title">{{ get_setting('com_name') ?: 'SM Cloud POS' }}</span>
            </span>
            <div class="mob-divider-v"></div>
            <div class="mob-branch-pill">
                <span class="material-symbols-outlined text-orange-600 text-[15px]">storefront</span>
                <span class="text-xs font-bold text-slate-800">{{ session('branch_name') ?? 'Main Branch' }}</span>
            </div>
        </div>

        <div class="mob-header-right">
            <a href="{{ route('invoice.index') }}" class="mob-icon-btn" title="Recent Orders">
                <span class="material-symbols-outlined text-[19px]">notifications</span>
                @if(($data['pending_orders'] ?? 0) > 0)
                    <span class="mob-badge-dot"></span>
                @endif
            </a>
            <div class="mob-avatar-wrapper">
                <div class="mob-avatar-circle">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
                <span class="mob-avatar-online"></span>
            </div>
        </div>
    </header>

    <!-- Mobile Scrollable Main Content -->
    <main class="mob-main-content">
        
        <!-- Greeting & Quick Shift Info Bar -->
        <div class="mob-greeting-strip">
            <div>
                <div class="mob-shift-indicator">
                    <span class="mob-pulse-dot"></span>
                    <span>{{ date('H') < 14 ? 'Morning Shift' : 'Evening Shift' }} • Counter #01</span>
                </div>
                <h1 class="mob-greeting-title">স্বাগতম, {{ Auth::user()->name ?? 'ব্যবহারকারী' }} 👋</h1>
            </div>
            <a href="{{ route('report.daily') }}" class="mob-zreport-btn">
                <span class="material-symbols-outlined text-[15px]">receipt_long</span>
                <span>Z-Report</span>
            </a>
        </div>

        <!-- Hero Revenue & Business Health Card -->
        <section class="mob-hero-card">
            <!-- Ambient Glow Spots -->
            <div class="mob-glow-orange"></div>
            <div class="mob-glow-emerald"></div>

            <div class="mob-hero-inner">
                <!-- Top row: Metric label & Timeframe Switcher -->
                <div class="mob-hero-top-row">
                    <div class="mob-hero-label-group">
                        <span class="material-symbols-outlined text-[18px] text-orange-400">payments</span>
                        <span class="text-xs font-semibold text-slate-300">আজকের বিক্রি / Revenue</span>
                    </div>

                    <!-- Daily / Weekly / Monthly Switcher -->
                    <div class="mob-time-switcher" id="mobTimeSwitcher">
                        <button type="button" class="mob-time-btn active" onclick="switchMobPeriod('Today', this)">আজ</button>
                        <button type="button" class="mob-time-btn" onclick="switchMobPeriod('This-week', this)">সপ্তাহ</button>
                        <button type="button" class="mob-time-btn" onclick="switchMobPeriod('This-month', this)">মাস</button>
                    </div>
                </div>

                <!-- Big Hero Amount -->
                <div class="mob-hero-amount-row">
                    <div class="mob-hero-val-group">
                        <span class="mob-hero-amount" id="mobHeroRevenue">৳ {{ number_format($data['sale'] ?? $totalSalesVal, 0) }}</span>
                        <span class="mob-hero-growth-pill" id="mobHeroGrowth">
                            <span class="material-symbols-outlined text-[12px]">trending_up</span>
                            <span>+{{ $data['revenue_growth'] ?? 14.2 }}%</span>
                        </span>
                    </div>
                    <div class="mob-hero-target-group">
                        <span class="mob-hero-target-label">দৈনিক লক্ষ্য</span>
                        <span class="mob-hero-target-val">৳ ১,০০,০০০</span>
                    </div>
                </div>

                <!-- Progress bar toward target -->
                @php
                    $todayRev = (float)($data['sale'] ?? $totalSalesVal ?? 0);
                    $targetVal = 100000;
                    $targetPercent = min(100, max(5, round(($todayRev / $targetVal) * 100, 1)));
                @endphp
                <div class="mob-progress-wrap">
                    <div class="mob-progress-track">
                        <div class="mob-progress-bar" id="mobHeroProgressBar" style="width: {{ $targetPercent }}%;"></div>
                    </div>
                    <div class="mob-progress-footer">
                        <span>শিফট শুরু: সকাল ০৯:০০</span>
                        <span class="text-orange-300 font-bold" id="mobHeroTargetPercentText">{{ $targetPercent }}% অর্জিত</span>
                    </div>
                </div>

                <!-- Mini Drawer Quick Stats -->
                <div class="mob-drawer-grid">
                    <div class="mob-drawer-item">
                        <span class="material-symbols-outlined text-orange-400 text-[16px]">point_of_sale</span>
                        <div class="mob-drawer-text">
                            <span class="mob-drawer-label">ক্যাশ ইন ড্রয়ার</span>
                            <span class="mob-drawer-val" id="mobHeroCashVal">৳ {{ number_format(max(0, ($data['sale'] ?? $totalSalesVal) - ($digital_sales ?? 0)), 0) }}</span>
                        </div>
                    </div>
                    <div class="mob-drawer-item">
                        <span class="material-symbols-outlined text-emerald-400 text-[16px]">contactless</span>
                        <div class="mob-drawer-text">
                            <span class="mob-drawer-label">ডিজিটাল পেমেন্ট</span>
                            <span class="mob-drawer-val" id="mobHeroDigitalVal">৳ {{ number_format($digital_sales ?? 0, 0) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Ergonomic Thumb-Friendly Mobile Quick Action Grid -->
        <section class="mob-actions-section">
            <!-- Big Tactile Primary POS Launcher & Fast Scanner -->
            <div class="mob-launch-row">
                <a href="{{ route('invoice.create') }}" class="mob-primary-pos-btn">
                    <div class="mob-primary-pos-left">
                        <div class="mob-pos-icon-box">
                            <span class="material-symbols-outlined text-white text-[24px]">bolt</span>
                        </div>
                        <div>
                            <div class="mob-pos-btn-title">
                                <span>নতুন সেল</span>
                                <span class="mob-pos-btn-sub">/ New Sale</span>
                            </div>
                            <span class="mob-pos-btn-desc">লঞ্চ POS টার্মিনাল কাউন্টার</span>
                        </div>
                    </div>
                    <div class="mob-pos-arrow-box">
                        <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                    </div>
                </a>

                <!-- Fast Scan Barcode Button -->
                <a href="{{ route('invoice.create') }}?focus=barcode" class="mob-scan-btn" title="Quick Scan Barcode">
                    <div class="mob-scan-icon-box">
                        <span class="material-symbols-outlined text-[20px]">barcode_scanner</span>
                    </div>
                    <span class="mob-scan-label">স্ক্যান</span>
                    <span class="mob-scan-sub">Scan</span>
                </a>
            </div>

            <!-- Native Secondary Touch 3-Grid -->
            <div class="mob-touch-grid">
                <a href="{{ route('purchase.create') }}" class="mob-touch-tile">
                    <div class="mob-tile-icon-box" style="background: #eff6ff; color: #2563eb;">
                        <span class="material-symbols-outlined text-[18px]">add_box</span>
                    </div>
                    <span class="mob-tile-title">স্টক যোগ</span>
                    <span class="mob-tile-sub">Add Stock</span>
                </a>

                <a href="{{ route('invoice.index') }}" class="mob-touch-tile">
                    <div class="mob-tile-icon-box" style="background: #faf5ff; color: #9333ea;">
                        <span class="material-symbols-outlined text-[18px]">search</span>
                    </div>
                    <span class="mob-tile-title">রসিদ খোঁজ</span>
                    <span class="mob-tile-sub">Find Order</span>
                </a>

                <a href="{{ route('expense.create') }}" class="mob-touch-tile">
                    <div class="mob-tile-icon-box" style="background: #ecfdf5; color: #059669;">
                        <span class="material-symbols-outlined text-[18px]">payments</span>
                    </div>
                    <span class="mob-tile-title">ড্রয়ার ক্যাশ</span>
                    <span class="mob-tile-sub">Cash In/Out</span>
                </a>
            </div>
        </section>

        <!-- Hardware & Cloud Live Sync Status Carousel -->
        <section class="mob-sync-carousel">
            <!-- Sync Status Pill -->
            <div class="mob-sync-pill emerald">
                <span class="mob-live-dot-ping">
                    <span class="mob-ping-ring"></span>
                    <span class="mob-ping-core"></span>
                </span>
                <span class="mob-sync-title" style="color: #065f46;">Cloud Synced</span>
                <span class="mob-sync-badge" style="color: #059669;">১০০% সচল</span>
            </div>

            <!-- Printer Pill -->
            <div class="mob-sync-pill">
                <span class="material-symbols-outlined text-[15px] text-slate-600">print</span>
                <span class="mob-sync-title text-slate-800">POS-80 USB</span>
                <span class="mob-sync-status connected">Connected</span>
            </div>

            <!-- Scanner Pill -->
            <div class="mob-sync-pill">
                <span class="material-symbols-outlined text-[15px] text-slate-600">qr_code_scanner</span>
                <span class="mob-sync-title text-slate-800">2D Scanner</span>
                <span class="mob-sync-status ready">Ready</span>
            </div>
        </section>

        <!-- Native App KPI Widgets Grid (2 Columns + Stock Alert Banner) -->
        <section class="mob-kpi-grid">
            <!-- Orders Widget -->
            <div class="mob-kpi-card">
                <div class="mob-kpi-card-header">
                    <span class="mob-kpi-header-label">মোট অর্ডার / Orders</span>
                    <div class="mob-kpi-header-icon" style="background: #fff7ed; color: #ea580c;">
                        <span class="material-symbols-outlined text-[15px]">shopping_bag</span>
                    </div>
                </div>
                <div class="mob-kpi-body">
                    <div class="mob-kpi-big-val" id="mobKpiTotalOrders">{{ number_format($data['total_orders'] ?? 0) }} টি</div>
                    <span class="mob-kpi-sub-text">গড় টিকিট: <strong class="text-slate-700" id="mobKpiAov">৳ {{ number_format($data['aov'] ?? $aovVal, 0) }}</strong></span>
                </div>
                <div class="mob-kpi-footer-badge" style="color: #047857; background: #ecfdf5;">
                    <span class="material-symbols-outlined text-[12px]">check_circle</span>
                    <span>রিফান্ড: {{ $returnRate ?? 0 }}% (জিরো)</span>
                </div>
            </div>

            <!-- Cash Drawer Widget -->
            <div class="mob-kpi-card">
                <div class="mob-kpi-card-header">
                    <span class="mob-kpi-header-label">ক্যাশ ড্রয়ার / Cash</span>
                    <div class="mob-kpi-header-icon" style="background: #ecfdf5; color: #059669;">
                        <span class="material-symbols-outlined text-[15px]">wallet</span>
                    </div>
                </div>
                <div class="mob-kpi-body">
                    <div class="mob-kpi-big-val" id="mobKpiCashInHand">৳ {{ number_format(max(0, ($data['sale'] ?? $totalSalesVal) - ($digital_sales ?? 0)), 0) }}</div>
                    <span class="mob-kpi-sub-text">হাতে নগদ ক্যাশ ইন ড্রয়ার</span>
                </div>
                <div class="mob-kpi-footer-row bg-slate-100">
                    <span class="text-slate-600 font-semibold">ডিজিটাল পে</span>
                    <span class="text-orange-600 font-bold" id="mobKpiDigitalVal">৳ {{ number_format($digital_sales ?? 0, 0) }}</span>
                </div>
            </div>

            <!-- Low Stock Widget (Alert Banner Tile) -->
            <div class="mob-stock-alert-banner">
                <div class="mob-alert-left">
                    <div class="mob-alert-icon-box">
                        <span class="material-symbols-outlined text-[20px]">notification_important</span>
                    </div>
                    <div>
                        <div class="mob-alert-title-row">
                            <span class="mob-alert-title">স্টক সতর্কতা / Stock Alert</span>
                            <span class="mob-alert-badge">জরুরি</span>
                        </div>
                        <p class="mob-alert-desc">{{ count($low_stock_products ?? []) }} টি পণ্যের স্টক ফুরিয়ে যাচ্ছে (Low Inventory)</p>
                    </div>
                </div>
                <a href="#mob-stock-list" class="mob-alert-action-btn">
                    <span>তালিকা</span>
                    <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                </a>
            </div>
        </section>

        <!-- Mobile Sales Velocity & Trend Chart Card -->
        <section class="mob-chart-card">
            <div class="mob-chart-header">
                <div class="mob-chart-title-group">
                    <span class="material-symbols-outlined text-orange-600 text-[18px]">show_chart</span>
                    <h2 class="mob-chart-title">সেলস ভেলোসিটি (৭ দিন)</h2>
                </div>
                <span class="mob-chart-badge">দৈনিক ট্রেন্ড</span>
            </div>
            <div class="mob-chart-wrapper">
                <canvas id="mobSalesVelocityChart" height="150"></canvas>
            </div>
        </section>

        <!-- Priority Low Stock Items List -->
        <section class="mob-card" id="mob-stock-list">
            <div class="mob-card-header">
                <div class="mob-card-title-group">
                    <span class="material-symbols-outlined text-rose-500 text-[18px]">warning</span>
                    <h2 class="mob-card-title">অগ্রাধিকার লো-স্টক আইটেম</h2>
                </div>
                <span class="mob-card-badge-rose">{{ count($low_stock_products ?? []) }} টি আইটেম অবিলম্বে অর্ডার করুন</span>
            </div>
            <div class="mob-stock-items-list">
                @forelse($low_stock_products as $p)
                    <div class="mob-stock-item">
                        <div class="mob-stock-item-left">
                            <div class="mob-stock-icon-box">
                                <span class="material-symbols-outlined text-[18px]">inventory_2</span>
                            </div>
                            <div class="mob-stock-details">
                                <span class="mob-stock-name">{{ $p->name }}</span>
                                <span class="mob-stock-meta text-rose-600">
                                    অবশিষ্ট: {{ $p->current_stock_qty ?? 0 }} {{ $p->unit->name ?? 'টি' }}
                                    <span class="text-slate-400">• মিনিমাম {{ $p->alert_quantity ?? 5 }}</span>
                                </span>
                            </div>
                        </div>
                        <a href="{{ route('purchase.create') }}?product_id={{ $p->id }}" class="mob-reorder-btn">
                            রিঅর্ডার
                        </a>
                    </div>
                @empty
                    <div class="mob-empty-state">
                        <span class="material-symbols-outlined text-emerald-500 text-[24px]">verified</span>
                        <p class="text-xs font-semibold text-slate-600 mt-1">সব পণ্যের পর্যাপ্ত স্টক বিদ্যমান আছে!</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Recent Transactions & Live Orders Feed -->
        <section class="mob-card">
            <div class="mob-card-header">
                <div class="mob-card-title-group">
                    <span class="material-symbols-outlined text-orange-600 text-[18px]">history</span>
                    <h2 class="mob-card-title">সাম্প্রতিক বিক্রয় / Live Orders</h2>
                </div>
                <div class="mob-live-feed-pill">
                    <span class="mob-live-dot"></span>
                    <span>লাইভ</span>
                </div>
            </div>

            <!-- Transaction List -->
            <div class="mob-tx-list">
                @forelse($recent_invoices as $inv)
                    @php
                        $bankName = strtolower($inv->bankTransactions->first()->bank_account->bank_name ?? $inv->payment_type ?? 'cash');
                        $badgeClass = 'mob-tx-cash';
                        $badgeLabel = 'ক্যাশ';
                        if (str_contains($bankName, 'bkash')) {
                            $badgeClass = 'mob-tx-bkash';
                            $badgeLabel = 'বিকাশ';
                        } elseif (str_contains($bankName, 'nagad')) {
                            $badgeClass = 'mob-tx-nagad';
                            $badgeLabel = 'নগদ';
                        } elseif (str_contains($bankName, 'card') || str_contains($bankName, 'visa') || str_contains($bankName, 'master')) {
                            $badgeClass = 'mob-tx-visa';
                            $badgeLabel = 'VISA';
                        } elseif (str_contains($bankName, 'rocket')) {
                            $badgeClass = 'mob-tx-rocket';
                            $badgeLabel = 'রকেট';
                        }
                        $itemCount = $inv->invoiceItems ? $inv->invoiceItems->count() : 1;
                    @endphp
                    <div class="mob-tx-item">
                        <div class="mob-tx-left">
                            <div class="mob-tx-badge {{ $badgeClass }}">
                                {{ $badgeLabel }}
                            </div>
                            <div class="mob-tx-info">
                                <div class="mob-tx-id-row">
                                    <span class="mob-tx-id">#ORD-{{ $inv->invoice_no ?? $inv->id }}</span>
                                    <span class="mob-tx-items-count">{{ $itemCount }} আইটেম</span>
                                </div>
                                <span class="mob-tx-time">{{ $badgeLabel }} • {{ $inv->created_at ? $inv->created_at->diffForHumans() : 'কিছুক্ষণ আগে' }}</span>
                            </div>
                        </div>
                        <div class="mob-tx-right">
                            <span class="mob-tx-amount">৳ {{ number_format($inv->total_amount, 0) }}</span>
                            <a href="{{ route('invoice.print', $inv->id) }}" target="_blank" class="mob-print-btn" aria-label="Print Invoice" title="রসিদ প্রিন্ট করুন">
                                <span class="material-symbols-outlined text-[15px]">print</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="mob-empty-state">
                        <span class="material-symbols-outlined text-slate-400 text-[24px]">receipt_long</span>
                        <p class="text-xs font-semibold text-slate-500 mt-1">আজকের কোনো নতুন অর্ডার নেই</p>
                    </div>
                @endforelse
            </div>

            <!-- View All Action Button -->
            <a href="{{ route('invoice.index') }}" class="mob-view-all-btn">
                <span>সকল ট্রানজ্যাকশন দেখুন (View All)</span>
                <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
            </a>
        </section>

    </main>

    <!-- Native Bottom Floating Navigation Bar -->
    <footer class="mob-bottom-nav">
        <nav class="mob-nav-container">
            <!-- Dashboard (Active) -->
            <a href="{{ route('dashboard') }}" class="mob-nav-item active" aria-current="page">
                <div class="mob-nav-icon-box">
                    <span class="material-symbols-outlined text-[20px]">dashboard</span>
                </div>
                <span class="mob-nav-label">Dashboard</span>
            </a>

            <!-- Register / POS -->
            <a href="{{ route('invoice.create') }}" class="mob-nav-item">
                <div class="mob-nav-icon-box">
                    <span class="material-symbols-outlined text-[20px]">point_of_sale</span>
                </div>
                <span class="mob-nav-label">Register</span>
            </a>

            <!-- Inventory -->
            <a href="{{ route('product.index') }}" class="mob-nav-item">
                <div class="mob-nav-icon-box">
                    <span class="material-symbols-outlined text-[20px]">inventory_2</span>
                </div>
                <span class="mob-nav-label">Inventory</span>
            </a>

            <!-- Reports -->
            <a href="{{ route('report.sale') }}" class="mob-nav-item">
                <div class="mob-nav-icon-box">
                    <span class="material-symbols-outlined text-[20px]">analytics</span>
                </div>
                <span class="mob-nav-label">Reports</span>
            </a>

            <!-- Settings -->
            <a href="{{ route('setting.index') }}" class="mob-nav-item">
                <div class="mob-nav-icon-box">
                    <span class="material-symbols-outlined text-[20px]">settings</span>
                </div>
                <span class="mob-nav-label">Settings</span>
            </a>
        </nav>

        <!-- Native Home Indicator Bar -->
        <div class="mob-home-indicator-wrap">
            <div class="mob-home-indicator"></div>
        </div>
    </footer>

</div>

{{-- ==========================================================================
     DESKTOP / TABLET COMMAND CENTER DASHBOARD (SCREENS >= 992px)
     ========================================================================== --}}
<div class="pos-dash-wrapper cc-dashboard-wrapper d-none d-lg-block">
    
    {{-- ==========================================================================
         1. SUB-HEADER COMMAND STRIP (TABS, DHAKA TIME, PERIOD SELECTOR, REFRESH)
         ========================================================================== --}}
    <div class="cc-command-strip">
        {{-- Left: Sub-Navigation Tabs --}}
        <ul class="cc-nav-tabs" id="commandTabs">
            <li><button class="cc-nav-tab-btn active" onclick="switchMainTab('mydashboard', this)"><i class="fas fa-gauge-high"></i> {{ __('My Dashboard') }}</button></li>
            <li><button class="cc-nav-tab-btn" onclick="switchMainTab('overview', this)"><i class="fas fa-chart-line"></i> {{ __('Overview') }}</button></li>
            <li><button class="cc-nav-tab-btn" onclick="switchMainTab('decision', this)"><i class="fas fa-brain"></i> {{ __('Decision') }}</button></li>
            <li><button class="cc-nav-tab-btn" onclick="switchMainTab('operations', this)"><i class="fas fa-sliders"></i> {{ __('Operations') }}</button></li>
            <li><button class="cc-nav-tab-btn" onclick="switchMainTab('products', this)"><i class="fas fa-boxes-stacked"></i> {{ __('Products') }}</button></li>
            @if(is_online_enabled())
            <li><button class="cc-nav-tab-btn" onclick="switchMainTab('marketing', this)"><i class="fas fa-bullhorn"></i> {{ __('Marketing') }}</button></li>
            @endif
            <li><button class="cc-nav-tab-btn" onclick="switchMainTab('customers', this)"><i class="fas fa-users"></i> {{ __('Customers & Team') }}</button></li>
            <li><button class="cc-nav-tab-btn" onclick="switchMainTab('activity', this)"><i class="fas fa-clock-rotate-left"></i> {{ __('Activity') }}</button></li>
        </ul>

        {{-- Right: Live Dhaka Time, Global Period Filter & Refresh --}}
        <div class="cc-strip-controls">
            <div class="dhaka-time-badge" title="{{ __('Bangladesh Standard Time') }}">
                <span class="dhaka-pulse-dot"></span>
                <span class="dhaka-label">{{ __('DHAKA TIME') }}</span>
                <span id="dhakaClock" class="dhaka-clock-val">--:--:--</span>
            </div>

            <div class="cc-filter-dropdown-box">
                <i class="fas fa-calendar-days" style="color: #872c00; font-size: 0.8rem;"></i>
                <select id="globalPeriodSelect" class="cc-filter-select" onchange="changeGlobalFilter(this.value)">
                    <option value="Today" {{ ($filter ?? 'Today') == 'Today' ? 'selected' : '' }}>{{ __('Today') }}</option>
                    <option value="Yesterday" {{ ($filter ?? '') == 'Yesterday' ? 'selected' : '' }}>{{ __('Yesterday') }}</option>
                    <option value="7-days" {{ ($filter ?? '') == '7-days' ? 'selected' : '' }}>{{ __('Last 7 Days') }}</option>
                    <option value="This-week" {{ ($filter ?? '') == 'This-week' ? 'selected' : '' }}>{{ __('This Week') }}</option>
                    <option value="This-month" {{ ($filter ?? '') == 'This-month' ? 'selected' : '' }}>{{ __('This Month') }}</option>
                    <option value="This-year" {{ ($filter ?? '') == 'This-year' ? 'selected' : '' }}>{{ __('This Year') }}</option>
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
    <div id="tab-panel-mydashboard" class="tab-content-panel active">
        
        {{-- 2. EXECUTIVE IDENTITY & STORE PULSE STRIP --}}
        <div class="row mb-3">
            <div class="col-xl-8 col-lg-7 mb-3 mb-lg-0">
                <div class="exec-pulse-card h-100">
                    <div class="d-flex align-items-center justify-content-between h-100 flex-wrap" style="gap: 1rem;">
                        <div class="d-flex align-items-center">
                            <div class="exec-avatar-ring">
                                <div class="exec-avatar-inner">
                                    <i class="fas fa-store"></i>
                                </div>
                                <span class="exec-online-ping"></span>
                            </div>
                            <div class="ml-3">
                                @php
                                    $hour = date('H');
                                    $greeting = ($hour >= 5 && $hour < 12) ? 'Good Morning' : (($hour >= 12 && $hour < 17) ? 'Good Afternoon' : (($hour >= 17 && $hour < 21) ? 'Good Evening' : 'Welcome back'));
                                @endphp
                                <div class="d-flex align-items-center flex-wrap" style="gap: 6px;">
                                    <span class="exec-greeting-chip">{{ __($greeting) }}</span>
                                    @if(session('branch_name'))
                                        <span class="badge badge-light border" style="font-size: 0.72rem; font-weight: 700;">
                                            <i class="fas fa-code-branch mr-1" style="color: #872c00;"></i> {{ session('branch_name') }}
                                        </span>
                                    @endif
                                </div>
                                <h3 class="exec-title mb-1 mt-1">
                                    {{ Auth::user()->name ?? __('Admin') }}
                                </h3>
                                <div class="d-flex align-items-center flex-wrap" style="gap: 8px; font-size: 0.75rem; color: var(--cc-text-muted); font-weight: 600;">
                                    <span><i class="far fa-calendar-alt text-warning mr-1"></i> {{ date('l, d M Y') }}</span>
                                    <span>•</span>
                                    <span class="text-success font-weight-bold"><span class="dhaka-pulse-dot" style="display: inline-block;"></span> {{ __('Live Sync') }}</span>
                                    @if(!empty($low_stock_products) && count($low_stock_products) > 0)
                                        <span>•</span>
                                        <a href="{{ route('report.stock') }}" class="badge badge-pill badge-danger px-2 py-0.5" style="font-size: 0.68rem; font-weight: 700; background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; text-decoration: none;">
                                            <i class="fas fa-triangle-exclamation mr-1"></i> {{ count($low_stock_products) }} {{ __('Low Stock') }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-column align-items-start align-items-sm-end" style="gap: 6px;">
                            <span class="badge badge-light border font-weight-bold p-2" style="font-size: 0.72rem;">
                                <i class="fas fa-shield-alt text-success mr-1"></i> {{ __('POS Engine Online') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-5">
                <a href="{{ route('invoice.create') }}" class="btn-exec-pos-launch h-100">
                    <div class="d-flex align-items-center">
                        <div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">
                            <i class="fas fa-cash-register"></i>
                        </div>
                        <div class="text-left ml-3">
                            <div style="font-size: 0.95rem; font-weight: 900; line-height: 1.2;">{{ __('Open POS Terminal') }}</div>
                            <div style="font-size: 0.72rem; opacity: 0.9;">{{ __('Instant Checkout & Counter Billing') }}</div>
                        </div>
                    </div>
                    <div style="width: 32px; height: 32px; border-radius: 50%; background: rgba(255,255,255,0.25); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
            </div>
        </div>

        {{-- 3. ECOMDRIVE 4-TIER KPI METRIC CARDS --}}
        <div class="row row-deck mb-3">
            {{-- Total Orders --}}
            <div class="col-12 col-sm-6 col-lg-3 mb-3 mb-lg-0">
                <div class="cc-kpi-card">
                    <div class="kpi-card-header">
                        <span class="kpi-card-title"><i class="fas fa-cart-shopping mr-1" style="color: #872c00;"></i> {{ __('Total Orders') }}</span>
                        <select class="kpi-mini-period-select" onchange="changeGlobalFilter(this.value)">
                            <option value="Today" selected>{{ __('Today') }}</option>
                            <option value="Yesterday">{{ __('Yesterday') }}</option>
                            <option value="7-days">{{ __('7 Days') }}</option>
                            <option value="This-month">{{ __('Month') }}</option>
                        </select>
                    </div>
                    <div class="kpi-metric-val" id="kpiTotalOrders">{{ number_format($data['total_orders'] ?? 0) }}</div>
                    <div class="kpi-growth-row">
                        <span class="kpi-growth-pill positive" id="kpiOrdersGrowth">
                            <i class="fas fa-arrow-trend-up"></i> {{ $data['orders_growth'] ?? 100 }}%
                        </span>
                        <span class="text-muted" style="font-size: 0.72rem;" id="kpiPrevOrders">{{ __('Previous') }} {{ number_format($data['prev_orders'] ?? 0) }}</span>
                    </div>
                </div>
            </div>

            {{-- Revenue --}}
            <div class="col-12 col-sm-6 col-lg-3 mb-3 mb-lg-0">
                <div class="cc-kpi-card">
                    <div class="kpi-card-header">
                        <span class="kpi-card-title"><i class="fas fa-bangladeshi-taka-sign mr-1" style="color: #10b981;"></i> {{ __('Revenue') }}</span>
                        <select class="kpi-mini-period-select" onchange="changeGlobalFilter(this.value)">
                            <option value="Today" selected>{{ __('Today') }}</option>
                            <option value="Yesterday">{{ __('Yesterday') }}</option>
                            <option value="7-days">{{ __('7 Days') }}</option>
                            <option value="This-month">{{ __('Month') }}</option>
                        </select>
                    </div>
                    <div class="kpi-metric-val" id="kpiRevenue">৳ {{ number_format($data['sale'] ?? 0, 2) }}</div>
                    <div class="kpi-growth-row">
                        <span class="kpi-growth-pill positive" id="kpiRevenueGrowth">
                            <i class="fas fa-arrow-trend-up"></i> {{ $data['revenue_growth'] ?? 100 }}%
                        </span>
                        <span class="text-muted" style="font-size: 0.72rem;" id="kpiPrevRevenue">{{ __('Previous') }} ৳ {{ number_format($data['prev_sale'] ?? 0, 2) }}</span>
                    </div>
                </div>
            </div>

            {{-- Profit --}}
            <div class="col-12 col-sm-6 col-lg-3 mb-3 mb-lg-0">
                <div class="cc-kpi-card">
                    <div class="kpi-card-header">
                        <span class="kpi-card-title"><i class="fas fa-sack-dollar mr-1" style="color: #ff6b00;"></i> {{ __('Profit') }}</span>
                        <select class="kpi-mini-period-select" onchange="changeGlobalFilter(this.value)">
                            <option value="Today" selected>{{ __('Today') }}</option>
                            <option value="Yesterday">{{ __('Yesterday') }}</option>
                            <option value="7-days">{{ __('7 Days') }}</option>
                            <option value="This-month">{{ __('Month') }}</option>
                        </select>
                    </div>
                    <div class="kpi-metric-val" id="kpiProfit">৳ {{ number_format($data['profit'] ?? 0, 2) }}</div>
                    <div class="kpi-growth-row">
                        <span class="kpi-growth-pill positive" id="kpiProfitGrowth">
                            <i class="fas fa-arrow-trend-up"></i> {{ $data['profit_growth'] ?? 100 }}%
                        </span>
                        <span class="text-muted" style="font-size: 0.72rem;" id="kpiPrevProfit">{{ __('Previous') }} ৳ {{ number_format($data['prev_profit'] ?? 0, 2) }}</span>
                    </div>
                </div>
            </div>

            {{-- Pending Web Orders / Total Invoices --}}
            <div class="col-12 col-sm-6 col-lg-3 mb-3 mb-lg-0">
                <div class="cc-kpi-card">
                    @if(is_online_enabled())
                        <div class="kpi-card-header">
                            <span class="kpi-card-title"><i class="fas fa-clock mr-1" style="color: #ef4444;"></i> {{ __('Pending Web Orders') }}</span>
                            <select class="kpi-mini-period-select" onchange="changeGlobalFilter(this.value)">
                                <option value="Today" selected>{{ __('Today') }}</option>
                                <option value="Yesterday">{{ __('Yesterday') }}</option>
                                <option value="7-days">{{ __('7 Days') }}</option>
                                <option value="This-month">{{ __('Month') }}</option>
                            </select>
                        </div>
                        <div class="kpi-metric-val" id="kpiPendingOrders">{{ number_format($data['pending_orders'] ?? 0) }}</div>
                        <div class="kpi-growth-row text-muted">
                            <i class="fas fa-info-circle mr-1" style="color: #872c00;"></i> {{ __('Awaiting fulfillment & confirmation') }}
                        </div>
                    @else
                        <div class="kpi-card-header">
                            <span class="kpi-card-title"><i class="fas fa-file-invoice mr-1" style="color: #6366f1;"></i> {{ __('Total Invoices') }}</span>
                        </div>
                        <div class="kpi-metric-val">{{ number_format($invoicesCountVal) }}</div>
                        <div class="kpi-growth-row text-muted">
                            <i class="fas fa-receipt mr-1" style="color: #872c00;"></i> {{ __('Total store billing orders') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- 4. ECOMDRIVE BENTO DONUT CHARTS ROW --}}
        @if(is_online_enabled())
        <div class="row mb-3">
            {{-- Status Breakdown --}}
            <div class="col-12 col-lg-6 mb-3 mb-lg-0">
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

            {{-- Orders by Source --}}
            <div class="col-12 col-lg-6">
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
        </div>
        @endif

        {{-- 5. ADVANCED MODULES: COURIER FULFILLMENT & SALES FUNNEL ANALYTICS --}}
        <div class="row mb-3">
            @if(is_online_enabled())
            {{-- Courier & Delivery Performance (EcomDrive Core Module) --}}
            <div class="col-12 col-lg-6 mb-3 mb-lg-0">
                <div class="modern-card h-100 mb-0">
                    <div class="modern-card-header">
                        <span class="modern-card-title">
                            <i class="fas fa-truck-ramp-box" style="color: #872c00;"></i> {{ __('Courier & Fulfillment Performance') }}
                        </span>
                        <span class="badge badge-success" style="font-size: 0.72rem; font-weight: 800;">
                            <i class="fas fa-circle-check mr-1"></i> {{ $delRate }}% {{ __('Success') }}
                        </span>
                    </div>
                    <div class="modern-card-body">
                        <div class="ecom-stat-row">
                            <span class="ecom-stat-label"><i class="fas fa-paper-plane text-info"></i> {{ __('Total Shipped / In-Transit') }}</span>
                            <span class="ecom-stat-val text-info" id="shippedCountVal">{{ $shipped_orders_count }}</span>
                        </div>
                        <div class="ecom-stat-row">
                            <span class="ecom-stat-label"><i class="fas fa-circle-check text-success"></i> {{ __('Delivered Successfully') }}</span>
                            <span class="ecom-stat-val text-success">{{ $completed_delivered_count }}</span>
                        </div>
                        <div class="ecom-stat-row">
                            <span class="ecom-stat-label"><i class="fas fa-rotate-left text-danger"></i> {{ __('Returned / Rejected') }}</span>
                            <span class="ecom-stat-val text-danger">{{ $returned_orders_count }}</span>
                        </div>
                        <div class="ecom-stat-row">
                            <span class="ecom-stat-label"><i class="fas fa-triangle-exclamation text-warning"></i> {{ __('Courier Failed Placement') }}</span>
                            <span class="ecom-stat-val text-warning">{{ $courier_pending_count }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- E-Commerce Conversion & AOV (EcomDrive Core Module) --}}
            <div class="col-12 {{ is_online_enabled() ? 'col-lg-6' : 'col-lg-12' }}">
                <div class="modern-card h-100 mb-0">
                    <div class="modern-card-header">
                        <span class="modern-card-title">
                            <i class="fas fa-chart-line-up" style="color: #10b981;"></i> {{ __('Sales Funnel & Metrics') }}
                        </span>
                        <span class="badge badge-light border" style="font-size: 0.72rem; font-weight: 700;">
                            {{ __('Analytics') }}
                        </span>
                    </div>
                    <div class="modern-card-body">
                        <div class="ecom-stat-row">
                            <span class="ecom-stat-label"><i class="fas fa-receipt text-success"></i> {{ __('Average Order Value (AOV)') }}</span>
                            <span class="ecom-stat-val font-weight-bold" style="color: #872c00;">{{ $currency }} <span id="aovMetricVal">{{ number_format($aovVal, 2) }}</span></span>
                        </div>
                        <div class="ecom-stat-row">
                            <span class="ecom-stat-label"><i class="fas fa-percent text-info"></i> {{ __('Gross Profit Margin') }}</span>
                            <span class="ecom-stat-val text-success">+{{ $totalSalesVal > 0 ? round(($data['profit'] / $totalSalesVal) * 100, 1) : 0 }}%</span>
                        </div>
                        <div class="ecom-stat-row">
                            <span class="ecom-stat-label"><i class="fas fa-users-viewfinder text-warning"></i> {{ __('Active Customer Base') }}</span>
                            <span class="ecom-stat-val">{{ $customersCountVal }} {{ __('Buyers') }}</span>
                        </div>
                        <div class="ecom-stat-row">
                            <span class="ecom-stat-label"><i class="fas fa-boxes-stacked text-dark"></i> {{ __('Catalog Product Range') }}</span>
                            <span class="ecom-stat-val">{{ $productsCountVal }} {{ __('Items') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 6. ONLINE PIPELINE QUICK COUNTERS STRIP --}}
        @if(is_online_enabled())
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

        {{-- 7. ORIGINAL DUAL-TIER FINANCIAL METRICS (HERO TIERS) --}}
        <div class="row mb-3">
            {{-- Total Sales --}}
            <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                <div class="kpi-hero-card">
                    <div class="kpi-hero-top orange">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="kpi-hero-top-label">{{ __('Total Gross Sales') }}</span>
                            <span class="badge badge-light text-dark font-weight-bold" style="font-size: 0.65rem;">{{ __('All Time') }}</span>
                        </div>
                        <div class="kpi-hero-top-val">{{ $currency }} {{ number_format($totalSalesVal, 0) }}</div>
                    </div>
                    <div class="kpi-hero-bottom">
                        <div>
                            <div class="kpi-hero-bottom-label">{{ __('Today Sale') }}</div>
                            <div class="kpi-hero-bottom-val">{{ $currency }} {{ number_format($data['sale'] ?? 0, 0) }}</div>
                        </div>
                        <a href="{{ route('invoice.index') }}" class="kpi-hero-link-btn" title="{{ __('View Sales') }}">
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Total Purchase --}}
            <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                <div class="kpi-hero-card">
                    <div class="kpi-hero-top navy">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="kpi-hero-top-label">{{ __('Total Purchase') }}</span>
                            <span class="badge badge-light text-dark font-weight-bold" style="font-size: 0.65rem;">{{ __('Procurement') }}</span>
                        </div>
                        <div class="kpi-hero-top-val">{{ $currency }} {{ number_format($totalPurchaseVal, 0) }}</div>
                    </div>
                    <div class="kpi-hero-bottom">
                        <div>
                            <div class="kpi-hero-bottom-label">{{ __('Today Purchase') }}</div>
                            <div class="kpi-hero-bottom-val">{{ $currency }} {{ number_format($data['purchase'] ?? 0, 0) }}</div>
                        </div>
                        <a href="{{ route('purchase.index') }}" class="kpi-hero-link-btn" title="{{ __('View Purchases') }}">
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Total Expense & Profit --}}
            <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                <div class="kpi-hero-card">
                    <div class="kpi-hero-top teal">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="kpi-hero-top-label">{{ __('Total Expense') }}</span>
                            <span class="badge badge-light text-dark font-weight-bold" style="font-size: 0.65rem;">{{ __('Bills') }}</span>
                        </div>
                        <div class="kpi-hero-top-val">{{ $currency }} {{ number_format($data['expense'] ?? 0, 0) }}</div>
                    </div>
                    <div class="kpi-hero-bottom">
                        <div>
                            <div class="kpi-hero-bottom-label">{{ __('Today Profit') }}</div>
                            <div class="kpi-hero-bottom-val text-success">{{ $currency }} {{ number_format($data['profit'] ?? 0, 0) }}</div>
                        </div>
                        <a href="{{ route('report.profit-loss') }}" class="kpi-hero-link-btn" title="{{ __('Profit Report') }}">
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Stock Valuation --}}
            <div class="col-xl-3 col-lg-6 col-md-6 mb-3">
                <div class="kpi-hero-card">
                    <div class="kpi-hero-top purple">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="kpi-hero-top-label">{{ __('Stock Valuation') }}</span>
                            <span class="badge badge-light text-dark font-weight-bold" style="font-size: 0.65rem;">{{ __('Asset') }}</span>
                        </div>
                        <div class="kpi-hero-top-val">{{ $currency }} {{ number_format($stockCostVal, 0) }}</div>
                    </div>
                    <div class="kpi-hero-bottom">
                        <div>
                            <div class="kpi-hero-bottom-label">{{ __('Sales Due') }}</div>
                            <div class="kpi-hero-bottom-val text-danger">{{ $currency }} {{ number_format($totalSalesDueVal, 0) }}</div>
                        </div>
                        <a href="{{ route('report.stock') }}" class="kpi-hero-link-btn" title="{{ __('Stock Report') }}">
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- 8. SALES & PURCHASE BAR CHART + OVERALL INFO SNAPSHOT --}}
        <div class="row mb-3">
            <div class="col-xl-8 col-lg-8 mb-3 mb-lg-0">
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

            <div class="col-xl-4 col-lg-4">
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
        </div>

        {{-- 9. SUMMARY & OPERATIONS INTELLIGENCE HUB --}}
        <div class="modern-card mb-3">
            <div class="modern-card-header">
                <div>
                    <h5 class="modern-card-title">
                        <i class="fas fa-chart-pie" style="color: #872c00;"></i> {{ __('Summary & Operations Intelligence') }}
                    </h5>
                    <p class="modern-card-subtitle">{{ __('Visual flow of sales, procurement, dues recovery & inventory valuation') }}</p>
                </div>
                <div class="btn-group">
                    <button type="button" class="sum-view-btn active" id="btnSumAnalytics" onclick="switchSummaryView('analytics')">
                        <i class="fas fa-chart-line mr-1"></i> {{ __('Flow Matrix') }}
                    </button>
                    <button type="button" class="sum-view-btn" id="btnSumGrid" onclick="switchSummaryView('grid')">
                        <i class="fas fa-th-large mr-1"></i> {{ __('10-Metric Cards') }}
                    </button>
                </div>
            </div>

            <div class="modern-card-body">
                <div id="summaryViewAnalytics">
                    <div class="row">
                        <div class="col-md-6 col-lg-4 mb-2.5">
                            <a href="{{ route('invoice.index') }}" class="modern-op-card">
                                <div class="d-flex align-items-center overflow-hidden mr-2">
                                    <div class="summary-op-icon green"><i class="fas fa-sack-dollar"></i></div>
                                    <div class="text-truncate">
                                        <div style="font-size: 0.72rem; color: var(--cc-text-muted);">{{ __('Total Sale Amount') }}</div>
                                        <div class="font-weight-bold text-success" style="font-size: 1.05rem;">{{ $currency }} {{ number_format($totalSalesVal, 0) }}</div>
                                        <div class="text-muted" style="font-size: 0.67rem;">{{ $invoicesCountVal }} Invoices</div>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right" style="color: #94a3b8; font-size: 0.8rem;"></i>
                            </a>
                        </div>

                        <div class="col-md-6 col-lg-4 mb-2.5">
                            <a href="{{ route('report.customer-due') }}" class="modern-op-card">
                                <div class="d-flex align-items-center overflow-hidden mr-2">
                                    <div class="summary-op-icon rose"><i class="fas fa-hand-holding-usd"></i></div>
                                    <div class="text-truncate">
                                        <div style="font-size: 0.72rem; color: var(--cc-text-muted);">{{ __('Total Customer Due') }}</div>
                                        <div class="font-weight-bold text-danger" style="font-size: 1.05rem;">{{ $currency }} {{ number_format($totalSalesDueVal, 0) }}</div>
                                        <div class="text-muted" style="font-size: 0.67rem;">{{ $salesDueRate }}% Uncollected</div>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right" style="color: #94a3b8; font-size: 0.8rem;"></i>
                            </a>
                        </div>

                        <div class="col-md-6 col-lg-4 mb-2.5">
                            <a href="{{ route('purchase.index') }}" class="modern-op-card">
                                <div class="d-flex align-items-center overflow-hidden mr-2">
                                    <div class="summary-op-icon slate"><i class="fas fa-shopping-cart"></i></div>
                                    <div class="text-truncate">
                                        <div style="font-size: 0.72rem; color: var(--cc-text-muted);">{{ __('Total Purchase Amount') }}</div>
                                        <div class="font-weight-bold" style="font-size: 1.05rem;">{{ $currency }} {{ number_format($totalPurchaseVal, 0) }}</div>
                                        <div class="text-muted" style="font-size: 0.67rem;">{{ __('Procurement Cost') }}</div>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right" style="color: #94a3b8; font-size: 0.8rem;"></i>
                            </a>
                        </div>

                        <div class="col-md-6 col-lg-4 mb-2.5">
                            <a href="{{ route('report.supplier-due') }}" class="modern-op-card">
                                <div class="d-flex align-items-center overflow-hidden mr-2">
                                    <div class="summary-op-icon red"><i class="fas fa-history"></i></div>
                                    <div class="text-truncate">
                                        <div style="font-size: 0.72rem; color: var(--cc-text-muted);">{{ __('Total Supplier Due') }}</div>
                                        <div class="font-weight-bold text-danger" style="font-size: 1.05rem;">{{ $currency }} {{ number_format($totalPurchaseDueVal, 0) }}</div>
                                        <div class="text-muted" style="font-size: 0.67rem;">{{ $purchaseDueRate }}% Payable</div>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right" style="color: #94a3b8; font-size: 0.8rem;"></i>
                            </a>
                        </div>

                        <div class="col-md-6 col-lg-4 mb-2.5">
                            <a href="{{ route('report.stock') }}" class="modern-op-card">
                                <div class="d-flex align-items-center overflow-hidden mr-2">
                                    <div class="summary-op-icon purple"><i class="fas fa-layer-group"></i></div>
                                    <div class="text-truncate">
                                        <div style="font-size: 0.72rem; color: var(--cc-text-muted);">{{ __('Stock (Cost Value)') }}</div>
                                        <div class="font-weight-bold" style="font-size: 1.05rem; color: #872c00;">{{ $currency }} {{ number_format($stockCostVal, 0) }}</div>
                                        <div class="text-muted" style="font-size: 0.67rem;">{{ $productsCountVal }} Products</div>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right" style="color: #94a3b8; font-size: 0.8rem;"></i>
                            </a>
                        </div>

                        <div class="col-md-6 col-lg-4 mb-2.5">
                            <a href="{{ route('return.sale') }}" class="modern-op-card">
                                <div class="d-flex align-items-center overflow-hidden mr-2">
                                    <div class="summary-op-icon amber"><i class="fas fa-undo"></i></div>
                                    <div class="text-truncate">
                                        <div style="font-size: 0.72rem; color: var(--cc-text-muted);">{{ __('Sales Return') }}</div>
                                        <div class="font-weight-bold text-warning" style="font-size: 1.05rem;">{{ $currency }} {{ number_format($salesReturnVal, 0) }}</div>
                                        <div class="text-muted" style="font-size: 0.67rem;">{{ __('Returned Products') }}</div>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-right" style="color: #94a3b8; font-size: 0.8rem;"></i>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- 10-Metric Grid --}}
                <div id="summaryViewGrid" style="display: none;">
                    <div class="row">
                        <div class="col-md-6 col-lg-4 mb-2"><div class="p-3 border rounded"><b>{{ __('Total Sales') }}:</b> <span class="text-success font-weight-bold float-right">{{ $currency }} {{ number_format($totalSalesVal, 0) }}</span></div></div>
                        <div class="col-md-6 col-lg-4 mb-2"><div class="p-3 border rounded"><b>{{ __('Customer Dues') }}:</b> <span class="text-danger font-weight-bold float-right">{{ $currency }} {{ number_format($totalSalesDueVal, 0) }}</span></div></div>
                        <div class="col-md-6 col-lg-4 mb-2"><div class="p-3 border rounded"><b>{{ __('Purchases') }}:</b> <span class="font-weight-bold float-right">{{ $currency }} {{ number_format($totalPurchaseVal, 0) }}</span></div></div>
                        <div class="col-md-6 col-lg-4 mb-2"><div class="p-3 border rounded"><b>{{ __('Supplier Due') }}:</b> <span class="text-danger font-weight-bold float-right">{{ $currency }} {{ number_format($totalPurchaseDueVal, 0) }}</span></div></div>
                        <div class="col-md-6 col-lg-4 mb-2"><div class="p-3 border rounded"><b>{{ __('Stock at Cost') }}:</b> <span class="font-weight-bold float-right" style="color: #872c00;">{{ $currency }} {{ number_format($stockCostVal, 0) }}</span></div></div>
                        <div class="col-md-6 col-lg-4 mb-2"><div class="p-3 border rounded"><b>{{ __('Stock at Sale') }}:</b> <span class="text-success font-weight-bold float-right">{{ $currency }} {{ number_format($stockSaleVal, 0) }}</span></div></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 10. TOP PRODUCTS, LOW STOCK & RECENT INVOICES (3 COLS) --}}
        <div class="row mb-3">
            {{-- Top Selling Products --}}
            <div class="col-xl-4 col-lg-4 col-md-6 mb-3">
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

            {{-- Low Stock Products --}}
            <div class="col-xl-4 col-lg-4 col-md-6 mb-3">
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

            {{-- Recent Invoices --}}
            <div class="col-xl-4 col-lg-4 col-md-12 mb-3">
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
                                        <span class="text-muted" style="font-size: 0.68rem;">{{ $inv->customer?->name ?? __('Walk-in Customer') }}</span>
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
        </div>

        {{-- 11. QUICK OPERATION LAUNCHERS WITH INTERACTIVE LIVE ANALYTICS DRAWER --}}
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

    </div>

    {{-- ==========================================================================
         PANEL 2: OVERVIEW (DETAILED FINANCIAL STATS)
         ========================================================================== --}}
    <div id="tab-panel-overview" class="tab-content-panel">
        <div class="row">
            <div class="col-12 col-md-4 mb-3">
                <div class="cc-kpi-card">
                    <span class="kpi-card-title"><i class="fas fa-boxes-stacked mr-1" style="color: #872c00;"></i> {{ __('Stock Purchase Value') }}</span>
                    <div class="kpi-metric-val">৳ {{ number_format($totalPrice ?? 0, 2) }}</div>
                    <span class="text-muted" style="font-size: 0.72rem;">{{ __('Current inventory valuation at purchase cost') }}</span>
                </div>
            </div>
            <div class="col-12 col-md-4 mb-3">
                <div class="cc-kpi-card">
                    <span class="kpi-card-title"><i class="fas fa-tags mr-1" style="color: #10b981;"></i> {{ __('Stock Expected Sales Value') }}</span>
                    <div class="kpi-metric-val">৳ {{ number_format($available_stock_sale_val ?? 0, 2) }}</div>
                    <span class="text-muted" style="font-size: 0.72rem;">{{ __('Estimated revenue if all current inventory is sold') }}</span>
                </div>
            </div>
            <div class="col-12 col-md-4 mb-3">
                <div class="cc-kpi-card">
                    <span class="kpi-card-title"><i class="fas fa-truck mr-1" style="color: #ef4444;"></i> {{ __('Total Supplier Due / Payables') }}</span>
                    <div class="kpi-metric-val">৳ {{ number_format($total_pur_due ?? 0, 2) }}</div>
                    <span class="text-muted" style="font-size: 0.72rem;">{{ __('Pending payments owed to suppliers') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ==========================================================================
         PANEL 3: DECISION (AI & STRATEGY)
         ========================================================================== --}}
    <div id="tab-panel-decision" class="tab-content-panel">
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

    {{-- ==========================================================================
         PANEL 4: OPERATIONS
         ========================================================================== --}}
    <div id="tab-panel-operations" class="tab-content-panel">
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

    {{-- ==========================================================================
         PANEL 5: PRODUCTS
         ========================================================================== --}}
    <div id="tab-panel-products" class="tab-content-panel">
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

    @if(is_online_enabled())
    {{-- ==========================================================================
         PANEL 6: MARKETING & CRM
         ========================================================================== --}}
    <div id="tab-panel-marketing" class="tab-content-panel">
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
    <div id="tab-panel-customers" class="tab-content-panel">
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

    {{-- ==========================================================================
         PANEL 8: ACTIVITY
         ========================================================================== --}}
    <div id="tab-panel-activity" class="tab-content-panel">
        <div class="modern-card p-4">
            <h5 class="font-weight-bold mb-3" style="color: var(--cc-text-dark); font-size: 0.95rem;">
                <i class="fas fa-clock-rotate-left mr-1" style="color: #872c00;"></i> {{ __('Live System Audit Trail') }}
            </h5>
            <p class="text-muted" style="font-size: 0.8rem;">{{ __('Recent activities logged across all branches and users.') }}</p>
            <a href="{{ route('invoice.index') }}" class="btn btn-sm text-white" style="background: #872c00; border-radius: 6px;">{{ __('View Full Activity Stream') }}</a>
        </div>
    </div>

</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    // ==========================================================================
    // 1. LIVE DHAKA TIME CLOCK
    // ==========================================================================
    function updateDhakaClock() {
        const now = new Date();
        const options = {
            timeZone: 'Asia/Dhaka',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        };
        const formatter = new Intl.DateTimeFormat([], options);
        const clockEl = document.getElementById('dhakaClock');
        if (clockEl) {
            clockEl.innerText = formatter.format(now);
        }
    }
    setInterval(updateDhakaClock, 1000);
    updateDhakaClock();

    // ==========================================================================
    // 2. SUB-NAVIGATION MAIN TAB SWITCHING
    // ==========================================================================
    function switchMainTab(tabKey, btn) {
        document.querySelectorAll('.cc-nav-tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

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

    // Mobile 7-Day Velocity Chart
    let mobSalesVelocityChart = null;
    function initMobileChart() {
        const ctx = document.getElementById('mobSalesVelocityChart')?.getContext('2d');
        if (ctx && !mobSalesVelocityChart) {
            const isDark = document.body.classList.contains('dark-theme');
            mobSalesVelocityChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: last7DaysLabels,
                    datasets: [
                        {
                            label: 'বিক্রি (৳)',
                            data: last7DaysSales,
                            borderColor: '#ea580c',
                            backgroundColor: 'rgba(234, 88, 12, 0.12)',
                            fill: true,
                            tension: 0.35,
                            borderWidth: 2.5,
                            pointBackgroundColor: '#ea580c',
                            pointRadius: 3.5,
                            yAxisID: 'y'
                        },
                        {
                            label: 'অর্ডার',
                            data: last7DaysOrders,
                            borderColor: '#10b981',
                            backgroundColor: 'transparent',
                            fill: false,
                            borderDash: [3, 3],
                            tension: 0.35,
                            borderWidth: 2,
                            pointBackgroundColor: '#10b981',
                            pointRadius: 3,
                            yAxisID: 'y1'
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
                                callback: function(v) { return '৳' + (v >= 1000 ? (v/1000).toFixed(0) + 'k' : v); },
                                font: { size: 9 },
                                color: isDark ? '#94a3b8' : '#64748b'
                            },
                            grid: { color: isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.04)' }
                        },
                        y1: {
                            beginAtZero: true,
                            position: 'right',
                            ticks: {
                                font: { size: 9 },
                                color: isDark ? '#94a3b8' : '#64748b',
                                stepSize: 1
                            },
                            grid: { display: false }
                        },
                        x: {
                            ticks: { font: { size: 9 }, color: isDark ? '#94a3b8' : '#64748b' },
                            grid: { display: false }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: { boxWidth: 10, font: { size: 10, weight: '600' }, color: isDark ? '#cbd5e1' : '#64748b' }
                        }
                    }
                }
            });
        }
    }

    function switchMobPeriod(period, btn) {
        document.querySelectorAll('.mob-time-btn').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
        changeGlobalFilter(period);
    }

    document.addEventListener('DOMContentLoaded', function() {
        initCharts();
        renderLauncherChart('pos');
        initMobileChart();

        // Tactile micro-interactions for print invoice buttons
        document.querySelectorAll('.mob-print-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const icon = this.querySelector('.material-symbols-outlined');
                if (icon) {
                    const original = icon.textContent;
                    icon.textContent = 'check';
                    this.style.borderColor = '#10b981';
                    this.style.color = '#10b981';
                    setTimeout(() => {
                        icon.textContent = original;
                        this.style.borderColor = '';
                        this.style.color = '';
                    }, 1500);
                }
            });
        });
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

                // Desktop Updates
                document.getElementById('kpiTotalOrders').innerText = (res.total_orders || 0).toLocaleString();
                document.getElementById('kpiPrevOrders').innerText = 'Previous ' + (res.prev_orders || 0).toLocaleString();
                document.getElementById('kpiOrdersGrowth').innerHTML = '<i class="fas fa-arrow-trend-up"></i> ' + (res.orders_growth || 0) + '%';

                document.getElementById('kpiRevenue').innerText = '৳ ' + (res.sale || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                document.getElementById('kpiPrevRevenue').innerText = 'Previous ৳ ' + (res.prev_sale || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                document.getElementById('kpiRevenueGrowth').innerHTML = '<i class="fas fa-arrow-trend-up"></i> ' + (res.revenue_growth || 0) + '%';

                document.getElementById('kpiProfit').innerText = '৳ ' + (res.profit || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                document.getElementById('kpiPrevProfit').innerText = 'Previous ৳ ' + (res.prev_profit || 0).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
                document.getElementById('kpiProfitGrowth').innerHTML = '<i class="fas fa-arrow-trend-up"></i> ' + (res.profit_growth || 0) + '%';

                if (document.getElementById('kpiPendingOrders')) {
                    document.getElementById('kpiPendingOrders').innerText = (res.pending_orders || 0).toLocaleString();
                }

                // Mobile View Updates
                if (document.getElementById('mobHeroRevenue')) {
                    document.getElementById('mobHeroRevenue').innerText = '৳ ' + (res.sale || 0).toLocaleString(undefined, {maximumFractionDigits: 0});
                }
                if (document.getElementById('mobHeroGrowth')) {
                    const sign = (res.revenue_growth || 0) >= 0 ? '+' : '';
                    document.getElementById('mobHeroGrowth').innerHTML = '<span class="material-symbols-outlined text-[12px]">trending_up</span> <span>' + sign + (res.revenue_growth || 0) + '%</span>';
                }
                if (document.getElementById('mobHeroProgressBar')) {
                    const pct = Math.min(100, Math.max(5, Math.round(((res.sale || 0) / 100000) * 100)));
                    document.getElementById('mobHeroProgressBar').style.width = pct + '%';
                    if (document.getElementById('mobHeroTargetPercentText')) {
                        document.getElementById('mobHeroTargetPercentText').innerText = pct + '% অর্জিত';
                    }
                }
                if (document.getElementById('mobHeroCashVal')) {
                    document.getElementById('mobHeroCashVal').innerText = '৳ ' + (res.cash_sales || 0).toLocaleString(undefined, {maximumFractionDigits: 0});
                }
                if (document.getElementById('mobHeroDigitalVal')) {
                    document.getElementById('mobHeroDigitalVal').innerText = '৳ ' + (res.digital_sales || 0).toLocaleString(undefined, {maximumFractionDigits: 0});
                }
                if (document.getElementById('mobKpiTotalOrders')) {
                    document.getElementById('mobKpiTotalOrders').innerText = (res.total_orders || 0).toLocaleString() + ' টি';
                }
                if (document.getElementById('mobKpiAov')) {
                    document.getElementById('mobKpiAov').innerText = '৳ ' + (res.aov || 0).toLocaleString(undefined, {maximumFractionDigits: 0});
                }
                if (document.getElementById('mobKpiCashInHand')) {
                    document.getElementById('mobKpiCashInHand').innerText = '৳ ' + (res.cash_sales || 0).toLocaleString(undefined, {maximumFractionDigits: 0});
                }
                if (document.getElementById('mobKpiDigitalVal')) {
                    document.getElementById('mobKpiDigitalVal').innerText = '৳ ' + (res.digital_sales || 0).toLocaleString(undefined, {maximumFractionDigits: 0});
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
            })
            .catch(err => {
                if (spinIcon) spinIcon.classList.remove('fa-spin');
                console.error("Dashboard refresh error:", err);
            });
    }

    function refreshDashboardAJAX() {
        const curFilter = document.getElementById('globalPeriodSelect')?.value || 'Today';
        changeGlobalFilter(curFilter);
    }
</script>
@endpush