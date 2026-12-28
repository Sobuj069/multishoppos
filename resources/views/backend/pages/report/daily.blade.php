@extends('backend.layouts.master')
@section('section-title', __('Report'))
@section('page-title', __('Daily Report & Petty Cash'))

@push('css')
    <style>
        .report-header-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 18px 24px;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.03);
        }

        .filter-quick-btn {
            padding: 6px 14px;
            font-size: 12.5px;
            font-weight: 700;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            transition: all 0.2s ease;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
        }

        .filter-quick-btn:hover, .filter-quick-btn.active {
            background: #4f46e5;
            color: #ffffff;
            border-color: #4f46e5;
        }

        /* ── HERO KPI BENTO CARDS ── */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .kpi-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 18px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .kpi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }

        .kpi-blue::before { background: #3b82f6; }
        .kpi-green::before { background: #10b981; }
        .kpi-red::before { background: #ef4444; }
        .kpi-indigo::before { background: #6366f1; }

        .kpi-title {
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #64748b;
            margin-bottom: 8px;
        }

        .kpi-val {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            font-family: monospace;
            letter-spacing: -0.5px;
        }

        .kpi-blue .kpi-val { color: #1d4ed8; }
        .kpi-green .kpi-val { color: #047857; }
        .kpi-red .kpi-val { color: #b91c1c; }
        .kpi-indigo .kpi-val { color: #4338ca; }

        .kpi-sub {
            font-size: 11.5px;
            color: #94a3b8;
            margin-top: 6px;
            font-weight: 600;
        }

        /* ── 2-COLUMN ACCOUNTING BENTO ── */
        .accounting-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 24px;
        }

        .accounting-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            overflow: hidden;
        }

        .accounting-card-header {
            padding: 14px 20px;
            font-weight: 800;
            font-size: 13.5px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .inflow-header {
            background: #f0fdf4;
            color: #166534;
            border-bottom: 1px solid #bbf7d0;
        }

        .outflow-header {
            background: #fef2f2;
            color: #991b1b;
            border-bottom: 1px solid #fecaca;
        }

        .account-item-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 20px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
        }

        .account-item-row:last-child {
            border-bottom: none;
        }

        .account-item-row:hover {
            background: #fafafa;
        }

        .account-label-box {
            display: flex;
            flex-direction: column;
        }

        .account-item-name {
            font-weight: 700;
            color: #1e293b;
        }

        .account-method-tags {
            font-size: 11.5px;
            color: #64748b;
            margin-top: 3px;
            line-height: 1.4;
        }

        .account-val {
            font-weight: 800;
            font-family: monospace;
            font-size: 14px;
        }

        .accounting-card-total {
            padding: 14px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 800;
            font-size: 14.5px;
            border-top: 2px solid #e2e8f0;
        }

        .inflow-total {
            background: #dcfce7;
            color: #14532d;
        }

        .outflow-total {
            background: #fee2e2;
            color: #7f1d1d;
        }

        /* ── BANK BREAKDOWN SECTION ── */
        .bank-summary-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            margin-bottom: 24px;
        }

        .bank-pill-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 12.5px;
            margin-right: 10px;
            margin-bottom: 10px;
        }

        /* ── PRINT MEDIA ── */
        @media print {
            .h-hide, .app-sidebar, .app-topbar, .footer, .btn, .filter-quick-btn {
                display: none !important;
            }
            .kpi-grid {
                grid-template-columns: repeat(4, 1fr) !important;
            }
            .accounting-grid {
                grid-template-columns: 1fr 1fr !important;
            }
            body {
                background: #fff !important;
                color: #000 !important;
            }
        }

        @media (max-width: 992px) {
            .kpi-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .accounting-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 767.98px) {
            .kpi-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 8px !important;
                margin-bottom: 14px !important;
            }
            .kpi-card {
                padding: 10px 12px !important;
                border-radius: 10px !important;
                min-height: 72px !important;
            }
            .kpi-title {
                font-size: 10px !important;
                margin-bottom: 3px !important;
                letter-spacing: 0.3px !important;
            }
            .kpi-val {
                font-size: 15px !important;
                letter-spacing: 0 !important;
                line-height: 1.2 !important;
            }
            .kpi-sub {
                font-size: 9.5px !important;
                margin-top: 3px !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
            }
        }
    </style>
@endpush

@section('content')
@php
    $currency = get_setting('com_currency') ?: 'Tk.';
    $selectedDateStr = isset($sdate) ? date('Y-m-d', strtotime($sdate)) : date('Y-m-d');
    $formattedDate = date('d M, Y (l)', strtotime($selectedDateStr));
    $bankAccount = $bankAccount ?? App\Models\BankAccount::where('status', 1)->get();
    $firstBank = $bankAccount->first();
    $prevBal = $firstBank ? previous_balance($firstBank->id, $selectedDateStr) : 0;

    $userBranchId = auth()->user()->branch_id;
    $filterBranchId = session('branch_filter_id', auth()->user()->branch_id);

    if (!empty($dailyCashSummary)) {
        $today_sale = $dailyCashSummary['today_sale'];
        $today_sale_edit = $dailyCashSummary['today_sale_edit'];
        $today_total_due = $dailyCashSummary['today_total_due'];
        $today_due_coll = $dailyCashSummary['today_due_coll'];
        $today_deposit = $dailyCashSummary['today_deposit'];
        $today_expense = $dailyCashSummary['today_expense'];
        $today_purchase = $dailyCashSummary['today_purchase'];
        $today_pur_due_pay = $dailyCashSummary['today_pur_due_pay'];
        $today_transfer = $dailyCashSummary['today_transfer'];
        $today_withdraw = $dailyCashSummary['today_withdraw'];
        $today_total_point_pay = $dailyCashSummary['today_total_point_pay'];
        $today_rtn_pay = $dailyCashSummary['today_rtn_pay'];
        $today_rtn_edit = $dailyCashSummary['today_rtn_edit'];
    } elseif ($userBranchId == 1) {
        if ($filterBranchId) {
            $today_sale = App\Models\BankTransaction::getFakeSum(App\Models\BankTransaction::where('branch_id', $filterBranchId)->whereIn('pay_type', ['invpay', 'invpay_edit'])->where('date', $selectedDateStr), 'amount');
            $today_sale_edit = App\Models\BankTransaction::getFakeSum(App\Models\BankTransaction::where('branch_id', $filterBranchId)->where('pay_type', 'invpay_edit')->where('date', $selectedDateStr), 'amount');
            $today_total_due = App\Models\Invoice::getFakeSum(App\Models\Invoice::where('branch_id', $filterBranchId)->where('date', $selectedDateStr), 'total_due');
            $today_due_coll = App\Models\BankTransaction::getFakeSum(App\Models\BankTransaction::where('branch_id', $filterBranchId)->where('pay_type', 'duepay')->where('date', $selectedDateStr), 'amount');
            $today_deposit = App\Models\BankTransaction::where('branch_id', $filterBranchId)->where('pay_type', 'ownpay')->where('date', $selectedDateStr)->sum('amount');
            $today_expense = App\Models\BankTransaction::where('branch_id', $filterBranchId)->where('pay_type', 'expense')->where('date', $selectedDateStr)->sum('amount');
            $today_purchase = App\Models\BankTransaction::where('branch_id', $filterBranchId)->where('pay_type', 'purchase')->where('date', $selectedDateStr)->sum('amount');
            $today_pur_due_pay = App\Models\BankTransaction::where('branch_id', $filterBranchId)->where('pay_type', 'purdue')->where('date', $selectedDateStr)->sum('amount');
            $today_transfer = App\Models\BankTransaction::where('branch_id', $filterBranchId)->where('pay_type', 'transfer')->where('date', $selectedDateStr)->sum('amount');
            $today_withdraw = App\Models\BankTransaction::where('branch_id', $filterBranchId)->where('pay_type', 'ownwith')->where('date', $selectedDateStr)->sum('amount');
            $today_total_point_pay = App\Models\Invoice::getFakeSum(App\Models\Invoice::where('branch_id', $filterBranchId)->where('date', $selectedDateStr), 'pay_point');
            $today_rtn_pay = App\Models\BankTransaction::where('branch_id', $filterBranchId)->whereIn('pay_type', ['rtn_pay', 'rtn_pay_edit'])->where('date', $selectedDateStr)->sum('amount');
            $today_rtn_edit = App\Models\BankTransaction::where('branch_id', $filterBranchId)->where('pay_type', 'rtn_pay_edit')->where('date', $selectedDateStr)->sum('amount');
        } else {
            $today_sale = App\Models\BankTransaction::getFakeSum(App\Models\BankTransaction::whereIn('pay_type', ['invpay', 'invpay_edit'])->where('date', $selectedDateStr), 'amount');
            $today_sale_edit = App\Models\BankTransaction::getFakeSum(App\Models\BankTransaction::where('pay_type', 'invpay_edit')->where('date', $selectedDateStr), 'amount');
            $today_total_due = App\Models\Invoice::getFakeSum(App\Models\Invoice::where('date', $selectedDateStr), 'total_due');
            $today_due_coll = App\Models\BankTransaction::getFakeSum(App\Models\BankTransaction::where('pay_type', 'duepay')->where('date', $selectedDateStr), 'amount');
            $today_deposit = App\Models\BankTransaction::where('pay_type', 'ownpay')->where('date', $selectedDateStr)->sum('amount');
            $today_expense = App\Models\BankTransaction::where('pay_type', 'expense')->where('date', $selectedDateStr)->sum('amount');
            $today_purchase = App\Models\BankTransaction::where('pay_type', 'purchase')->where('date', $selectedDateStr)->sum('amount');
            $today_pur_due_pay = App\Models\BankTransaction::where('pay_type', 'purdue')->where('date', $selectedDateStr)->sum('amount');
            $today_transfer = App\Models\BankTransaction::where('pay_type', 'transfer')->where('date', $selectedDateStr)->sum('amount');
            $today_withdraw = App\Models\BankTransaction::where('pay_type', 'ownwith')->where('date', $selectedDateStr)->sum('amount');
            $today_total_point_pay = App\Models\Invoice::getFakeSum(App\Models\Invoice::where('date', $selectedDateStr), 'pay_point');
            $today_rtn_pay = App\Models\BankTransaction::whereIn('pay_type', ['rtn_pay', 'rtn_pay_edit'])->where('date', $selectedDateStr)->sum('amount');
            $today_rtn_edit = App\Models\BankTransaction::where('pay_type', 'rtn_pay_edit')->where('date', $selectedDateStr)->sum('amount');
        }
    } else {
        $today_sale = App\Models\BankTransaction::getFakeSum(App\Models\BankTransaction::where('branch_id', $userBranchId)->whereIn('pay_type', ['invpay', 'invpay_edit'])->where('date', $selectedDateStr), 'amount');
        $today_sale_edit = App\Models\BankTransaction::getFakeSum(App\Models\BankTransaction::where('branch_id', $userBranchId)->where('pay_type', 'invpay_edit')->where('date', $selectedDateStr), 'amount');
        $today_total_due = App\Models\Invoice::getFakeSum(App\Models\Invoice::where('branch_id', $userBranchId)->where('date', $selectedDateStr), 'total_due');
        $today_due_coll = App\Models\BankTransaction::getFakeSum(App\Models\BankTransaction::where('branch_id', $userBranchId)->where('pay_type', 'duepay')->where('date', $selectedDateStr), 'amount');
        $today_deposit = App\Models\BankTransaction::where('branch_id', $userBranchId)->where('pay_type', 'ownpay')->where('date', $selectedDateStr)->sum('amount');
        $today_expense = App\Models\BankTransaction::where('branch_id', $userBranchId)->where('pay_type', 'expense')->where('date', $selectedDateStr)->sum('amount');
        $today_purchase = App\Models\BankTransaction::where('branch_id', $userBranchId)->where('pay_type', 'purchase')->where('date', $selectedDateStr)->sum('amount');
        $today_pur_due_pay = App\Models\BankTransaction::where('branch_id', $userBranchId)->where('pay_type', 'purdue')->where('date', $selectedDateStr)->sum('amount');
        $today_transfer = App\Models\BankTransaction::where('branch_id', $userBranchId)->where('pay_type', 'transfer')->where('date', $selectedDateStr)->sum('amount');
        $today_withdraw = App\Models\BankTransaction::where('branch_id', $userBranchId)->where('pay_type', 'ownwith')->where('date', $selectedDateStr)->sum('amount');
        $today_total_point_pay = App\Models\Invoice::where('branch_id', $userBranchId)->where('date', $selectedDateStr)->sum('pay_point');
        $today_rtn_pay = App\Models\BankTransaction::where('branch_id', $userBranchId)->whereIn('pay_type', ['rtn_pay', 'rtn_pay_edit'])->where('date', $selectedDateStr)->sum('amount');
        $today_rtn_edit = App\Models\BankTransaction::where('branch_id', $userBranchId)->where('pay_type', 'rtn_pay_edit')->where('date', $selectedDateStr)->sum('amount');
    }

    $today_total_inc = $today_sale + $today_due_coll + $today_deposit;
    $today_total_exp = $today_expense + $today_purchase + $today_pur_due_pay + $today_withdraw + $today_rtn_pay;
    $today_balance = $today_total_inc - $today_total_exp;
    $closing_balance = (float)$prevBal + $today_balance;
@endphp

<div class="row">
    <div class="col-12">

        {{-- ══ TOP HEADER & DATE FILTER ══ --}}
        <div class="report-header-card h-hide">
            <form action="{{ route('report.daily') }}" method="GET" class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center flex-wrap gap-2">
                    <div class="d-flex align-items-center bg-light px-3 py-1 rounded border">
                        <i class="feather icon-calendar text-primary mr-2"></i>
                        <input type="date" name="start_date" class="form-control form-control-sm border-0 bg-transparent font-weight-bold" 
                               value="{{ $selectedDateStr }}" onchange="this.form.submit()" style="width: 140px; cursor: pointer;">
                    </div>

                    <a href="{{ route('report.daily', ['start_date' => date('Y-m-d')]) }}" 
                       class="filter-quick-btn {{ $selectedDateStr == date('Y-m-d') ? 'active' : '' }}">
                        <i class="fa fa-clock-o mr-1"></i> {{ __('Today') }}
                    </a>
                    <a href="{{ route('report.daily', ['start_date' => date('Y-m-d', strtotime('-1 day'))]) }}" 
                       class="filter-quick-btn {{ $selectedDateStr == date('Y-m-d', strtotime('-1 day')) ? 'active' : '' }}">
                        <i class="fa fa-history mr-1"></i> {{ __('Yesterday') }}
                    </a>
                </div>

                <div class="d-flex align-items-center gap-2">
                    
                    <a href="{{ route('report.daily') }}" class="btn btn-light btn-sm px-3 border font-weight-bold">
                        <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                    </a>
                    <button type="button" class="btn btn-dark btn-sm px-3 shadow-sm font-weight-bold" onclick="window.print()">
                        <i class="feather icon-printer mr-1"></i> {{ __('Print Report') }}
                    </button>
                </div>
            </form>
        </div>

        {{-- ══ HERO KPI 4-CARD BENTO GRID ══ --}}
        <div class="kpi-grid">
            <!-- Card 1: Previous Balance -->
            <div class="kpi-card kpi-blue">
                <div>
                    <div class="kpi-title"><i class="fa fa-archive mr-1"></i> {{ __('Opening Cash (Previous)') }}</div>
                    <div class="kpi-val">{{ number_format((float)$prevBal, 2) }}</div>
                </div>
                <div class="kpi-sub">{{ __('Balance carried forward') }}</div>
            </div>

            <!-- Card 2: Total Inflow -->
            <div class="kpi-card kpi-green">
                <div>
                    <div class="kpi-title"><i class="fa fa-arrow-down mr-1"></i> {{ __('Total Cash In (Inflow)') }}</div>
                    <div class="kpi-val">+{{ number_format($today_total_inc, 2) }}</div>
                </div>
                <div class="kpi-sub text-success">{{ __('Sales + Due Collections') }}</div>
            </div>

            <!-- Card 3: Total Outflow -->
            <div class="kpi-card kpi-red">
                <div>
                    <div class="kpi-title"><i class="fa fa-arrow-up mr-1"></i> {{ __('Total Cash Out (Outflow)') }}</div>
                    <div class="kpi-val">-{{ number_format($today_total_exp, 2) }}</div>
                </div>
                <div class="kpi-sub text-danger">{{ __('Expenses + Purchases + Dues') }}</div>
            </div>

            <!-- Card 4: Net Closing Petty Cash -->
            <div class="kpi-card kpi-indigo">
                <div>
                    <div class="kpi-title"><i class="fa fa-money mr-1"></i> {{ __('Closing Petty Cash') }}</div>
                    <div class="kpi-val">{{ number_format($closing_balance, 2) }} {{ $currency }}</div>
                </div>
                <div class="kpi-sub font-weight-bold text-primary">{{ __('Net available balance') }}</div>
            </div>
        </div>

        {{-- ══ 2-COLUMN DETAILED ACCOUNTING BENTO ══ --}}
        <div class="accounting-grid">

            <!-- Left Card: Inflow (Income) -->
            <div class="accounting-card">
                <div class="accounting-card-header inflow-header">
                    @include('backend.layouts.includes.report-export-toolbar')
                    <span><i class="fa fa-plus-circle mr-1"></i> {{ __('Cash Inflow (Receipts)') }}</span>
                    <span class="badge badge-success px-2 py-1">+{{ number_format($today_total_inc, 2) }}</span>
                </div>

                <div class="accounting-card-body">
                    <!-- Today Sales -->
                    <div class="account-item-row">
                        <div class="account-label-box">
                            <span class="account-item-name">{{ __('Today Cash & Bank Sales') }}</span>
                            <div class="account-method-tags">
                                @foreach ($bankAccount as $cash)
                                    @php
                                        if (!empty($dailyCashSummary)) {
                                            $cash_amount = ($dailyCashSummary['by_type_bank']['invpay'][$cash->id] ?? 0) + ($dailyCashSummary['by_type_bank']['invpay_edit'][$cash->id] ?? 0);
                                        } else {
                                            $cash_amount = App\Models\BankTransaction::getFakeSum(
                                                App\Models\BankTransaction::whereIn('pay_type', ['invpay', 'invpay_edit'])
                                                    ->where('bank_id', $cash->id)
                                                    ->when($filterBranchId && $userBranchId == 1, fn($q) => $q->where('branch_id', $filterBranchId))
                                                    ->when($userBranchId != 1, fn($q) => $q->where('branch_id', $userBranchId))
                                                    ->where('date', $selectedDateStr),
                                                'amount'
                                            );
                                        }
                                    @endphp
                                    @if ($cash_amount > 0)
                                        <span class="badge badge-light border mr-1">🏷️ {{ $cash->bank_name }}: {{ number_format($cash_amount, 2) }}</span>
                                    @endif
                                @endforeach
                                @if(($today_sale_edit ?? 0) > 0)
                                    <span class="badge badge-info text-white mr-1">✏️ {{ __('Includes Edit/Exchange Extra') }}: +{{ number_format($today_sale_edit, 2) }}</span>
                                @endif
                            </div>
                        </div>
                        <span class="account-val text-success">{{ number_format($today_sale, 2) }}</span>
                    </div>

                    <!-- Due Collection -->
                    @if($today_due_coll > 0)
                    <div class="account-item-row">
                        <div class="account-label-box">
                            <span class="account-item-name">{{ __('Customer Due Collections') }}</span>
                            <div class="account-method-tags">
                                @foreach ($bankAccount as $cash)
                                    @php
                                        if (!empty($dailyCashSummary)) {
                                            $due_coll_sub = $dailyCashSummary['by_type_bank']['duepay'][$cash->id] ?? 0;
                                        } else {
                                            $due_coll_sub = App\Models\BankTransaction::getFakeSum(
                                                App\Models\BankTransaction::where('pay_type', 'duepay')
                                                    ->where('bank_id', $cash->id)
                                                    ->when($filterBranchId && $userBranchId == 1, fn($q) => $q->where('branch_id', $filterBranchId))
                                                    ->when($userBranchId != 1, fn($q) => $q->where('branch_id', $userBranchId))
                                                    ->where('date', $selectedDateStr),
                                                'amount'
                                            );
                                        }
                                    @endphp
                                    @if ($due_coll_sub > 0)
                                        <span class="badge badge-light border mr-1">🏷️ {{ $cash->bank_name }}: {{ number_format($due_coll_sub, 2) }}</span>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <span class="account-val text-success">{{ number_format($today_due_coll, 2) }}</span>
                    </div>
                    @endif

                    <!-- Deposit / Capital -->
                    @if($today_deposit > 0)
                    <div class="account-item-row">
                        <div class="account-label-box">
                            <span class="account-item-name">{{ __('Owner Capital Deposit') }}</span>
                        </div>
                        <span class="account-val text-success">{{ number_format($today_deposit, 2) }}</span>
                    </div>
                    @endif

                    <!-- Point Pay -->
                    @if($today_total_point_pay > 0)
                    <div class="account-item-row">
                        <div class="account-label-box">
                            <span class="account-item-name">{{ __('Reward Points Redeemed') }}</span>
                        </div>
                        <span class="account-val text-muted">{{ number_format($today_total_point_pay, 2) }} pts</span>
                    </div>
                    @endif
                </div>

                <div class="accounting-card-total inflow-total">
                    <span>{{ __('Total Today Inflow') }}</span>
                    <span>+{{ number_format($today_total_inc, 2) }} {{ $currency }}</span>
                </div>
            </div>

            <!-- Right Card: Outflow (Expenses & Disbursements) -->
            <div class="accounting-card">
                <div class="accounting-card-header outflow-header">
                    <span><i class="fa fa-minus-circle mr-1"></i> {{ __('Cash Outflow (Disbursements)') }}</span>
                    <span class="badge badge-danger px-2 py-1">-{{ number_format($today_total_exp, 2) }}</span>
                </div>

                <div class="accounting-card-body">
                    <!-- Expenses -->
                    <div class="account-item-row">
                        <div class="account-label-box">
                            <span class="account-item-name">{{ __('General Operating Expenses') }}</span>
                            <div class="account-method-tags">
                                @foreach ($bankAccount as $cash)
                                    @php
                                        if (!empty($dailyCashSummary)) {
                                            $exp_sub = $dailyCashSummary['by_type_bank']['expense'][$cash->id] ?? 0;
                                        } else {
                                            $exp_sub = App\Models\BankTransaction::where('pay_type', 'expense')
                                                ->where('bank_id', $cash->id)
                                                ->when($filterBranchId && $userBranchId == 1, fn($q) => $q->where('branch_id', $filterBranchId))
                                                ->when($userBranchId != 1, fn($q) => $q->where('branch_id', $userBranchId))
                                                ->where('date', $selectedDateStr)
                                                ->sum('amount');
                                        }
                                    @endphp
                                    @if ($exp_sub > 0)
                                        <span class="badge badge-light border mr-1">🏷️ {{ $cash->bank_name }}: {{ number_format($exp_sub, 2) }}</span>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <span class="account-val text-danger">{{ number_format($today_expense, 2) }}</span>
                    </div>

                    <!-- Purchases -->
                    @if($today_purchase > 0)
                    <div class="account-item-row">
                        <div class="account-label-box">
                            <span class="account-item-name">{{ __('Product Purchases Paid') }}</span>
                        </div>
                        <span class="account-val text-danger">{{ number_format($today_purchase, 2) }}</span>
                    </div>
                    @endif

                    <!-- Supplier Due Payments -->
                    @if($today_pur_due_pay > 0)
                    <div class="account-item-row">
                        <div class="account-label-box">
                            <span class="account-item-name">{{ __('Supplier Due Payments') }}</span>
                        </div>
                        <span class="account-val text-danger">{{ number_format($today_pur_due_pay, 2) }}</span>
                    </div>
                    @endif

                    <!-- Return & Edit/Exchange Refunds -->
                    @if($today_rtn_pay > 0)
                    <div class="account-item-row">
                        <div class="account-label-box">
                            <span class="account-item-name">{{ __('Sales Return & Edit Refunds') }}</span>
                            @if(($today_rtn_edit ?? 0) > 0)
                                <div class="account-method-tags">
                                    <span class="badge badge-warning text-dark">✏️ {{ __('Edit/Exchange Cash Refund') }}: {{ number_format($today_rtn_edit, 2) }}</span>
                                </div>
                            @endif
                        </div>
                        <span class="account-val text-danger">{{ number_format($today_rtn_pay, 2) }}</span>
                    </div>
                    @endif

                    <!-- Owner Withdrawals -->
                    @if($today_withdraw > 0)
                    <div class="account-item-row">
                        <div class="account-label-box">
                            <span class="account-item-name">{{ __('Owner Capital Withdrawals') }}</span>
                        </div>
                        <span class="account-val text-danger">{{ number_format($today_withdraw, 2) }}</span>
                    </div>
                    @endif
                </div>

                <div class="accounting-card-total outflow-total">
                    <span>{{ __('Total Today Outflow') }}</span>
                    <span>-{{ number_format($today_total_exp, 2) }} {{ $currency }}</span>
                </div>
            </div>

        </div>

        {{-- ══ DATE-WISE INVOICE SALES & EDIT/EXCHANGE RECONCILIATION (OPTION A) ══ --}}
        @php
            $dm = $daily_metrics ?? null;
            $dAdjs = $daily_adjustments ?? collect();
        @endphp
        @if($dm)
        <div class="bank-summary-card mb-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                <h6 class="font-weight-bold text-uppercase text-muted m-0" style="font-size: 12px; letter-spacing: 0.5px;">
                    <i class="fa fa-balance-scale mr-1 text-primary"></i> {{ __('Date-Wise Net Sales & Profit Summary on') }} {{ $formattedDate }}
                </h6>
                <span class="badge badge-light border text-muted">{{ __('Aligned with Dashboard & Sale Report') }}</span>
            </div>
            <div class="d-flex flex-wrap">
                <div class="bank-pill-badge">
                    <strong class="text-dark">{{ __('Original Invoices') }}:</strong>
                    <span class="font-weight-bold font-monospace text-dark">{{ number_format($dm['base_net_sale'], 2) }} {{ $currency }}</span>
                </div>
                <div class="bank-pill-badge">
                    <strong class="text-dark">{{ __('Edit / Exchange Adjustment') }}:</strong>
                    <span class="font-weight-bold font-monospace {{ $dm['adj_sale_diff'] >= 0 ? 'text-primary' : 'text-danger' }}">
                        {{ $dm['adj_sale_diff'] >= 0 ? '+' : '' }}{{ number_format($dm['adj_sale_diff'], 2) }} {{ $currency }}
                    </span>
                </div>
                @if($dm['return_net_sale'] > 0)
                <div class="bank-pill-badge">
                    <strong class="text-dark">{{ __('Returns') }}:</strong>
                    <span class="font-weight-bold font-monospace text-danger">-{{ number_format($dm['return_net_sale'], 2) }} {{ $currency }}</span>
                </div>
                @endif
                <div class="bank-pill-badge" style="border-color: #3b82f6; background: #eff6ff;">
                    <strong class="text-primary">{{ __('Date Net Sale') }}:</strong>
                    <span class="font-weight-bold font-monospace text-primary">{{ number_format($dm['net_sale'], 2) }} {{ $currency }}</span>
                </div>
                <div class="bank-pill-badge" style="border-color: #10b981; background: #ecfdf5;">
                    <strong class="text-success">{{ __('Date Net Profit') }}:</strong>
                    <span class="font-weight-bold font-monospace {{ $dm['net_profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ $dm['net_profit'] >= 0 ? '+' : '' }}{{ number_format($dm['net_profit'], 2) }} {{ $currency }}
                    </span>
                </div>
            </div>

            @if($dAdjs->count() > 0)
                <div class="table-responsive mt-3">
                    <table class="table table-sm table-bordered mb-0" style="font-size: 12.5px;">
                        <thead class="thead-light">
                            <tr>
                                <th>{{ __('Invoice #') }}</th>
                                <th>{{ __('Original Date') }}</th>
                                <th>{{ __('Type') }}</th>
                                <th class="text-right">{{ __('Old → New Total') }}</th>
                                <th class="text-right">{{ __('Sale Diff') }}</th>
                                <th class="text-right">{{ __('Cash Diff') }}</th>
                                <th class="text-right">{{ __('Profit Diff') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dAdjs as $adj)
                                <tr>
                                    <td>
                                        @if($adj->invoice)
                                            <a href="{{ route('invoice.show', $adj->invoice_id) }}" class="font-weight-bold text-primary">#{{ $adj->invoice->invoice_no }}</a>
                                        @else
                                            #{{ $adj->invoice_id }}
                                        @endif
                                        @if($adj->customer)
                                            <small class="text-muted ml-1">({{ $adj->customer->name }})</small>
                                        @endif
                                    </td>
                                    <td>{{ $adj->original_invoice_date ? date('d M, Y', strtotime($adj->original_invoice_date)) : '-' }}</td>
                                    <td>
                                        <span class="badge {{ $adj->type === 'exchange' ? 'badge-warning text-dark' : 'badge-info text-white' }}">
                                            {{ ucfirst($adj->type) }}
                                        </span>
                                    </td>
                                    <td class="text-right font-monospace">{{ number_format($adj->old_total_amount, 2) }} → {{ number_format($adj->new_total_amount, 2) }}</td>
                                    <td class="text-right font-monospace font-weight-bold {{ $adj->sale_diff >= 0 ? 'text-primary' : 'text-danger' }}">
                                        {{ $adj->sale_diff >= 0 ? '+' : '' }}{{ number_format($adj->sale_diff, 2) }}
                                    </td>
                                    <td class="text-right font-monospace {{ $adj->paid_diff >= 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $adj->paid_diff >= 0 ? '+' : '' }}{{ number_format($adj->paid_diff, 2) }}
                                    </td>
                                    <td class="text-right font-monospace font-weight-bold {{ $adj->profit_diff >= 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $adj->profit_diff >= 0 ? '+' : '' }}{{ number_format($adj->profit_diff, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
        @endif

        {{-- ══ BANK & CASH ACCOUNTS CLOSING SUMMARY ══ --}}
        <div class="bank-summary-card">
            <h6 class="font-weight-bold text-uppercase text-muted mb-3" style="font-size: 12px; letter-spacing: 0.5px;">
                <i class="fa fa-university mr-1"></i> {{ __('Bank & Cash Balances on') }} {{ $formattedDate }}
            </h6>
            <div class="d-flex flex-wrap">
                @foreach ($bankAccount as $cash)
                    @php
                        if (!empty($dailyCashSummary) && array_key_exists($cash->id, $dailyCashSummary['bank_balances'] ?? [])) {
                            $bBal = $dailyCashSummary['bank_balances'][$cash->id];
                        } else {
                            $bBal = function_exists('date_current_balance') ? date_current_balance($cash->id, $selectedDateStr) : (function_exists('bank_balance') ? bank_balance($cash->id) : $cash->balance);
                        }
                    @endphp
                    <div class="bank-pill-badge">
                        <strong class="text-dark">{{ $cash->bank_name }}:</strong>
                        <span class="font-weight-bold font-monospace text-primary">{{ number_format((float)$bBal, 2) }} {{ $currency }}</span>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
@endsection
