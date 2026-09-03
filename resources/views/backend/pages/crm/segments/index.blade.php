@extends('backend.layouts.master')
@section('section-title', __('CRM Suite'))
@section('page-title', __('Customer RFM Segmentation & Behavior Analysis'))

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

        .segment-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .segment-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            padding: 18px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            text-decoration: none !important;
            display: block;
            transition: all 0.25s ease;
        }

        .segment-card:hover, .segment-card.active {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        .segment-card.active {
            border-color: #4f46e5;
            background: #f5f3ff;
        }

        .segment-title {
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .segment-count {
            font-size: 24px;
            font-weight: 800;
            font-family: monospace;
            color: #0f172a;
        }

        @media (max-width: 992px) {
            .segment-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 576px) {
            .segment-grid { grid-template-columns: 1fr; }
        }
    </style>
@endpush

@section('content')
@php
    $currency = get_setting('com_currency') ?: 'Tk.';
@endphp

<div class="row">
    <div class="col-12">

        {{-- ══ 4-SEGMENT SELECTOR CARDS ══ --}}
        <div class="segment-grid">
            <a href="{{ route('crm.segments.index', ['segment' => 'all']) }}" class="segment-card {{ $selectedSegment == 'all' ? 'active' : '' }}">
                <div class="segment-title text-muted"><i class="feather icon-users mr-1"></i> {{ __('All Customers') }}</div>
                <div class="segment-count">{{ count($filteredCustomers) }}</div>
                <small class="text-muted">{{ __('Total registered database') }}</small>
            </a>

            <a href="{{ route('crm.segments.index', ['segment' => 'VIP']) }}" class="segment-card {{ $selectedSegment == 'VIP' ? 'active' : '' }}">
                <div class="segment-title text-success"><i class="fa fa-star mr-1"></i> {{ __('⭐ VIP Champions') }}</div>
                <div class="segment-count text-success">{{ $vipCount }}</div>
                <small class="text-muted">{{ __('Spend > ৳50,000 or 8+ orders') }}</small>
            </a>

            <a href="{{ route('crm.segments.index', ['segment' => 'Wholesale']) }}" class="segment-card {{ $selectedSegment == 'Wholesale' ? 'active' : '' }}">
                <div class="segment-title text-primary"><i class="fa fa-briefcase mr-1"></i> {{ __('💼 Wholesale Buyers') }}</div>
                <div class="segment-count text-primary">{{ $wholesaleCount }}</div>
                <small class="text-muted">{{ __('B2B wholesale accounts') }}</small>
            </a>

            <a href="{{ route('crm.segments.index', ['segment' => 'Inactive']) }}" class="segment-card {{ $selectedSegment == 'Inactive' ? 'active' : '' }}">
                <div class="segment-title text-danger"><i class="fa fa-exclamation-triangle mr-1"></i> {{ __('⚠️ Churn Risk / Inactive') }}</div>
                <div class="segment-count text-danger">{{ $inactiveCount }}</div>
                <small class="text-muted">{{ __('No purchase in 60+ days') }}</small>
            </a>
        </div>

        {{-- ══ SEGMENT DATA TABLE ══ --}}
        <div class="report-table-card">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="feather icon-pie-chart mr-1 text-primary"></i> 
                    {{ __('Customer Segment Roster') }}: 
                    <span class="badge badge-primary ml-1">{{ ucfirst($selectedSegment) }}</span>
                </h5>
                <span class="badge badge-light border text-muted">{{ count($filteredCustomers) }} {{ __('Customers') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">#</th>
                            <th>{{ __('Customer Name') }}</th>
                            <th>{{ __('Phone / Contact') }}</th>
                            <th>{{ __('Segment') }}</th>
                            <th style="text-align: center;">{{ __('Total Orders') }}</th>
                            <th style="text-align: right;">{{ __('Lifetime Spend') }}</th>
                            <th>{{ __('Last Purchase') }}</th>
                            <th style="text-align: center;">{{ __('Recency (Days)') }}</th>
                            <th style="text-align: center;">{{ __('Direct Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($filteredCustomers as $index => $c)
                            <tr>
                                <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $c->name }}</strong>
                                    @if($c->email)
                                        <br><small class="text-muted">{{ $c->email }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="font-weight-bold text-dark">{{ $c->phone ?: 'N/A' }}</span>
                                    @if($c->address)
                                        <br><small class="text-muted">{{ Str::limit($c->address, 30) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $c->badge_class }} px-2 py-1 font-weight-bold">
                                        {{ $c->computed_segment }}
                                    </span>
                                </td>
                                <td style="text-align: center; font-family: monospace; font-weight: 700;">
                                    {{ $c->invoices_count }}
                                </td>
                                <td style="text-align: right; font-family: monospace; font-weight: 800; color: #0f172a;">
                                    {{ number_format($c->total_spent ?? 0, 2) }} {{ $currency }}
                                </td>
                                <td>
                                    @if($c->last_purchase_date)
                                        {{ $c->last_purchase_date->format('d M, Y') }}
                                    @else
                                        <span class="text-muted">Never</span>
                                    @endif
                                </td>
                                <td style="text-align: center;">
                                    @if($c->days_since_last <= 30)
                                        <span class="badge badge-success">{{ $c->days_since_last }}d ago</span>
                                    @elseif($c->days_since_last <= 60)
                                        <span class="badge badge-info">{{ $c->days_since_last }}d ago</span>
                                    @elseif($c->days_since_last < 900)
                                        <span class="badge badge-danger">{{ $c->days_since_last }}d ago</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td style="text-align: center;">
                                    <div class="d-inline-flex gap-1">
                                        @if($c->phone)
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $c->phone) }}" target="_blank" class="btn btn-sm btn-outline-success" title="WhatsApp Message">
                                                <i class="fa fa-whatsapp"></i>
                                            </a>
                                            <a href="tel:{{ $c->phone }}" class="btn btn-sm btn-outline-primary ml-1" title="Direct Phone Call">
                                                <i class="fa fa-phone"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="feather icon-users fa-3x mb-3 d-block text-slate-400"></i>
                                    <h6>{{ __('No customers found in this segment.') }}</h6>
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
