@extends('backend.layouts.master')
@section('section-title', __('Smart Retail Suite'))
@section('page-title', __('Cashier Shift & Cash Drawer Audit (X/Z Reports)'))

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

        .shift-hero-card {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border-radius: 14px;
            color: #ffffff;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.15);
        }

        .shift-metric-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-top: 16px;
        }

        .shift-metric-tile {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 10px;
            padding: 14px;
        }

        .shift-metric-val {
            font-size: 20px;
            font-weight: 900;
            font-family: monospace;
            margin-top: 2px;
        }

        @media (max-width: 992px) {
            .shift-metric-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
@endpush

@section('content')
@php
    $currency = get_setting('com_currency') ?: 'Tk.';
@endphp

<div class="row">
    <div class="col-12">

        {{-- ══ ACTIVE SHIFT BANNER ══ --}}
        @if($activeShift)
            <div class="shift-hero-card">
                <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
                    <div>
                        <span class="badge badge-success px-2.5 py-1 text-uppercase font-weight-bold mb-2">
                            <span style="display:inline-block; width:8px; height:8px; border-radius:50%; background:#ffffff; margin-right:4px;"></span>
                            {{ __('Shift Active (In Progress)') }}
                        </span>
                        <h4 class="m-0 font-weight-bold text-white">
                            {{ __('Cashier:') }} {{ $activeShift->user?->name }} 
                            <span class="text-slate-400 font-weight-normal text-sm ml-2">({{ __('Opened at') }} {{ $activeShift->opening_time->format('h:i A, d M') }})</span>
                        </h4>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('retail.shifts.x_report', $activeShift->id) }}" target="_blank" class="btn btn-outline-light font-weight-bold">
                            <i class="fa fa-print mr-1"></i> {{ __('Print X-Report (Mid-Shift)') }}
                        </a>
                        <button type="button" class="btn btn-danger font-weight-bold shadow-sm" data-toggle="modal" data-target="#closeShiftModal">
                            <i class="fa fa-lock mr-1"></i> {{ __('Close Shift & Audit') }}
                        </button>
                    </div>
                </div>

                <div class="shift-metric-grid">
                    <div class="shift-metric-tile">
                        <div class="text-xs font-weight-bold text-slate-300 text-uppercase">{{ __('Opening Float') }}</div>
                        <div class="shift-metric-val text-warning">{{ number_format($activeShift->opening_float, 2) }} {{ $currency }}</div>
                    </div>
                    <div class="shift-metric-tile">
                        <div class="text-xs font-weight-bold text-slate-300 text-uppercase">{{ __('Cash Sales Recorded') }}</div>
                        <div class="shift-metric-val text-success">{{ number_format($activeShift->total_cash_sales, 2) }} {{ $currency }}</div>
                    </div>
                    <div class="shift-metric-tile">
                        <div class="text-xs font-weight-bold text-slate-300 text-uppercase">{{ __('Expenses from Drawer') }}</div>
                        <div class="shift-metric-val text-danger">{{ number_format($activeShift->total_expense_paid, 2) }} {{ $currency }}</div>
                    </div>
                    <div class="shift-metric-tile" style="background: rgba(16, 185, 129, 0.15); border-color: rgba(16, 185, 129, 0.3);">
                        <div class="text-xs font-weight-bold text-emerald-300 text-uppercase">{{ __('Expected Drawer Cash') }}</div>
                        <div class="shift-metric-val text-white">{{ number_format($activeShift->expected_cash, 2) }} {{ $currency }}</div>
                    </div>
                </div>
            </div>
        @else
            <div class="report-filter-card d-flex justify-content-between align-items-center bg-light">
                <div>
                    <h5 class="m-0 font-weight-bold text-dark">
                        <i class="fa fa-door-open mr-1 text-warning"></i> {{ __('No Active Shift Open') }}
                    </h5>
                    <small class="text-muted">{{ __('Start a cashier shift to record cash float and track register discrepancies.') }}</small>
                </div>
                <button type="button" class="btn btn-success font-weight-bold" data-toggle="modal" data-target="#startShiftModal">
                    <i class="feather icon-play mr-1"></i> {{ __('Start Cashier Shift') }}
                </button>
            </div>
        @endif

        {{-- ══ SHIFTS AUDIT TABLE ══ --}}
        <div class="report-table-card">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="feather icon-clock mr-1 text-primary"></i> {{ __('Shift History & Register Audit Log') }}
                </h5>
                <span class="badge badge-light border text-muted">{{ $shifts->total() }} {{ __('Shifts') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">#</th>
                            <th>{{ __('Cashier') }}</th>
                            <th>{{ __('Opening Time') }}</th>
                            <th>{{ __('Closing Time') }}</th>
                            <th style="text-align: right;">{{ __('Opening Float') }}</th>
                            <th style="text-align: right;">{{ __('Cash Sales') }}</th>
                            <th style="text-align: right;">{{ __('Expected Cash') }}</th>
                            <th style="text-align: right;">{{ __('Actual Counted') }}</th>
                            <th style="text-align: right;">{{ __('Discrepancy (Short/Over)') }}</th>
                            <th style="text-align: center;">{{ __('Audit Reports') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($shifts as $index => $s)
                            <tr>
                                <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $s->user?->name }}</strong>
                                    <br><small class="text-muted">{{ $s->branch?->name ?? 'Main Branch' }}</small>
                                </td>
                                <td><small class="font-weight-bold">{{ $s->opening_time->format('d M, Y h:i A') }}</small></td>
                                <td>
                                    @if($s->closing_time)
                                        <small class="font-weight-bold">{{ $s->closing_time->format('d M, Y h:i A') }}</small>
                                    @else
                                        <span class="badge badge-success">Open Now</span>
                                    @endif
                                </td>
                                <td style="text-align: right; font-family: monospace; font-weight: 700;">
                                    {{ number_format($s->opening_float, 2) }}
                                </td>
                                <td style="text-align: right; font-family: monospace; font-weight: 700; color: #16a34a;">
                                    {{ number_format($s->total_cash_sales, 2) }}
                                </td>
                                <td style="text-align: right; font-family: monospace; font-weight: 700;">
                                    {{ number_format($s->expected_cash, 2) }}
                                </td>
                                <td style="text-align: right; font-family: monospace; font-weight: 800;">
                                    {{ $s->closing_cash_actual !== null ? number_format($s->closing_cash_actual, 2) : '—' }}
                                </td>
                                <td style="text-align: right; font-family: monospace; font-weight: 900;">
                                    @if($s->status === 'closed')
                                        @if($s->cash_difference == 0)
                                            <span class="text-success">৳0.00 (Exact)</span>
                                        @elseif($s->cash_difference > 0)
                                            <span class="text-primary">+৳{{ number_format($s->cash_difference, 2) }} (Over)</span>
                                        @else
                                            <span class="text-danger">-৳{{ number_format(abs($s->cash_difference), 2) }} (Short)</span>
                                        @endif
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td style="text-align: center;">
                                    <a href="{{ route('retail.shifts.x_report', $s->id) }}" target="_blank" class="btn btn-xs btn-outline-primary" title="X-Report">
                                        X-Report
                                    </a>
                                    @if($s->status === 'closed')
                                        <a href="{{ route('retail.shifts.z_report', $s->id) }}" target="_blank" class="btn btn-xs btn-outline-dark ml-1" title="Z-Report">
                                            Z-Report
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted">
                                    <i class="feather icon-clock fa-3x mb-3 d-block text-slate-400"></i>
                                    <h6>{{ __('No shift history recorded.') }}</h6>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                {{ $shifts->links() }}
            </div>
        </div>

    </div>
</div>

{{-- START SHIFT MODAL --}}
<div class="modal fade" id="startShiftModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="{{ route('retail.shifts.start') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">{{ __('Start Cashier Shift') }}</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Opening Drawer Float Cash (৳) *') }}</label>
                        <input type="number" step="0.01" name="opening_float" class="form-control font-weight-bold" placeholder="e.g. 1000.00" value="0.00" required>
                        <small class="text-muted">{{ __('Starting petty cash placed in drawer before sales.') }}</small>
                    </div>
                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Opening Notes (Optional)') }}</label>
                        <textarea name="opening_note" class="form-control" rows="2" placeholder="e.g. Started morning shift with 10x 100tk notes..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-success font-weight-bold">{{ __('Open Shift Now') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- CLOSE SHIFT MODAL --}}
@if($activeShift)
<div class="modal fade" id="closeShiftModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="{{ route('retail.shifts.close', $activeShift->id) }}" method="POST">
                @csrf
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title font-weight-bold text-white">{{ __('Close Shift & Reconcile Cash') }}</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="p-3 bg-light rounded border mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>{{ __('Opening Float') }}:</span>
                            <strong class="font-mono">৳{{ number_format($activeShift->opening_float, 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>{{ __('Total Cash Sales') }}:</span>
                            <strong class="font-mono text-success">+৳{{ number_format($activeShift->total_cash_sales, 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>{{ __('Drawer Expenses Paid') }}:</span>
                            <strong class="font-mono text-danger">-৳{{ number_format($activeShift->total_expense_paid, 2) }}</strong>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between font-weight-bold">
                            <span>{{ __('Expected Cash in Drawer') }}:</span>
                            <span class="text-primary font-mono" style="font-size: 16px;">৳{{ number_format($activeShift->expected_cash, 2) }}</span>
                        </div>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold small text-danger">{{ __('Physical Cash Counted (৳) *') }}</label>
                        <input type="number" step="0.01" name="closing_cash_actual" class="form-control form-control-lg font-weight-bold" placeholder="0.00" required>
                        <small class="text-muted">{{ __('Count all paper currency & coins currently in drawer.') }}</small>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Closing Notes (Optional)') }}</label>
                        <textarea name="closing_note" class="form-control" rows="2" placeholder="Notes regarding register handover or short/over amount..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-danger font-weight-bold">{{ __('Submit & Print Z-Report') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
