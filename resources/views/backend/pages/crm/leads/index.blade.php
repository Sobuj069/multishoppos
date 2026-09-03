@extends('backend.layouts.master')
@section('section-title', __('CRM Suite'))
@section('page-title', __('Leads & Opportunities Pipeline'))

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

        /* Kanban styling */
        .kanban-board {
            display: flex;
            gap: 16px;
            overflow-x: auto;
            padding-bottom: 16px;
        }

        .kanban-col {
            flex: 0 0 280px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px;
            min-height: 400px;
        }

        .kanban-col-header {
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .kanban-card {
            background: #ffffff;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            padding: 12px;
            margin-bottom: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
            transition: all 0.2s ease;
        }

        .kanban-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0,0,0,0.06);
            border-color: #6366f1;
        }
    </style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">

        {{-- ══ TOP ACTIONS & FILTER ══ --}}
        <div class="report-filter-card">
            <form action="{{ route('crm.leads.index') }}" method="GET">
                <div class="form-row align-items-end">
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Search Leads') }}</label>
                        <input type="text" name="search" class="form-control" placeholder="{{ __('Name, Phone, Email, Company') }}" value="{{ request('search') }}" style="height: 38px !important;">
                    </div>

                    <div class="col-lg-2 col-md-3 col-sm-6 mb-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Status') }}</label>
                        <select class="form-control select2" name="status">
                            <option value="all">{{ __('All Statuses') }}</option>
                            @foreach(['New', 'Contacted', 'Qualified', 'Proposal', 'Won', 'Lost'] as $st)
                                <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-3 col-sm-6 mb-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Source') }}</label>
                        <select class="form-control select2" name="source">
                            <option value="all">{{ __('All Sources') }}</option>
                            @foreach(['Social', 'Walk-in', 'Website', 'Call', 'Referral', 'Campaign'] as $src)
                                <option value="{{ $src }}" {{ request('source') == $src ? 'selected' : '' }}>{{ $src }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-5 col-md-12 col-12 mb-3">
                        <div class="d-flex align-items-center gap-1">
                            <button type="submit" class="btn btn-primary btn-sm flex-grow-1 font-weight-bold" style="height: 38px;">
                                <i class="fa fa-sliders mr-1"></i> {{ __('Filter') }}
                            </button>
                            <a href="{{ route('crm.leads.index') }}" class="btn btn-light border btn-sm flex-grow-1 font-weight-bold" style="height: 38px; display:flex; align-items:center; justify-content:center;">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                            <button type="button" class="btn btn-success btn-sm flex-grow-1 font-weight-bold" style="height: 38px;" data-toggle="modal" data-target="#createLeadModal">
                                <i class="feather icon-plus mr-1"></i> {{ __('New Lead') }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- ══ VIEW TABS (TABLE VS KANBAN) ══ --}}
        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
            <li class="nav-item">
                <a class="nav-link active font-weight-bold" id="pills-table-tab" data-toggle="pill" href="#pills-table" role="tab">
                    <i class="feather icon-list mr-1"></i> {{ __('List View') }}
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link font-weight-bold" id="pills-kanban-tab" data-toggle="pill" href="#pills-kanban" role="tab">
                    <i class="feather icon-columns mr-1"></i> {{ __('Kanban Board') }}
                </a>
            </li>
        </ul>

        <div class="tab-content" id="pills-tabContent">
            
            {{-- TAB 1: DATA TABLE --}}
            <div class="tab-pane fade show active" id="pills-table" role="tabpanel">
                <div class="report-table-card">
                    <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                        <h5 class="m-0 font-weight-bold text-dark">
                            <i class="feather icon-users mr-1 text-primary"></i> {{ __('All Leads') }}
                        </h5>
                        <span class="badge badge-light border text-muted">{{ $leads->total() }} {{ __('Leads') }}</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table report-table mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 45px; text-align: center;">#</th>
                                    <th>{{ __('Lead Name') }}</th>
                                    <th>{{ __('Company') }}</th>
                                    <th>{{ __('Source') }}</th>
                                    <th>{{ __('Assigned To') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th style="text-align: right;">{{ __('Est. Value') }}</th>
                                    <th style="text-align: center;">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($leads as $index => $lead)
                                    <tr>
                                        <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $index + 1 }}</td>
                                        <td>
                                            <strong>{{ $lead->name }}</strong>
                                            @if($lead->phone)
                                                <br><small class="text-muted"><i class="fa fa-phone mr-1"></i>{{ $lead->phone }}</small>
                                            @endif
                                            @if($lead->email)
                                                <small class="text-muted ml-2"><i class="fa fa-envelope mr-1"></i>{{ $lead->email }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $lead->company ?: '—' }}</td>
                                        <td><span class="badge badge-light border">{{ $lead->source }}</span></td>
                                        <td>{{ $lead->assignedUser?->name ?: 'Unassigned' }}</td>
                                        <td>
                                            <span class="badge {{ $lead->status == 'Won' ? 'badge-success' : ($lead->status == 'Lost' ? 'badge-danger' : 'badge-primary') }} px-2 py-1">
                                                {{ $lead->status }}
                                            </span>
                                        </td>
                                        <td style="text-align: right; font-family: monospace; font-weight: 700;">
                                            {{ number_format($lead->estimated_value, 2) }}
                                        </td>
                                        <td style="text-align: center;">
                                            <div class="d-inline-flex gap-1">
                                                @if($lead->status != 'Won')
                                                    <form action="{{ route('crm.leads.convert', $lead->id) }}" method="POST" onsubmit="return confirm('Convert this lead into an active Customer?');">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-success" title="{{ __('Convert to Customer') }}">
                                                            <i class="feather icon-user-check"></i>
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="badge badge-success"><i class="feather icon-check mr-1"></i>Converted</span>
                                                @endif
                                                <button type="button" class="btn btn-sm btn-outline-primary ml-1" data-toggle="modal" data-target="#editLeadModal{{ $lead->id }}">
                                                    <i class="feather icon-edit-2"></i>
                                                </button>
                                                <form action="{{ route('crm.leads.destroy', $lead->id) }}" method="POST" class="d-inline ml-1" onsubmit="return confirm('Delete this lead?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="feather icon-trash-2"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>

                                    {{-- Edit Modal --}}
                                    <div class="modal fade" id="editLeadModal{{ $lead->id }}" tabindex="-1" role="dialog">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <form action="{{ route('crm.leads.update', $lead->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title font-weight-bold">{{ __('Edit Lead') }}</h5>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="form-group mb-2">
                                                            <label class="font-weight-bold small">{{ __('Name *') }}</label>
                                                            <input type="text" name="name" class="form-control" value="{{ $lead->name }}" required>
                                                        </div>
                                                        <div class="form-row">
                                                            <div class="form-group col-6 mb-2">
                                                                <label class="font-weight-bold small">{{ __('Phone') }}</label>
                                                                <input type="text" name="phone" class="form-control" value="{{ $lead->phone }}">
                                                            </div>
                                                            <div class="form-group col-6 mb-2">
                                                                <label class="font-weight-bold small">{{ __('Email') }}</label>
                                                                <input type="email" name="email" class="form-control" value="{{ $lead->email }}">
                                                            </div>
                                                        </div>
                                                        <div class="form-row">
                                                            <div class="form-group col-6 mb-2">
                                                                <label class="font-weight-bold small">{{ __('Company') }}</label>
                                                                <input type="text" name="company" class="form-control" value="{{ $lead->company }}">
                                                            </div>
                                                            <div class="form-group col-6 mb-2">
                                                                <label class="font-weight-bold small">{{ __('Est. Value') }}</label>
                                                                <input type="number" step="0.01" name="estimated_value" class="form-control" value="{{ $lead->estimated_value }}">
                                                            </div>
                                                        </div>
                                                        <div class="form-row">
                                                            <div class="form-group col-6 mb-2">
                                                                <label class="font-weight-bold small">{{ __('Status') }}</label>
                                                                <select name="status" class="form-control">
                                                                    @foreach(['New', 'Contacted', 'Qualified', 'Proposal', 'Won', 'Lost'] as $st)
                                                                        <option value="{{ $st }}" {{ $lead->status == $st ? 'selected' : '' }}>{{ $st }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="form-group col-6 mb-2">
                                                                <label class="font-weight-bold small">{{ __('Assigned To') }}</label>
                                                                <select name="assigned_to" class="form-control">
                                                                    <option value="">{{ __('Unassigned') }}</option>
                                                                    @foreach($users as $u)
                                                                        <option value="{{ $u->id }}" {{ $lead->assigned_to == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="form-group mb-2">
                                                            <label class="font-weight-bold small">{{ __('Notes') }}</label>
                                                            <textarea name="notes" class="form-control" rows="2">{{ $lead->notes }}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-light" data-dismiss="modal">{{ __('Cancel') }}</button>
                                                        <button type="submit" class="btn btn-primary font-weight-bold">{{ __('Save Changes') }}</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5 text-muted">
                                            <i class="feather icon-users fa-3x mb-3 d-block text-slate-400"></i>
                                            <h6>{{ __('No leads found.') }}</h6>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="p-3 border-top">
                        {{ $leads->links() }}
                    </div>
                </div>
            </div>

            {{-- TAB 2: KANBAN BOARD --}}
            <div class="tab-pane fade" id="pills-kanban" role="tabpanel">
                <div class="kanban-board">
                    @foreach($kanban as $stage => $stageLeads)
                        <div class="kanban-col">
                            <div class="kanban-col-header">
                                <span>{{ $stage }}</span>
                                <span class="badge badge-secondary">{{ count($stageLeads) }}</span>
                            </div>
                            @forelse($stageLeads as $kl)
                                <div class="kanban-card">
                                    <strong class="text-dark d-block">{{ $kl->name }}</strong>
                                    @if($kl->phone)
                                        <small class="text-muted"><i class="fa fa-phone mr-1"></i>{{ $kl->phone }}</small>
                                    @endif
                                    <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                                        <span class="badge badge-light border text-xs">{{ $kl->source }}</span>
                                        <strong class="text-primary" style="font-family: monospace;">{{ number_format($kl->estimated_value, 2) }}</strong>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4 text-muted small">
                                    {{ __('No leads') }}
                                </div>
                            @endforelse
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

    </div>
</div>

{{-- CREATE LEAD MODAL --}}
<div class="modal fade" id="createLeadModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="{{ route('crm.leads.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">{{ __('Create New Lead') }}</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Lead Name *') }}</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Rahim Khan" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Phone') }}</label>
                            <input type="text" name="phone" class="form-control" placeholder="017xxxxxxxx">
                        </div>
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Email') }}</label>
                            <input type="email" name="email" class="form-control" placeholder="rahim@gmail.com">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Company / Organization') }}</label>
                            <input type="text" name="company" class="form-control" placeholder="Khan Enterprise">
                        </div>
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Estimated Value (৳)') }}</label>
                            <input type="number" step="0.01" name="estimated_value" class="form-control" placeholder="50000">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Source') }}</label>
                            <select name="source" class="form-control">
                                <option value="Walk-in">Walk-in</option>
                                <option value="Social">Social Media (FB/IG)</option>
                                <option value="Website">Website</option>
                                <option value="Call">Phone Call</option>
                                <option value="Referral">Referral</option>
                                <option value="Campaign">Campaign</option>
                            </select>
                        </div>
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Initial Status') }}</label>
                            <select name="status" class="form-control">
                                <option value="New">New</option>
                                <option value="Contacted">Contacted</option>
                                <option value="Qualified">Qualified</option>
                                <option value="Proposal">Proposal</option>
                            </select>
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
                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Notes & Requirements') }}</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Interest in bulk orders, follow up next Monday..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">{{ __('Create Lead') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
