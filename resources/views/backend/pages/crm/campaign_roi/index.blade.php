@extends('backend.layouts.master')
@section('section-title', __('CRM Suite'))
@section('page-title', __('Marketing Campaign & Lead Source ROI Analytics'))

@push('css')
    <style>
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
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Total Tracked Inbound Leads') }}</div>
                <div class="kpi-val text-primary">{{ $totalLeadsCount }}</div>
                <small class="text-muted">{{ __('Across all advertising & organic channels') }}</small>
            </div>

            <div class="kpi-card border-left border-success" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Total Converted Revenue') }}</div>
                <div class="kpi-val text-success">{{ number_format($totalWonRevenue, 2) }} {{ $currency }}</div>
                <small class="text-success font-weight-bold">{{ __('Revenue attributed to marketing channels') }}</small>
            </div>

            <div class="kpi-card border-left border-warning" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Top Performing Channel') }}</div>
                <div class="kpi-val text-warning">
                    {{ $topChannel ? $topChannel->source : 'N/A' }}
                </div>
                <small class="text-muted">{{ $topChannel ? number_format($topChannel->won_revenue, 2) . ' ' . $currency . ' revenue' : '' }}</small>
            </div>
        </div>

        {{-- ══ ROI CHANNELS TABLE ══ --}}
        <div class="report-table-card">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="feather icon-pie-chart mr-1 text-primary"></i> {{ __('Marketing Acquisition Channel Attribution & Conversion ROI') }}
                </h5>
                <span class="badge badge-light border text-muted">{{ count($sourceAnalytics) }} {{ __('Channels') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">#</th>
                            <th>{{ __('Acquisition Channel / Source') }}</th>
                            <th style="text-align: center;">{{ __('Total Leads') }}</th>
                            <th style="text-align: center;">{{ __('Won Customers') }}</th>
                            <th>{{ __('Conversion Rate (%)') }}</th>
                            <th style="text-align: right;">{{ __('Pipeline Potential') }}</th>
                            <th style="text-align: right;">{{ __('Actual Won Revenue') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sourceAnalytics as $index => $src)
                            <tr>
                                <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $loop->iteration }}</td>
                                <td>
                                    <strong class="text-dark">{{ $src->source }}</strong>
                                </td>
                                <td style="text-align: center; font-family: monospace; font-weight: 700;">
                                    {{ $src->total_leads }}
                                </td>
                                <td style="text-align: center; font-family: monospace; font-weight: 700; color: #16a34a;">
                                    {{ $src->won_leads }}
                                </td>
                                <td style="min-width: 170px;">
                                    <div class="d-flex justify-content-between text-xs font-weight-bold mb-1">
                                        <span>{{ $src->conversion_rate }}%</span>
                                    </div>
                                    <div class="progress" style="height: 6px; border-radius: 999px;">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $src->conversion_rate }}%;"></div>
                                    </div>
                                </td>
                                <td style="text-align: right; font-family: monospace; font-weight: 700; color: #64748b;">
                                    {{ number_format($src->pipeline_value, 2) }} {{ $currency }}
                                </td>
                                <td style="text-align: right; font-family: monospace; font-size: 14px; font-weight: 800; color: #16a34a;">
                                    {{ number_format($src->won_revenue, 2) }} {{ $currency }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="feather icon-pie-chart fa-3x mb-3 d-block text-slate-400"></i>
                                    <h6>{{ __('No campaign channel data recorded.') }}</h6>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
