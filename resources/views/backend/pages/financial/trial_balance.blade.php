@extends('backend.layouts.master')
@section('section-title', __('Financial Statements'))
@section('page-title', __('Trial Balance'))

@push('css')
<style>
    .fin-filter-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    }
    .dark-theme .fin-filter-card {
        background: #1e293b;
        border-color: #334155;
    }
    .fin-pill-btn {
        padding: 4px 11px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #475569;
        transition: all 0.15s ease;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 38px;
    }
    .fin-pill-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
        border-color: #94a3b8;
    }
    .fin-pill-btn.active {
        background: var(--theme-color, #872c00) !important;
        color: #ffffff !important;
        border-color: var(--theme-color, #872c00) !important;
        box-shadow: 0 2px 8px rgba(135, 44, 0, 0.25) !important;
    }
    .dark-theme .fin-pill-btn {
        background: #0f172a;
        border-color: #334155;
        color: #cbd5e1;
    }
    .dark-theme .fin-pill-btn.active {
        background: var(--theme-color, #872c00) !important;
        color: #ffffff !important;
        border-color: var(--theme-color, #872c00) !important;
    }
    .trial-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .trial-table thead th {
        background: #f1f5f9;
        color: #334155;
        font-weight: 700;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 16px;
        border-bottom: 2px solid #cbd5e1;
    }
    .dark-theme .trial-table thead th {
        background: #0f172a;
        color: #94a3b8;
        border-color: #334155;
    }
    .trial-table tbody td {
        padding: 11px 16px;
        font-size: 13.5px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .dark-theme .trial-table tbody td {
        border-color: #334155;
    }
    .trial-total-row td {
        background: #f8fafc;
        font-weight: 900;
        font-size: 15px;
        padding: 14px 16px;
        border-top: 2px solid #334155;
        border-bottom: 4px double #334155;
    }
    .dark-theme .trial-total-row td {
        background: #0f172a;
        border-color: #64748b;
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
<div class="row">
    <div class="col-12">
        <!-- Filter Header Box -->
        <div class="card fin-filter-card mb-3" id="h-hide">
            <div class="card-body p-3">
                <form action="{{ route('financial.trial-balance') }}" method="GET">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div class="d-flex flex-wrap align-items-center gap-1.5">
                            <a href="{{ route('financial.trial-balance', ['quick_filter' => '1d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['1d', 'today']) ? 'active' : '' }}">1D</a>
                            <a href="{{ route('financial.trial-balance', ['quick_filter' => '2d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['2d', 'yesterday']) ? 'active' : '' }}">2D</a>
                            <a href="{{ route('financial.trial-balance', ['quick_filter' => '7d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['7d', 'this_week']) ? 'active' : '' }}">7D</a>
                            <a href="{{ route('financial.trial-balance', ['quick_filter' => '30d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['30d', 'this_month']) ? 'active' : '' }}">30D</a>
                            <a href="{{ route('financial.trial-balance', ['quick_filter' => '90d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['90d', 'this_quarter']) ? 'active' : '' }}">90D</a>
                            <a href="{{ route('financial.trial-balance', ['quick_filter' => '365d', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['365d', 'this_year']) ? 'active' : '' }}">365D</a>
                            <a href="{{ route('financial.trial-balance', ['quick_filter' => 'all', 'branch_id' => $branchId]) }}" class="fin-pill-btn {{ in_array($quickFilter, ['all', 'all_time']) ? 'active' : '' }}">All</a>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-lg font-weight-bold" onclick="window.print()">
                                <i class="feather icon-printer mr-1"></i> {{ __('Print Trial Balance') }}
                            </button>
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
                            
                            <a href="{{ route('financial.trial-balance') }}" class="btn btn-light btn-sm flex-fill font-weight-bold">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Audit Balancing Banner -->
        <div class="card fin-filter-card mb-3 {{ $isBalanced ? 'border-success' : 'border-warning' }}">
            <div class="card-body p-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center {{ $isBalanced ? 'bg-success text-white' : 'bg-warning text-dark' }}" style="width: 44px; height: 44px; font-size: 20px;">
                        <i class="feather {{ $isBalanced ? 'icon-check-circle' : 'icon-alert-triangle' }}"></i>
                    </div>
                    <div>
                        <h6 class="font-weight-bold mb-0 {{ $isBalanced ? 'text-success' : 'text-warning' }}">
                            {{ $isBalanced ? __('Trial Balance is Balanced (Debits = Credits)') : __('Trial Balance Discrepancy Detected') }}
                        </h6>
                        <p class="text-muted small mb-0">
                            {{ $isBalanced ? __('Double-entry accounting verification passed. Total debits perfectly equal total credits.') : __('Variance difference of ' . number_format($difference, 2) . ' detected.') }}
                        </p>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-4">
                    <div class="text-right">
                        <div class="text-xs text-muted font-weight-bold uppercase">{{ __('Total Debits') }}</div>
                        <div class="h5 font-weight-bold text-slate-800 mb-0">{{ number_format($totalDebit, 2) }} <span class="text-xs">{{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}</span></div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs text-muted font-weight-bold uppercase">{{ __('Total Credits') }}</div>
                        <div class="h5 font-weight-bold text-slate-800 mb-0">{{ number_format($totalCredit, 2) }} <span class="text-xs">{{ empty(get_setting('com_currency')) ? 'Tk' : get_setting('com_currency') }}</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Trial Balance Master Table -->
        <div class="card fin-filter-card">
            <div class="print-header p-4 text-center border-bottom">
                <h2 class="font-weight-bold mb-1">{{ get_setting('com_name') ?? 'Business Name' }}</h2>
                @if(get_setting('com_address') || get_setting('com_phone'))
                    <p class="mb-1 text-muted small">{{ get_setting('com_address') }}{{ get_setting('com_phone') ? ' | 📞 ' . get_setting('com_phone') : '' }}</p>
                @endif
                <h4 class="font-weight-bold text-muted mb-1">{{ __('Trial Balance Ledger Statement') }}</h4>
                <p class="mb-0 text-muted">{{ __('As of: ') }} {{ date('d M Y', strtotime($endDate)) }}</p>
            </div>

            <div class="card-header bg-transparent py-2.5 px-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" id="h-hide">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h5 class="font-weight-bold mb-0 text-slate-800" style="font-size: 15px;">{{ __('Trial Balance Sheet') }}</h5>
                    <span class="badge badge-light px-2.5 py-1 font-weight-bold text-muted border" style="font-size: 11px;">
                        {{ __('As of:') }} {{ date('d M Y', strtotime($endDate)) }}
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
                                <th style="width: 110px;">{{ __('Code') }}</th>
                                <th>{{ __('Account Title') }}</th>
                                <th style="width: 140px;">{{ __('Type') }}</th>
                                <th style="width: 190px;" class="text-right">{{ __('Debit (Tk)') }}</th>
                                <th style="width: 190px;" class="text-right">{{ __('Credit (Tk)') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rows as $row)
                            @if($row['debit'] > 0 || $row['credit'] > 0)
                            <tr>
                                <td>
                                    <span class="font-weight-bold text-indigo-600 font-monospace">{{ $row['code'] }}</span>
                                </td>
                                <td>
                                    <div class="font-weight-bold text-slate-800">{{ $row['name'] }}</div>
                                </td>
                                <td>
                                    <span class="badge badge-light px-2 py-1 font-weight-semibold">{{ $row['type'] }}</span>
                                </td>
                                <td class="text-right">
                                    @if($row['debit'] > 0)
                                        <span class="font-weight-bold text-slate-900">{{ number_format($row['debit'], 2) }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    @if($row['credit'] > 0)
                                        <span class="font-weight-bold text-slate-900">{{ number_format($row['credit'], 2) }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @endif
                            @endforeach
                            <!-- Total Row -->
                            <tr class="trial-total-row">
                                <td colspan="3" class="text-right text-uppercase font-weight-bold">{{ __('Total Balances:') }}</td>
                                <td class="text-right font-weight-bold text-indigo-700" style="font-size: 16px;">
                                    {{ number_format($totalDebit, 2) }}
                                </td>
                                <td class="text-right font-weight-bold text-indigo-700" style="font-size: 16px;">
                                    {{ number_format($totalCredit, 2) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
