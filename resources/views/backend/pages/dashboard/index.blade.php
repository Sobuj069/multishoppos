@extends('backend.layouts.master')
@section('page-title', __('Dashboard'))

@push('css')
<style>
    /* Modern Dashboard Styling */
    .dashboard-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .dark .dashboard-card {
        background: #1e293b;
        border-color: #334155;
    }
    .dashboard-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px -6px rgba(0, 0, 0, 0.06), 0 8px 12px -6px rgba(0, 0, 0, 0.04);
    }
    .filter-nav-btn {
        color: #64748b;
        font-weight: 600;
        font-size: 0.8125rem;
        padding: 0.45rem 0.9rem;
        border-radius: 0.5rem;
        transition: all 0.2s ease;
    }
    .filter-nav-btn.active {
        background-color: #2563eb;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    }
    .kpi-banner-card {
        border-radius: 1rem;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        transition: all 0.25s ease;
    }
    .dark .kpi-banner-card {
        border-color: #334155;
    }
    .kpi-banner-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px -4px rgba(0, 0, 0, 0.08);
    }
    .hide-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .hide-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>
@endpush

@section('content')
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
@endphp

<div class="space-y-6 pb-12">

    {{-- ══ TOP WELCOME & ACTION BAR ══ --}}
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 bg-white dark:bg-slate-800 p-5 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm">
        <div>
            @php
                $hour = date('H');
                $greeting = ($hour >= 5 && $hour < 12) ? 'Good Morning' : (($hour >= 12 && $hour < 17) ? 'Good Afternoon' : (($hour >= 17 && $hour < 21) ? 'Good Evening' : 'Welcome back'));
            @endphp
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-orange-50 dark:bg-orange-950/30 flex items-center justify-center text-orange-600 font-bold">
                    <i class="fas fa-store text-lg"></i>
                </div>
                <div>
                    <h1 class="text-xl font-black text-slate-800 dark:text-white tracking-tight">
                        {{ __($greeting) }}, <span class="text-orange-600 dark:text-orange-400">{{ Auth::user()->name ?? __('Admin') }}</span>
                    </h1>
                    <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 mt-0.5 flex items-center gap-2">
                        <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                        <span>{{ date('l, d F Y') }}</span>
                        @if(session('branch_name'))
                            <span class="px-2 py-0.5 rounded-full bg-blue-50 dark:bg-blue-900/40 text-blue-600 dark:text-blue-300 text-[10px] font-bold">
                                <i class="fas fa-code-branch mr-1"></i>{{ session('branch_name') }}
                            </span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        {{-- Action Buttons & Filters --}}
        <div class="flex flex-wrap items-center gap-3">
            {{-- Quick POS Shortcut Button --}}
            <a href="{{ route('invoice.create') }}" class="px-4 py-2 bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white rounded-xl text-xs font-bold transition flex items-center gap-2 shadow-sm shadow-orange-500/20 active:scale-95">
                <i class="fas fa-cash-register"></i> {{ __('POS Screen') }}
            </a>

            {{-- Custom Date Range & Summary Report --}}
            <div class="flex items-center gap-1.5 bg-slate-50 dark:bg-slate-900 p-1.5 rounded-xl border border-slate-200 dark:border-slate-700">
                <input type="date" id="dashStartDate" value="{{ date('Y-m-d') }}" 
                    class="text-xs py-1 px-2 rounded-lg border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 focus:ring-orange-500 focus:border-orange-500 text-slate-700 dark:text-slate-200 font-bold">
                <span class="text-xs text-slate-400 font-bold">-</span>
                <input type="date" id="dashEndDate" value="{{ date('Y-m-d') }}" 
                    class="text-xs py-1 px-2 rounded-lg border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 focus:ring-orange-500 focus:border-orange-500 text-slate-700 dark:text-slate-200 font-bold">
                <button type="button" id="btnGenCustomSummary" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold transition flex items-center gap-1.5 shadow-sm whitespace-nowrap">
                    <i class="fas fa-file-invoice"></i> {{ __('Summary Report') }}
                </button>
            </div>

            {{-- Filter Navigation Tabs --}}
            <form action="{{ route('dashboard') }}" method="GET" id="filterForm" class="bg-slate-50 dark:bg-slate-900 p-1 rounded-xl border border-slate-200 dark:border-slate-700">
                <ul class="flex items-center gap-1 overflow-x-auto hide-scrollbar filter-nav" id="filterNav">
                    <li><a class="filter-nav-btn active whitespace-nowrap" href="#" data-filter="Today">{{ __('Today') }}</a></li>
                    <li><a class="filter-nav-btn whitespace-nowrap" href="#" data-filter="Yesterday">{{ __('Yesterday') }}</a></li>
                    <li><a class="filter-nav-btn whitespace-nowrap" href="#" data-filter="This-week">{{ __('This Week') }}</a></li>
                    <li><a class="filter-nav-btn whitespace-nowrap" href="#" data-filter="This-month">{{ __('This Month') }}</a></li>
                    <li><a class="filter-nav-btn whitespace-nowrap" href="#" data-filter="This-year">{{ __('This Year') }}</a></li>
                </ul>
            </form>
        </div>
    </div>

    {{-- ══ TOP 4 HERO DUAL-TIER KPI CARDS (MATCHING REFERENCE MOCKUP) ══ --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

        {{-- 1. Total Sales Card (Orange Accent) --}}
        <div class="kpi-banner-card bg-white dark:bg-slate-800">
            <div class="bg-gradient-to-r from-[#FF6700] to-[#FF8C38] p-4 text-white">
                <div class="flex justify-between items-center mb-1">
                    <span class="text-xs font-bold uppercase tracking-wider text-orange-100">{{ __('Total Sales') }}</span>
                    <span class="px-2 py-0.5 text-[10px] font-black rounded-full bg-white/20 backdrop-blur-sm text-white">
                        <i class="fas fa-chart-line mr-1"></i>{{ __('Live') }}
                    </span>
                </div>
                <div class="text-2xl font-black tracking-tight">
                    {{ $currency }} {{ number_format($total_sale ?? $total_invoice, 0) }}
                </div>
            </div>
            <div class="p-4 flex items-center justify-between">
                <div>
                    <div class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">
                        <span class="filterName">{{ __('Today') }}</span> {{ __('Sale') }}
                    </div>
                    <div class="text-xl font-black text-slate-800 dark:text-white mt-0.5">
                        {{ $currency }} <span id="saleAmount">{{ number_format($data['sale'], 0) }}</span>
                    </div>
                </div>
                <a href="{{ route('invoice.index') }}" class="w-9 h-9 rounded-xl bg-orange-50 dark:bg-orange-950/40 text-orange-600 dark:text-orange-400 flex items-center justify-center hover:bg-orange-500 hover:text-white transition-colors" title="{{ __('View Invoices') }}">
                    <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>

        {{-- 2. Total Purchase Card (Navy / Slate Accent) --}}
        <div class="kpi-banner-card bg-white dark:bg-slate-800">
            <div class="bg-gradient-to-r from-[#1E293B] to-[#334155] p-4 text-white">
                <div class="flex justify-between items-center mb-1">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-300">{{ __('Total Purchase') }}</span>
                    <span class="px-2 py-0.5 text-[10px] font-black rounded-full bg-white/20 backdrop-blur-sm text-white">
                        <i class="fas fa-boxes-stacked mr-1"></i>{{ __('Cost') }}
                    </span>
                </div>
                <div class="text-2xl font-black tracking-tight">
                    {{ $currency }} {{ number_format($total_pur_amount, 0) }}
                </div>
            </div>
            <div class="p-4 flex items-center justify-between">
                <div>
                    <div class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">
                        <span class="filterName">{{ __('Today') }}</span> {{ __('Purchase') }}
                    </div>
                    <div class="text-xl font-black text-slate-800 dark:text-white mt-0.5">
                        {{ $currency }} <span id="purchaseAmount">{{ number_format($data['purchase'], 0) }}</span>
                    </div>
                </div>
                <a href="{{ route('purchase.index') }}" class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 flex items-center justify-center hover:bg-slate-800 hover:text-white transition-colors" title="{{ __('View Purchases') }}">
                    <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>

        {{-- 3. Total Expense / Profit Card (Teal / Emerald Accent) --}}
        <div class="kpi-banner-card bg-white dark:bg-slate-800">
            <div class="bg-gradient-to-r from-[#0D9488] to-[#10B981] p-4 text-white">
                <div class="flex justify-between items-center mb-1">
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-100">{{ __('Total Expense') }}</span>
                    <span class="px-2 py-0.5 text-[10px] font-black rounded-full bg-white/20 backdrop-blur-sm text-white">
                        <i class="fas fa-receipt mr-1"></i>{{ __('Bills') }}
                    </span>
                </div>
                <div class="text-2xl font-black tracking-tight">
                    {{ $currency }} <span id="expenseAmount">{{ number_format($data['expense'], 0) }}</span>
                </div>
            </div>
            <div class="p-4 flex items-center justify-between">
                <div>
                    <div class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">
                        <span class="filterName">{{ __('Today') }}</span> {{ __('Net Profit') }}
                    </div>
                    <div class="text-xl font-black text-emerald-600 dark:text-emerald-400 mt-0.5">
                        {{ $currency }} <span id="profitAmount">{{ number_format($data['profit'], 0) }}</span>
                    </div>
                </div>
                <a href="{{ route('report.profit-loss') }}" class="w-9 h-9 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center hover:bg-emerald-600 hover:text-white transition-colors" title="{{ __('Profit & Loss Report') }}">
                    <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>

        {{-- 4. Stock Valuation Card (Royal Blue Accent) --}}
        <div class="kpi-banner-card bg-white dark:bg-slate-800">
            <div class="bg-gradient-to-r from-[#2563EB] to-[#3B82F6] p-4 text-white">
                <div class="flex justify-between items-center mb-1">
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-100">{{ __('Stock Valuation') }}</span>
                    <span class="px-2 py-0.5 text-[10px] font-black rounded-full bg-white/20 backdrop-blur-sm text-white">
                        <i class="fas fa-warehouse mr-1"></i>{{ __('Asset') }}
                    </span>
                </div>
                <div class="text-2xl font-black tracking-tight">
                    {{ $currency }} {{ number_format($totalPrice, 0) }}
                </div>
            </div>
            <div class="p-4 flex items-center justify-between">
                <div>
                    <div class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">
                        {{ __('Sales Due') }} / {{ __('Receivable') }}
                    </div>
                    <div class="text-xl font-black text-rose-600 dark:text-rose-400 mt-0.5">
                        {{ $currency }} {{ number_format($total_sale_due, 0) }}
                    </div>
                </div>
                <a href="{{ route('report.stock') }}" class="w-9 h-9 rounded-xl bg-blue-50 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center hover:bg-blue-600 hover:text-white transition-colors" title="{{ __('Stock Report') }}">
                    <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>

    </div>

    {{-- ══ MIDDLE ANALYTICS & OVERALL INFO ROW (8 COLS / 4 COLS) ══ --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        {{-- Left 8 Cols: Sales & Purchase Bar Chart --}}
        <div class="lg:col-span-8 dashboard-card p-5 flex flex-col justify-between">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-700/60 gap-3">
                <div>
                    <h3 class="text-base font-black text-slate-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-chart-simple text-orange-500"></i> {{ __('Sales & Purchase Performance') }}
                    </h3>
                    <p class="text-xs text-slate-400 font-semibold mt-0.5">{{ __('Monthly revenue vs procurement cost overview') }}</p>
                </div>
                <div class="flex items-center gap-4 text-xs font-bold">
                    <span class="flex items-center gap-1.5 text-orange-500">
                        <span class="w-3 h-3 rounded-md bg-orange-500"></span> {{ __('Total Sales') }}
                    </span>
                    <span class="flex items-center gap-1.5 text-blue-600">
                        <span class="w-3 h-3 rounded-md bg-blue-600"></span> {{ __('Total Purchase') }}
                    </span>
                </div>
            </div>
            <div class="pt-4 h-[300px] w-full">
                <canvas id="salesPurchaseChart"></canvas>
            </div>
        </div>

        {{-- Right 4 Cols: Overall Information & Breakdown --}}
        <div class="lg:col-span-4 dashboard-card p-5 flex flex-col justify-between">
            <div>
                <div class="pb-3 border-b border-slate-100 dark:border-slate-700/60">
                    <h3 class="text-base font-black text-slate-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-gauge-high text-blue-500"></i> {{ __('Overall Information') }}
                    </h3>
                    <p class="text-xs text-slate-400 font-semibold mt-0.5">{{ __('Real-time counter snapshot') }}</p>
                </div>

                {{-- 3 Mini Stat Boxes --}}
                <div class="grid grid-cols-3 gap-2.5 my-4">
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700/60 text-center">
                        <i class="fas fa-truck text-xs text-blue-500 mb-1"></i>
                        <div class="text-[10px] font-bold text-slate-400 uppercase">{{ __('Suppliers') }}</div>
                        <div class="text-sm font-black text-slate-800 dark:text-white mt-0.5">{{ $total_suppliers ?? 0 }}</div>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700/60 text-center">
                        <i class="fas fa-users text-xs text-orange-500 mb-1"></i>
                        <div class="text-[10px] font-bold text-slate-400 uppercase">{{ __('Customers') }}</div>
                        <div class="text-sm font-black text-slate-800 dark:text-white mt-0.5">{{ $total_customer ?? 0 }}</div>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700/60 text-center">
                        <i class="fas fa-file-invoice text-xs text-emerald-500 mb-1"></i>
                        <div class="text-[10px] font-bold text-slate-400 uppercase">{{ __('Invoices') }}</div>
                        <div class="text-sm font-black text-slate-800 dark:text-white mt-0.5">{{ $total_invoice_count ?? 0 }}</div>
                    </div>
                </div>

                {{-- Donut Breakdown Chart --}}
                <div class="flex items-center justify-center h-[160px] relative">
                    <canvas id="overviewDonutChart"></canvas>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 dark:border-slate-700/60 flex justify-between items-center text-xs">
                <span class="text-slate-400 font-semibold">{{ __('Stock Available (Sale)') }}</span>
                <span class="font-black text-emerald-600 dark:text-emerald-400">{{ $currency }} {{ number_format($available_stock_sale_val ?? 0, 0) }}</span>
            </div>
        </div>

    </div>

    {{-- ══ THIRD ROW: TOP SELLING PRODUCTS, LOW STOCK, & RECENT SALES (3 COLUMNS) ══ --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        {{-- Card 1: Top Selling Products --}}
        <div class="dashboard-card p-5 flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-center pb-3 border-b border-slate-100 dark:border-slate-700/60 mb-3">
                    <h3 class="text-sm font-black text-slate-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-fire text-orange-500"></i> {{ __('Top Selling Products') }}
                    </h3>
                    <a href="{{ route('product.index') }}" class="text-[11px] font-bold text-blue-600 dark:text-blue-400 hover:underline">{{ __('View All') }}</a>
                </div>

                <div class="space-y-3">
                    @forelse($top_selling_products->take(5) as $item)
                        @php $product = $item->product; @endphp
                        <div class="flex items-center justify-between p-2 rounded-xl bg-slate-50/70 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-800">
                            <div class="flex items-center gap-3 min-w-0">
                                @if($product && !empty($product->images) && file_exists(public_path('uploads/products/' . $product->images)))
                                    <img src="{{ asset('uploads/products/' . $product->images) }}" class="w-10 h-10 rounded-lg object-contain bg-white border border-slate-200 shrink-0" alt="img">
                                @else
                                    <div class="w-10 h-10 rounded-lg bg-orange-100 dark:bg-orange-950/40 text-orange-600 dark:text-orange-400 flex items-center justify-center shrink-0">
                                        <i class="fas fa-box text-sm"></i>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <h4 class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate">{{ $product?->name ?? __('Product') }}</h4>
                                    <span class="text-[10px] text-slate-400 font-semibold block">{{ $product?->barcode ?: 'Code: N/A' }}</span>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="px-2 py-0.5 text-[10px] font-black rounded-md bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 block mb-0.5">
                                    {{ number_format($item->total_qty, 0) }} sold
                                </span>
                                <span class="text-xs font-black text-slate-700 dark:text-slate-300">{{ $currency }}{{ number_format($product?->selling_price ?? 0, 0) }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-6 text-slate-400 text-xs font-semibold">{{ __('No sales data recorded yet.') }}</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Card 2: Low Stock Products Alert --}}
        <div class="dashboard-card p-5 flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-center pb-3 border-b border-slate-100 dark:border-slate-700/60 mb-3">
                    <h3 class="text-sm font-black text-slate-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-triangle-exclamation text-amber-500"></i> {{ __('Low Stock Alert') }}
                    </h3>
                    <a href="{{ route('report.stock') }}" class="text-[11px] font-bold text-blue-600 dark:text-blue-400 hover:underline">{{ __('View All') }}</a>
                </div>

                <div class="space-y-3">
                    @forelse($low_stock_products ?? [] as $product)
                        <div class="flex items-center justify-between p-2 rounded-xl bg-slate-50/70 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-800">
                            <div class="flex items-center gap-3 min-w-0">
                                @if(!empty($product->images) && file_exists(public_path('uploads/products/' . $product->images)))
                                    <img src="{{ asset('uploads/products/' . $product->images) }}" class="w-10 h-10 rounded-lg object-contain bg-white border border-slate-200 shrink-0" alt="img">
                                @else
                                    <div class="w-10 h-10 rounded-lg bg-amber-100 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                                        <i class="fas fa-cubes-stacked text-sm"></i>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <h4 class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate">{{ $product->name }}</h4>
                                    <span class="text-[10px] text-slate-400 font-semibold block">{{ $product->barcode ?: 'Code: N/A' }}</span>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="px-2 py-0.5 text-[10px] font-black rounded-md {{ $product->current_stock_qty <= 0 ? 'bg-rose-100 text-rose-600 dark:bg-rose-950/40 dark:text-rose-400' : 'bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-400' }} block mb-0.5">
                                    {{ $product->current_stock_qty <= 0 ? 'Out of Stock' : $product->current_stock_qty . ' left' }}
                                </span>
                                <span class="text-xs font-black text-slate-700 dark:text-slate-300">{{ $currency }}{{ number_format($product->selling_price, 0) }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-6 text-emerald-500 text-xs font-semibold">
                            <i class="fas fa-check-circle mr-1"></i> {{ __('All products are adequately stocked!') }}
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Card 3: Recent Sales / Orders --}}
        <div class="dashboard-card p-5 flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-center pb-3 border-b border-slate-100 dark:border-slate-700/60 mb-3">
                    <h3 class="text-sm font-black text-slate-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-clock-rotate-left text-blue-500"></i> {{ __('Recent Sales') }}
                    </h3>
                    <a href="{{ route('invoice.index') }}" class="text-[11px] font-bold text-blue-600 dark:text-blue-400 hover:underline">{{ __('View All') }}</a>
                </div>

                <div class="space-y-3">
                    @forelse($recent_invoices ?? [] as $inv)
                        <div class="flex items-center justify-between p-2 rounded-xl bg-slate-50/70 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-800">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0 font-bold text-xs">
                                    {{ strtoupper(substr($inv->customer?->name ?? 'W', 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <h4 class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate">{{ $inv->customer?->name ?? __('Walking Customer') }}</h4>
                                    <span class="text-[10px] text-slate-400 font-semibold block">{{ $inv->invoice_no }} • {{ date('d M, h:i A', strtotime($inv->created_at)) }}</span>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="px-2 py-0.5 text-[10px] font-black rounded-md {{ $inv->total_due > 0 ? 'bg-amber-50 text-amber-600 dark:bg-amber-950/40' : 'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/40' }} block mb-0.5">
                                    {{ $inv->total_due > 0 ? 'Due' : 'Paid' }}
                                </span>
                                <span class="text-xs font-black text-slate-800 dark:text-white">{{ $currency }}{{ number_format($inv->total_amount, 0) }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-6 text-slate-400 text-xs font-semibold">{{ __('No recent invoices recorded.') }}</div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    {{-- ══ FOURTH ROW: RECENT TRANSACTIONS TABLE & REVENUE TREND (6 COLS / 6 COLS) ══ --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        {{-- Left 6 Cols: Sales Revenue Trend Chart --}}
        <div class="lg:col-span-6 dashboard-card p-5">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-700/60">
                <div>
                    <h3 class="text-base font-black text-slate-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-chart-line text-emerald-500"></i> {{ __('Sales Trend Analytics') }}
                    </h3>
                    <p class="text-xs text-slate-400 font-semibold mt-0.5">{{ __('Annual sales volume progression') }}</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 text-xs font-bold">
                    {{ date('Y') }} {{ __('Analytics') }}
                </span>
            </div>
            <div class="pt-4 h-[280px] w-full">
                <canvas id="revenueTrendChart"></canvas>
            </div>
        </div>

        {{-- Right 6 Cols: Recent Transactions Table --}}
        <div class="lg:col-span-6 dashboard-card p-5">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-700/60">
                <div>
                    <h3 class="text-base font-black text-slate-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-receipt text-blue-500"></i> {{ __('Recent Transactions') }}
                    </h3>
                    <p class="text-xs text-slate-400 font-semibold mt-0.5">{{ __('Latest completed customer sales') }}</p>
                </div>
                <a href="{{ route('invoice.index') }}" class="text-xs font-bold text-blue-600 hover:underline">{{ __('View All') }}</a>
            </div>

            <div class="overflow-x-auto mt-3">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-[11px] font-bold text-slate-400 uppercase border-b border-slate-100 dark:border-slate-800">
                            <th class="py-2.5 px-2">{{ __('Invoice') }}</th>
                            <th class="py-2.5 px-2">{{ __('Customer') }}</th>
                            <th class="py-2.5 px-2 text-center">{{ __('Status') }}</th>
                            <th class="py-2.5 px-2 text-right">{{ __('Amount') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 font-medium">
                        @forelse($recent_invoices ?? [] as $inv)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/40 transition">
                                <td class="py-2.5 px-2 font-bold text-slate-800 dark:text-white">
                                    <a href="{{ route('invoice.show', $inv->id) }}" class="text-blue-600 dark:text-blue-400 hover:underline">{{ $inv->invoice_no }}</a>
                                    <span class="block text-[10px] text-slate-400 font-normal">{{ date('d M Y', strtotime($inv->date)) }}</span>
                                </td>
                                <td class="py-2.5 px-2">
                                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ $inv->customer?->name ?? __('Walking') }}</span>
                                    <span class="block text-[10px] text-slate-400">{{ $inv->customer?->phone ?: '-' }}</span>
                                </td>
                                <td class="py-2.5 px-2 text-center">
                                    @if($inv->total_due > 0)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-600 border border-amber-200">{{ __('Due') }}</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">{{ __('Completed') }}</span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-2 text-right font-black text-slate-800 dark:text-white">
                                    {{ $currency }}{{ number_format($inv->total_amount, 0) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-400 font-semibold">{{ __('No transactions recorded yet.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- ══ FIFTH ROW: TOP CUSTOMERS & TOP CATEGORIES (3 COLUMNS / BENTO) ══ --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        {{-- Top Customers --}}
        <div class="dashboard-card p-5">
            <div class="flex justify-between items-center pb-3 border-b border-slate-100 dark:border-slate-700/60 mb-3">
                <h3 class="text-sm font-black text-slate-800 dark:text-white flex items-center gap-2">
                    <i class="fas fa-crown text-amber-500"></i> {{ __('Top Customers') }}
                </h3>
                <a href="{{ route('customer.index') }}" class="text-[11px] font-bold text-blue-600 dark:text-blue-400 hover:underline">{{ __('View All') }}</a>
            </div>

            <div class="space-y-3">
                @forelse($top_customers ?? [] as $custItem)
                    @php
                        $custObj = $custItem->customer ?? $custItem;
                        $custName = $custObj?->name ?? __('Walk-in Customer');
                        $custPhone = $custObj?->phone ?: '-';
                        $ordersCount = $custItem->orders_count ?? ($custItem->invoices_count ?? 1);
                    @endphp
                    <div class="flex items-center justify-between p-2 rounded-xl bg-slate-50/70 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-800">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-full bg-amber-50 dark:bg-amber-950/40 text-amber-600 flex items-center justify-center font-bold text-xs shrink-0">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="min-w-0">
                                <h4 class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate">{{ $custName }}</h4>
                                <span class="text-[10px] text-slate-400 font-semibold block">{{ $custPhone }}</span>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-blue-50 text-blue-600 dark:bg-blue-950/40 dark:text-blue-400">
                                {{ $ordersCount }} Orders
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-6 text-slate-400 text-xs font-semibold">{{ __('No customer orders recorded yet.') }}</div>
                @endforelse
            </div>
        </div>

        {{-- Top Categories --}}
        <div class="dashboard-card p-5">
            <div class="flex justify-between items-center pb-3 border-b border-slate-100 dark:border-slate-700/60 mb-3">
                <h3 class="text-sm font-black text-slate-800 dark:text-white flex items-center gap-2">
                    <i class="fas fa-tags text-indigo-500"></i> {{ __('Top Categories') }}
                </h3>
                <a href="{{ route('category.index') }}" class="text-[11px] font-bold text-blue-600 dark:text-blue-400 hover:underline">{{ __('View All') }}</a>
            </div>

            <div class="space-y-3">
                @forelse($top_categories ?? [] as $cat)
                    <div class="p-2.5 rounded-xl bg-slate-50/70 dark:bg-slate-900/40 border border-slate-100 dark:border-slate-800">
                        <div class="flex justify-between items-center text-xs font-bold mb-1.5">
                            <span class="text-slate-800 dark:text-slate-200 truncate">{{ $cat->name }}</span>
                            <span class="text-indigo-600 dark:text-indigo-400 font-black">{{ $cat->products_count }} items</span>
                        </div>
                        <div class="w-full bg-slate-200 dark:bg-slate-700 rounded-full h-1.5 overflow-hidden">
                            <div class="bg-indigo-600 h-1.5 rounded-full" style="width: {{ min(100, max(15, $cat->products_count * 4)) }}%"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-6 text-slate-400 text-xs font-semibold">{{ __('No categories found.') }}</div>
                @endforelse
            </div>
        </div>

        {{-- Operations Summary Operations Box --}}
        <div class="dashboard-card p-5">
            <div class="flex justify-between items-center pb-3 border-b border-slate-100 dark:border-slate-700/60 mb-3">
                <h3 class="text-sm font-black text-slate-800 dark:text-white flex items-center gap-2">
                    <i class="fas fa-sliders text-emerald-500"></i> {{ __('Quick Operations') }}
                </h3>
                <span class="text-[10px] font-bold text-slate-400">{{ __('Shortcuts') }}</span>
            </div>

            <div class="grid grid-cols-2 gap-2.5">
                <a href="{{ route('report.stock') }}" class="p-3 rounded-xl bg-violet-50 dark:bg-violet-950/30 border border-violet-100 dark:border-violet-900/40 hover:bg-violet-100 transition text-center group">
                    <i class="fas fa-layer-group text-violet-600 text-base mb-1 group-hover:scale-110 transition"></i>
                    <div class="text-[11px] font-bold text-violet-900 dark:text-violet-200">{{ __('Stock Report') }}</div>
                </a>

                <a href="{{ route('report.customer-due') }}" class="p-3 rounded-xl bg-rose-50 dark:bg-rose-950/30 border border-rose-100 dark:border-rose-900/40 hover:bg-rose-100 transition text-center group">
                    <i class="fas fa-hand-holding-dollar text-rose-600 text-base mb-1 group-hover:scale-110 transition"></i>
                    <div class="text-[11px] font-bold text-rose-900 dark:text-rose-200">{{ __('Customer Due') }}</div>
                </a>

                <a href="{{ route('report.supplier-due') }}" class="p-3 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-100 dark:border-amber-900/40 hover:bg-amber-100 transition text-center group">
                    <i class="fas fa-clock-rotate-left text-amber-600 text-base mb-1 group-hover:scale-110 transition"></i>
                    <div class="text-[11px] font-bold text-amber-900 dark:text-amber-200">{{ __('Supplier Due') }}</div>
                </a>

                <a href="{{ route('return.sale') }}" class="p-3 rounded-xl bg-blue-50 dark:bg-blue-950/30 border border-blue-100 dark:border-blue-900/40 hover:bg-blue-100 transition text-center group">
                    <i class="fas fa-arrow-rotate-left text-blue-600 text-base mb-1 group-hover:scale-110 transition"></i>
                    <div class="text-[11px] font-bold text-blue-900 dark:text-blue-200">{{ __('Sale Returns') }}</div>
                </a>
            </div>
        </div>

    </div>

    @if (env('APP_ONLINE') == 'yes')
    {{-- ══ ONLINE ORDER SUMMARY SECTION (IF ONLINE IS ENABLED) ══ --}}
    <div class="dashboard-card p-5">
        <h3 class="text-sm font-black text-slate-800 dark:text-white uppercase tracking-wider mb-4 flex items-center gap-2">
            <i class="fas fa-globe text-blue-500"></i> {{ __('Online Order Summary') }}
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3">
            <div class="p-3 rounded-xl bg-indigo-50/50 dark:bg-slate-900/50 border border-indigo-100 dark:border-slate-800 text-center">
                <span class="text-[10px] font-bold text-slate-400 uppercase">{{ __('Total') }}</span>
                <div class="text-lg font-black text-slate-800 dark:text-white">{{ $total_orders_count }}</div>
            </div>
            <div class="p-3 rounded-xl bg-amber-50/50 dark:bg-slate-900/50 border border-amber-100 dark:border-slate-800 text-center">
                <span class="text-[10px] font-bold text-amber-600 uppercase">{{ __('Pending') }}</span>
                <div class="text-lg font-black text-amber-600">{{ $pending_orders_count }}</div>
            </div>
            <div class="p-3 rounded-xl bg-blue-50/50 dark:bg-slate-900/50 border border-blue-100 dark:border-slate-800 text-center">
                <span class="text-[10px] font-bold text-blue-600 uppercase">{{ __('Shipped') }}</span>
                <div class="text-lg font-black text-blue-600">{{ $shipped_orders_count }}</div>
            </div>
            <div class="p-3 rounded-xl bg-emerald-50/50 dark:bg-slate-900/50 border border-emerald-100 dark:border-slate-800 text-center">
                <span class="text-[10px] font-bold text-emerald-600 uppercase">{{ __('Delivered') }}</span>
                <div class="text-lg font-black text-emerald-600">{{ $completed_delivered_count }}</div>
            </div>
            <div class="p-3 rounded-xl bg-rose-50/50 dark:bg-slate-900/50 border border-rose-100 dark:border-slate-800 text-center">
                <span class="text-[10px] font-bold text-rose-600 uppercase">{{ __('Cancelled') }}</span>
                <div class="text-lg font-black text-rose-600">{{ $cancelled_orders_count }}</div>
            </div>
            <div class="p-3 rounded-xl bg-orange-50/50 dark:bg-slate-900/50 border border-orange-100 dark:border-slate-800 text-center">
                <span class="text-[10px] font-bold text-orange-600 uppercase">{{ __('Courier Failed') }}</span>
                <div class="text-lg font-black text-orange-600">{{ $courier_pending_count }}</div>
            </div>
            <div class="p-3 rounded-xl bg-red-50/50 dark:bg-slate-900/50 border border-red-100 dark:border-slate-800 text-center">
                <span class="text-[10px] font-bold text-red-600 uppercase">{{ __('Returned') }}</span>
                <div class="text-lg font-black text-red-600">{{ $returned_orders_count }}</div>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const monthlySalesData = @json($monthly_sales ?? array_fill(0, 12, 0));
        const monthlyPurchasesData = @json($monthly_purchases ?? array_fill(0, 12, 0));
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        // 1. Dual Bar Chart (Sales & Purchase Performance)
        const spCanvas = document.getElementById('salesPurchaseChart');
        if (spCanvas) {
            new Chart(spCanvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: months,
                    datasets: [
                        {
                            label: 'Sales Revenue',
                            data: monthlySalesData,
                            backgroundColor: '#FF6700',
                            borderRadius: 6,
                            barPercentage: 0.6,
                            categoryPercentage: 0.7
                        },
                        {
                            label: 'Purchase Cost',
                            data: monthlyPurchasesData,
                            backgroundColor: '#2563EB',
                            borderRadius: 6,
                            barPercentage: 0.6,
                            categoryPercentage: 0.7
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 12,
                            titleFont: { size: 13, weight: 'bold' },
                            bodyFont: { size: 12 },
                            cornerRadius: 8,
                            callbacks: {
                                label: function(c) {
                                    return c.dataset.label + ': ৳' + Number(c.raw || 0).toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { size: 11, weight: 'bold' }, color: '#94a3b8' }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(226, 232, 240, 0.6)', drawBorder: false },
                            ticks: {
                                font: { size: 10, weight: 'bold' },
                                color: '#94a3b8',
                                callback: function(val) {
                                    return val >= 1000 ? '৳' + (val / 1000) + 'k' : '৳' + val;
                                }
                            }
                        }
                    }
                }
            });
        }

        // 2. Overall Breakdown Donut Chart
        const donutCanvas = document.getElementById('overviewDonutChart');
        if (donutCanvas) {
            const totalOrders = {{ $total_invoice_count ?? 1 }};
            const dueOrders = {{ ($total_sale_due > 0 ? 1 : 0) }};
            const completedOrders = Math.max(1, totalOrders - dueOrders);

            new Chart(donutCanvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Completed Sales', 'Due / Pending', 'Returns'],
                    datasets: [{
                        data: [completedOrders, dueOrders, {{ $total_return_amount > 0 ? 1 : 0 }}],
                        backgroundColor: ['#10B981', '#F59E0B', '#EF4444'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '72%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 10,
                            cornerRadius: 8
                        }
                    }
                }
            });
        }

        // 3. Sales Revenue Trend Line Chart
        const trendCanvas = document.getElementById('revenueTrendChart');
        if (trendCanvas) {
            const ctx = trendCanvas.getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 250);
            gradient.addColorStop(0, 'rgba(16, 185, 129, 0.25)');
            gradient.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Sales Revenue',
                        data: monthlySalesData,
                        borderColor: '#10B981',
                        borderWidth: 3,
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#10B981',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 12,
                            titleFont: { size: 13, weight: 'bold' },
                            bodyFont: { size: 12 },
                            cornerRadius: 8,
                            callbacks: {
                                label: function(c) {
                                    return 'Revenue: ৳' + Number(c.raw || 0).toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { size: 10, weight: 'bold' }, color: '#94a3b8' }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(226, 232, 240, 0.6)', drawBorder: false },
                            ticks: {
                                font: { size: 10, weight: 'bold' },
                                color: '#94a3b8',
                                callback: function(val) {
                                    return val >= 1000 ? '৳' + (val / 1000) + 'k' : '৳' + val;
                                }
                            }
                        }
                    }
                }
            });
        }
    });

    $(document).ready(function() {
        // Handle filter button clicks (AJAX Preservation)
        $('#filterNav .filter-nav-btn').click(function(e) {
            e.preventDefault(); 
            $('#filterNav .filter-nav-btn').removeClass('active');
            $(this).addClass('active');

            const filterTranslations = {
                'Today': "{{ __('Today') }}",
                'Yesterday': "{{ __('Yesterday') }}",
                'This-week': "{{ __('This Week') }}",
                'This-month': "{{ __('This Month') }}",
                'This-year': "{{ __('This Year') }}"
            };
            let selectedFilter = $(this).data('filter');
            $('.filterName').text(filterTranslations[selectedFilter] || selectedFilter);

            $.ajax({
                url: "{{ route('dashboard.filter') }}", 
                type: "GET",
                data: {
                    filter: selectedFilter
                },
                success: function(response) {
                    $('#saleAmount').text(Number(response.sale || 0).toLocaleString());
                    $('#purchaseAmount').text(Number(response.purchase || 0).toLocaleString());
                    $('#expenseAmount').text(Number(response.expense || 0).toLocaleString());
                    $('#profitAmount').text(Number(response.profit || 0).toLocaleString());
                },
                error: function(xhr) {
                    console.error('Filter error:', xhr);
                }
            });
        });

        // Open Sales Summary Report directly in a new page/tab
        $('#btnGenCustomSummary').click(function() {
            const sDate = $('#dashStartDate').val();
            const eDate = $('#dashEndDate').val();
            if(!sDate || !eDate) {
                alert('দয়া করে তারিখ নির্বাচন করুন!');
                return;
            }
            const printUrl = `{{ route('dashboard.product-sales-summary.print') }}?start_date=${encodeURIComponent(sDate)}&end_date=${encodeURIComponent(eDate)}`;
            window.open(printUrl, '_blank');
        });
    });
</script>
@endpush
