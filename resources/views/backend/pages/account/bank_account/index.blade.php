@extends('backend.layouts.master')
@section('section-title', __('Account'))
@section('page-title', __('Treasury & Bank Accounts'))

@push('css')
<style>
    /* ═══════════════════════════════════════════════════════
       FINTECH & NEO-BANKING TREASURY SYSTEM STYLES
       ═══════════════════════════════════════════════════════ */
    .bank-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #0f172a 100%);
        border-radius: 16px;
        padding: 24px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.25);
    }
    .bank-hero-banner::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 350px;
        height: 350px;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.2) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .bank-kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .bank-kpi-card {
        background: #ffffff;
        border-radius: 14px;
        padding: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        transition: all 0.25s ease;
        position: relative;
        overflow: hidden;
    }
    .bank-kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
    }
    .bank-kpi-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
    }
    .kpi-total::before { background: linear-gradient(180deg, #4f46e5, #06b6d4); }
    .kpi-active::before { background: linear-gradient(180deg, #10b981, #059669); }
    .kpi-inflow::before { background: linear-gradient(180deg, #10b981, #34d399); }
    .kpi-outflow::before { background: linear-gradient(180deg, #f43f5e, #fb7185); }

    .bank-kpi-card .kpi-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #64748b;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .bank-kpi-card .kpi-value {
        font-size: 26px;
        font-weight: 800;
        font-family: 'Plus Jakarta Sans', monospace;
        color: #0f172a;
        line-height: 1.2;
    }

    @media (max-width: 767.98px) {
        .bank-kpi-grid {
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 8px !important;
            margin-bottom: 14px !important;
        }
        .bank-kpi-card {
            padding: 10px 12px !important;
            border-radius: 10px !important;
            min-height: 72px !important;
        }
        .bank-kpi-card .kpi-label {
            font-size: 9.5px !important;
            margin-bottom: 2px !important;
            letter-spacing: 0.2px !important;
        }
        .bank-kpi-card .kpi-value {
            font-size: 15px !important;
            line-height: 1.2 !important;
        }
        .bank-kpi-card small, .bank-kpi-card .text-muted {
            font-size: 9px !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
    }

    /* ══ VIRTUAL BANK CARDS GRID ══ */
    .bank-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 20px;
        margin-bottom: 28px;
    }
    .virtual-bank-card {
        border-radius: 18px;
        padding: 22px;
        color: #ffffff;
        position: relative;
        min-height: 200px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.2);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }
    .virtual-bank-card:hover {
        transform: translateY(-4px) scale(1.01);
        box-shadow: 0 16px 32px -6px rgba(0, 0, 0, 0.25);
    }
    .virtual-bank-card::before {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 140px;
        height: 140px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        pointer-events: none;
    }
    .virtual-bank-card::after {
        content: '';
        position: absolute;
        bottom: -30px;
        left: -30px;
        width: 110px;
        height: 110px;
        background: rgba(255, 255, 255, 0.06);
        border-radius: 50%;
        pointer-events: none;
    }

    /* Card Themes */
    .theme-emerald   { background: linear-gradient(135deg, #065f46 0%, #059669 50%, #10b981 100%); }
    .theme-sapphire  { background: linear-gradient(135deg, #1e1b4b 0%, #1e40af 50%, #3b82f6 100%); }
    .theme-bkash     { background: linear-gradient(135deg, #831843 0%, #be185d 50%, #ec4899 100%); }
    .theme-nagad     { background: linear-gradient(135deg, #7c2d12 0%, #c2410c 50%, #f97316 100%); }
    .theme-purple    { background: linear-gradient(135deg, #4c1d95 0%, #6d28d9 50%, #8b5cf6 100%); }
    .theme-obsidian  { background: linear-gradient(135deg, #090d16 0%, #1e293b 50%, #334155 100%); border: 1px solid rgba(255,255,255,0.12); }
    .theme-gold      { background: linear-gradient(135deg, #78350f 0%, #b45309 50%, #d97706 100%); }

    /* EMV Contactless Chip */
    .emv-chip-wrap {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }
    .emv-chip {
        width: 36px;
        height: 26px;
        background: linear-gradient(135deg, #e2b963 0%, #fef08a 50%, #ca8a04 100%);
        border-radius: 5px;
        position: relative;
        box-shadow: inset 0 1px 1px rgba(255,255,255,0.8), 0 2px 4px rgba(0,0,0,0.25);
        border: 1px solid #a16207;
    }
    .emv-chip::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 1px;
        background: rgba(0,0,0,0.25);
    }
    .emv-chip::before {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        left: 45%;
        width: 1px;
        background: rgba(0,0,0,0.25);
    }
    .contactless-wave {
        font-size: 16px;
        opacity: 0.8;
    }

    .card-balance-label {
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: rgba(255, 255, 255, 0.75);
        font-weight: 600;
        margin-bottom: 2px;
    }
    .card-balance-amt {
        font-size: 24px;
        font-weight: 800;
        font-family: 'Plus Jakarta Sans', monospace;
        letter-spacing: -0.5px;
        color: #ffffff;
        text-shadow: 0 2px 4px rgba(0,0,0,0.15);
    }
    .card-acc-no {
        font-family: monospace;
        font-size: 14px;
        letter-spacing: 1.5px;
        color: rgba(255, 255, 255, 0.9);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .copy-acc-btn {
        background: rgba(255, 255, 255, 0.15);
        border: none;
        color: #ffffff;
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 11px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .copy-acc-btn:hover {
        background: rgba(255, 255, 255, 0.3);
    }
    .card-actions-bar {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 14px;
        padding-top: 10px;
        border-top: 1px solid rgba(255, 255, 255, 0.15);
    }
    .card-action-btn {
        flex: 1;
        text-align: center;
        padding: 5px 8px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        color: #ffffff;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.2);
        text-decoration: none !important;
        transition: all 0.2s;
    }
    .card-action-btn:hover {
        background: #ffffff;
        color: #0f172a !important;
        transform: translateY(-1px);
    }

    /* ══ LEDGER TABLE CARD ══ */
    .ledger-table-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        overflow: hidden;
    }
    .ledger-table thead th {
        background: #0f172a;
        color: #ffffff;
        font-weight: 700;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 16px;
        border: none;
    }
    .ledger-table tbody td {
        padding: 12px 16px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
    }
</style>
@endpush

@section('content')
@php
    $currency = get_setting('com_currency') ?: '৳';
@endphp

{{-- ═══════════════════════════════════════════════════════
     HERO TREASURY & QUICK ACTION BAR
     ═══════════════════════════════════════════════════════ --}}
<div class="bank-hero-banner">
    <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 16px;">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge badge-pill badge-primary px-3 py-1 font-weight-bold" style="background: rgba(99, 102, 241, 0.35); border: 1px solid rgba(165, 180, 252, 0.4);">
                    <i class="feather icon-shield mr-1"></i> {{ __('Treasury & Liquidity Management') }}
                </span>
                <span class="text-white-50 small">| {{ __('Real-Time Ledger Balances') }}</span>
            </div>
            <h3 class="m-0 font-weight-extrabold text-white" style="letter-spacing: -0.5px;">
                {{ __('Digital Banking & Account Vaults') }}
            </h3>
        </div>
        <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
            @if (check_permission('bank-account.create'))
                <button type="button" class="btn btn-primary font-weight-bold shadow-sm" data-toggle="modal" data-target="#addModal">
                    <i class="feather icon-plus mr-1"></i> {{ __('Add Bank Account') }}
                </button>
            @endif
            <a href="{{ route('deposit-create') }}" class="btn btn-success font-weight-bold shadow-sm">
                <i class="feather icon-arrow-down-left mr-1"></i> {{ __('Deposit Money') }}
            </a>
            <a href="{{ route('withdraw-create') }}" class="btn btn-warning font-weight-bold shadow-sm text-dark">
                <i class="feather icon-arrow-up-right mr-1"></i> {{ __('Withdraw') }}
            </a>
            <a href="{{ route('bank-transfer-index') }}" class="btn btn-info font-weight-bold shadow-sm">
                <i class="feather icon-repeat mr-1"></i> {{ __('Transfer') }}
            </a>
            <a href="{{ route('transaction-history') }}" class="btn btn-light font-weight-bold shadow-sm">
                <i class="feather icon-file-text mr-1"></i> {{ __('Bank Statement') }}
            </a>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════
     TREASURY KPI SUMMARY CARDS
     ═══════════════════════════════════════════════════════ --}}
<div class="bank-kpi-grid">
    <div class="bank-kpi-card kpi-total">
        <div class="kpi-label">
            <i class="feather icon-briefcase text-primary font-weight-bold"></i>
            {{ __('Total Available Liquidity') }}
        </div>
        <div class="kpi-value text-indigo">
            {{ number_format($totalBalance, 2) }} <span style="font-size: 16px; font-weight: 600;">{{ $currency }}</span>
        </div>
        <small class="text-muted d-block mt-1">{{ __('Aggregated balance across active accounts') }}</small>
    </div>

    <div class="bank-kpi-card kpi-active">
        <div class="kpi-label">
            <i class="feather icon-check-circle text-success font-weight-bold"></i>
            {{ __('Active Accounts / Vaults') }}
        </div>
        <div class="kpi-value text-success">
            {{ $activeCount }} <span style="font-size: 15px; font-weight: 600; color: #64748b;">/ {{ $bank_accounts->count() }}</span>
        </div>
        <small class="text-muted d-block mt-1">{{ __('Configured payment endpoints') }}</small>
    </div>

    <div class="bank-kpi-card kpi-inflow">
        <div class="kpi-label">
            <i class="feather icon-trending-up text-success font-weight-bold"></i>
            {{ __('Monthly Inflow (Deposits)') }}
        </div>
        <div class="kpi-value text-success">
            +{{ number_format($monthlyInflow, 2) }} <span style="font-size: 15px; font-weight: 600;">{{ $currency }}</span>
        </div>
        <small class="text-muted d-block mt-1">{{ __('This month capital additions') }}</small>
    </div>

    <div class="bank-kpi-card kpi-outflow">
        <div class="kpi-label">
            <i class="feather icon-trending-down text-danger font-weight-bold"></i>
            {{ __('Monthly Outflow (Withdrawals)') }}
        </div>
        <div class="kpi-value text-danger">
            -{{ number_format($monthlyOutflow, 2) }} <span style="font-size: 15px; font-weight: 600;">{{ $currency }}</span>
        </div>
        <small class="text-muted d-block mt-1">{{ __('This month owner disbursements') }}</small>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════
     VIRTUAL BANK CARDS SECTION (NEO-BANK FINTECH VIEW)
     ═══════════════════════════════════════════════════════ --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="m-0 font-weight-bold text-dark d-flex align-items-center">
        <i class="feather icon-credit-card mr-2 text-primary"></i>
        {{ __('Bank Accounts & Digital Vaults') }}
    </h5>
    <span class="badge badge-light border text-muted px-2.5 py-1">
        {{ $bank_accounts->count() }} {{ __('Total Vaults Registered') }}
    </span>
</div>

<div class="bank-cards-grid">
    @forelse ($bank_accounts as $index => $acc)
        @php
            $nameLower = strtolower($acc->bank_name);
            $themeClass = 'theme-sapphire';

            if (str_contains($nameLower, 'cash') || str_contains($nameLower, 'drawer') || str_contains($nameLower, 'hand')) {
                $themeClass = 'theme-emerald';
            } elseif (str_contains($nameLower, 'bkash')) {
                $themeClass = 'theme-bkash';
            } elseif (str_contains($nameLower, 'nagad')) {
                $themeClass = 'theme-nagad';
            } elseif (str_contains($nameLower, 'rocket') || str_contains($nameLower, 'dbbl') || str_contains($nameLower, 'dutch')) {
                $themeClass = 'theme-sapphire';
            } elseif (str_contains($nameLower, 'islam') || str_contains($nameLower, 'ibbl')) {
                $themeClass = 'theme-emerald';
            } elseif (str_contains($nameLower, 'brac') || str_contains($nameLower, 'city') || str_contains($nameLower, 'ebl')) {
                $themeClass = 'theme-purple';
            } else {
                $fallbackThemes = ['theme-sapphire', 'theme-obsidian', 'theme-purple', 'theme-gold', 'theme-emerald'];
                $themeClass = $fallbackThemes[$index % count($fallbackThemes)];
            }

            $currentBal = $acc->current_balance ?? current_balance($acc->id);
        @endphp

        <div class="virtual-bank-card {{ $themeClass }}">
            {{-- Top Row: Chip + Status --}}
            <div class="d-flex justify-content-between align-items-start">
                <div class="emv-chip-wrap">
                    <div class="emv-chip"></div>
                    <i class="feather icon-rss contactless-wave" title="Contactless Active"></i>
                </div>
                <div>
                    @if ($acc->status == 1)
                        <span class="badge badge-pill badge-light font-weight-bold px-2 py-1 text-success shadow-sm" style="font-size: 11px;">
                            <span class="spinner-grow spinner-grow-sm mr-1" style="width: 7px; height: 7px;" role="status"></span>
                            {{ __('Active') }}
                        </span>
                    @else
                        <span class="badge badge-pill badge-secondary font-weight-bold px-2 py-1" style="font-size: 11px;">
                            {{ __('Inactive') }}
                        </span>
                    @endif
                </div>
            </div>

            {{-- Middle Row: Bank Name & Balance --}}
            <div class="my-2">
                <div class="d-flex justify-content-between align-items-baseline">
                    <h5 class="m-0 font-weight-bold text-white text-truncate mr-2" style="max-width: 200px;">
                        {{ $acc->bank_name }}
                    </h5>
                    <span class="badge badge-pill" style="background: rgba(255,255,255,0.2); font-size: 10px; color: #fff;">
                        A/C #{{ $acc->id }}
                    </span>
                </div>
                <div class="mt-2">
                    <div class="card-balance-label">{{ __('Available Balance') }}</div>
                    <div class="card-balance-amt">
                        {{ number_format($currentBal, 2) }} <span style="font-size: 16px; font-weight: 600;">{{ $currency }}</span>
                    </div>
                </div>
            </div>

            {{-- Bottom Row: Account Number + Copy --}}
            <div>
                <div class="card-acc-no">
                    <span>{{ $acc->account_number ?: '•••• •••• •••• ' . sprintf('%04d', $acc->id) }}</span>
                    @if($acc->account_number)
                        <button type="button" class="copy-acc-btn" onclick="navigator.clipboard.writeText('{{ $acc->account_number }}'); alert('{{ __('Account Number copied:') }} {{ $acc->account_number }}');" title="Copy Account Number">
                            <i class="feather icon-copy"></i>
                        </button>
                    @endif
                </div>

                {{-- Action Buttons Bar --}}
                <div class="card-actions-bar">
                    <a href="{{ route('deposit-create', ['bank_id' => $acc->id]) }}" class="card-action-btn" title="Deposit Money">
                        <i class="feather icon-arrow-down-left"></i> {{ __('Deposit') }}
                    </a>
                    <a href="{{ route('withdraw-create', ['bank_id' => $acc->id]) }}" class="card-action-btn" title="Withdraw Money">
                        <i class="feather icon-arrow-up-right"></i> {{ __('Withdraw') }}
                    </a>
                    <a href="{{ route('bank-transfer-index', ['from_bank_id' => $acc->id]) }}" class="card-action-btn" title="Transfer Funds">
                        <i class="feather icon-repeat"></i> {{ __('Transfer') }}
                    </a>
                    @if (check_permission('bank-account.edit'))
                        <button type="button" class="card-action-btn border-0" data-toggle="modal" data-target="#editModal-{{ $acc->id }}" title="Edit Details">
                            <i class="feather icon-settings"></i>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 py-5 text-center text-muted bg-white rounded shadow-sm">
            <i class="feather icon-credit-card fa-3x mb-3 text-muted"></i>
            <h5>{{ __('No bank accounts registered yet.') }}</h5>
            <p class="small text-muted">{{ __('Add cash drawer, bank, or mobile financial accounts to start recording ledger operations.') }}</p>
        </div>
    @endforelse
</div>

{{-- ═══════════════════════════════════════════════════════
     DETAILED LEDGER & SETTINGS TABLE
     ═══════════════════════════════════════════════════════ --}}
<div class="ledger-table-card mb-4">
    <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-dark">
            <i class="feather icon-list mr-1 text-primary"></i>
            {{ __('All Accounts Directory & Status Ledger') }}
        </h6>
        <span class="text-muted small">{{ __('Use status toggle to activate or deactivate accounts') }}</span>
    </div>

    <div class="table-responsive">
        <table class="table ledger-table mb-0">
            <thead>
                <tr>
                    <th style="width: 45px; text-align: center;">#</th>
                    <th>{{ __('Bank / Channel Name') }}</th>
                    <th>{{ __('Account Number') }}</th>
                    <th style="text-align: right;">{{ __('Current Balance') }}</th>
                    <th style="text-align: center;">{{ __('Status') }}</th>
                    <th style="text-align: center; width: 140px;">{{ __('Action') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bank_accounts as $index => $data)
                    @php
                        $bal = $data->current_balance ?? current_balance($data->id);
                        $count_bank = App\Models\BankTransaction::where('bank_id', $data->id)->count();
                        $count_tra = App\Models\Transaction::where('bank_id', $data->id)->count();
                    @endphp
                    <tr>
                        <td style="text-align: center; font-weight: 700; color: #64748b;">
                            {{ $index + 1 }}
                        </td>
                        <td>
                            <strong class="text-dark">{{ $data->bank_name }}</strong>
                            @if($data->id == 1)
                                <span class="badge badge-light border text-primary ml-1 font-weight-bold">{{ __('Primary') }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="font-mono">{{ $data->account_number ?: '--' }}</span>
                        </td>
                        <td style="text-align: right; font-family: monospace; font-size: 14px; font-weight: 800;" class="{{ $bal >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ number_format($bal, 2) }} {{ $currency }}
                        </td>
                        <td style="text-align: center;">
                            <input type="checkbox" data-toggle="toggle" data-on="{{ __('Active') }}"
                                class="status-update" {{ $data->status == 1 ? 'checked' : '' }}
                                data-off="{{ __('Inactive') }}" data-onstyle="success" data-offstyle="danger"
                                data-size="xs"
                                {{ $data->id == 1 ? 'disabled' : '' }}
                                data-id="{{ $data->id }}" data-model="BankAccount">
                        </td>
                        <td style="text-align: center;">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-toggle="dropdown">
                                    {{ __('Manage') }}
                                </button>
                                <div class="dropdown-menu dropdown-menu-right shadow-sm">
                                    <a class="dropdown-item text-success" href="{{ route('deposit-create', ['bank_id' => $data->id]) }}">
                                        <i class="feather icon-arrow-down-left mr-1"></i> {{ __('Deposit Money') }}
                                    </a>
                                    <a class="dropdown-item text-warning" href="{{ route('withdraw-create', ['bank_id' => $data->id]) }}">
                                        <i class="feather icon-arrow-up-right mr-1"></i> {{ __('Withdraw Money') }}
                                    </a>
                                    <a class="dropdown-item text-info" href="{{ route('bank-transfer-index', ['from_bank_id' => $data->id]) }}">
                                        <i class="feather icon-repeat mr-1"></i> {{ __('Fund Transfer') }}
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    @if (check_permission('bank-account.edit'))
                                        <a href="#" data-toggle="modal" data-target="#editModal-{{ $data->id }}" class="dropdown-item text-primary">
                                            <i class="feather icon-edit mr-1"></i> {{ __('Edit Account') }}
                                        </a>
                                    @endif
                                    @if (check_permission('bank-account.destroy') && $data->id != 1 && $count_bank < 1 && $count_tra < 1)
                                        <a href="#" data-toggle="modal" data-target="#deleteModal-{{ $data->id }}" class="dropdown-item text-danger">
                                            <i class="feather icon-trash mr-1"></i> {{ __('Delete') }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════
     MODALS: ADD & EDIT
     ═══════════════════════════════════════════════════════ --}}
{{-- Add Modal --}}
<form action="{{ route('bank-account.store') }}" method="POST">
    @csrf
    <x-add-modal title="{{ __('Add Bank Account / Digital Vault') }}">
        <div class="mb-3 col-md-12 text-left">
            <label class="form-label font-weight-bold">{{ __('Bank / Channel Name *') }}</label>
            <input type="text" class="form-control" name="bank_name" placeholder="e.g. Islami Bank, DBBL, bKash, Cash Drawer" required>
        </div>
        <div class="mb-3 col-md-12 text-left">
            <label class="form-label font-weight-bold">{{ __('Account / Wallet Number *') }}</label>
            <input type="text" class="form-control font-mono" name="account_number" placeholder="e.g. 2050123456789 or 017xxxxxxxx" required>
        </div>
        <div class="mb-3 col-md-12 text-left">
            <label class="form-label font-weight-bold">{{ __('Initial Opening Balance') }}</label>
            <input type="number" step="any" class="form-control" name="opening_balance" value="0.00" placeholder="0.00">
            <small class="text-muted">{{ __('Initial ledger opening balance if migrating from another system') }}</small>
        </div>
    </x-add-modal>
</form>

{{-- Edit & Delete Modals Loop --}}
@foreach ($bank_accounts as $data)
    <form action="{{ route('bank-account.update', $data->id) }}" method="POST">
        @csrf
        @method('PUT')
        <x-edit-modal title="{{ __('Edit Bank Account') }}" id="{{ $data->id }}">
            <div class="mb-3 col-md-12 text-left">
                <label class="form-label font-weight-bold">{{ __('Bank / Channel Name *') }}</label>
                <input type="text" class="form-control" name="bank_name" value="{{ $data->bank_name }}" required>
            </div>
            <div class="mb-3 col-md-12 text-left">
                <label class="form-label font-weight-bold">{{ __('Account / Wallet Number *') }}</label>
                <input type="text" class="form-control font-mono" name="account_number" value="{{ $data->account_number }}" required>
            </div>
        </x-edit-modal>
    </form>

    <form action="{{ route('bank-account.destroy', $data->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <x-delete-modal title="{{ __('Bank Account') }}" id="{{ $data->id }}" />
    </form>
@endforeach

@endsection
