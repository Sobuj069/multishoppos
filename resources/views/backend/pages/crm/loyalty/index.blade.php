@extends('backend.layouts.master')
@section('section-title', __('CRM Suite'))
@section('page-title', __('Customer Loyalty Points & Rewards'))

@push('css')
    <style>
        .loyalty-banner {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%);
            border-radius: 16px;
            padding: 24px 28px;
            color: #ffffff;
            margin-bottom: 24px;
            box-shadow: 0 10px 25px rgba(49, 46, 129, 0.2);
            position: relative;
            overflow: hidden;
        }
        .loyalty-banner::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 320px;
            height: 320px;
            background: radial-gradient(circle, rgba(244, 63, 94, 0.25) 0%, transparent 70%);
            pointer-events: none;
        }
        .loyalty-config-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            padding: 22px;
            margin-bottom: 24px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.03);
        }
        .config-section-title {
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #1e293b;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .config-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px;
            height: 100%;
        }
        .sim-preview-box {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            border: 1.5px dashed #16a34a;
            border-radius: 12px;
            padding: 16px;
            color: #166534;
        }
        .report-filter-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 18px;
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
            padding: 12px 14px;
            border: none;
        }
        .report-table tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            font-size: 13px;
            vertical-align: middle;
        }
        .kpi-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }
        @media (max-width: 992px) {
            .kpi-grid-4 {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 767.98px) {
            .kpi-grid-4 {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 8px !important;
                margin-bottom: 14px !important;
            }
            .kpi-card {
                padding: 10px 12px !important;
                border-radius: 10px !important;
                min-height: 72px !important;
            }
            .kpi-val {
                font-size: 16px !important;
                line-height: 1.2 !important;
            }
            .kpi-card small, .kpi-card .text-xs {
                font-size: 9.5px !important;
                line-height: 1.2 !important;
            }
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

        {{-- ══ LOYALTY BANNER ══ --}}
        <div class="loyalty-banner">
            <div class="d-flex flex-wrap justify-content-between align-items-center position-relative" style="z-index: 2;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width: 52px; height: 52px; border-radius: 14px; background: rgba(255,255,255,0.15); backdrop-filter: blur(8px); display: flex; align-items: center; justify-content: center; font-size: 24px; color: #fbbf24;">
                        <i class="feather icon-award"></i>
                    </div>
                    <div>
                        <h4 class="m-0 font-weight-bold text-white">{{ __('Customer Loyalty & Rewards Engine') }}</h4>
                        <p class="m-0 text-white-50 text-sm mt-1">
                            {{ __('Configure automatic spend-to-point earning and point-to-discount redemption for retail customers.') }}
                        </p>
                    </div>
                </div>
                <div class="mt-3 mt-md-0 d-flex align-items-center gap-2">
                    <span class="badge {{ ($loyaltySettings['status'] ?? 'active') === 'active' ? 'badge-success' : 'badge-danger' }} px-3 py-2 font-weight-bold" style="font-size: 12px; border-radius: 8px;">
                        <i class="fa fa-circle mr-1" style="font-size: 8px;"></i>
                        {{ ($loyaltySettings['status'] ?? 'active') === 'active' ? __('Program Active') : __('Program Inactive') }}
                    </span>
                    <button type="button" class="btn btn-light btn-sm font-weight-bold text-dark px-3 py-2" data-toggle="collapse" data-target="#loyaltyConfigCollapse" aria-expanded="false">
                        <i class="feather icon-settings mr-1"></i> {{ __('Configure Rules') }}
                    </button>
                </div>
            </div>
        </div>

        {{-- ══ DYNAMIC CONFIGURATION ACCORDION / CARD ══ --}}
        <div class="collapse show mb-4" id="loyaltyConfigCollapse">
            <div class="loyalty-config-card">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                    <div>
                        <h5 class="m-0 font-weight-bold text-dark">
                            <i class="fa fa-sliders text-primary mr-2"></i> {{ __('Loyalty Earning & Redemption Configuration') }}
                        </h5>
                        <small class="text-muted">{{ __('Adjust how much spending earns points and how points translate to invoice discounts.') }}</small>
                    </div>
                    <span class="badge badge-light border text-muted px-2 py-1">{{ __('Dynamic Engine') }}</span>
                </div>

                <form action="{{ route('crm.loyalty.settings.update') }}" method="POST" id="loyaltySettingsForm">
                    @csrf
                    <div class="row">
                        {{-- Earning Rule Column --}}
                        <div class="col-lg-4 col-md-6 col-12 mb-3">
                            <div class="config-box border-left border-primary" style="border-left-width: 4px !important;">
                                <div class="config-section-title">
                                    <i class="fa fa-shopping-cart text-primary"></i> {{ __('1. Points Earning Rule') }}
                                </div>
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold small text-muted text-uppercase mb-1">{{ __('Spend Amount (BDT / ৳) *') }}</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text font-weight-bold">৳</span></div>
                                        <input type="number" step="1" min="1" name="loyalty_spend_amount" id="cfg_spend_amount" class="form-control font-weight-bold" value="{{ $loyaltySettings['spend_amount'] ?? 100 }}" required>
                                    </div>
                                    <small class="text-muted">{{ __('Amount customer must spend to earn points') }}</small>
                                </div>
                                <div class="form-group mb-0">
                                    <label class="font-weight-bold small text-muted text-uppercase mb-1">{{ __('Points Earned *') }}</label>
                                    <div class="input-group">
                                        <input type="number" step="0.1" min="0.01" name="loyalty_earn_points" id="cfg_earn_points" class="form-control font-weight-bold" value="{{ $loyaltySettings['earn_points'] ?? 1 }}" required>
                                        <div class="input-group-append"><span class="input-group-text font-weight-bold">Pts</span></div>
                                    </div>
                                    <small class="text-muted">{{ __('Points awarded for the spend amount above') }}</small>
                                </div>
                            </div>
                        </div>

                        {{-- Redemption Rule Column --}}
                        <div class="col-lg-4 col-md-6 col-12 mb-3">
                            <div class="config-box border-left border-warning" style="border-left-width: 4px !important;">
                                <div class="config-section-title">
                                    <i class="fa fa-gift text-warning"></i> {{ __('2. Points Redemption Rule') }}
                                </div>
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold small text-muted text-uppercase mb-1">{{ __('1 Point Value (Discount ৳) *') }}</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text font-weight-bold">৳</span></div>
                                        <input type="number" step="0.01" min="0.01" name="loyalty_point_value" id="cfg_point_value" class="form-control font-weight-bold" value="{{ $loyaltySettings['point_value'] ?? 0.75 }}" required>
                                    </div>
                                    <small class="text-muted">{{ __('Taka discount customer gets per 1 redeemed point') }}</small>
                                </div>
                                <div class="form-row">
                                    <div class="col-6 form-group mb-0">
                                        <label class="font-weight-bold small text-muted text-uppercase mb-1">{{ __('Min Redeem (Pts)') }}</label>
                                        <input type="number" step="1" min="0" name="loyalty_min_redeem" id="cfg_min_redeem" class="form-control font-weight-bold" value="{{ $loyaltySettings['min_redeem'] ?? 0 }}">
                                    </div>
                                    <div class="col-6 form-group mb-0">
                                        <label class="font-weight-bold small text-muted text-uppercase mb-1">{{ __('Max Bill %') }}</label>
                                        <div class="input-group">
                                            <input type="number" step="1" min="1" max="100" name="loyalty_max_percent" id="cfg_max_percent" class="form-control font-weight-bold" value="{{ $loyaltySettings['max_percent'] ?? 100 }}">
                                            <div class="input-group-append"><span class="input-group-text">%</span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Live Preview & Status Column --}}
                        <div class="col-lg-4 col-12 mb-3">
                            <div class="config-box border-left border-success" style="border-left-width: 4px !important;">
                                <div class="config-section-title">
                                    <i class="fa fa-calculator text-success"></i> {{ __('3. Live Simulation Preview') }}
                                </div>
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold small text-muted text-uppercase mb-1">{{ __('Loyalty Program Status') }}</label>
                                    <select name="loyalty_status" id="cfg_status" class="form-control font-weight-bold">
                                        <option value="active" {{ ($loyaltySettings['status'] ?? 'active') === 'active' ? 'selected' : '' }}>🟢 {{ __('Active / Enabled') }}</option>
                                        <option value="inactive" {{ ($loyaltySettings['status'] ?? 'active') === 'inactive' ? 'selected' : '' }}>🔴 {{ __('Inactive / Suspended') }}</option>
                                    </select>
                                </div>

                                <div class="sim-preview-box">
                                    <div class="small font-weight-bold text-uppercase mb-1" style="letter-spacing: 0.5px;">
                                        <i class="feather icon-zap mr-1"></i> {{ __('Real-Time Rule Calculation:') }}
                                    </div>
                                    <div id="sim_earning_text" class="font-weight-bold small mt-1">
                                        • Spend ৳100 = 1 Pts
                                    </div>
                                    <div id="sim_redemption_text" class="font-weight-bold small mt-1">
                                        • 100 Pts = ৳75.00 Discount
                                    </div>
                                    <div id="sim_example_text" class="text-xs text-muted mt-2 border-top pt-1">
                                        💡 Example: A bill of <strong>৳1,000</strong> earns <strong>10 Pts</strong>.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end align-items-center mt-3 pt-3 border-top gap-2">
                        <button type="submit" class="btn btn-primary font-weight-bold px-4 py-2" style="border-radius: 8px;">
                            <i class="feather icon-save mr-1"></i> {{ __('Save & Apply Configuration') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ══ KPI SUMMARY ══ --}}
        <div class="kpi-grid-4">
            <div class="kpi-card border-left border-warning" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Total Outstanding Points') }}</div>
                <div class="kpi-val text-warning">{{ number_format($totalPointsOutstanding, 0) }} Pts</div>
                <small class="text-muted">{{ __('Accumulated by all registered customers') }}</small>
            </div>
            <div class="kpi-card border-left border-info" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Point Liability Value') }}</div>
                <div class="kpi-val text-info">৳{{ number_format($totalPointsOutstanding * ($loyaltySettings['point_value'] ?? 0.75), 2) }}</div>
                <small class="text-muted">{{ __('Approx discount value in BDT') }}</small>
            </div>
            <div class="kpi-card border-left border-success" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Active Rewarded Customers') }}</div>
                <div class="kpi-val text-success">{{ $rewardedMembersCount }}</div>
                <small class="text-success font-weight-bold">{{ __('Members with active point balances') }}</small>
            </div>
            <div class="kpi-card border-left border-primary" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Configured Point Ratio') }}</div>
                <div class="kpi-val text-primary" style="font-size: 16px; margin-top: 8px;">
                    ৳{{ number_format($loyaltySettings['spend_amount'] ?? 100, 0) }} = {{ $loyaltySettings['earn_points'] ?? 1 }} Pts
                </div>
                <small class="text-muted">1 Pt = ৳{{ number_format($loyaltySettings['point_value'] ?? 0.75, 2) }}</small>
            </div>
        </div>

        {{-- ══ FILTER BAR ══ --}}
        <div class="report-filter-card">
            <form action="{{ route('crm.loyalty.index') }}" method="GET">
                <div class="form-row align-items-end">
                    <div class="col-lg-6 col-md-8 col-sm-12 mb-2">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Search Customer') }}</label>
                        <input type="text" name="search" class="form-control" placeholder="{{ __('Search by Name, Phone, Member ID...') }}" value="{{ request('search') }}" style="height: 40px !important; border-radius: 8px;">
                    </div>

                    <div class="col-lg-6 col-md-4 col-12 mb-2">
                        <div class="d-flex align-items-center justify-content-end gap-2">
                            <button type="submit" class="btn btn-primary font-weight-bold" style="height: 40px; display:inline-flex; align-items:center; justify-content:center; padding: 0 20px; border-radius: 8px;">
                                <i class="feather icon-search mr-1"></i> {{ __('Search') }}
                            </button>
                            @if(request()->filled('search'))
                            <a href="{{ route('crm.loyalty.index') }}" class="btn btn-light border font-weight-bold" style="height: 40px; display:inline-flex; align-items:center; justify-content:center; padding: 0 16px; border-radius: 8px;">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- ══ LOYALTY ROSTER ══ --}}
        <div class="report-table-card">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="fa fa-gift mr-1 text-warning"></i> {{ __('Customer Points Balance Ledger') }}
                </h5>
                <span class="badge badge-light border text-muted px-2.5 py-1.5">{{ $customers->total() }} {{ __('Members') }}</span>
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
                            <th style="text-align: right;">{{ __('Equivalent Value') }}</th>
                            <th style="text-align: center; width: 140px;">{{ __('Point Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $index => $c)
                            @php
                                $pointTkVal = (float)$c->total_point * ($loyaltySettings['point_value'] ?? 0.75);
                            @endphp
                            <tr>
                                <td style="text-align: center; color: #64748b; font-weight: 600;">
                                    {{ $customers->firstItem() ? ($customers->firstItem() + $index) : ($index + 1) }}
                                </td>
                                <td>
                                    <strong>{{ $c->name }}</strong>
                                    @if(!empty($c->address))
                                        <div class="text-xs text-muted">{{ Str::limit($c->address, 30) }}</div>
                                    @endif
                                </td>
                                <td><span class="badge badge-light border font-monospace">{{ $c->member_id ?: '—' }}</span></td>
                                <td>{{ $c->phone ?: 'N/A' }}</td>
                                <td><span class="badge badge-info">{{ $c->customer_type ?: 'Retail' }}</span></td>
                                <td style="text-align: right; font-family: monospace; font-size: 14px; font-weight: 800; color: #d97706;">
                                    {{ number_format($c->total_point, 0) }} Pts
                                </td>
                                <td style="text-align: right; font-family: monospace; font-size: 13.5px; font-weight: 700; color: #059669;">
                                    ৳{{ number_format($pointTkVal, 2) }}
                                </td>
                                <td style="text-align: center;">
                                    <button type="button" class="btn btn-sm btn-outline-warning font-weight-bold" data-toggle="modal" data-target="#adjustPointModal{{ $c->id }}" style="border-radius: 6px;">
                                        <i class="fa fa-sliders mr-1"></i> {{ __('Adjust') }}
                                    </button>
                                </td>
                            </tr>

                            {{-- Point Adjustment Modal --}}
                            <div class="modal fade" id="adjustPointModal{{ $c->id }}" tabindex="-1" role="dialog">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content" style="border-radius: 14px; overflow: hidden; border: none; box-shadow: 0 20px 40px rgba(0,0,0,0.15);">
                                        <form action="{{ route('crm.loyalty.adjust', $c->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header bg-light border-bottom">
                                                <h5 class="modal-title font-weight-bold text-dark">
                                                    <i class="fa fa-sliders text-warning mr-1"></i> {{ __('Adjust Loyalty Points') }} - {{ $c->name }}
                                                </h5>
                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="p-3 bg-light rounded mb-3 text-center border">
                                                    <div class="text-xs text-muted text-uppercase">{{ __('Current Points Balance') }}</div>
                                                    <h3 class="m-0 font-weight-bold text-warning font-monospace">{{ number_format($c->total_point, 0) }} Pts</h3>
                                                    <small class="text-muted font-weight-bold">≈ ৳{{ number_format($pointTkVal, 2) }} {{ __('Discount Value') }}</small>
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label class="font-weight-bold small text-muted text-uppercase">{{ __('Action Type') }}</label>
                                                    <select name="type" class="form-control font-weight-bold">
                                                        <option value="add">➕ {{ __('Add / Reward Points') }}</option>
                                                        <option value="deduct">➖ {{ __('Deduct / Redeem Points') }}</option>
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label class="font-weight-bold small text-muted text-uppercase">{{ __('Points Amount *') }}</label>
                                                    <input type="number" step="1" min="1" name="points" class="form-control font-weight-bold font-monospace" placeholder="100" required style="font-size: 16px;">
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light border-top">
                                                <button type="button" class="btn btn-light" data-dismiss="modal">{{ __('Cancel') }}</button>
                                                <button type="submit" class="btn btn-warning font-weight-bold text-dark px-4">{{ __('Confirm Adjustment') }}</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="feather icon-gift fa-3x mb-3 d-block text-muted" style="font-size: 42px;"></i>
                                    <h6>{{ __('No customer point records found.') }}</h6>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top d-flex justify-content-between align-items-center">
                <span class="text-muted small">
                    {{ __('Showing') }} {{ $customers->firstItem() ?? 0 }} - {{ $customers->lastItem() ?? 0 }} {{ __('of') }} {{ $customers->total() }} {{ __('customers') }}
                </span>
                <div>
                    {{ $customers->links() }}
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('js')
<script>
$(document).ready(function() {
    function updateLiveSimulation() {
        var spend = parseFloat($('#cfg_spend_amount').val()) || 100;
        var earn = parseFloat($('#cfg_earn_points').val()) || 1;
        var pointVal = parseFloat($('#cfg_point_value').val()) || 0.75;
        var status = $('#cfg_status').val();

        var earnText = "• Spend ৳" + spend.toLocaleString() + " = " + earn + " Pts";
        var redeemText = "• 100 Pts = ৳" + (100 * pointVal).toFixed(2) + " Discount";
        var sampleEarn = Math.floor((1000 / spend) * earn);
        var sampleVal = (sampleEarn * pointVal).toFixed(2);
        var exampleText = "💡 Example: A bill of <strong>৳1,000</strong> earns <strong>" + sampleEarn + " Pts</strong> (Worth <strong>৳" + sampleVal + "</strong>).";

        if (status === 'inactive') {
            $('#sim_earning_text').html("<span class='text-danger'>🔴 Program is currently INACTIVE.</span>");
            $('#sim_redemption_text').html("<span class='text-muted'>Points will not be awarded or redeemed.</span>");
            $('#sim_example_text').html("");
        } else {
            $('#sim_earning_text').html(earnText);
            $('#sim_redemption_text').html(redeemText);
            $('#sim_example_text').html(exampleText);
        }
    }

    $('#cfg_spend_amount, #cfg_earn_points, #cfg_point_value, #cfg_status').on('input change', updateLiveSimulation);
    updateLiveSimulation();
});
</script>
@endpush
