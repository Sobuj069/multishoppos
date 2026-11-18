@extends('backend.layouts.master')
@section('section-title', __('Supplier'))
@section('page-title', __('Supplier Due & Payables Report'))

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

        .kpi-red::before { background: #ef4444; }
        .kpi-blue::before { background: #3b82f6; }
        .kpi-green::before { background: #10b981; }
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

        .kpi-red .kpi-val { color: #dc2626; }
        .kpi-blue .kpi-val { color: #1d4ed8; }
        .kpi-green .kpi-val { color: #047857; }
        .kpi-indigo .kpi-val { color: #4338ca; }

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
            .h-hide, .app-sidebar, .app-topbar, .footer, .btn {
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
    $totalSupplierPayables = 0;
    $totalPurchaseAmount = 0;
    $totalPaidAmount = 0;
    $dueSuppliersCount = 0;

    foreach ($suppliers as $s) {
        $open_bal = open_balance_supplier($s->id, $s->open_receivable, $s->open_payable);
        $p_tot = App\Models\Purchase::where('supplier_id', $s->id)->sum('total_amount');
        $p_paid = App\Models\Purchase::where('supplier_id', $s->id)->sum('total_paid');
        $p_due = App\Models\Purchase::where('supplier_id', $s->id)->sum('total_due');
        $netDue = $p_due + $open_bal;
        if ($netDue > 0) {
            $totalSupplierPayables += $netDue;
            $totalPurchaseAmount += $p_tot;
            $totalPaidAmount += $p_paid;
            $dueSuppliersCount++;
        }
    }
@endphp

<div class="row">
    <div class="col-12">

        {{-- ══ FILTER CARD ══ --}}
        <div class="report-filter-card h-hide">
            <form action="{{ route('report.supplier-due') }}" method="GET">
                <div class="form-row align-items-end">
                    <div class="col-lg-4 col-md-5 col-6 px-1 px-md-2 mb-2 mb-md-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Filter by Supplier') }}</label>
                        <select name="supplier_id" class="select2 form-control">
                            <option value="">{{ __('All Suppliers') }}</option>
                            @foreach ($supliers as $item)
                                <option value="{{ $item->id }}" {{ ($supplier_id == $item->id)? 'selected' : '' }}>
                                    {{ $item->name }}{{ $item->phone ? ' (' . $item->phone . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-4 col-md-4 col-6 px-1 px-md-2 mb-2 mb-md-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Search Phone Number') }}</label>
                        <input type="text" placeholder="{{ __('e.g. 01721551970') }}" name="phone_no" value="{{ $phone_no }}" class="form-control" style="height: 38px !important;">
                    </div>

                    <div class="col-lg-4 col-md-3 col-12 px-1 px-md-2 mb-2 mb-md-3">
                        <div class="d-flex align-items-center gap-1">
                            
                            <a href="{{ route('report.supplier-due') }}" class="btn btn-light border btn-sm flex-grow-1 font-weight-bold" style="height: 38px; display:flex; align-items:center; justify-content:center;">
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

        {{-- ══ KPI 4-CARD HERO BENTO ══ --}}
        <div class="kpi-grid">
            <div class="kpi-card kpi-red">
                <div>
                    <div class="kpi-title"><i class="fa fa-exclamation-circle mr-1"></i> {{ __('Total Supplier Payables') }}</div>
                    <div class="kpi-val">{{ number_format($totalSupplierPayables, 2) }} {{ $currency }}</div>
                </div>
                <div class="kpi-sub text-danger">{{ __('Outstanding debt to pay') }}</div>
            </div>

            <div class="kpi-card kpi-indigo">
                <div>
                    <div class="kpi-title"><i class="fa fa-truck mr-1"></i> {{ __('Payable Suppliers Count') }}</div>
                    <div class="kpi-val">{{ $dueSuppliersCount }}</div>
                </div>
                <div class="kpi-sub font-weight-bold text-primary">{{ __('Creditor vendor accounts') }}</div>
            </div>

            <div class="kpi-card kpi-blue">
                <div>
                    <div class="kpi-title"><i class="fa fa-shopping-bag mr-1"></i> {{ __('Total Procurement Amount') }}</div>
                    <div class="kpi-val">{{ number_format($totalPurchaseAmount, 2) }}</div>
                </div>
                <div class="kpi-sub">{{ __('Total purchases billed') }}</div>
            </div>

            <div class="kpi-card kpi-green">
                <div>
                    <div class="kpi-title"><i class="fa fa-check-circle mr-1"></i> {{ __('Total Payments Disbursed') }}</div>
                    <div class="kpi-val">{{ number_format($totalPaidAmount, 2) }}</div>
                </div>
                <div class="kpi-sub text-success">{{ __('Total cleared payments') }}</div>
            </div>
        </div>

        {{-- ══ DATA TABLE CARD ══ --}}
        <div class="report-table-card print_area">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                    @include('backend.layouts.includes.report-export-toolbar')
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="feather icon-user-plus mr-1 text-danger"></i> {{ __('Supplier Payables Ledger') }}
                </h5>
                <span class="badge badge-light border text-muted">{{ $dueSuppliersCount }} {{ __('Active Payable Records') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">#</th>
                            <th>{{ __('Supplier & Contact') }}</th>
                            <th style="text-align: right;">{{ __('Total Purchased') }}</th>
                            <th style="text-align: right;">{{ __('Total Paid') }}</th>
                            <th style="text-align: right;">{{ __('Invoice Due') }}</th>
                            <th style="text-align: right;">{{ __('Opening Due') }}</th>
                            <th style="text-align: right;">{{ __('Total Outstanding Payable') }}</th>
                            <th style="width: 80px; text-align: center;">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $sl = 1; @endphp
                        @forelse($suppliers as $data)
                            @php
                                $open_balance = open_balance_supplier($data->id, $data->open_receivable, $data->open_payable);
                                $pur_total = App\Models\Purchase::where('supplier_id', $data->id)->sum('total_amount');
                                $pur_paid = App\Models\Purchase::where('supplier_id', $data->id)->sum('total_paid');
                                $pur_due = App\Models\Purchase::where('supplier_id', $data->id)->sum('total_due');
                                $netDue = $pur_due + $open_balance;
                            @endphp
                            @if($netDue > 0)
                                <tr>
                                    <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $sl++ }}</td>
                                    <td>
                                        <strong class="text-dark">{{ $data->name }}</strong>
                                        @if($data->phone)
                                            <br><small class="text-muted"><i class="fa fa-phone mr-1"></i>{{ $data->phone }}</small>
                                        @endif
                                        @if($data->address)
                                            <br><small class="text-muted"><i class="fa fa-map-marker mr-1"></i>{{ $data->address }}</small>
                                        @endif
                                    </td>
                                    <td style="text-align: right; font-family: monospace;">{{ number_format($pur_total, 2) }}</td>
                                    <td style="text-align: right; font-family: monospace; color: #16a34a;">{{ number_format($pur_paid, 2) }}</td>
                                    <td style="text-align: right; font-family: monospace; color: #b45309;">{{ number_format($pur_due, 2) }}</td>
                                    <td style="text-align: right; font-family: monospace; color: #64748b;">{{ number_format($open_balance, 2) }}</td>
                                    <td style="text-align: right; font-weight: 800; font-family: monospace; color: #dc2626; font-size: 14px;">
                                        {{ number_format($netDue, 2) }} {{ $currency }}
                                    </td>
                                    <td style="text-align: center;">
                                        <a href="{{ route('report.supplier-ledger', ['supplier_id' => $data->id]) }}" class="btn btn-light border btn-sm shadow-sm" title="{{ __('View Statement') }}">
                                            <i class="feather icon-file-text"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="feather icon-check-circle fa-3x mb-3 d-block text-success"></i>
                                        <h6>{{ __('No outstanding supplier payables found!') }}</h6>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(method_exists($suppliers, 'links'))
                <div class="p-3 border-top bg-light">
                    {{ $suppliers->links() }}
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
