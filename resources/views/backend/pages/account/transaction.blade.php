@extends('backend.layouts.master')
@section('section-title', __('Account'))
@section('page-title', __('Bank Passbook & Transaction Statement'))

@push('css')
<style>
    .statement-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
        border-radius: 16px;
        padding: 24px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.25);
    }
    .statement-filter-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        padding: 20px;
        margin-bottom: 24px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }
    .statement-table-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        overflow: hidden;
    }
    .statement-table thead th {
        background: #0f172a;
        color: #ffffff;
        font-weight: 700;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 16px;
        border: none;
    }
    .statement-table tbody td {
        padding: 12px 16px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
    }
    .kpi-stat-box {
        background: #f8fafc;
        border-radius: 12px;
        padding: 14px 18px;
        border: 1px solid #e2e8f0;
    }
</style>
@endpush

@section('content')
@php
    $currency = get_setting('com_currency') ?: '৳';
@endphp

{{-- ═══════════════════════════════════════════════════════
     HERO STATEMENT BANNER
     ═══════════════════════════════════════════════════════ --}}
<div class="statement-hero-banner">
    <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 16px;">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge badge-pill badge-primary px-3 py-1 font-weight-bold" style="background: rgba(99, 102, 241, 0.35); border: 1px solid rgba(165, 180, 252, 0.4);">
                    <i class="feather icon-book-open mr-1"></i> {{ __('Official Bank Ledger') }}
                </span>
                <span class="text-white-50 small">| {{ __('Passbook & Audit Trail') }}</span>
            </div>
            <h3 class="m-0 font-weight-extrabold text-white" style="letter-spacing: -0.5px;">
                {{ __('Account Transaction History & Passbook') }}
            </h3>
        </div>
        <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
            <a href="{{ route('bank-account.index') }}" class="btn btn-outline-light font-weight-bold">
                <i class="feather icon-credit-card mr-1"></i> {{ __('All Accounts') }}
            </a>
            <a href="{{ route('deposit-create') }}" class="btn btn-success font-weight-bold shadow-sm">
                <i class="feather icon-arrow-down-left mr-1"></i> {{ __('Deposit') }}
            </a>
            <a href="{{ route('withdraw-create') }}" class="btn btn-warning font-weight-bold shadow-sm text-dark">
                <i class="feather icon-arrow-up-right mr-1"></i> {{ __('Withdraw') }}
            </a>
            <button type="button" class="btn btn-light font-weight-bold shadow-sm" onclick="window.print()">
                <i class="feather icon-printer mr-1"></i> {{ __('Print Statement') }}
            </button>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════
     FILTER BAR
     ═══════════════════════════════════════════════════════ --}}
<div class="statement-filter-card">
    <form action="{{ route('transaction-history') }}" method="GET">
        <div class="row align-items-end">
            {{-- Start Date --}}
            <div class="col-md-3 form-group mb-2">
                <label class="form-label font-weight-bold small text-muted text-uppercase">{{ __('Start Date') }}</label>
                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') ?: ($sdate ?? '') }}">
            </div>

            {{-- End Date --}}
            <div class="col-md-3 form-group mb-2">
                <label class="form-label font-weight-bold small text-muted text-uppercase">{{ __('End Date') }}</label>
                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') ?: ($edate ?? '') }}">
            </div>

            {{-- Filter by Bank Account --}}
            <div class="col-md-3 form-group mb-2">
                <label class="form-label font-weight-bold small text-muted text-uppercase">{{ __('Bank Account') }}</label>
                <select name="bank_id" class="form-control form-control-sm select2">
                    <option value="">{{ __('All Accounts & Vaults') }}</option>
                    @if(isset($all_bank_accounts))
                        @foreach($all_bank_accounts as $ba)
                            <option value="{{ $ba->id }}" {{ request('bank_id') == $ba->id ? 'selected' : '' }}>
                                {{ $ba->bank_name }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>

            {{-- Filter by Type --}}
            <div class="col-md-3 form-group mb-2">
                <label class="form-label font-weight-bold small text-muted text-uppercase">{{ __('Transaction Type') }}</label>
                <select name="trans_type" class="form-control form-control-sm select2">
                    <option value="">{{ __('All Transaction Types') }}</option>
                    <option value="deposit" {{ request('trans_type') == 'deposit' ? 'selected' : '' }}>{{ __('Deposit / Inflow (+)') }}</option>
                    <option value="withdraw" {{ request('trans_type') == 'withdraw' ? 'selected' : '' }}>{{ __('Withdrawal / Outflow (-)') }}</option>
                    <option value="transfer" {{ request('trans_type') == 'transfer' ? 'selected' : '' }}>{{ __('Inter-Account Transfer (⇄)') }}</option>
                </select>
            </div>

            {{-- Submit / Reset --}}
            <div class="col-12 mt-2 d-flex justify-content-end align-items-center gap-2">
                <a href="{{ route('transaction-history') }}" class="btn btn-sm btn-light border font-weight-bold mr-2">
                    <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                </a>
                <button type="submit" class="btn btn-sm btn-primary font-weight-bold px-4 shadow-sm">
                    <i class="feather icon-filter mr-1"></i> {{ __('Filter Ledger') }}
                </button>
            </div>
        </div>
    </form>
</div>

{{-- ═══════════════════════════════════════════════════════
     FLOW SUMMARY KPI BOXES
     ═══════════════════════════════════════════════════════ --}}
<div class="row mb-3">
    <div class="col-md-4 mb-2">
        <div class="kpi-stat-box border-left border-success" style="border-left-width: 4px !important;">
            <span class="small font-weight-bold text-muted text-uppercase">{{ __('Total Filtered Deposits') }}</span>
            <div class="font-weight-extrabold text-success font-mono" style="font-size: 20px;">
                +{{ number_format($totalDepositSum ?? 0, 2) }} {{ $currency }}
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-2">
        <div class="kpi-stat-box border-left border-danger" style="border-left-width: 4px !important;">
            <span class="small font-weight-bold text-muted text-uppercase">{{ __('Total Filtered Withdrawals') }}</span>
            <div class="font-weight-extrabold text-danger font-mono" style="font-size: 20px;">
                -{{ number_format($totalWithdrawSum ?? 0, 2) }} {{ $currency }}
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-2">
        <div class="kpi-stat-box border-left border-info" style="border-left-width: 4px !important;">
            <span class="small font-weight-bold text-muted text-uppercase">{{ __('Total Filtered Transfers') }}</span>
            <div class="font-weight-extrabold text-info font-mono" style="font-size: 20px;">
                {{ number_format($totalTransferSum ?? 0, 2) }} {{ $currency }}
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════
     STATEMENT PASSBOOK TABLE
     ═══════════════════════════════════════════════════════ --}}
