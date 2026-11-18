@extends('backend.layouts.master')
@section('section-title', __('Report'))
@section('page-title', __('Daily Stock Movement Report'))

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

        .kpi-green::before { background: #10b981; }
        .kpi-blue::before { background: #3b82f6; }
        .kpi-indigo::before { background: #6366f1; }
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

        .kpi-green .kpi-val { color: #047857; }
        .kpi-blue .kpi-val { color: #1d4ed8; }
        .kpi-indigo .kpi-val { color: #4338ca; }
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
    $sdateStr = isset($sdate) ? date('Y-m-d', strtotime($sdate)) : date('Y-m-d');
    $edateStr = isset($edate) ? date('Y-m-d', strtotime($edate)) : date('Y-m-d');

    $quantities = $productQuantities ?? [];
    $kpi_in = 0;
    $kpi_out = 0;
    $kpi_transfer = 0;
    $kpi_damage = 0;

    foreach ($quantities as $pQ) {
        $kpi_in += ($pQ['purchase'] ?? 0) + ($pQ['receive'] ?? 0);
        $kpi_out += ($pQ['invoice'] ?? 0) + ($pQ['transfer'] ?? 0);
        $kpi_transfer += ($pQ['transfer'] ?? 0);
        $kpi_damage += ($pQ['damage'] ?? 0);
    }
@endphp

<div class="row">
    <div class="col-12">

        {{-- ══ FILTER CARD ══ --}}
        <div class="report-filter-card h-hide" id="h-hide">
            <form action="{{ route('report.daily.stock') }}" method="GET">
                <div class="form-row align-items-end">
                    <div class="col-lg-3 col-md-4 col-sm-6 col-12 px-1 px-md-2 mb-2 mb-md-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Search Barcode / Name') }}</label>
                        <input type="text" name="barcode" class="form-control barcode-filter-input" data-barcode-input style="height: 38px !important;"
                            placeholder="{{ __('Scan Barcode / Product') }}" value="{{ $barcode ?? '' }}">
                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-6 col-6 px-1 px-md-2 mb-2 mb-md-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Start Date') }}</label>
                        <input type="date" name="start_date" class="form-control" style="height: 38px !important;" value="{{ $sdateStr }}">
                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-6 col-6 px-1 px-md-2 mb-2 mb-md-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('End Date') }}</label>
                        <input type="date" name="end_date" class="form-control" style="height: 38px !important;" value="{{ $edateStr }}">
                    </div>

                    <div class="col-lg-3 col-md-6 col-12 px-1 px-md-2 mb-2 mb-md-3">
                        <div class="d-flex align-items-center gap-1">
                            
                            <a href="{{ route('report.daily.stock') }}" class="btn btn-light border btn-sm flex-grow-1 font-weight-bold" style="height: 38px; display:flex; align-items:center; justify-content:center;">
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
            <div class="kpi-card kpi-green">
                <div>
                    <div class="kpi-title"><i class="fa fa-arrow-down mr-1"></i> {{ __('Total Stock In (Received)') }}</div>
                    <div class="kpi-val">+{{ number_format($kpi_in, 0) }}</div>
                </div>
                <div class="kpi-sub text-success">{{ __('Purchases + Inter-branch Inflow') }}</div>
            </div>

            <div class="kpi-card kpi-blue">
                <div>
                    <div class="kpi-title"><i class="fa fa-arrow-up mr-1"></i> {{ __('Total Stock Out (Sold)') }}</div>
                    <div class="kpi-val">-{{ number_format($kpi_out, 0) }}</div>
                </div>
                <div class="kpi-sub text-primary">{{ __('Sales volume delivered') }}</div>
            </div>

            <div class="kpi-card kpi-indigo">
                <div>
                    <div class="kpi-title"><i class="fa fa-exchange mr-1"></i> {{ __('Transferred Units') }}</div>
                    <div class="kpi-val">{{ number_format($kpi_transfer, 0) }}</div>
                </div>
                <div class="kpi-sub font-weight-bold text-primary">{{ __('Branch stock distribution') }}</div>
            </div>

            <div class="kpi-card kpi-red">
                <div>
                    <div class="kpi-title"><i class="fa fa-trash-o mr-1"></i> {{ __('Damaged / Written Off') }}</div>
                    <div class="kpi-val">{{ number_format($kpi_damage, 0) }}</div>
                </div>
                <div class="kpi-sub text-danger">{{ __('Loss units registered') }}</div>
            </div>
        </div>

        {{-- ══ DATA TABLE CARD ══ --}}
        <div class="report-table-card print_area">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                    @include('backend.layouts.includes.report-export-toolbar')
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="feather icon-calendar mr-1 text-primary"></i> 
                    {{ __('Stock Movement Journal') }} 
                    <span class="badge badge-light border text-muted ml-2 font-weight-normal">{{ date('d M, Y', strtotime($sdateStr)) }} — {{ date('d M, Y', strtotime($edateStr)) }}</span>
                </h5>
                <span class="badge badge-light border text-muted">{{ count($products ?? []) }} {{ __('Tracked Products') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">#</th>
                            <th>{{ __('Product Name') }}</th>
                            <th style="text-align: center;">{{ __('Stock In') }}</th>
                            <th style="text-align: center;">{{ __('Transfer Out') }}</th>
                            <th style="text-align: center;">{{ __('Transfer In') }}</th>
                            <th style="text-align: center;">{{ __('Sold Out') }}</th>
                            <th style="text-align: center;">{{ __('Returned') }}</th>
                            <th style="text-align: center;">{{ __('Damaged') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (isset($products) && count($products) > 0)
                            @foreach($products as $index => $product)
                                @php
                                    $q = $quantities[$product->id] ?? [
                                        'purchase' => 0,
                                        'transfer' => 0,
                                        'receive'  => 0,
                                        'invoice'  => 0,
                                        'return'   => 0,
                                        'damage'   => 0,
                                    ];
                                @endphp
                                <tr>
                                    <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $product->name }}</strong>
                                        @if($product->barcode)
                                            <br><small class="text-muted font-monospace">{{ $product->barcode }}</small>
                                        @endif
                                    </td>
                                    <td style="text-align: center; font-weight: 700; color: #16a34a;">
                                        {{ number_format($q['purchase'], 2) }}
                                    </td>
                                    <td style="text-align: center; font-family: monospace; color: #b45309;">
                                        {{ number_format($q['transfer'], 2) }}
                                    </td>
                                    <td style="text-align: center; font-family: monospace; color: #2563eb;">
                                        {{ number_format($q['receive'], 2) }}
                                    </td>
                                    <td style="text-align: center; font-weight: 700; color: #dc2626;">
                                        {{ number_format($q['invoice'], 2) }}
                                    </td>
                                    <td style="text-align: center; font-family: monospace; color: #64748b;">
                                        {{ number_format($q['return'], 2) }}
                                    </td>
                                    <td style="text-align: center; font-family: monospace; color: #dc2626;">
                                        {{ number_format($q['damage'], 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="feather icon-inbox fa-3x mb-3 d-block text-slate-400"></i>
                                        <h6>{{ __('No stock movements found for the selected date.') }}</h6>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
