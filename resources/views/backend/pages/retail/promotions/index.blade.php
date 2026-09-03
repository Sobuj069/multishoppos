@extends('backend.layouts.master')
@section('section-title', __('Smart Retail Suite'))
@section('page-title', __('BOGO, Combos & Retail Promotions Engine'))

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
    </style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">

        {{-- ══ KPI SUMMARY ══ --}}
        <div class="kpi-grid">
            <div class="kpi-card border-left border-success" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Active Store Deals') }}</div>
                <div class="kpi-val text-success">{{ $activePromosCount }}</div>
                <small class="text-muted">{{ __('Live in checkout & POS') }}</small>
            </div>

            <div class="kpi-card border-left border-primary" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('BOGO & Free Deals') }}</div>
                <div class="kpi-val text-primary">{{ $bogoCount }}</div>
                <small class="text-muted">{{ __('Buy X Get Y Free rules') }}</small>
            </div>

            <div class="kpi-card border-left border-warning" style="border-left-width: 4px !important;">
                <div class="text-xs font-weight-bold text-muted text-uppercase">{{ __('Combo & Bundle Packs') }}</div>
                <div class="kpi-val text-warning">{{ $comboCount }}</div>
                <small class="text-muted">{{ __('Multi-item discounted bundles') }}</small>
            </div>
        </div>

        {{-- ══ ACTION & FILTER BAR ══ --}}
        <div class="report-filter-card">
            <form action="{{ route('retail.promotions.index') }}" method="GET">
                <div class="form-row align-items-end">
                    <div class="col-lg-4 col-md-5 col-sm-6 mb-3">
                        <label class="font-weight-bold text-muted small text-uppercase mb-1">{{ __('Filter by Deal Type') }}</label>
                        <select class="form-control select2" name="type">
                            <option value="all">{{ __('All Promotion Types') }}</option>
                            <option value="bogo" {{ request('type') == 'bogo' ? 'selected' : '' }}>🎁 BOGO (Buy 1 Get 1 / Free Item)</option>
                            <option value="combo" {{ request('type') == 'combo' ? 'selected' : '' }}>📦 Combo & Bundle Pack</option>
                            <option value="volume" {{ request('type') == 'volume' ? 'selected' : '' }}>📊 Volume / Tiered Pricing</option>
                            <option value="flash_deal" {{ request('type') == 'flash_deal' ? 'selected' : '' }}>⚡ Flash Deal / Happy Hour</option>
                        </select>
                    </div>

                    <div class="col-lg-8 col-md-7 col-12 mb-3">
                        <div class="d-flex align-items-center gap-1">
                            <button type="submit" class="btn btn-primary btn-sm flex-grow-1 font-weight-bold" style="height: 38px;">
                                <i class="fa fa-sliders mr-1"></i> {{ __('Filter') }}
                            </button>
                            <a href="{{ route('retail.promotions.index') }}" class="btn btn-light border btn-sm flex-grow-1 font-weight-bold" style="height: 38px; display:flex; align-items:center; justify-content:center;">
                                <i class="feather icon-refresh-cw mr-1"></i> {{ __('Reset') }}
                            </a>
                            <button type="button" class="btn btn-success btn-sm flex-grow-1 font-weight-bold" style="height: 38px;" data-toggle="modal" data-target="#createPromoModal">
                                <i class="feather icon-plus mr-1"></i> {{ __('New Promotion') }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- ══ PROMOTIONS TABLE ══ --}}
        <div class="report-table-card">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                <h5 class="m-0 font-weight-bold text-dark">
                    <i class="feather icon-gift mr-1 text-primary"></i> {{ __('Active Promotional Rules & Offers') }}
                </h5>
                <span class="badge badge-light border text-muted">{{ $promotions->total() }} {{ __('Deals') }}</span>
            </div>

            <div class="table-responsive">
                <table class="table report-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">#</th>
                            <th>{{ __('Deal Title') }}</th>
                            <th>{{ __('Type') }}</th>
                            <th>{{ __('Rule / Mapping') }}</th>
                            <th>{{ __('Schedule / Validity') }}</th>
                            <th style="text-align: center;">{{ __('Status') }}</th>
                            <th style="text-align: center;">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($promotions as $index => $promo)
                            <tr>
                                <td style="text-align: center; color: #64748b; font-weight: 600;">{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $promo->title }}</strong>
                                    @if($promo->description)
                                        <br><small class="text-muted">{{ Str::limit($promo->description, 35) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-pill badge-primary px-2.5 py-1 font-weight-bold">
                                        {{ strtoupper($promo->type) }}
                                    </span>
                                </td>
                                <td>
                                    @if($promo->type === 'bogo')
                                        @php
                                            $buyItem = $promo->items->firstWhere('role', 'buy');
                                            $getItem = $promo->items->firstWhere('role', 'get_free');
                                        @endphp
                                        <small class="d-block text-dark">
                                            <strong>Buy {{ (int)($buyItem?->required_qty ?: 1) }}x</strong> {{ $buyItem?->product?->name ?: 'Item' }}
                                        </small>
                                        <small class="d-block text-success font-weight-bold">
                                            <strong>➜ Get {{ (int)($getItem?->reward_qty ?: 1) }}x</strong> {{ $getItem?->product?->name ?: 'Item' }} ({{ $getItem?->discount_pct ?: 100 }}% OFF)
                                        </small>
                                    @elseif($promo->type === 'combo')
                                        <small class="text-muted">
                                            {{ $promo->items->count() }} items bundled for 
                                            <strong class="text-success">
                                                {{ $promo->discount_type == 'percent' ? $promo->discount_value . '% OFF' : '৳' . $promo->discount_value . ' OFF' }}
                                            </strong>
                                        </small>
                                    @else
                                        <small class="text-muted">
                                            {{ $promo->discount_type == 'percent' ? $promo->discount_value . '% OFF' : '৳' . $promo->discount_value . ' OFF' }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    @if($promo->start_date && $promo->end_date)
                                        <small class="d-block text-dark font-weight-bold">{{ date('d M', strtotime($promo->start_date)) }} - {{ date('d M, Y', strtotime($promo->end_date)) }}</small>
                                    @else
                                        <small class="text-muted">Always Active</small>
                                    @endif
                                </td>
                                <td style="text-align: center;">
                                    <form action="{{ route('retail.promotions.toggle', $promo->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-xs {{ $promo->is_active ? 'btn-success' : 'btn-light border' }} font-weight-bold px-2 py-1">
                                            {{ $promo->is_active ? 'Active' : 'Disabled' }}
                                        </button>
                                    </form>
                                </td>
                                <td style="text-align: center;">
                                    <form action="{{ route('retail.promotions.destroy', $promo->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this deal?');">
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
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="feather icon-gift fa-3x mb-3 d-block text-slate-400"></i>
                                    <h6>{{ __('No retail promotions configured yet.') }}</h6>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                {{ $promotions->links() }}
            </div>
        </div>

    </div>
</div>

{{-- CREATE PROMOTION MODAL --}}
<div class="modal fade" id="createPromoModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <form action="{{ route('retail.promotions.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">{{ __('Create Retail Promotion / BOGO Deal') }}</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group col-md-8 mb-2">
                            <label class="font-weight-bold small">{{ __('Promotion Title *') }}</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Buy 1 Shampoo Get 1 Soap Free" required>
                        </div>
                        <div class="form-group col-md-4 mb-2">
                            <label class="font-weight-bold small">{{ __('Deal Type *') }}</label>
                            <select name="type" id="promoTypeSelect" class="form-control font-weight-bold" required>
                                <option value="bogo">🎁 BOGO (Buy X Get Y Free)</option>
                                <option value="combo">📦 Combo / Bundle Pack</option>
                                <option value="volume">📊 Volume Tier Discount</option>
                                <option value="flash_deal">⚡ Happy Hour Flash Deal</option>
                            </select>
                        </div>
                    </div>

                    {{-- BOGO SECTION --}}
                    <div id="bogoSection" class="p-3 bg-light border rounded mb-3">
                        <h6 class="font-weight-bold text-primary mb-2">🎁 {{ __('BOGO Product Mapping') }}</h6>
                        <div class="form-row">
                            <div class="form-group col-md-8 mb-2">
                                <label class="small font-weight-bold">{{ __('Customer Buys Product:') }}</label>
                                <select name="buy_product_id" class="form-control select2">
                                    <option value="">{{ __('Select Product') }}</option>
                                    @foreach($products as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }} (৳{{ number_format($p->selling_price, 2) }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-4 mb-2">
                                <label class="small font-weight-bold">{{ __('Required Qty:') }}</label>
                                <input type="number" name="buy_qty" class="form-control" value="1" min="1">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6 mb-2">
                                <label class="small font-weight-bold">{{ __('Reward Free / Discounted Product:') }}</label>
                                <select name="get_product_id" class="form-control select2">
                                    <option value="">{{ __('Same as Purchased (or pick another item)') }}</option>
                                    @foreach($products as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-3 mb-2">
                                <label class="small font-weight-bold">{{ __('Reward Qty:') }}</label>
                                <input type="number" name="get_qty" class="form-control" value="1" min="1">
                            </div>
                            <div class="form-group col-md-3 mb-2">
                                <label class="small font-weight-bold">{{ __('Discount %:') }}</label>
                                <input type="number" name="get_discount_pct" class="form-control" value="100" min="1" max="100">
                            </div>
                        </div>
                    </div>

                    {{-- COMBO SECTION --}}
                    <div id="comboSection" class="p-3 bg-light border rounded mb-3" style="display: none;">
                        <h6 class="font-weight-bold text-warning mb-2">📦 {{ __('Bundle Products & Discount') }}</h6>
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">{{ __('Select Products in Bundle:') }}</label>
                            <select name="combo_product_ids[]" class="form-control select2" multiple="multiple">
                                @foreach($products as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }} (৳{{ number_format($p->selling_price, 2) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6 mb-2">
                                <label class="small font-weight-bold">{{ __('Discount Type') }}</label>
                                <select name="discount_type" class="form-control">
                                    <option value="fixed">Fixed Flat Discount (৳)</option>
                                    <option value="percent">Percentage (%)</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6 mb-2">
                                <label class="small font-weight-bold">{{ __('Discount Value') }}</label>
                                <input type="number" step="0.01" name="discount_value" class="form-control" placeholder="e.g. 50">
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6 mb-2">
                            <label class="font-weight-bold small">{{ __('Start Date (Optional)') }}</label>
                            <input type="date" name="start_date" class="form-control">
                        </div>
                        <div class="form-group col-md-6 mb-2">
                            <label class="font-weight-bold small">{{ __('End Date (Optional)') }}</label>
                            <input type="date" name="end_date" class="form-control">
                        </div>
                    </div>

                    <div class="form-group mb-2">
                        <label class="font-weight-bold small">{{ __('Description / Store Banner Note') }}</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="e.g. Special weekend promotion available across all branches..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">{{ __('Save & Publish Deal') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeSelect = document.getElementById('promoTypeSelect');
        const bogoSec = document.getElementById('bogoSection');
        const comboSec = document.getElementById('comboSection');

        if (typeSelect) {
            typeSelect.addEventListener('change', function() {
                if (this.value === 'bogo') {
                    bogoSec.style.display = 'block';
                    comboSec.style.display = 'none';
                } else if (this.value === 'combo') {
                    bogoSec.style.display = 'none';
                    comboSec.style.display = 'block';
                } else {
                    bogoSec.style.display = 'none';
                    comboSec.style.display = 'block';
                }
            });
        }
    });
</script>
@endsection
