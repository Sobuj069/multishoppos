@extends('backend.layouts.master')
@section('section-title', __('CRM Suite'))
@section('page-title', __('Customer Loyalty Points & Rewards'))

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
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }

        .kpi-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 18px;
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
<div class="row">
    <div class="col-12">

        {{-- ══ KPI SUMMARY ══ --}}
        <div class="kpi-grid">
            <div class="kpi-card border-left border-warning" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Total Outstanding Points') }}</div>
                <div class="kpi-val text-warning">{{ number_format($totalPointsOutstanding, 0) }} Pts</div>
                <small class="text-muted">{{ __('Points accumulated across all registered customers') }}</small>
            </div>
            <div class="kpi-card border-left border-success" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Active Rewarded Customers') }}</div>
                <div class="kpi-val text-success">{{ $rewardedMembersCount }}</div>
                <small class="text-success font-weight-bold">{{ __('Members with active point balances') }}</small>
            </div>
        </div>

        {{-- ══ FILTER BAR ══ --}}
        <div class="report-filter-card">
            <form action="{{ route('crm.loyalty.index') }}" method="GET">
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
                            <a href="{{ route('crm.loyalty.index') }}" class="btn btn-light border btn-sm flex-grow-1 font-weight-bold" style="height: 38px; display:flex; align-items:center; justify-content:center;">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- ══ LOYALTY ROSTER ══ --}}
        <div class="report-table-card">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="fa fa-gift mr-1 text-warning"></i> {{ __('Loyalty Points Balance Ledger') }}
                </h5>
                <span class="badge badge-light border text-muted">{{ $customers->total() }} {{ __('Members') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">#</th>
                            <th>{{ __('Customer Name') }}</th>
                            <th>{{ __('Member ID') }}</th>
                            <th>{{ __('Phone / Contact') }}</th>
                            <th>{{ __('Customer Type') }}</th>
                            <th style="text-align: right;">{{ __('Current Points') }}</th>
                            <th style="text-align: center;">{{ __('Point Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $index => $c)
                            <tr>
                                <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $index + 1 }}</td>
                                <td><strong>{{ $c->name }}</strong></td>
                                <td><span class="badge badge-light border font-monospace">{{ $c->member_id ?: '—' }}</span></td>
                                <td>{{ $c->phone ?: 'N/A' }}</td>
                                <td><span class="badge badge-info">{{ $c->customer_type ?: 'Retail' }}</span></td>
                                <td style="text-align: right; font-family: monospace; font-size: 14px; font-weight: 800; color: #d97706;">
                                    {{ number_format($c->total_point, 0) }} Pts
                                </td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn btn-sm btn-outline-warning font-weight-bold" data-toggle="modal" data-target="#adjustPointModal{{ $c->id }}">
                                        <i class="fa fa-sliders mr-1"></i> {{ __('Adjust Points') }}
                                    </button>
                                </td>
                            </tr>

                            {{-- Point Adjustment Modal --}}
                            <div class="modal fade" id="adjustPointModal{{ $c->id }}" tabindex="-1" role="dialog">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <form action="{{ route('crm.loyalty.adjust', $c->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title font-weight-bold">{{ __('Adjust Loyalty Points') }} - {{ $c->name }}</h5>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="p-3 bg-light rounded mb-3 text-center">
                                                    <div class="text-xs text-muted text-uppercase">{{ __('Current Balance') }}</div>
                                                    <h3 class="m-0 font-weight-bold text-warning font-monospace">{{ number_format($c->total_point, 0) }} Pts</h3>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label class="font-weight-bold small">{{ __('Action Type') }}</label>
                                                    <select name="type" class="form-control">
                                                        <option value="add">➕ {{ __('Add / Reward Points') }}</option>
                                                        <option value="deduct">➖ {{ __('Deduct / Redeem Points') }}</option>
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label class="font-weight-bold small">{{ __('Points Amount *') }}</label>
                                                    <input type="number" step="1" min="1" name="points" class="form-control" placeholder="100" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-dismiss="modal">{{ __('Cancel') }}</button>
                                                <button type="submit" class="btn btn-warning font-weight-bold text-dark">{{ __('Confirm Adjustment') }}</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa fa-gift fa-3x mb-3 d-block text-slate-400"></i>
                                    <h6>{{ __('No customer point records found.') }}</h6>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                {{ $customers->links() }}
            </div>
        </div>

    </div>
</div>
@endsection
