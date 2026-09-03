@extends('backend.layouts.master')
@section('section-title', __('CRM Suite'))
@section('page-title', __('Deals & Opportunities'))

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
            font-size: 22px;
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
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Active Pipeline Value') }}</div>
                <div class="kpi-val text-primary">{{ number_format($totalPipeline, 2) }} {{ $currency }}</div>
                <small class="text-muted">{{ $activeCount }} {{ __('Open Deals') }}</small>
            </div>
            <div class="kpi-card border-left border-success" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Total Won Revenue') }}</div>
                <div class="kpi-val text-success">{{ number_format($wonAmount, 2) }} {{ $currency }}</div>
                <small class="text-success font-weight-bold">{{ __('Closed Deals') }}</small>
            </div>
            <div class="kpi-card border-left border-info" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Total Deal Entries') }}</div>
                <div class="kpi-val text-dark">{{ $deals->total() }}</div>
                <small class="text-muted">{{ __('Across all sales reps') }}</small>
            </div>
        </div>

        {{-- ══ FILTER & ACTIONS ══ --}}
        <div class="report-filter-card">
            <form action="{{ route('crm.deals.index') }}" method="GET">
                <div class="form-row align-items-end">
                    <div class="col-lg-4 col-md-5 col-sm-6 mb-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Search Deal / Customer') }}</label>
                        <input type="text" name="search" class="form-control" placeholder="{{ __('Deal title, Customer name...') }}" value="{{ request('search') }}" style="height: 38px !important;">
                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-6 mb-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Deal Stage') }}</label>
                        <select class="form-control select2" name="stage">
                            <option value="all">{{ __('All Stages') }}</option>
                            @foreach(['Discovery', 'Proposal', 'Negotiation', 'Won', 'Lost'] as $stg)
                                <option value="{{ $stg }}" {{ request('stage') == $stg ? 'selected' : '' }}>{{ $stg }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-5 col-md-4 col-12 mb-3">
                        <div class="d-flex align-items-center gap-1">
                            <button type="submit" class="btn btn-primary btn-sm flex-grow-1 font-weight-bold" style="height: 38px;">
                                <i class="fa fa-sliders mr-1"></i> {{ __('Filter') }}
                            </button>
                            <a href="{{ route('crm.deals.index') }}" class="btn btn-light border btn-sm flex-grow-1 font-weight-bold" style="height: 38px; display:flex; align-items:center; justify-content:center;">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                            <button type="button" class="btn btn-success btn-sm flex-grow-1 font-weight-bold" style="height: 38px;" data-toggle="modal" data-target="#createDealModal">
                                <i class="feather icon-plus mr-1"></i> {{ __('New Deal') }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- ══ DEALS TABLE ══ --}}
        <div class="report-table-card">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="feather icon-briefcase mr-1 text-primary"></i> {{ __('Deals Pipeline') }}
                </h5>
                <span class="badge badge-light border text-muted">{{ $deals->total() }} {{ __('Deals') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">#</th>
                            <th>{{ __('Deal Title') }}</th>
                            <th>{{ __('Client / Lead') }}</th>
                            <th>{{ __('Stage') }}</th>
                            <th style="text-align: right;">{{ __('Amount') }}</th>
                            <th style="text-align: center;">{{ __('Probability') }}</th>
                            <th>{{ __('Close Date') }}</th>
                            <th>{{ __('Assigned Rep') }}</th>
                            <th style="text-align: center;">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($deals as $index => $deal)
                            <tr>
                                <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $index + 1 }}</td>
                                <td><strong>{{ $deal->title }}</strong></td>
                                <td>
                                    @if($deal->customer)
                                        <span class="badge badge-info px-2 py-0.5"><i class="feather icon-user mr-1"></i>{{ $deal->customer->name }}</span>
                                    @elseif($deal->lead)
                                        <span class="badge badge-light border"><i class="feather icon-user-plus mr-1"></i>Lead: {{ $deal->lead->name }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $deal->stage == 'Won' ? 'badge-success' : ($deal->stage == 'Lost' ? 'badge-danger' : 'badge-primary') }} px-2 py-1">
                                        {{ $deal->stage }}
                                    </span>
                                </td>
                                <td style="text-align: right; font-family: monospace; font-weight: 800; color: #0f172a;">
                                    {{ number_format($deal->amount, 2) }}
                                </td>
                                <td style="text-align: center;">
                                    <span class="badge badge-light border font-weight-bold">{{ $deal->probability }}%</span>
                                </td>
                                <td>{{ $deal->expected_close_date ? date('d M, Y', strtotime($deal->expected_close_date)) : '—' }}</td>
                                <td>{{ $deal->assignedUser?->name ?: 'Unassigned' }}</td>
                                <td style="text-align: center;">
                                    <form action="{{ route('crm.deals.destroy', $deal->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this deal?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="feather icon-trash-2"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="feather icon-briefcase fa-3x mb-3 d-block text-slate-400"></i>
                                    <h6>{{ __('No deals recorded yet.') }}</h6>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                {{ $deals->links() }}
            </div>
        </div>

    </div>
</div>

{{-- CREATE DEAL MODAL --}}
<div class="modal fade" id="createDealModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="{{ route('crm.deals.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">{{ __('Create New Deal') }}</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Deal Title *') }}</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. 50x POS Hardware Package" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Link Customer') }}</label>
                            <select name="customer_id" class="form-control select2">
                                <option value="">{{ __('None (or select Lead)') }}</option>
                                @foreach($customers as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Link Lead') }}</label>
                            <select name="lead_id" class="form-control select2">
                                <option value="">{{ __('None') }}</option>
                                @foreach($leads as $l)
                                    <option value="{{ $l->id }}">{{ $l->name }} ({{ $l->phone }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Deal Value (৳) *') }}</label>
                            <input type="number" step="0.01" name="amount" class="form-control" placeholder="75000" required>
                        </div>
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Win Probability (%)') }}</label>
                            <input type="number" min="0" max="100" name="probability" class="form-control" value="60">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Stage') }}</label>
                            <select name="stage" class="form-control">
                                <option value="Discovery">Discovery</option>
                                <option value="Proposal">Proposal</option>
                                <option value="Negotiation">Negotiation</option>
                                <option value="Won">Won</option>
                                <option value="Lost">Lost</option>
                            </select>
                        </div>
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Expected Close Date') }}</label>
                            <input type="date" name="expected_close_date" class="form-control">
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Assigned Sales Rep') }}</label>
                        <select name="assigned_to" class="form-control">
                            <option value="">{{ __('Assign to Myself') }}</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">{{ __('Save Deal') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
