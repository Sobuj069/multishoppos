@extends('backend.layouts.master')
@section('section-title', __('CRM Suite'))
@section('page-title', __('Sales Rep Targets & Incentive Leaderboard'))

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

        .leaderboard-rank {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 12px;
        }

        .rank-1 { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
        .rank-2 { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
        .rank-3 { background: #ffedd5; color: #c2410c; border: 1px solid #fed7aa; }
        .rank-other { background: #f8fafc; color: #94a3b8; border: 1px solid #f1f5f9; }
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
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Total Team Quota') }}</div>
                <div class="kpi-val text-primary">{{ number_format($totalTeamTarget, 2) }} {{ $currency }}</div>
                <small class="text-muted">{{ __('Monthly aggregate sales quota') }}</small>
            </div>

            <div class="kpi-card border-left border-success" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Won Revenue Achieved') }}</div>
                <div class="kpi-val text-success">{{ number_format($totalTeamAchieved, 2) }} {{ $currency }}</div>
                <small class="text-success font-weight-bold">{{ $teamProgressPct }}% {{ __('Overall target attained') }}</small>
            </div>

            <div class="kpi-card border-left border-warning" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Active Sales Reps') }}</div>
                <div class="kpi-val text-warning">{{ count($leaderboard) }}</div>
                <small class="text-muted">{{ __('Competing on the leaderboard') }}</small>
            </div>
        </div>

        {{-- ══ FILTER & ACTIONS ══ --}}
        <div class="report-filter-card">
            <form action="{{ route('crm.sales_targets.index') }}" method="GET">
                <div class="form-row align-items-end">
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Month') }}</label>
                        <select class="form-control select2" name="month">
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ $selectedMonth == $m ? 'selected' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Year') }}</label>
                        <select class="form-control select2" name="year">
                            @for($y = date('Y') - 1; $y <= date('Y') + 1; $y++)
                                <option value="{{ $y }}" {{ $selectedYear == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-lg-6 col-md-4 col-12 mb-3">
                        <div class="d-flex align-items-center gap-1">
                            <button type="submit" class="btn btn-primary btn-sm flex-grow-1 font-weight-bold" style="height: 38px;">
                                <i class="fa fa-sliders mr-1"></i> {{ __('Filter') }}
                            </button>
                            <button type="button" class="btn btn-success btn-sm flex-grow-1 font-weight-bold" style="height: 38px;" data-toggle="modal" data-target="#setTargetModal">
                                <i class="feather icon-plus mr-1"></i> {{ __('Set Rep Target') }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- ══ LEADERBOARD TABLE ══ --}}
        <div class="report-table-card">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                <h5 class="m-0 font-weight-bold text-dark">
                    <span class="mr-1">🏆</span> {{ __('Sales Team Performance & Incentive Leaderboard') }}
                </h5>
                <span class="badge badge-primary px-2 py-1">
                    {{ date('F Y', mktime(0, 0, 0, $selectedMonth, 1, $selectedYear)) }}
                </span>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 55px; text-align: center;">{{ __('Rank') }}</th>
                            <th>{{ __('Sales Executive') }}</th>
                            <th style="text-align: right;">{{ __('Monthly Target') }}</th>
                            <th style="text-align: right;">{{ __('Won Deals Value') }}</th>
                            <th>{{ __('Target Attainment') }}</th>
                            <th style="text-align: center;">{{ __('Commission Rate') }}</th>
                            <th style="text-align: right;">{{ __('Incentive Earned') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leaderboard as $index => $rep)
                            @php
                                $rank = $index + 1;
                                $rankClass = $rank === 1 ? 'rank-1' : ($rank === 2 ? 'rank-2' : ($rank === 3 ? 'rank-3' : 'rank-other'));
                                $rankBadge = $rank === 1 ? '🥇' : ($rank === 2 ? '🥈' : ($rank === 3 ? '🥉' : $rank));
                            @endphp
                            <tr>
                                <td style="text-align: center;">
                                    <span class="leaderboard-rank {{ $rankClass }}">{{ $rankBadge }}</span>
                                </td>
                                <td>
                                    <strong class="text-dark">{{ $rep->user->name }}</strong>
                                    <br><small class="text-muted">{{ $rep->user->email }}</small>
                                </td>
                                <td style="text-align: right; font-family: monospace; font-weight: 700;">
                                    {{ number_format($rep->target_amount, 2) }} {{ $currency }}
                                </td>
                                <td style="text-align: right; font-family: monospace; font-size: 13.5px; font-weight: 800; color: #16a34a;">
                                    {{ number_format($rep->achieved_amount, 2) }} {{ $currency }}
                                    <br><small class="text-muted">{{ $rep->achieved_deals }} deals won</small>
                                </td>
                                <td style="min-width: 180px;">
                                    <div class="d-flex justify-content-between text-xs font-weight-bold mb-1">
                                        <span>{{ $rep->progress_pct }}%</span>
                                        <span class="{{ $rep->progress_pct >= 100 ? 'text-success' : 'text-muted' }}">
                                            {{ $rep->progress_pct >= 100 ? '🎯 Target Hit!' : 'In Progress' }}
                                        </span>
                                    </div>
                                    <div class="progress" style="height: 7px; border-radius: 999px;">
                                        <div class="progress-bar {{ $rep->progress_pct >= 100 ? 'bg-success' : 'bg-primary' }}" 
                                             role="progressbar" 
                                             style="width: {{ $rep->progress_pct }}%;"></div>
                                    </div>
                                </td>
                                <td style="text-align: center;">
                                    <span class="badge badge-light border font-weight-bold">{{ $rep->commission_rate }}%</span>
                                </td>
                                <td style="text-align: right; font-family: monospace; font-size: 14px; font-weight: 800; color: #b45309;">
                                    {{ number_format($rep->commission_earned, 2) }} {{ $currency }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="feather icon-award fa-3x mb-3 d-block text-slate-400"></i>
                                    <h6>{{ __('No sales team targets assigned for this period.') }}</h6>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

{{-- SET TARGET MODAL --}}
<div class="modal fade" id="setTargetModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="{{ route('crm.sales_targets.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">{{ __('Set Sales Rep Target') }}</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Sales Executive / User *') }}</label>
                        <select name="user_id" class="form-control select2" required>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Month') }}</label>
                            <select name="month" class="form-control">
                                @for($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" {{ $selectedMonth == $m ? 'selected' : '' }}>
                                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Year') }}</label>
                            <input type="number" name="year" class="form-control" value="{{ $selectedYear }}" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Target Revenue (৳) *') }}</label>
                            <input type="number" step="0.01" name="target_amount" class="form-control" placeholder="150000" required>
                        </div>
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Commission Rate (%)') }}</label>
                            <input type="number" step="0.1" name="commission_rate" class="form-control" value="2.0">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">{{ __('Save Target') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
