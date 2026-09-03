@extends('backend.layouts.master')
@section('section-title', __('Smart Retail Suite'))
@section('page-title', __('Discount Coupons & Gift Voucher Codes'))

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
            padding: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }

        .kpi-val {
            font-size: 24px;
            font-weight: 800;
            font-family: monospace;
            margin-top: 4px;
        }

        .coupon-tag {
            background: #eef2ff;
            border: 1.5px dashed #6366f1;
            color: #4f46e5;
            font-family: monospace;
            font-weight: 800;
            padding: 3px 8px;
            border-radius: 6px;
            letter-spacing: 1px;
            display: inline-block;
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
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Active Coupon Campaigns') }}</div>
                <div class="kpi-val text-primary">{{ $activeCouponsCount }}</div>
                <small class="text-muted">{{ __('Promo codes ready for checkout') }}</small>
            </div>

            <div class="kpi-card border-left border-success" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Total Times Redeemed') }}</div>
                <div class="kpi-val text-success">{{ $totalRedeemedCount }}</div>
                <small class="text-muted">{{ __('Customer usages recorded') }}</small>
            </div>
        </div>

        {{-- ══ ACTION BAR ══ --}}
        <div class="report-filter-card d-flex justify-content-between align-items-center">
            <div>
                <h6 class="m-0 font-weight-bold text-dark">{{ __('Promotional Codes & Gift Vouchers') }}</h6>
                <small class="text-muted">{{ __('Create special discount codes for marketing campaigns & festivals') }}</small>
            </div>
            <button type="button" class="btn btn-success font-weight-bold" data-toggle="modal" data-target="#createCouponModal">
                <i class="feather icon-plus mr-1"></i> {{ __('Create Promo Code') }}
            </button>
        </div>

        {{-- ══ COUPONS TABLE ══ --}}
        <div class="report-table-card">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="feather icon-tag mr-1 text-primary"></i> {{ __('Voucher Codes Roster') }}
                </h5>
                <span class="badge badge-light border text-muted">{{ $coupons->total() }} {{ __('Coupons') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">#</th>
                            <th>{{ __('Promo Code') }}</th>
                            <th>{{ __('Title / Event') }}</th>
                            <th>{{ __('Discount') }}</th>
                            <th>{{ __('Min Spend') }}</th>
                            <th>{{ __('Usage Count') }}</th>
                            <th>{{ __('Validity Window') }}</th>
                            <th style="text-align: center;">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($coupons as $index => $c)
                            <tr>
                                <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $index + 1 }}</td>
                                <td>
                                    <span class="coupon-tag">{{ $c->code }}</span>
                                </td>
                                <td><strong>{{ $c->title }}</strong></td>
                                <td>
                                    <strong class="text-success">
                                        {{ $c->discount_type === 'percent' ? $c->discount_value . '%' : number_format($c->discount_value, 2) . ' ' . $currency }} OFF
                                    </strong>
                                    @if($c->max_discount_amount)
                                        <br><small class="text-muted">Max: {{ number_format($c->max_discount_amount, 2) }} {{ $currency }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($c->min_order_amount > 0)
                                        {{ number_format($c->min_order_amount, 2) }} {{ $currency }}
                                    @else
                                        <span class="text-muted">No min spend</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-light border font-weight-bold">
                                        {{ $c->used_count }} / {{ $c->usage_limit_total ?: '∞' }}
                                    </span>
                                </td>
                                <td>
                                    @if($c->start_date && $c->end_date)
                                        <small class="d-block font-weight-bold">{{ date('d M', strtotime($c->start_date)) }} - {{ date('d M, Y', strtotime($c->end_date)) }}</small>
                                    @else
                                        <small class="text-muted">Unlimited</small>
                                    @endif
                                </td>
                                <td style="text-align: center;">
                                    <form action="{{ route('retail.coupons.destroy', $c->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this coupon?');">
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
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="feather icon-tag fa-3x mb-3 d-block text-slate-400"></i>
                                    <h6>{{ __('No promo coupons found.') }}</h6>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                {{ $coupons->links() }}
            </div>
        </div>

    </div>
</div>

{{-- CREATE COUPON MODAL --}}
<div class="modal fade" id="createCouponModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="{{ route('retail.coupons.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">{{ __('Create Promo Code / Gift Voucher') }}</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Coupon Code * (e.g. EID2026, SAVE100)') }}</label>
                        <input type="text" name="code" class="form-control font-weight-bold" style="text-transform: uppercase;" placeholder="EID2026" required>
                    </div>
                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Campaign Title *') }}</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Eid Special Discount" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Discount Type') }}</label>
                            <select name="discount_type" class="form-control font-weight-bold">
                                <option value="fixed">Fixed Flat ৳ Discount</option>
                                <option value="percent">Percentage (%)</option>
                            </select>
                        </div>
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Discount Value *') }}</label>
                            <input type="number" step="0.01" name="discount_value" class="form-control font-weight-bold" placeholder="100" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Min Order Amount') }}</label>
                            <input type="number" step="0.01" name="min_order_amount" class="form-control" placeholder="0">
                        </div>
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Max Discount Limit (Optional)') }}</label>
                            <input type="number" step="0.01" name="max_discount_amount" class="form-control" placeholder="Unlimited">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Start Date') }}</label>
                            <input type="date" name="start_date" class="form-control">
                        </div>
                        <div class="form-group col-6 mb-2">
                            <label class="font-weight-bold small">{{ __('End Date') }}</label>
                            <input type="date" name="end_date" class="form-control">
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Total Usage Limit (Optional)') }}</label>
                        <input type="number" name="usage_limit_total" class="form-control" placeholder="e.g. 500 customers">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">{{ __('Save Coupon') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
