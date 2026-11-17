@extends('backend.layouts.master')
@section('section-title', __('CRM Suite'))
@section('page-title', __('CRM Analytics & Customer Intelligence'))

@push('css')
    <style>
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
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        }

        .kpi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }

        .kpi-indigo::before { background: #6366f1; }
        .kpi-emerald::before { background: #10b981; }
        .kpi-amber::before { background: #f59e0b; }
        .kpi-rose::before { background: #f43f5e; }

        .kpi-title {
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #64748b;
            margin-bottom: 8px;
        }

        .kpi-val {
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            font-family: monospace;
            letter-spacing: -0.5px;
        }

        .kpi-indigo .kpi-val { color: #4338ca; }
        .kpi-emerald .kpi-val { color: #047857; }
        .kpi-amber .kpi-val { color: #b45309; }
        .kpi-rose .kpi-val { color: #e11d48; }

        .kpi-sub {
            font-size: 11.5px;
            color: #94a3b8;
            margin-top: 6px;
            font-weight: 600;
        }

        .crm-panel-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .crm-panel-header {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .funnel-step {
            flex: 1;
            padding: 14px;
            text-align: center;
            background: #f8fafc;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            position: relative;
        }

        .funnel-step-title {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            color: #64748b;
        }

        .funnel-step-val {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            margin-top: 4px;
            font-family: monospace;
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
@endphp

<div class="row">
    <div class="col-12">

        {{-- ══ 4-CARD HERO BENTO ══ --}}
        <div class="kpi-grid">
            <div class="kpi-card kpi-indigo">
                <div>
                    <div class="kpi-title"><i class="feather icon-users mr-1"></i> {{ __('Total Leads') }}</div>
                    <div class="kpi-val">{{ $totalLeads }}</div>
                </div>
                <div class="kpi-sub text-primary font-weight-bold">
                    <span class="badge badge-success px-2 py-0.5 mr-1">{{ $conversionRate }}%</span> {{ __('Win/Conversion Rate') }}
                </div>
            </div>

            <div class="kpi-card kpi-emerald">
                <div>
                    <div class="kpi-title"><i class="feather icon-briefcase mr-1"></i> {{ __('Pipeline Deals Value') }}</div>
                    <div class="kpi-val">{{ number_format($pipelineValue, 2) }} {{ $currency }}</div>
                </div>
                <div class="kpi-sub text-success font-weight-bold">
                    {{ $activeDeals }} {{ __('Active In-Progress Deals') }}
                </div>
            </div>

            <div class="kpi-card kpi-amber">
                <div>
                    <div class="kpi-title"><i class="feather icon-clock mr-1"></i> {{ __('Today’s Follow-ups') }}</div>
                    <div class="kpi-val">{{ count($todayActivities) }}</div>
                </div>
                <div class="kpi-sub text-warning font-weight-bold">
                    {{ __('Scheduled calls, visits & meetings') }}
                </div>
            </div>

            <div class="kpi-card kpi-rose">
                <div>
                    <div class="kpi-title"><i class="feather icon-headphones mr-1"></i> {{ __('Open Support Tickets') }}</div>
                    <div class="kpi-val">{{ $openTickets }}</div>
                </div>
                <div class="kpi-sub text-danger font-weight-bold">
                    @if($criticalTickets > 0)
                        <span class="badge badge-danger mr-1">{{ $criticalTickets }} {{ __('Critical') }}</span>
                    @endif
                    {{ __('Customer issues & queries') }}
                </div>
            </div>
        </div>

        {{-- ══ LEAD PIPELINE FUNNEL ══ --}}
        <div class="crm-panel-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="feather icon-filter mr-1 text-primary"></i> {{ __('Lead Stage Funnel Tracker') }}
                </h5>
                <a href="{{ route('crm.leads.index') }}" class="btn btn-sm btn-primary font-weight-bold">
                    <i class="feather icon-plus mr-1"></i> {{ __('Manage Leads') }}
                </a>
            </div>

            <div class="d-flex flex-wrap gap-2" style="gap: 12px;">
                @foreach($leadFunnel as $stage => $count)
                    <div class="funnel-step">
                        <div class="funnel-step-title">{{ $stage }}</div>
                        <div class="funnel-step-val" style="color: {{ $stage == 'Won' ? '#16a34a' : ($stage == 'Lost' ? '#dc2626' : '#4f46e5') }};">
                            {{ $count }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ══ 2-COLUMN ACTION PANELS ══ --}}
        <div class="row">
            <!-- Left: Today's Follow-up Schedule -->
            <div class="col-lg-6 mb-4">
                <div class="crm-panel-card h-100 mb-0">
                    <div class="crm-panel-header">
                        <h6 class="m-0 font-weight-bold text-dark">
                            <i class="feather icon-calendar mr-1 text-warning"></i> {{ __('Today’s Follow-up Actions') }}
                        </h6>
                        <a href="{{ route('crm.activities.index') }}" class="text-xs font-weight-bold text-primary">{{ __('View All →') }}</a>
                    </div>
                    <div class="p-3">
                        @forelse($todayActivities as $act)
                            <div class="p-3 mb-2 rounded border bg-light d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge badge-primary px-2 py-1">{{ $act->type }}</span>
                                        <strong class="text-dark">{{ $act->subject }}</strong>
                                    </div>
                                    <small class="text-muted mt-1 d-block">
                                        @if($act->customer)
                                            <i class="feather icon-user mr-1"></i>{{ $act->customer->name }} ({{ $act->customer->phone }})
                                        @elseif($act->lead)
                                            <i class="feather icon-user-plus mr-1"></i>Lead: {{ $act->lead->name }} ({{ $act->lead->phone }})
                                        @endif
                                    </small>
                                </div>
                                <form action="{{ route('crm.activities.toggle', $act->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="{{ __('Mark Completed') }}">
                                        <i class="feather icon-check"></i>
                                    </button>
                                </form>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted">
                                <i class="feather icon-check-circle fa-2x mb-2 d-block text-success"></i>
                                <span>{{ __('All follow-ups for today are complete!') }}</span>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Right: Recent Leads -->
            <div class="col-lg-6 mb-4">
                <div class="crm-panel-card h-100 mb-0">
                    <div class="crm-panel-header">
                        <h6 class="m-0 font-weight-bold text-dark">
                            <i class="feather icon-user-plus mr-1 text-primary"></i> {{ __('Recent Prospective Leads') }}
                        </h6>
                        <a href="{{ route('crm.leads.index') }}" class="text-xs font-weight-bold text-primary">{{ __('All Leads →') }}</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>{{ __('Name') }}</th>
                                    <th>{{ __('Source') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th style="text-align: right;">{{ __('Est. Value') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentLeads as $lead)
                                    <tr>
                                        <td>
                                            <strong>{{ $lead->name }}</strong>
                                            @if($lead->phone)
                                                <br><small class="text-muted">{{ $lead->phone }}</small>
                                            @endif
                                        </td>
                                        <td><span class="badge badge-light border">{{ $lead->source }}</span></td>
                                        <td>
                                            <span class="badge {{ $lead->status == 'Won' ? 'badge-success' : ($lead->status == 'Lost' ? 'badge-danger' : 'badge-primary') }}">
                                                {{ $lead->status }}
                                            </span>
                                        </td>
                                        <td style="text-align: right; font-family: monospace; font-weight: 700;">
                                            {{ number_format($lead->estimated_value, 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            {{ __('No leads registered yet.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
