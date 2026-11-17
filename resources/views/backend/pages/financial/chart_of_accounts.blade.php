@extends('backend.layouts.master')
@section('section-title', __('Financial Statements'))
@section('page-title', __('Chart of Accounts'))

@push('css')
<style>
    /* ═══════════════════════════════════════════════════════════
       FINTECH CORPORATE BANKING SUITE - CHART OF ACCOUNTS (COA)
       ═══════════════════════════════════════════════════════════ */
    .fin-hero-banner {
        background: linear-gradient(135deg, #0b132b 0%, #1c2541 55%, #1e1b4b 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
        box-shadow: 0 10px 30px rgba(11, 19, 43, 0.18);
        position: relative;
        overflow: hidden;
    }
    .fin-hero-banner::after {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 220px;
        height: 220px;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.25) 0%, rgba(99, 102, 241, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .fin-hero-title {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.3px;
        color: #ffffff;
        margin-bottom: 6px;
    }
    .fin-hero-sub {
        font-size: 13px;
        color: #cbd5e1;
        margin-bottom: 0;
        max-width: 680px;
    }
    .fin-filter-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    }
    .dark-theme .fin-filter-card {
        background: #1e293b;
        border-color: #334155;
    }
    .fin-pill-btn {
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #475569;
        transition: all 0.2s ease;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 44px;
    }
    .fin-pill-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
        border-color: #94a3b8;
    }
    .fin-pill-btn.active {
        background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%) !important;
        color: #ffffff !important;
        border-color: #4338ca !important;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3) !important;
    }
    .dark-theme .fin-pill-btn {
        background: #0f172a;
        border-color: #334155;
        color: #cbd5e1;
    }
    .dark-theme .fin-pill-btn.active {
        background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%) !important;
        color: #ffffff !important;
        border-color: #4338ca !important;
    }

    /* 5-Pillar Accounting Metric Cards */
    .pillar-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.03);
        position: relative;
        overflow: hidden;
        transition: all 0.2s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .pillar-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    }
    .dark-theme .pillar-card {
        background: #1e293b;
        border-color: #334155;
    }
    .pillar-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
    }
    .pillar-card-1::before { background: linear-gradient(180deg, #3b82f6 0%, #1d4ed8 100%); }
    .pillar-card-2::before { background: linear-gradient(180deg, #ef4444 0%, #b91c1c 100%); }
    .pillar-card-3::before { background: linear-gradient(180deg, #f59e0b 0%, #b45309 100%); }
    .pillar-card-4::before { background: linear-gradient(180deg, #10b981 0%, #047857 100%); }
    .pillar-card-5::before { background: linear-gradient(180deg, #8b5cf6 0%, #6d28d9 100%); }

    .pillar-label {
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 8px;
    }
    .pillar-val {
        font-size: 20px;
        font-weight: 800;
        letter-spacing: -0.3px;
        line-height: 1.2;
    }
    .pillar-sub {
        font-size: 11.5px;
        color: #94a3b8;
        margin-top: 6px;
    }

    /* Mobile Compact 2-Column Responsive Grid */
    @media (max-width: 767.98px) {
        .pillar-grid-container {
            display: grid !important;
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 8px !important;
            margin-bottom: 16px !important;
        }
        .pillar-grid-container > [class*="col-"] {
            width: 100% !important;
            max-width: 100% !important;
            flex: none !important;
            padding: 0 !important;
            margin-bottom: 0 !important;
        }
        .pillar-grid-container > [class*="col-"]:nth-child(5) {
            grid-column: span 2 !important;
        }
        .pillar-card {
            padding: 10px 12px !important;
            border-radius: 12px !important;
            min-height: 82px !important;
        }
        .pillar-card::before {
            width: 4px !important;
        }
        .pillar-label {
            font-size: 10px !important;
            font-weight: 800 !important;
            letter-spacing: 0.2px !important;
            margin-bottom: 4px !important;
        }
        .pillar-label i {
            font-size: 12px !important;
        }
        .pillar-val {
            font-size: 15px !important;
            line-height: 1.15 !important;
        }
        .pillar-val span {
            font-size: 9.5px !important;
        }
        .pillar-sub {
            font-size: 9px !important;
            margin-top: 3px !important;
            line-height: 1.2 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
    }

    /* Class Tabs */
    .coa-tab-btn {
        padding: 7px 16px;
        border-radius: 9999px;
        font-size: 12.5px;
        font-weight: 700;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .coa-tab-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .coa-tab-btn.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2);
    }
    .dark-theme .coa-tab-btn {
        background: #0f172a;
        border-color: #334155;
        color: #cbd5e1;
    }
    .dark-theme .coa-tab-btn.active {
        background: #4f46e5;
        border-color: #4f46e5;
        color: #ffffff;
    }

    /* Table */
    .fin-table {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
    }
    .fin-table thead th {
        background: #f8fafc;
        color: #334155;
        font-weight: 800;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 13px 16px;
        border-bottom: 2px solid #e2e8f0;
    }
    .dark-theme .fin-table thead th {
        background: #0f172a;
        color: #94a3b8;
        border-color: #334155;
    }
    .fin-table tbody td {
        padding: 13px 16px;
        font-size: 13.5px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .dark-theme .fin-table tbody td {
        border-color: #334155;
    }
    .fin-table tbody tr:hover td {
        background-color: #f8fafc;
    }
    .dark-theme .fin-table tbody tr:hover td {
        background-color: #1e293b;
    }

    .code-badge {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 12.5px;
        font-weight: 700;
        padding: 3px 8px;
        background: #f1f5f9;
        border-radius: 6px;
        color: #4338ca;
        border: 1px solid #e2e8f0;
    }
    .dark-theme .code-badge {
        background: #0f172a;
        color: #a5b4fc;
        border-color: #334155;
    }

    .type-badge {
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .type-Asset { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
    .type-Liability { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
    .type-Equity { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
    .type-Revenue { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
    .type-Expense { background: #f5f3ff; color: #6d28d9; border: 1px solid #ddd6fe; }

    @media print {
        #h-hide, .app-sidebar, .app-topbar, .footer { display: none !important; }
        .contentbar { padding: 0 !important; margin: 0 !important; }
        .card_style { border: none !important; box-shadow: none !important; }
        .fin-hero-banner { background: #000 !important; color: #000 !important; -webkit-print-color-adjust: exact; }
    }
</style>
@endpush

@section('content')
@php
    $currency = empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency');
    $merchant = function_exists('get_current_merchant_info') ? get_current_merchant_info() : [
        'name' => get_setting('com_name') ?: 'Business Enterprise',
        'address' => get_setting('com_address') ?: '',
        'phone' => get_setting('com_phone') ?: '',
        'email' => get_setting('com_email') ?: '',
    ];
@endphp

<div class="row">
    <div class="col-12">

        <!-- ══ FINTECH HERO BANNER ══ -->
        <div class="fin-hero-banner d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge badge-light text-dark font-weight-bold px-2 py-0.5 rounded-pill" style="font-size: 10.5px;">
                        <i class="feather icon-shield mr-1 text-primary"></i> GAAP / IFRS Standard
                    </span>
                    <span class="badge badge-primary font-weight-bold px-2 py-0.5 rounded-pill" style="font-size: 10.5px;">
                        {{ $merchant['name'] }}
                    </span>
                </div>
                <h1 class="fin-hero-title">{{ __('Corporate Chart of Accounts (COA)') }}</h1>
                <p class="fin-hero-sub">{{ __('Standardized 5-pillar financial ledger directory with live balances, normal balance parity, and audit tracking.') }}</p>
            </div>
            <div class="d-flex align-items-center gap-2" id="h-hide">
                <button type="button" class="btn btn-light btn-sm rounded-lg font-weight-bold shadow-sm" onclick="window.print()">
                    <i class="feather icon-printer mr-1"></i> {{ __('Print Directory') }}
                </button>
            </div>
        </div>

        <!-- ══ FILTER CONTROLS ══ -->
        <div class="card fin-filter-card mb-4" id="h-hide">
            <div class="card-body p-3">
                <form action="{{ route('financial.chart-of-accounts') }}" method="GET">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div class="d-flex flex-wrap align-items-center gap-1.5">
                            <span class="text-xs font-weight-bold text-muted mr-1 uppercase">{{ __('Range:') }}</span>
                            <a href="{{ route('financial.chart-of-accounts', ['quick_filter' => '1d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['1d', 'today']) ? 'active' : '' }}">1D</a>
                            <a href="{{ route('financial.chart-of-accounts', ['quick_filter' => '2d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['2d', 'yesterday']) ? 'active' : '' }}">2D</a>
                            <a href="{{ route('financial.chart-of-accounts', ['quick_filter' => '7d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['7d', 'this_week']) ? 'active' : '' }}">7D</a>
                            <a href="{{ route('financial.chart-of-accounts', ['quick_filter' => '30d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['30d', 'this_month']) ? 'active' : '' }}">30D</a>
                            <a href="{{ route('financial.chart-of-accounts', ['quick_filter' => '90d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['90d', 'this_quarter']) ? 'active' : '' }}">90D</a>
                            <a href="{{ route('financial.chart-of-accounts', ['quick_filter' => '365d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['365d', 'this_year']) ? 'active' : '' }}">365D</a>
                            <a href="{{ route('financial.chart-of-accounts', ['quick_filter' => 'all', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['all', 'all_time']) ? 'active' : '' }}">All</a>
                        </div>
                    </div>

                    <div class="row g-2 align-items-end">
                        <div class="col-md-3 col-6">
                            <label class="small font-weight-bold text-muted mb-1">{{ __('Start Date') }}</label>
                            <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="small font-weight-bold text-muted mb-1">{{ __('End Date') }}</label>
                            <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
                        </div>
                        @if($userBranchId == 1)
                        <div class="col-md-3 col-6">
                            <label class="small font-weight-bold text-muted mb-1">{{ __('Branch') }}</label>
                            <select name="branch_id" class="form-control form-control-sm select2">
                                <option value="">{{ __('All Branches (Consolidated)') }}</option>
                                @foreach($allBranches as $branch)
                                    <option value="{{ $branch->id }}" {{ $branchId == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        <div class="col-md-3 col-6 d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-sm flex-fill font-weight-bold">
                                <i class="feather icon-filter mr-1"></i> {{ __('Apply') }}
                            </button>
                            <a href="{{ route('financial.chart-of-accounts') }}" class="btn btn-light btn-sm flex-fill font-weight-bold">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- ══ 5-PILLAR CORPORATE BENTO CARDS ══ -->
        <div class="row g-3 mb-4 pillar-grid-container">
            <!-- 1. Assets -->
            <div class="col-xl-2 col-md-4 col-sm-6 col-6 mb-2">
                <div class="pillar-card pillar-card-1">
                    <div>
                        <div class="pillar-label">
                            <span>{{ __('1. Assets') }}</span>
                            <i class="feather icon-briefcase text-primary"></i>
                        </div>
                        <div class="pillar-val text-primary">
                            {{ number_format($metrics['totalAssets'], 2) }}
                            <span class="text-xs font-weight-normal text-muted">{{ $currency }}</span>
                        </div>
                    </div>
                    <div class="pillar-sub">{{ __('Liquid + Receivables + Stock') }}</div>
                </div>
            </div>

            <!-- 2. Liabilities -->
            <div class="col-xl-2 col-md-4 col-sm-6 col-6 mb-2">
                <div class="pillar-card pillar-card-2">
                    <div>
                        <div class="pillar-label">
                            <span>{{ __('2. Liabilities') }}</span>
                            <i class="feather icon-alert-circle text-danger"></i>
                        </div>
                        <div class="pillar-val text-danger">
                            {{ number_format($metrics['totalLiabilities'], 2) }}
                            <span class="text-xs font-weight-normal text-muted">{{ $currency }}</span>
                        </div>
                    </div>
                    <div class="pillar-sub">{{ __('Supplier Payables + Taxes') }}</div>
                </div>
            </div>

            <!-- 3. Equity -->
            <div class="col-xl-2 col-md-4 col-sm-6 col-6 mb-2">
                <div class="pillar-card pillar-card-3">
                    <div>
                        <div class="pillar-label">
                            <span>{{ __('3. Equity') }}</span>
                            <i class="feather icon-pie-chart text-warning"></i>
                        </div>
                        <div class="pillar-val text-warning">
                            {{ number_format($metrics['totalEquity'], 2) }}
                            <span class="text-xs font-weight-normal text-muted">{{ $currency }}</span>
                        </div>
                    </div>
                    <div class="pillar-sub">{{ __('Owner Capital + Earnings') }}</div>
                </div>
            </div>

            <!-- 4. Revenue -->
            <div class="col-xl-3 col-md-6 col-sm-6 col-6 mb-2">
                <div class="pillar-card pillar-card-4">
                    <div>
                        <div class="pillar-label">
                            <span>{{ __('4. Net Revenue') }}</span>
                            <i class="feather icon-trending-up text-success"></i>
                        </div>
                        <div class="pillar-val text-success">
                            {{ number_format($metrics['netSales'], 2) }}
                            <span class="text-xs font-weight-normal text-muted">{{ $currency }}</span>
                        </div>
                    </div>
                    <div class="pillar-sub">{{ __('Gross Sales minus Returns') }}</div>
                </div>
            </div>

            <!-- 5. Expenses -->
            <div class="col-xl-3 col-md-6 col-sm-12 col-12 mb-2">
                <div class="pillar-card pillar-card-5">
                    <div>
                        <div class="pillar-label">
                            <span>{{ __('5. Total Outflows') }}</span>
                            <i class="feather icon-trending-down text-purple"></i>
                        </div>
                        <div class="pillar-val" style="color: #7c3aed;">
                            {{ number_format($metrics['totalOperatingExpenses'] + $metrics['totalCogs'], 2) }}
                            <span class="text-xs font-weight-normal text-muted">{{ $currency }}</span>
                        </div>
                    </div>
                    <div class="pillar-sub">{{ __('COGS + Salaries + Operating Costs') }}</div>
                </div>
            </div>
        </div>

        <!-- ══ CHART OF ACCOUNTS MASTER LEDGER ══ -->
        <div class="card fin-filter-card">
            <!-- Header bar with Tab Filters & Export Toolbar -->
            <div class="card-header bg-transparent py-3 px-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3" id="h-hide">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <button type="button" class="coa-tab-btn active" onclick="filterCoaTable('all', this)">
                        {{ __('All Accounts') }} <span class="badge badge-dark ml-1">{{ count($accounts) }}</span>
                    </button>
                    <button type="button" class="coa-tab-btn" onclick="filterCoaTable('Asset', this)">
                        {{ __('Assets') }}
                    </button>
                    <button type="button" class="coa-tab-btn" onclick="filterCoaTable('Liability', this)">
                        {{ __('Liabilities') }}
                    </button>
                    <button type="button" class="coa-tab-btn" onclick="filterCoaTable('Equity', this)">
                        {{ __('Equity') }}
                    </button>
                    <button type="button" class="coa-tab-btn" onclick="filterCoaTable('Revenue', this)">
                        {{ __('Revenue') }}
                    </button>
                    <button type="button" class="coa-tab-btn" onclick="filterCoaTable('Expense', this)">
                        {{ __('Expenses') }}
                    </button>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge badge-light px-2.5 py-1.5 font-weight-bold text-muted border mr-2" style="font-size: 11px;">
                        <i class="feather icon-calendar mr-1"></i> {{ date('d M Y', strtotime($startDate)) }} - {{ date('d M Y', strtotime($endDate)) }}
                    </span>
                    @include('backend.layouts.includes.report-export-toolbar')
                </div>
            </div>

            <!-- Table -->
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table fin-table mb-0" id="coaMasterTable">
                        <thead>
                            <tr>
                                <th style="width: 110px;">{{ __('GL Code') }}</th>
                                <th>{{ __('Account Name & Ledger Description') }}</th>
                                <th style="width: 140px;">{{ __('Class Type') }}</th>
                                <th style="width: 170px;">{{ __('GAAP Category') }}</th>
                                <th style="width: 140px;" class="text-center">{{ __('Normal Balance') }}</th>
                                <th style="width: 200px;" class="text-right">{{ __('Current Balance') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($accounts as $acc)
                            <tr class="coa-row" data-type="{{ $acc['type'] }}">
                                <td>
                                    <span class="code-badge">{{ $acc['code'] }}</span>
                                </td>
                                <td>
                                    <div class="font-weight-bold text-dark" style="font-size: 14px;">{{ $acc['name'] }}</div>
                                    <div class="text-xs text-muted">{{ $acc['notes'] }}</div>
                                </td>
                                <td>
                                    <span class="type-badge type-{{ $acc['type'] }}">
                                        {{ $acc['type'] }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-xs font-weight-bold text-muted text-uppercase">{{ $acc['category'] }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $acc['normal_balance'] == 'Debit' ? 'badge-primary' : 'badge-secondary' }} px-2.5 py-1 font-weight-bold text-uppercase" style="font-size: 11px;">
                                        {{ $acc['normal_balance'] }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <span class="font-weight-bold {{ $acc['balance'] < 0 ? 'text-danger' : 'text-dark' }}" style="font-size: 15px;">
                                        {{ number_format($acc['balance'], 2) }}
                                    </span>
                                    <span class="text-xs font-weight-bold text-muted ml-1">{{ $currency }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('js')
<script>
    function filterCoaTable(type, btn) {
        document.querySelectorAll('.coa-tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const rows = document.querySelectorAll('#coaMasterTable tbody tr.coa-row');
        rows.forEach(row => {
            if (type === 'all' || row.dataset.type === type) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>
@endpush
