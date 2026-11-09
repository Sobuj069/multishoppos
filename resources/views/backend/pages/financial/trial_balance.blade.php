@extends('backend.layouts.master')
@section('section-title', __('Financial Statements'))
@section('page-title', __('Trial Balance'))

@push('css')
<style>
    /* ═══════════════════════════════════════════════════════════
       FINTECH CORPORATE BANKING SUITE - TRIAL BALANCE LEDGER
       ═══════════════════════════════════════════════════════════ */
    .tb-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #312e81 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.2);
        position: relative;
        overflow: hidden;
    }
    .tb-hero-banner::after {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 220px;
        height: 220px;
        background: radial-gradient(circle, rgba(129, 140, 248, 0.25) 0%, rgba(129, 140, 248, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .tb-hero-title {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.3px;
        color: #ffffff;
        margin-bottom: 6px;
    }
    .tb-hero-sub {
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

    /* Equilibrium Card */
    .audit-seal-card {
        border-radius: 14px;
        padding: 20px 24px;
        border: 1.5px solid #10b981;
        background: linear-gradient(135deg, #ecfdf5 0%, #ffffff 100%);
        box-shadow: 0 4px 16px rgba(16, 185, 129, 0.1);
    }
    .audit-seal-card.unbalanced {
        border-color: #f59e0b;
        background: linear-gradient(135deg, #fffbeb 0%, #ffffff 100%);
        box-shadow: 0 4px 16px rgba(245, 158, 11, 0.1);
    }
    .dark-theme .audit-seal-card {
        background: #064e3b;
        border-color: #059669;
    }
    .dark-theme .audit-seal-card.unbalanced {
        background: #78350f;
        border-color: #d97706;
    }

    /* Trial Balance Table */
    .trial-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .trial-table thead th {
        background: #f8fafc;
        color: #334155;
        font-weight: 800;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 13px 18px;
        border-bottom: 2px solid #e2e8f0;
    }
    .dark-theme .trial-table thead th {
        background: #0f172a;
        color: #94a3b8;
        border-color: #334155;
    }
    .trial-table tbody td {
        padding: 12px 18px;
        font-size: 13.5px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .dark-theme .trial-table tbody td {
        border-color: #334155;
    }
    .trial-table tbody tr:hover td {
        background-color: #f8fafc;
    }
    .dark-theme .trial-table tbody tr:hover td {
        background-color: #1e293b;
    }

    .trial-total-row td {
        background: #f8fafc;
        font-weight: 900;
        font-size: 16px;
        padding: 16px 18px;
        border-top: 2.5px solid #1e293b;
        border-bottom: 4px double #1e293b;
    }
    .dark-theme .trial-total-row td {
        background: #0f172a;
        border-color: #94a3b8;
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

    @media print {
        #h-hide, .app-sidebar, .app-topbar, .footer { display: none !important; }
        .contentbar { padding: 0 !important; margin: 0 !important; }
        .card_style { border: none !important; box-shadow: none !important; }
        .print-header { display: block !important; }
    }
    .print-header { display: none; }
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
        <div class="tb-hero-banner d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge badge-light text-dark font-weight-bold px-2 py-0.5 rounded-pill" style="font-size: 10.5px;">
                        <i class="feather icon-check-circle mr-1 text-success"></i> Double-Entry Verification
                    </span>
                    <span class="badge badge-primary font-weight-bold px-2 py-0.5 rounded-pill" style="font-size: 10.5px;">
                        {{ $merchant['name'] }}
                    </span>
                </div>
                <h1 class="tb-hero-title">{{ __('General Ledger Trial Balance (রেওয়ামিল)') }}</h1>
                <p class="tb-hero-sub">{{ __('Mathematical equilibrium audit ensuring total cumulative debit balances equal total cumulative credit balances.') }}</p>
            </div>
            <div class="d-flex align-items-center gap-2" id="h-hide">
                <button type="button" class="btn btn-light btn-sm rounded-lg font-weight-bold shadow-sm" onclick="window.print()">
                    <i class="feather icon-printer mr-1"></i> {{ __('Print Trial Balance') }}
                </button>
            </div>
        </div>

        <!-- ══ FILTER CONTROLS ══ -->
        <div class="card fin-filter-card mb-4" id="h-hide">
            <div class="card-body p-3">
                <form action="{{ route('financial.trial-balance') }}" method="GET">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div class="d-flex flex-wrap align-items-center gap-1.5">
                            <span class="text-xs font-weight-bold text-muted mr-1 uppercase">{{ __('Range:') }}</span>
                            <a href="{{ route('financial.trial-balance', ['quick_filter' => '1d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['1d', 'today']) ? 'active' : '' }}">1D</a>
                            <a href="{{ route('financial.trial-balance', ['quick_filter' => '2d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['2d', 'yesterday']) ? 'active' : '' }}">2D</a>
                            <a href="{{ route('financial.trial-balance', ['quick_filter' => '7d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['7d', 'this_week']) ? 'active' : '' }}">7D</a>
                            <a href="{{ route('financial.trial-balance', ['quick_filter' => '30d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['30d', 'this_month']) ? 'active' : '' }}">30D</a>
                            <a href="{{ route('financial.trial-balance', ['quick_filter' => '90d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['90d', 'this_quarter']) ? 'active' : '' }}">90D</a>
                            <a href="{{ route('financial.trial-balance', ['quick_filter' => '365d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['365d', 'this_year']) ? 'active' : '' }}">365D</a>
                            <a href="{{ route('financial.trial-balance', ['quick_filter' => 'all', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['all', 'all_time']) ? 'active' : '' }}">All</a>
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
                            <a href="{{ route('financial.trial-balance') }}" class="btn btn-light btn-sm flex-fill font-weight-bold">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- ══ AUDIT EQUILIBRIUM SEAL CARD ══ -->
        <div class="audit-seal-card {{ $isBalanced ? '' : 'unbalanced' }} mb-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center {{ $isBalanced ? 'bg-success text-white' : 'bg-warning text-dark' }}" style="width: 52px; height: 52px; font-size: 24px; flex-shrink: 0;">
                        <i class="feather {{ $isBalanced ? 'icon-check-circle' : 'icon-alert-triangle' }}"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h5 class="font-weight-bold mb-0 {{ $isBalanced ? 'text-success' : 'text-warning' }}">
                                {{ $isBalanced ? __('Audit Verified: Double-Entry Equilibrium Perfect') : __('Trial Balance Discrepancy Variance Detected') }}
                            </h5>
                            <span class="badge {{ $isBalanced ? 'badge-success' : 'badge-warning' }} px-2 py-0.5" style="font-size: 10.5px;">
                                {{ $isBalanced ? '100% Balanced' : 'Variance: ' . number_format($difference, 2) . ' ' . $currency }}
                            </span>
                        </div>
                        <p class="text-muted small mb-0 mt-1">
                            {{ $isBalanced ? __('Total Debits mathematically equate to Total Credits. General ledger integrity is intact.') : __('A variance difference of ' . number_format($difference, 2) . ' was found between debits and credits.') }}
                        </p>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-4">
                    <div class="text-right">
                        <div class="text-xs text-muted font-weight-bold uppercase">{{ __('Total Debits (ডেবিট)') }}</div>
                        <div class="h5 font-weight-bold text-dark mb-0">
                            {{ number_format($totalDebit, 2) }}
                            <span class="text-xs font-weight-normal text-muted">{{ $currency }}</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs text-muted font-weight-bold uppercase">{{ __('Total Credits (ক্রেডিট)') }}</div>
                        <div class="h5 font-weight-bold text-dark mb-0">
                            {{ number_format($totalCredit, 2) }}
                            <span class="text-xs font-weight-normal text-muted">{{ $currency }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ══ TRIAL BALANCE MASTER TABLE ══ -->
        <div class="card fin-filter-card">
            <!-- Print Header -->
            <div class="print-header p-4 text-center border-bottom">
                <h2 class="font-weight-bold mb-1">{{ $merchant['name'] }}</h2>
                @if($merchant['address'] || $merchant['phone'])
                    <p class="mb-1 text-muted small">{{ $merchant['address'] }}{{ $merchant['phone'] ? ' | 📞 ' . $merchant['phone'] : '' }}</p>
                @endif
                <h4 class="font-weight-bold text-muted mb-1">{{ __('General Ledger Trial Balance Statement') }}</h4>
                <p class="mb-0 text-muted">{{ __('As of: ') }} {{ date('d M Y', strtotime($endDate)) }}</p>
            </div>

            <!-- Screen Header -->
            <div class="card-header bg-transparent py-3 px-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3" id="h-hide">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h5 class="font-weight-bold mb-0 text-dark" style="font-size: 15px;">{{ __('Trial Balance Ledger') }}</h5>
                    <span class="badge badge-light px-2.5 py-1 font-weight-bold text-muted border" style="font-size: 11px;">
                        <i class="feather icon-calendar mr-1"></i> {{ __('As of:') }} {{ date('d M Y', strtotime($endDate)) }}
                    </span>
                </div>
                <div class="d-flex align-items-center">
                    @include('backend.layouts.includes.report-export-toolbar')
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table trial-table mb-0">
                        <thead>
                            <tr>
                                <th style="width: 110px;">{{ __('GL Code') }}</th>
                                <th>{{ __('General Ledger Account Title') }}</th>
                                <th style="width: 150px;">{{ __('Class Type') }}</th>
                                <th style="width: 220px;" class="text-right">{{ __('Debit Balance (' . $currency . ')') }}</th>
                                <th style="width: 220px;" class="text-right">{{ __('Credit Balance (' . $currency . ')') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rows as $row)
                            @if($row['debit'] > 0 || $row['credit'] > 0)
                            <tr>
                                <td>
                                    <span class="code-badge">{{ $row['code'] }}</span>
                                </td>
                                <td>
                                    <div class="font-weight-bold text-dark">{{ $row['name'] }}</div>
                                </td>
                                <td>
                                    <span class="badge badge-light px-2.5 py-1 font-weight-bold text-muted border text-uppercase" style="font-size: 11px;">
                                        {{ $row['type'] }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    @if($row['debit'] > 0)
                                        <span class="font-weight-bold text-dark">{{ number_format($row['debit'], 2) }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    @if($row['credit'] > 0)
                                        <span class="font-weight-bold text-dark">{{ number_format($row['credit'], 2) }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @endif
                            @endforeach

                            <!-- Grand Total Equilibrium Row -->
                            <tr class="trial-total-row">
                                <td colspan="3" class="text-right text-uppercase font-weight-bold">
                                    <i class="feather icon-check mr-1 text-success"></i> {{ __('Total Ledger Balances:') }}
                                </td>
                                <td class="text-right font-weight-bold text-primary" style="font-size: 16px;">
                                    {{ number_format($totalDebit, 2) }}
                                </td>
                                <td class="text-right font-weight-bold text-primary" style="font-size: 16px;">
                                    {{ number_format($totalCredit, 2) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Signature Footer -->
            <div class="card-footer bg-white p-4 border-top">
                <div class="row pt-4 text-center">
                    <div class="col-4">
                        <div style="border-top: 1px dashed #94a3b8; width: 80%; margin: 0 auto; padding-top: 6px;">
                            <span class="font-weight-bold text-dark small">{{ __('Prepared By (Accountant)') }}</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div style="border-top: 1px dashed #94a3b8; width: 80%; margin: 0 auto; padding-top: 6px;">
                            <span class="font-weight-bold text-dark small">{{ __('Verified By (Internal Auditor)') }}</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div style="border-top: 1px dashed #94a3b8; width: 80%; margin: 0 auto; padding-top: 6px;">
                            <span class="font-weight-bold text-dark small">{{ __('Approved By (Chief Financial Officer)') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
