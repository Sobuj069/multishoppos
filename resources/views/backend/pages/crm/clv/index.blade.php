@extends('backend.layouts.master')
@section('section-title', __('CRM Suite'))
@section('page-title', __('Customer Lifetime Value (CLV) & Revenue Intelligence'))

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

        .report-table-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            overflow: hidden;
            margin-bottom: 24px;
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

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }

        .kpi-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }

        .kpi-val {
            font-size: 24px;
            font-weight: 800;
            font-family: monospace;
            margin-top: 4px;
        }
    </style>
@endpush

@section('content')
@php
    $currency = get_setting('com_currency') ?: 'Tk.';
@endphp

<div class="row">
    <div class="col-12">

        {{-- ══ KPI SUMMARY ══ --}}
        <div class="kpi-grid">
            <div class="kpi-card border-left border-primary" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Total Cumulative Lifetime Value') }}</div>
                <div class="kpi-val text-primary">{{ number_format($totalSystemLtv, 2) }} {{ $currency }}</div>
                <small class="text-muted">{{ __('Historical customer spend') }}</small>
            </div>

            <div class="kpi-card border-left border-success" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Average Order Value (AOV)') }}</div>
                <div class="kpi-val text-success">{{ number_format($avgSystemAov, 2) }} {{ $currency }}</div>
                <small class="text-success font-weight-bold">{{ __('Average basket size per invoice') }}</small>
            </div>

            <div class="kpi-card border-left border-warning" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Top Spender Benchmark') }}</div>
                <div class="kpi-val text-warning">
                    {{ $topSpender ? number_format($topSpender->total_spent, 2) : 0 }} {{ $currency }}
                </div>
                <small class="text-muted">{{ $topSpender ? $topSpender->name : 'N/A' }}</small>
            </div>
        </div>

        {{-- ══ FILTER ══ --}}
        <div class="report-filter-card">
            <form action="{{ route('crm.clv.index') }}" method="GET">
                <div class="form-row align-items-end">
                    <div class="col-lg-6 col-md-8 col-sm-12 mb-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Search Customer') }}</label>
                        <input type="text" name="search" class="form-control" placeholder="{{ __('Name, Phone, Member ID...') }}" value="{{ request('search') }}" style="height: 38px !important;">
                    </div>

                    <div class="col-lg-6 col-md-4 col-12 mb-3">
                        <div class="d-flex align-items-center gap-1">
                            <button type="submit" class="btn btn-primary btn-sm flex-grow-1 font-weight-bold" style="height: 38px;">
                                <i class="fa fa-sliders mr-1"></i> {{ __('Search') }}
                            </button>
                            <a href="{{ route('crm.clv.index') }}" class="btn btn-light border btn-sm flex-grow-1 font-weight-bold" style="height: 38px; display:flex; align-items:center; justify-content:center;">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- ══ CLV TABLE ══ --}}
        <div class="report-table-card">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="feather icon-trending-up mr-1 text-primary"></i> {{ __('Customer Lifetime Value & Spending Matrix') }}
                </h5>
                <span class="badge badge-light border text-muted">{{ $paginated->total() }} {{ __('Customers') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">#</th>
                            <th>{{ __('Customer Name') }}</th>
                            <th>{{ __('Contact') }}</th>
                            <th style="text-align: center;">{{ __('Total Orders') }}</th>
                            <th style="text-align: right;">{{ __('Average Order Value (AOV)') }}</th>
                            <th style="text-align: center;">{{ __('Orders / Month') }}</th>
                            <th style="text-align: right;">{{ __('Actual Lifetime Spend') }}</th>
                            <th style="text-align: right;">{{ __('Projected Annual CLV') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($paginated as $index => $c)
                            <tr>
                                <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $c->name }}</strong>
                                    @if($c->member_id)
                                        <br><small class="text-muted">ID: {{ $c->member_id }}</small>
                                    @endif
                                </td>
                                <td><span class="font-weight-bold text-dark">{{ $c->phone ?: 'N/A' }}</span></td>
                                <td style="text-align: center; font-family: monospace; font-weight: 700;">
                                    {{ $c->invoices_count }}
                                </td>
                                <td style="text-align: right; font-family: monospace; font-weight: 700; color: #0284c7;">
                                    {{ number_format($c->aov, 2) }} {{ $currency }}
                                </td>
                                <td style="text-align: center;">
                                    <span class="badge badge-light border font-weight-bold">{{ $c->purchase_frequency }}/mo</span>
                                </td>
                                <td style="text-align: right; font-family: monospace; font-size: 13.5px; font-weight: 800; color: #16a34a;">
                                    {{ number_format($c->total_spent, 2) }} {{ $currency }}
                                </td>
                                <td style="text-align: right; font-family: monospace; font-size: 14px; font-weight: 800; color: #7c3aed;">
                                    {{ number_format($c->projected_clv, 2) }} {{ $currency }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="feather icon-trending-up fa-3x mb-3 d-block text-slate-400"></i>
                                    <h6>{{ __('No customer purchasing history found.') }}</h6>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                {{ $paginated->links() }}
            </div>
        </div>

    </div>
</div>
@endsection
