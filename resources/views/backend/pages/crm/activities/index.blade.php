@extends('backend.layouts.master')
@section('section-title', __('CRM Suite'))
@section('page-title', __('Customer Interactions & Follow-ups'))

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
<div class="row">
    <div class="col-12">

        {{-- ══ KPI SUMMARY ══ --}}
        <div class="kpi-grid">
            <div class="kpi-card border-left border-warning" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Due Today') }}</div>
                <div class="kpi-val text-warning">{{ $todayCount }}</div>
                <small class="text-muted">{{ __('Scheduled follow-ups for today') }}</small>
            </div>
            <div class="kpi-card border-left border-danger" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Overdue Actions') }}</div>
                <div class="kpi-val text-danger">{{ $overdueCount }}</div>
                <small class="text-danger font-weight-bold">{{ __('Requires immediate attention') }}</small>
            </div>
            <div class="kpi-card border-left border-success" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Completed Follow-ups') }}</div>
                <div class="kpi-val text-success">{{ $completedCount }}</div>
                <small class="text-success font-weight-bold">{{ __('Successful customer touchpoints') }}</small>
            </div>
        </div>

        {{-- ══ FILTER BAR ══ --}}
        <div class="report-filter-card">
            <form action="{{ route('crm.activities.index') }}" method="GET">
                <div class="form-row align-items-end">
                    <div class="col-lg-3 col-md-3 col-sm-6 mb-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Filter by Status') }}</label>
                        <select class="form-control select2" name="filter">
                            <option value="">{{ __('All Activities') }}</option>
                            <option value="today" {{ request('filter') == 'today' ? 'selected' : '' }}>{{ __('Today’s Follow-ups') }}</option>
                            <option value="pending" {{ request('filter') == 'pending' ? 'selected' : '' }}>{{ __('Pending Only') }}</option>
                            <option value="overdue" {{ request('filter') == 'overdue' ? 'selected' : '' }}>{{ __('Overdue Only') }}</option>
                            <option value="completed" {{ request('filter') == 'completed' ? 'selected' : '' }}>{{ __('Completed Only') }}</option>
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-3 col-sm-6 mb-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Type') }}</label>
                        <select class="form-control select2" name="type">
                            <option value="all">{{ __('All Interaction Types') }}</option>
                            @foreach(['Call', 'Meeting', 'WhatsApp', 'Email', 'Note', 'Visit'] as $tp)
                                <option value="{{ $tp }}" {{ request('type') == $tp ? 'selected' : '' }}>{{ $tp }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-6 col-md-6 col-12 mb-3">
                        <div class="d-flex align-items-center gap-1">
                            <button type="submit" class="btn btn-primary btn-sm flex-grow-1 font-weight-bold" style="height: 38px;">
                                <i class="fa fa-sliders mr-1"></i> {{ __('Filter') }}
                            </button>
                            <a href="{{ route('crm.activities.index') }}" class="btn btn-light border btn-sm flex-grow-1 font-weight-bold" style="height: 38px; display:flex; align-items:center; justify-content:center;">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                            <button type="button" class="btn btn-success btn-sm flex-grow-1 font-weight-bold" style="height: 38px;" data-toggle="modal" data-target="#createActivityModal">
                                <i class="feather icon-plus mr-1"></i> {{ __('Log Interaction') }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- ══ ACTIVITIES TABLE ══ --}}
        <div class="report-table-card">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="feather icon-clock mr-1 text-primary"></i> {{ __('Interaction & Follow-up Log') }}
                </h5>
                <span class="badge badge-light border text-muted">{{ $activities->total() }} {{ __('Entries') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">#</th>
                            <th>{{ __('Type') }}</th>
                            <th>{{ __('Subject') }}</th>
                            <th>{{ __('Client / Lead') }}</th>
                            <th>{{ __('Due Date') }}</th>
                            <th>{{ __('Priority') }}</th>
                            <th>{{ __('Logged By') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th style="text-align: center;">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activities as $index => $act)
                            @php
                                $isOverdue = $act->due_date && $act->due_date->isPast() && !$act->completed_at;
                            @endphp
                            <tr style="{{ $act->completed_at ? 'background: #f8fafc; opacity: 0.8;' : '' }}">
                                <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $index + 1 }}</td>
                                <td>
                                    <span class="badge badge-primary px-2 py-1">
                                        @if($act->type == 'Call') <i class="fa fa-phone mr-1"></i>
                                        @elseif($act->type == 'Meeting') <i class="fa fa-users mr-1"></i>
                                        @elseif($act->type == 'WhatsApp') <i class="fa fa-whatsapp mr-1"></i>
                                        @elseif($act->type == 'Email') <i class="fa fa-envelope mr-1"></i>
                                        @elseif($act->type == 'Visit') <i class="fa fa-map-marker mr-1"></i>
                                        @else <i class="fa fa-sticky-note mr-1"></i>
                                        @endif
                                        {{ $act->type }}
                                    </span>
                                </td>
                                <td>
                                    <strong class="text-dark">{{ $act->subject }}</strong>
                                    @if($act->description)
                                        <br><small class="text-muted">{{ Str::limit($act->description, 60) }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($act->customer)
                                        <span class="font-weight-bold text-primary">{{ $act->customer->name }}</span>
                                        <br><small class="text-muted">{{ $act->customer->phone }}</small>
                                    @elseif($act->lead)
                                        <span class="badge badge-light border">Lead: {{ $act->lead->name }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td style="white-space: nowrap;">
                                    @if($act->due_date)
                                        <span class="{{ $isOverdue ? 'text-danger font-weight-bold' : '' }}">
                                            {{ $act->due_date->format('d M, Y h:i A') }}
                                        </span>
                                        @if($isOverdue)
                                            <span class="badge badge-danger ml-1">Overdue</span>
                                        @endif
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $act->priority == 'Urgent' ? 'badge-danger' : ($act->priority == 'High' ? 'badge-warning' : 'badge-light border') }}">
                                        {{ $act->priority }}
                                    </span>
                                </td>
                                <td>{{ $act->user?->name ?: 'System' }}</td>
                                <td>
                                    @if($act->completed_at)
                                        <span class="badge badge-success px-2 py-1"><i class="feather icon-check mr-1"></i>Completed</span>
                                    @else
                                        <span class="badge badge-warning px-2 py-1">Pending</span>
                                    @endif
                                </td>
                                <td style="text-align: center;">
                                    <div class="d-inline-flex gap-1">
                                        <form action="{{ route('crm.activities.toggle', $act->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm {{ $act->completed_at ? 'btn-outline-secondary' : 'btn-success' }}" title="{{ $act->completed_at ? 'Mark Pending' : 'Mark Completed' }}">
                                                <i class="feather {{ $act->completed_at ? 'icon-rotate-ccw' : 'icon-check' }}"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('crm.activities.destroy', $act->id) }}" method="POST" class="d-inline ml-1" onsubmit="return confirm('Delete this activity log?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="feather icon-trash-2"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="feather icon-clock fa-3x mb-3 d-block text-slate-400"></i>
                                    <h6>{{ __('No interactions or follow-up actions found.') }}</h6>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                {{ $activities->links() }}
            </div>
        </div>

    </div>
</div>

{{-- CREATE ACTIVITY MODAL --}}
<div class="modal fade" id="createActivityModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="{{ route('crm.activities.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">{{ __('Log Interaction / Set Follow-up') }}</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Activity Type *') }}</label>
                            <select name="type" class="form-control" required>
                                <option value="Call">Phone Call</option>
                                <option value="Meeting">Meeting / Discussion</option>
                                <option value="WhatsApp">WhatsApp Message</option>
                                <option value="Email">Email Communication</option>
                                <option value="Visit">Store / On-site Visit</option>
                                <option value="Note">General Note</option>
                            </select>
                        </div>
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Priority') }}</label>
                            <select name="priority" class="form-control">
                                <option value="Low">Low</option>
                                <option value="Medium" selected>Medium</option>
                                <option value="High">High</option>
                                <option value="Urgent">Urgent</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Subject / Topic *') }}</label>
                        <input type="text" name="subject" class="form-control" placeholder="e.g. Quotation follow-up call" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Customer') }}</label>
                            <select name="customer_id" class="form-control select2">
                                <option value="">{{ __('None (or select Lead)') }}</option>
                                @foreach($customers as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Lead') }}</label>
                            <select name="lead_id" class="form-control select2">
                                <option value="">{{ __('None') }}</option>
                                @foreach($leads as $l)
                                    <option value="{{ $l->id }}">{{ $l->name }} ({{ $l->phone }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Scheduled Follow-up Date & Time') }}</label>
                        <input type="datetime-local" name="due_date" class="form-control">
                    </div>
                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Notes & Details') }}</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Discussion summary, customer preferences, next steps..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">{{ __('Save Interaction') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
