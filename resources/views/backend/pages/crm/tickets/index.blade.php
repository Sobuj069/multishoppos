@extends('backend.layouts.master')
@section('section-title', __('CRM Suite'))
@section('page-title', __('Customer Support Desk & Complaint Tickets'))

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
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Open / In-Progress Tickets') }}</div>
                <div class="kpi-val text-warning">{{ $openCount }}</div>
                <small class="text-muted">{{ __('Pending investigation') }}</small>
            </div>
            <div class="kpi-card border-left border-danger" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Critical Issues') }}</div>
                <div class="kpi-val text-danger">{{ $criticalCount }}</div>
                <small class="text-danger font-weight-bold">{{ __('Urgent resolution required') }}</small>
            </div>
            <div class="kpi-card border-left border-success" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Resolved Tickets') }}</div>
                <div class="kpi-val text-success">{{ $resolvedCount }}</div>
                <small class="text-success font-weight-bold">{{ __('Successfully closed cases') }}</small>
            </div>
        </div>

        {{-- ══ FILTER BAR ══ --}}
        <div class="report-filter-card">
            <form action="{{ route('crm.tickets.index') }}" method="GET">
                <div class="form-row align-items-end">
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Search Tickets') }}</label>
                        <input type="text" name="search" class="form-control" placeholder="{{ __('Ticket #, Subject, Customer') }}" value="{{ request('search') }}" style="height: 38px !important;">
                    </div>

                    <div class="col-lg-2 col-md-3 col-sm-6 mb-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Status') }}</label>
                        <select class="form-control select2" name="status">
                            <option value="all">{{ __('All Statuses') }}</option>
                            @foreach(['Open', 'In Progress', 'Waiting on Customer', 'Resolved', 'Closed'] as $st)
                                <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-3 col-sm-6 mb-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Priority') }}</label>
                        <select class="form-control select2" name="priority">
                            <option value="all">{{ __('All Priorities') }}</option>
                            @foreach(['Low', 'Medium', 'High', 'Critical'] as $pr)
                                <option value="{{ $pr }}" {{ request('priority') == $pr ? 'selected' : '' }}>{{ $pr }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-5 col-md-12 col-12 mb-3">
                        <div class="d-flex align-items-center gap-1">
                            <button type="submit" class="btn btn-primary btn-sm flex-grow-1 font-weight-bold" style="height: 38px;">
                                <i class="fa fa-sliders mr-1"></i> {{ __('Filter') }}
                            </button>
                            <a href="{{ route('crm.tickets.index') }}" class="btn btn-light border btn-sm flex-grow-1 font-weight-bold" style="height: 38px; display:flex; align-items:center; justify-content:center;">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                            <button type="button" class="btn btn-success btn-sm flex-grow-1 font-weight-bold" style="height: 38px;" data-toggle="modal" data-target="#createTicketModal">
                                <i class="feather icon-plus mr-1"></i> {{ __('New Ticket') }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- ══ TICKETS TABLE ══ --}}
        <div class="report-table-card">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="feather icon-headphones mr-1 text-primary"></i> {{ __('Support Tickets') }}
                </h5>
                <span class="badge badge-light border text-muted">{{ $tickets->total() }} {{ __('Tickets') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">#</th>
                            <th>{{ __('Ticket #') }}</th>
                            <th>{{ __('Customer') }}</th>
                            <th>{{ __('Subject') }}</th>
                            <th>{{ __('Priority') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th>{{ __('Assigned Agent') }}</th>
                            <th>{{ __('Created Date') }}</th>
                            <th style="text-align: center;">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tickets as $index => $tck)
                            <tr>
                                <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $index + 1 }}</td>
                                <td><strong class="font-monospace text-primary">{{ $tck->ticket_no }}</strong></td>
                                <td>
                                    @if($tck->customer)
                                        <strong>{{ $tck->customer->name }}</strong>
                                        <br><small class="text-muted">{{ $tck->customer->phone }}</small>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $tck->subject }}</strong>
                                    @if($tck->description)
                                        <br><small class="text-muted">{{ Str::limit($tck->description, 50) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $tck->priority == 'Critical' ? 'badge-danger' : ($tck->priority == 'High' ? 'badge-warning' : 'badge-light border') }} px-2 py-0.5">
                                        {{ $tck->priority }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $tck->status == 'Resolved' ? 'badge-success' : ($tck->status == 'Closed' ? 'badge-secondary' : ($tck->status == 'In Progress' ? 'badge-info' : 'badge-warning')) }} px-2 py-1">
                                        {{ $tck->status }}
                                    </span>
                                </td>
                                <td>{{ $tck->assignedUser?->name ?: 'Unassigned' }}</td>
                                <td>{{ $tck->created_at->format('d M, Y') }}</td>
                                <td style="text-align: center;">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#updateTicketModal{{ $tck->id }}" title="{{ __('Update Status') }}">
                                            <i class="feather icon-edit"></i>
                                        </button>
                                        <form action="{{ route('crm.tickets.destroy', $tck->id) }}" method="POST" class="d-inline ml-1" onsubmit="return confirm('Delete this ticket?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="feather icon-trash-2"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            {{-- Update Status Modal --}}
                            <div class="modal fade" id="updateTicketModal{{ $tck->id }}" tabindex="-1" role="dialog">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <form action="{{ route('crm.tickets.updateStatus', $tck->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title font-weight-bold">{{ __('Update Ticket') }} #{{ $tck->ticket_no }}</h5>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group mb-2">
                                                    <label class="font-weight-bold small">{{ __('Status *') }}</label>
                                                    <select name="status" class="form-control">
                                                        @foreach(['Open', 'In Progress', 'Waiting on Customer', 'Resolved', 'Closed'] as $st)
                                                            <option value="{{ $st }}" {{ $tck->status == $st ? 'selected' : '' }}>{{ $st }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label class="font-weight-bold small">{{ __('Resolution Notes / Reply') }}</label>
                                                    <textarea name="resolution_notes" class="form-control" rows="3" placeholder="Explain the steps taken or solution provided...">{{ $tck->resolution_notes }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-dismiss="modal">{{ __('Cancel') }}</button>
                                                <button type="submit" class="btn btn-primary font-weight-bold">{{ __('Update Ticket') }}</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="feather icon-headphones fa-3x mb-3 d-block text-slate-400"></i>
                                    <h6>{{ __('No support tickets found.') }}</h6>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                {{ $tickets->links() }}
            </div>
        </div>

    </div>
</div>

{{-- CREATE TICKET MODAL --}}
<div class="modal fade" id="createTicketModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="{{ route('crm.tickets.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">{{ __('Create Support Ticket') }}</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Customer *') }}</label>
                        <select name="customer_id" class="form-control select2" required>
                            <option value="">{{ __('Select Customer') }}</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Subject / Issue Title *') }}</label>
                        <input type="text" name="subject" class="form-control" placeholder="e.g. Warranty claim on Thermal Printer" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Priority') }}</label>
                            <select name="priority" class="form-control">
                                <option value="Low">Low</option>
                                <option value="Medium" selected>Medium</option>
                                <option value="High">High</option>
                                <option value="Critical">Critical</option>
                            </select>
                        </div>
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Assign To Agent') }}</label>
                            <select name="assigned_to" class="form-control">
                                <option value="">{{ __('Assign to Myself') }}</option>
                                @foreach($users as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Problem Description & Notes') }}</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Provide full details of customer complaint or service request..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">{{ __('Submit Ticket') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
