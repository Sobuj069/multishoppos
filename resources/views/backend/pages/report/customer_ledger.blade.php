@extends('backend.layouts.master')
@section('section-title', __('Report'))
@section('page-title', __('Customer Ledger Statement'))

@push('css')
    <style>
        .report-filter-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.03);
        }

        .filter-quick-btn {
            padding: 5px 12px;
            font-size: 12px;
            font-weight: 700;
            border-radius: 6px;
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
        .kpi-amber::before { background: #f59e0b; }
        .kpi-red::before { background: #ef4444; }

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
        .kpi-amber .kpi-val { color: #b45309; }
        .kpi-red .kpi-val { color: #dc2626; }

        .kpi-sub {
            font-size: 11.5px;
            color: #94a3b8;
            margin-top: 6px;
            font-weight: 600;
        }

        .report-table-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            overflow: hidden;
        }

        .report-table thead th {
            background: #0f172a;
            color: #ffffff;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 10px 14px;
            border: none;
        }

        .report-table tbody td {
            padding: 10px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            font-size: 12.5px;
            vertical-align: middle;
        }

        @media print {
            .h-hide, .app-sidebar, .app-topbar, .footer, .btn, .filter-quick-btn {
                display: none !important;
            }
            .kpi-grid {
                grid-template-columns: repeat(4, 1fr) !important;
            }
            .report-table-card {
                border: none !important;
                box-shadow: none !important;
            }
        }

        @media (max-width: 992px) {
            .kpi-grid { grid-template-columns: repeat(2, 1fr); }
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
    $sdateStr = isset($sdate) ? date('Y-m-d', strtotime($sdate)) : date('Y-m-01');
    $edateStr = isset($edate) ? date('Y-m-d', strtotime($edate)) : date('Y-m-d');

    $prevBal = $previous_balance ?? 0;
    $totDebit = isset($transaction) ? $transaction->sum('debit') : 0;
    $totCredit = isset($transaction) ? $transaction->sum('credit') : 0;
    $closingBal = $prevBal + $totDebit - $totCredit;
@endphp

<div class="row">
    <div class="col-12">

        {{-- ══ FILTER CARD ══ --}}
        <div class="report-filter-card h-hide" id="h-hide">
            <form action="{{ route('report.customer-ledger') }}" method="GET">
                <div class="form-row align-items-end">
                    <div class="col-lg-4 col-md-5 col-12 px-1 px-md-2 mb-2 mb-md-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Select Customer *') }}</label>
                        <select class="select2 form-control" id="customer" name="customer_id" required>
                            <option value="">{{ __('Select Customer') }}</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    @isset($oneCustomer) @if ($customer->id == $oneCustomer->id) selected @endif @endisset>
                                    {{ $customer->name }}{{ $customer->phone ? ' (' . $customer->phone . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-6 col-6 px-1 px-md-2 mb-2 mb-md-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Start Date') }}</label>
                        <input type="date" name="start_date" class="form-control" style="height: 38px !important;" value="{{ $sdateStr }}">
                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-6 col-6 px-1 px-md-2 mb-2 mb-md-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('End Date') }}</label>
                        <input type="date" name="end_date" class="form-control" style="height: 38px !important;" value="{{ $edateStr }}">
                    </div>

                    <div class="col-lg-2 col-md-6 col-12 px-1 px-md-2 mb-2 mb-md-3">
                        <div class="d-flex align-items-center gap-1">
                            
                            <a href="{{ route('report.customer-ledger') }}" class="btn btn-light border btn-sm flex-grow-1 font-weight-bold" style="height: 38px; display:flex; align-items:center; justify-content:center;">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                            <button type="button" class="btn btn-dark btn-sm flex-grow-1 font-weight-bold" style="height: 38px;" onclick="window.print()">
                                <i class="feather icon-printer"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        @if(isset($oneCustomer))
            {{-- ══ KPI 4-CARD HERO BENTO ══ --}}
            <div class="kpi-grid">
                <div class="kpi-card kpi-blue">
                    <div>
                        <div class="kpi-title"><i class="fa fa-archive mr-1"></i> {{ __('Opening Balance') }}</div>
                        <div class="kpi-val">{{ number_format($prevBal, 2) }}</div>
                    </div>
                    <div class="kpi-sub">{{ __('Balance before period') }}</div>
                </div>

                <div class="kpi-card kpi-amber">
                    <div>
                        <div class="kpi-title"><i class="fa fa-plus-circle mr-1"></i> {{ __('Total Debits (Sales/Billed)') }}</div>
                        <div class="kpi-val">+{{ number_format($totDebit, 2) }}</div>
                    </div>
                    <div class="kpi-sub text-warning">{{ __('New charges in period') }}</div>
                </div>

                <div class="kpi-card kpi-green">
                    <div>
                        <div class="kpi-title"><i class="fa fa-minus-circle mr-1"></i> {{ __('Total Credits (Paid/Adjusted)') }}</div>
                        <div class="kpi-val">-{{ number_format($totCredit, 2) }}</div>
                    </div>
                    <div class="kpi-sub text-success">{{ __('Payments received') }}</div>
                </div>

                <div class="kpi-card kpi-red">
                    <div>
                        <div class="kpi-title"><i class="fa fa-balance-scale mr-1"></i> {{ __('Closing Outstanding Balance') }}</div>
                        <div class="kpi-val">{{ number_format($closingBal, 2) }} {{ $currency }}</div>
                    </div>
                    <div class="kpi-sub font-weight-bold text-danger">{{ __('Net dues payable') }}</div>
                </div>
            </div>

            {{-- ══ DATA TABLE CARD ══ --}}
            <div class="report-table-card print_area">
                <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                    @include('backend.layouts.includes.report-export-toolbar')
                    <div>
                        <h5 class="m-0 font-weight-bold text-dark">
                            <i class="feather icon-book-open mr-1 text-primary"></i> 
                            {{ $oneCustomer->name }}
                        </h5>
                        <small class="text-muted">
                            <i class="fa fa-phone mr-1"></i>{{ $oneCustomer->phone ?: 'N/A' }} | 
                            <i class="fa fa-map-marker mr-1"></i>{{ $oneCustomer->address ?: 'N/A' }}
                        </small>
                    </div>
                    <span class="badge badge-light border text-muted ml-2 font-weight-normal">{{ date('d M, Y', strtotime($sdateStr)) }} — {{ date('d M, Y', strtotime($edateStr)) }}</span>
                </div>

                <div class="table-responsive">
                    <table class="table report-table mb-0">
                        <thead>
                            <tr>
                                <th style="width: 45px; text-align: center;">#</th>
                                <th>{{ __('Date') }}</th>
                                <th>{{ __('Particulars') }}</th>
                                <th style="text-align: right;">{{ __('Debit (Billed)') }}</th>
                                <th style="text-align: right;">{{ __('Credit (Paid)') }}</th>
                                <th style="text-align: right;">{{ __('Running Balance') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $running = $prevBal;
                                $rowSl = 1;
                            @endphp
                            <!-- Opening Balance Row -->
                            <tr style="background-color: #f8fafc;">
                                <td style="text-align: center; color: #64748b; font-weight: 600;">-</td>
                                <td>{{ date('d M, Y', strtotime($sdateStr)) }}</td>
                                <td><strong>{{ __('Opening Balance Carried Forward') }}</strong></td>
                                <td style="text-align: right; font-family: monospace;">-</td>
                                <td style="text-align: right; font-family: monospace;">-</td>
                                <td style="text-align: right; font-weight: 800; font-family: monospace; color: #0f172a;">
                                    {{ number_format($running, 2) }}
                                </td>
                            </tr>

                            @forelse($transaction as $data)
                                @php
                                    $debit = (float)$data->debit;
                                    $credit = (float)$data->credit;
                                    $running = $running + $debit - $credit;
                                @endphp
                                <tr>
                                    <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $rowSl++ }}</td>
                                    <td style="white-space: nowrap;">{{ date('d M, Y', strtotime($data->date)) }}</td>
                                    <td>
                                        @if ($data->transaction_type == 'Invoice')
                                            <span class="badge badge-light border text-dark font-weight-bold">
                                                Invoice #{{ $data->invoice?->invoice_no }}
                                            </span>
                                        @elseif ($data->transaction_type == 'Received from Customer')
                                            <span class="badge badge-success px-2 py-1">
                                                <i class="fa fa-arrow-down mr-1"></i>Payment Received
                                            </span>
                                        @else
                                            {{ $data->transaction_type }}
                                        @endif
                                    </td>
                                    <td style="text-align: right; font-family: monospace; color: #b45309;">
                                        {{ $debit > 0 ? number_format($debit, 2) : '-' }}
                                    </td>
                                    <td style="text-align: right; font-family: monospace; color: #16a34a;">
                                        {{ $credit > 0 ? number_format($credit, 2) : '-' }}
                                    </td>
                                    <td style="text-align: right; font-weight: 800; font-family: monospace; color: {{ $running >= 0 ? '#dc2626' : '#16a34a' }};">
                                        {{ number_format($running, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        {{ __('No transactions found in this period.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="report-table-card p-5 text-center text-muted">
                <i class="feather icon-user fa-3x mb-3 d-block text-slate-400"></i>
                <h6>{{ __('Please select a customer from the dropdown above to generate their ledger statement.') }}</h6>
            </div>
        @endif

    </div>
</div>
@endsection