<div class="statement-table-card mb-4">
    <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-dark">
            <i class="feather icon-file-text mr-1 text-primary"></i>
            {{ __('Bank Passbook Records') }}
        </h6>
        <span class="badge badge-light border text-muted px-2.5 py-1">
            {{ $bank_transactions->total() }} {{ __('Transactions Recorded') }}
        </span>
    </div>

    <div class="table-responsive">
        <table class="table statement-table mb-0">
            <thead>
                <tr>
                    <th style="width: 45px; text-align: center;">#</th>
                    <th>{{ __('Date') }}</th>
                    <th>{{ __('Branch') }}</th>
                    <th>{{ __('Account / Channel') }}</th>
                    <th>{{ __('Type & Narration') }}</th>
                    <th style="text-align: right;">{{ __('Inflow / Credit (+)') }}</th>
                    <th style="text-align: right;">{{ __('Outflow / Debit (-)') }}</th>
                    <th style="text-align: center;">{{ __('Authorized By') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bank_transactions as $index => $tx)
                    @php
                        $isDeposit = ($tx->trans_type == 'deposit' || $tx->trans_type == 'invoice' || $tx->trans_type == 'duepay');
                        $isWithdraw = ($tx->trans_type == 'withdraw' || $tx->trans_type == 'purchase' || $tx->trans_type == 'expense' || $tx->trans_type == 'supplier_pay');
                        $isTransfer = ($tx->trans_type == 'transfer');
                    @endphp
                    <tr>
                        <td style="text-align: center; font-weight: 700; color: #64748b;">
                            {{ $bank_transactions->firstItem() + $index }}
                        </td>
                        <td>
                            <strong class="text-dark">{{ date('d M, Y', strtotime($tx->date)) }}</strong>
                        </td>
                        <td>
                            <span class="badge badge-light border text-muted">{{ $tx->branch?->name ?: __('Main') }}</span>
                        </td>
                        <td>
                            @if ($isTransfer)
                                <span class="font-weight-bold text-dark">
                                    {{ $tx->from_bank_account?->bank_name }} ➔ {{ $tx->to_bank_account?->bank_name }}
                                </span>
                            @else
                                <span class="font-weight-bold text-dark">
                                    {{ $tx->bank_account?->bank_name ?: __('General Account') }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <div>
                                @if ($tx->trans_type == 'deposit')
                                    <span class="badge badge-success px-2 py-0.5 font-weight-bold">{{ __('Deposit') }}</span>
                                @elseif ($tx->trans_type == 'withdraw')
                                    <span class="badge badge-danger px-2 py-0.5 font-weight-bold">{{ __('Withdrawal') }}</span>
                                @elseif ($tx->trans_type == 'transfer')
                                    <span class="badge badge-info px-2 py-0.5 font-weight-bold">{{ __('Transfer') }}</span>
                                @else
                                    <span class="badge badge-secondary px-2 py-0.5 font-weight-bold">{{ ucfirst($tx->trans_type) }}</span>
                                @endif
                                <span class="ml-1 text-muted small">{{ $tx->note ?: '--' }}</span>
                            </div>
                        </td>
                        <td style="text-align: right; font-family: monospace; font-size: 13.5px; font-weight: 800; color: #10b981;">
                            @if ($isDeposit)
                                +{{ number_format($tx->amount, 2) }} {{ $currency }}
                            @else
                                --
                            @endif
                        </td>
                        <td style="text-align: right; font-family: monospace; font-size: 13.5px; font-weight: 800; color: #ef4444;">
                            @if ($isWithdraw)
                                -{{ number_format($tx->amount, 2) }} {{ $currency }}
                            @elseif ($isTransfer)
                                <span class="text-info font-weight-bold">{{ number_format($tx->amount, 2) }} {{ $currency }}</span>
                            @else
                                --
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <span class="badge badge-light border text-muted">{{ $tx->user?->name ?: 'System' }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="feather icon-file-text fa-3x mb-3 text-muted d-block"></i>
                            <h6>{{ __('No transaction records found matching criteria.') }}</h6>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($bank_transactions->hasPages())
        <div class="p-3 bg-light border-top d-flex justify-content-center">
            {{ $bank_transactions->links() }}
        </div>
    @endif
</div>
@endsection
