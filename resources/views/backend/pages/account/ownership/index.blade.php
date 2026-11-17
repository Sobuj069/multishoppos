@extends('backend.layouts.master')
@section('section-title', __('Ownership'))
@section('page-title', __('Capital & Shareholder Equity'))

@if (check_permission('ownership.store'))
    @section('action-button')
        <a href="#" data-toggle="modal" data-target="#addModal" class="btn btn-primary btn-sm rounded-lg font-weight-bold shadow-sm">
            <i class="feather icon-plus mr-1"></i>
            {{ __('Add New Partner') }}
        </a>
    @endsection
@endif

@push('css')
<style>
    /* ═══════════════════════════════════════════════════════════
       FINTECH CORPORATE BANKING SUITE - CAPITAL & EQUITY
       ═══════════════════════════════════════════════════════════ */
    .equity-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #3b0764 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.2);
        position: relative;
        overflow: hidden;
    }
    .equity-hero-banner::after {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 220px;
        height: 220px;
        background: radial-gradient(circle, rgba(192, 132, 252, 0.25) 0%, rgba(192, 132, 252, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .equity-hero-title {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.3px;
        color: #ffffff;
        margin-bottom: 6px;
    }
    .equity-hero-sub {
        font-size: 13px;
        color: #cbd5e1;
        margin-bottom: 0;
        max-width: 680px;
    }

    /* KPI Bento */
    .equity-kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px 20px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.03);
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
        transition: all 0.2s ease;
    }
    .equity-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    }
    .dark-theme .equity-kpi-card {
        background: #1e293b;
        border-color: #334155;
    }
    .equity-kpi-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
    }
    .eq-green::before { background: #10b981; }
    .eq-rose::before { background: #f43f5e; }
    .eq-purple::before { background: #a855f7; }
    .eq-blue::before { background: #3b82f6; }

    .equity-kpi-label {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 6px;
    }
    .equity-kpi-val {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.3px;
        line-height: 1.2;
    }
    .equity-kpi-sub {
        font-size: 11.5px;
        color: #94a3b8;
        margin-top: 6px;
    }

    @media (max-width: 767.98px) {
        .equity-kpi-card {
            padding: 10px 12px !important;
            border-radius: 10px !important;
            min-height: 72px !important;
        }
        .equity-kpi-label {
            font-size: 9.5px !important;
            margin-bottom: 2px !important;
            letter-spacing: 0.2px !important;
            line-height: 1.2 !important;
        }
        .equity-kpi-val {
            font-size: 15px !important;
            line-height: 1.2 !important;
        }
        .equity-kpi-sub {
            font-size: 9px !important;
            margin-top: 2px !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
    }

    /* Partner Bento Cards */
    .partner-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        transition: all 0.2s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .partner-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        border-color: #cbd5e1;
    }
    .dark-theme .partner-card {
        background: #1e293b;
        border-color: #334155;
    }
    .partner-avatar {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        font-weight: 800;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }

    /* Master Table */
    .equity-table-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        overflow: hidden;
    }
    .dark-theme .equity-table-card {
        background: #1e293b;
        border-color: #334155;
    }
    .equity-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .equity-table thead th {
        background: #f8fafc;
        color: #334155;
        font-weight: 800;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 13px 18px;
        border-bottom: 2px solid #e2e8f0;
    }
    .dark-theme .equity-table thead th {
        background: #0f172a;
        color: #94a3b8;
        border-color: #334155;
    }
    .equity-table tbody td {
        padding: 13px 18px;
        font-size: 13.5px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .dark-theme .equity-table tbody td {
        border-color: #334155;
    }
    .equity-table tbody tr:hover td {
        background-color: #f8fafc;
    }
    .dark-theme .equity-table tbody tr:hover td {
        background-color: #1e293b;
    }

    @media print {
        #h-hide, .app-sidebar, .app-topbar, .footer, .action-btns { display: none !important; }
        .contentbar { padding: 0 !important; margin: 0 !important; }
        .equity-table-card { border: none !important; box-shadow: none !important; }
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

    // Compute aggregate metrics
    $totalDepositAll = 0;
    $totalWithdrawAll = 0;
    $ownerStats = [];

    foreach ($ownerships as $data) {
        $dep = App\Models\BankTransaction::where('owner_id', $data->id)->where('pay_type', 'ownpay')->sum('amount');
        $with = App\Models\BankTransaction::where('owner_id', $data->id)->where('pay_type', 'ownwith')->sum('amount');
        $bal = $dep - $with;
        $totalDepositAll += $dep;
        $totalWithdrawAll += $with;
        $ownerStats[$data->id] = [
            'deposit' => $dep,
            'withdraw' => $with,
            'balance' => $bal,
        ];
    }
    $totalNetEquity = $totalDepositAll - $totalWithdrawAll;
@endphp

<div class="row">
    <div class="col-12">

        <!-- ══ FINTECH HERO BANNER ══ -->
        <div class="equity-hero-banner d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge badge-light text-dark font-weight-bold px-2 py-0.5 rounded-pill" style="font-size: 10.5px;">
                        <i class="feather icon-shield mr-1 text-primary"></i> Corporate Equity & Capital
                    </span>
                    <span class="badge badge-warning text-dark font-weight-bold px-2 py-0.5 rounded-pill" style="font-size: 10.5px;">
                        {{ $merchant['name'] }}
                    </span>
                </div>
                <h1 class="equity-hero-title">{{ __('Capital & Shareholder Equity (শেয়ারহোল্ডার ও মূলধন তহবিল)') }}</h1>
                <p class="equity-hero-sub">{{ __('Partner capital injections, drawing disbursements, retained equity reserves, and shareholder transaction audit ledger.') }}</p>
            </div>
            <div class="d-flex align-items-center gap-2" id="h-hide">
                @if (check_permission('ownership.store'))
                    <a href="#" data-toggle="modal" data-target="#addModal" class="btn btn-light btn-sm rounded-lg font-weight-bold shadow-sm">
                        <i class="feather icon-plus mr-1 text-primary"></i> {{ __('Add Partner / Shareholder') }}
                    </a>
                @endif
                <button type="button" class="btn btn-outline-light btn-sm rounded-lg font-weight-bold" onclick="window.print()">
                    <i class="feather icon-printer mr-1"></i> {{ __('Print') }}
                </button>
            </div>
        </div>

        <!-- ══ 4 EXECUTIVE EQUITY KPI CARDS ══ -->
        <div class="row g-2 g-md-3 mb-3 mb-md-4">
            <!-- 1. Total Injected Capital -->
            <div class="col-xl-3 col-md-6 col-6 mb-2 px-1 px-md-3">
                <div class="equity-kpi-card eq-green">
                    <div>
                        <div class="equity-kpi-label text-success">
                            <i class="feather icon-arrow-down-left mr-1"></i> {{ __('Total Injected Capital') }}
                        </div>
                        <div class="equity-kpi-val text-success">
                            {{ number_format($totalDepositAll, 2) }}
                            <span class="text-xs font-weight-normal text-muted">{{ $currency }}</span>
                        </div>
                    </div>
                    <div class="equity-kpi-sub">{{ __('Cumulative partner capital investments') }}</div>
                </div>
            </div>

            <!-- 2. Total Drawings / Withdrawals -->
            <div class="col-xl-3 col-md-6 col-6 mb-2 px-1 px-md-3">
                <div class="equity-kpi-card eq-rose">
                    <div>
                        <div class="equity-kpi-label text-danger">
                            <i class="feather icon-arrow-up-right mr-1"></i> {{ __('Total Drawings / Dividends') }}
                        </div>
                        <div class="equity-kpi-val text-danger">
                            {{ number_format($totalWithdrawAll, 2) }}
                            <span class="text-xs font-weight-normal text-muted">{{ $currency }}</span>
                        </div>
                    </div>
                    <div class="equity-kpi-sub">{{ __('Disbursements to partners & withdrawals') }}</div>
                </div>
            </div>

            <!-- 3. Net Equity Balance -->
            <div class="col-xl-3 col-md-6 col-6 mb-2 px-1 px-md-3">
                <div class="equity-kpi-card eq-purple">
                    <div>
                        <div class="equity-kpi-label" style="color: #9333ea;">
                            <i class="feather icon-award mr-1"></i> {{ __('Net Partner Equity Reserve') }}
                        </div>
                        <div class="equity-kpi-val" style="color: #7e22ce;">
                            {{ number_format($totalNetEquity, 2) }}
                            <span class="text-xs font-weight-normal text-muted">{{ $currency }}</span>
                        </div>
                    </div>
                    <div class="equity-kpi-sub font-weight-bold" style="color: #9333ea;">{{ __('Active net retained shareholder value') }}</div>
                </div>
            </div>

            <!-- 4. Active Partners Count -->
            <div class="col-xl-3 col-md-6 col-6 mb-2 px-1 px-md-3">
                <div class="equity-kpi-card eq-blue">
                    <div>
                        <div class="equity-kpi-label text-primary">
                            <i class="feather icon-users mr-1"></i> {{ __('Active Shareholders') }}
                        </div>
                        <div class="equity-kpi-val text-primary">
                            {{ count($ownerships) }}
                            <span class="text-xs font-weight-normal text-muted">{{ __('Partners') }}</span>
                        </div>
                    </div>
                    <div class="equity-kpi-sub">{{ __('Registered corporate equity stakeholders') }}</div>
                </div>
            </div>
        </div>

        <!-- ══ SHAREHOLDER PARTNER PORTFOLIO CARDS ══ -->
        @if(count($ownerships) > 0)
        <div class="row g-3 mb-4" id="h-hide">
            @foreach($ownerships as $data)
            @php
                $stat = $ownerStats[$data->id] ?? ['deposit' => 0, 'withdraw' => 0, 'balance' => 0];
                $nameParts = explode(' ', trim($data->name));
                $initials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
            @endphp
            <div class="col-xl-4 col-md-6 col-12 mb-3">
                <div class="partner-card">
                    <div>
                        <!-- Header with Avatar -->
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="partner-avatar">
                                    {{ $initials ?: 'SH' }}
                                </div>
                                <div>
                                    <h6 class="font-weight-bold mb-0 text-dark">{{ $data->name }}</h6>
                                    <div class="text-xs text-muted">
                                        <i class="feather icon-phone mr-1"></i> {{ $data->phone }}
                                    </div>
                                    @if($data->email)
                                    <div class="text-xs text-muted">
                                        <i class="feather icon-mail mr-1"></i> {{ $data->email }}
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <span class="badge badge-light px-2 py-1 font-weight-bold border" style="font-size: 10.5px;">
                                Partner #{{ $loop->index + 1 }}
                            </span>
                        </div>

                        <!-- Financial Metric Chips -->
                        <div class="p-2.5 rounded-lg mb-3" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="d-flex align-items-center justify-content-between py-1">
                                <span class="text-xs text-muted font-weight-bold">{{ __('Capital Injected:') }}</span>
                                <span class="text-xs font-weight-bold text-success">+{{ number_format($stat['deposit'], 2) }} {{ $currency }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between py-1 border-top">
                                <span class="text-xs text-muted font-weight-bold">{{ __('Drawings / Withdrawn:') }}</span>
                                <span class="text-xs font-weight-bold text-danger">-{{ number_format($stat['withdraw'], 2) }} {{ $currency }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between py-1.5 border-top">
                                <span class="text-xs font-weight-bold text-dark">{{ __('Net Equity Stake:') }}</span>
                                <span class="text-sm font-weight-bold" style="color: #7e22ce;">{{ number_format($stat['balance'], 2) }} {{ $currency }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex align-items-center gap-2 pt-2 border-top">
                        <a href="{{ route('ownership.show', $data->id) }}" class="btn btn-outline-primary btn-sm flex-fill font-weight-bold rounded-lg">
                            <i class="feather icon-file-text mr-1"></i> {{ __('View Ledger') }}
                        </a>
                        @if (check_permission('ownership.update'))
                            <button type="button" data-toggle="modal" data-target="#editModal-{{ $data->id }}" class="btn btn-light btn-sm font-weight-bold rounded-lg border">
                                <i class="feather icon-edit text-muted"></i>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        <!-- ══ MASTER SHAREHOLDER EQUITY REGISTER TABLE ══ -->
        <div class="equity-table-card">
            <!-- Screen Header -->
            <div class="card-header bg-transparent py-3 px-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3" id="h-hide">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h5 class="font-weight-bold mb-0 text-dark" style="font-size: 15px;">{{ __('Shareholder Equity Register & Ledgers') }}</h5>
                    <span class="badge badge-light px-2.5 py-1 font-weight-bold text-muted border" style="font-size: 11px;">
                        {{ count($ownerships) }} {{ __('Registered Partners') }}
                    </span>
                </div>
                <div class="d-flex align-items-center">
                    @include('backend.layouts.includes.report-export-toolbar')
                </div>
            </div>

            <!-- Table -->
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table equity-table mb-0" id="datatable-buttons">
                        <thead>
                            <tr>
                                <th style="width: 50px;" class="text-center">{{ __('#SL') }}</th>
                                <th>{{ __('Partner / Shareholder Profile') }}</th>
                                <th>{{ __('Contact Phone') }}</th>
                                <th>{{ __('Email') }}</th>
                                <th class="text-right">{{ __('Capital Injected (+)') }}</th>
                                <th class="text-right">{{ __('Drawings / Withdrawn (-)') }}</th>
                                <th class="text-right">{{ __('Net Equity Balance') }}</th>
                                <th style="width: 120px;" class="text-center action-btns">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ownerships as $data)
                            @php
                                $stat = $ownerStats[$data->id] ?? ['deposit' => 0, 'withdraw' => 0, 'balance' => 0];
                            @endphp
                            <tr>
                                <td class="text-center font-weight-bold text-muted">{{ $loop->index + 1 }}</td>
                                <td>
                                    <div class="font-weight-bold text-dark" style="font-size: 14px;">{{ $data->name }}</div>
                                    @if($data->address)
                                        <div class="text-xs text-muted">{{ $data->address }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="font-weight-semibold text-dark">{{ $data->phone }}</span>
                                </td>
                                <td>
                                    <span class="text-muted small">{{ $data->email ?: '-' }}</span>
                                </td>
                                <td class="text-right">
                                    <span class="font-weight-bold text-success">+{{ number_format($stat['deposit'], 2) }}</span>
                                    <span class="text-xs text-muted ml-1">{{ $currency }}</span>
                                </td>
                                <td class="text-right">
                                    <span class="font-weight-bold text-danger">-{{ number_format($stat['withdraw'], 2) }}</span>
                                    <span class="text-xs text-muted ml-1">{{ $currency }}</span>
                                </td>
                                <td class="text-right">
                                    <span class="font-weight-bold" style="font-size: 14.5px; color: #7e22ce;">
                                        {{ number_format($stat['balance'], 2) }}
                                    </span>
                                    <span class="text-xs font-weight-bold text-muted ml-1">{{ $currency }}</span>
                                </td>
                                <td class="text-center action-btns">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm border rounded-lg dropdown-toggle font-weight-bold" type="button" data-toggle="dropdown">
                                            {{ __('Action') }}
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right shadow-sm">
                                            <a href="{{ route('ownership.show', $data->id) }}" class="dropdown-item text-primary">
                                                <i class="feather icon-list mr-1"></i> {{ __('View Ledger') }}
                                            </a>
                                            @if (check_permission('ownership.update'))
                                                <a href="#" data-toggle="modal" data-target="#editModal-{{ $data->id }}" class="dropdown-item text-secondary">
                                                    <i class="feather icon-edit mr-1"></i> {{ __('Edit Partner') }}
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">
                                    <i class="feather icon-users" style="font-size: 36px; color: #cbd5e1;"></i>
                                    <p class="mt-2 mb-0">{{ __('No shareholder partners registered yet.') }}</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                        @if(count($ownerships) > 0)
                        <tfoot>
                            <tr class="bg-light font-weight-bold" style="border-top: 2px solid #cbd5e1;">
                                <td colspan="4" class="text-right text-uppercase">{{ __('Total Portfolios:') }}</td>
                                <td class="text-right text-success">+{{ number_format($totalDepositAll, 2) }} {{ $currency }}</td>
                                <td class="text-right text-danger">-{{ number_format($totalWithdrawAll, 2) }} {{ $currency }}</td>
                                <td class="text-right font-weight-bold" style="font-size: 15px; color: #7e22ce;">
                                    {{ number_format($totalNetEquity, 2) }} {{ $currency }}
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- ══ MODALS: EDIT PARTNER ══ --}}
@foreach ($ownerships as $data)
    <form action="{{ route('ownership.update', $data->id) }}" method="POST">
        @csrf
        @method('PUT')
        <x-edit-modal title="{{ __('Edit Partner / Shareholder') }}" id="{{ $data->id }}">
            <x-input label="{{ __('Partner Name *') }}" type="text" name="name" placeholder="{{ __('Enter Name') }}" required md="12" value="{{ $data->name }}" />
            <x-input label="{{ __('Email Address') }}" type="email" name="email" placeholder="{{ __('Enter Email') }}" md="12" value="{{ $data->email }}" />
            <x-input label="{{ __('Phone Number *') }}" type="text" name="phone" placeholder="{{ __('Enter Phone') }}" required md="12" value="{{ $data->phone }}" />
            <x-input label="{{ __('Address') }}" type="text" name="address" placeholder="{{ __('Enter Address') }}" md="12" value="{{ $data->address }}" />
        </x-edit-modal>
    </form>
@endforeach

{{-- ══ MODALS: ADD NEW PARTNER ══ --}}
<form action="{{ route('ownership.store') }}" method="POST">
    @csrf
    <x-add-modal title="{{ __('Add New Partner / Shareholder') }}">
        <x-input label="{{ __('Partner Name *') }}" type="text" name="name" placeholder="{{ __('Enter Owner Name') }}" required md="12" />
        <x-input label="{{ __('Email Address') }}" type="email" name="email" placeholder="{{ __('Enter Email') }}" md="12" />
        <x-input label="{{ __('Phone Number *') }}" type="text" name="phone" placeholder="{{ __('Enter Phone') }}" required md="12" />
        <x-input label="{{ __('Address') }}" type="text" name="address" placeholder="{{ __('Enter Address') }}" md="12" />
        <x-select label="{{ __('Initial Settlement Bank Account') }}" name="bank_id" md="12">
            @foreach ($bank_accounts as $bank_account_item)
                <option value="{{ $bank_account_item->id }}">{{ $bank_account_item->bank_name }} ({{ $bank_account_item->account_number }})</option>
            @endforeach
        </x-select>
        <x-input label="{{ __('Initial Capital Contribution') }}" type="number" step="any" name="deposit" value="0" md="12" />
    </x-add-modal>
</form>

@endsection
