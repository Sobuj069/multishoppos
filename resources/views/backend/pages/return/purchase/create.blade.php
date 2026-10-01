@extends('backend.layouts.master')
@section('section-title', __('Procurement'))
@section('page-title', __('Process Purchase Return'))

@section('action-button')
    <a href="{{ route('purchase.index') }}" class="btn add_list_btn" style="border-radius: 8px; font-weight: 700;">
        <i class="mr-2 feather icon-list"></i>
        {{ __('Purchase Orders List') }}
    </a>
@endsection

@push('css')
<style>
    /* ==========================================================================
       ECOMDRIVE PROCUREMENT TERMINAL - RETURN VIEW
       ========================================================================== */
    .return-terminal-wrapper {
        max-width: 100%;
        margin: 0 auto;
    }

    /* Top Command Header Bar */
    .procurement-header-bento {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.06);
        padding: 18px 22px;
        margin-bottom: 20px;
    }
    .dark-theme .procurement-header-bento {
        background: #140e0b;
        border-color: #2b1b14;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
    }

    .voucher-pill-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: #ffffff;
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.5px;
        border: 1px solid #f87171;
    }
    .voucher-pill-badge .dot-live {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #ffffff;
        box-shadow: 0 0 8px #ffffff;
    }

    .return-meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 700;
        color: #334155;
    }
    .dark-theme .return-meta-chip {
        background: #1a130f;
        border-color: #3a261c;
        color: #cbd5e1;
    }

    /* Items Matrix Card */
    .procurement-table-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.06);
        overflow: hidden;
        margin-bottom: 24px;
    }
    .dark-theme .procurement-table-card {
        background: #140e0b;
        border-color: #2b1b14;
    }
    .card-title-bar {
        padding: 14px 20px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .dark-theme .card-title-bar {
        background: #18120e;
        border-bottom-color: #2b1b14;
    }
    .card-title-bar h6 {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .dark-theme .card-title-bar h6 {
        color: #ffffff;
    }

    /* Matrix Table */
    .procurement-matrix-table {
        margin-bottom: 0 !important;
        border-collapse: separate !important;
        border-spacing: 0 !important;
        width: 100% !important;
    }
    .procurement-matrix-table thead th {
        background: linear-gradient(135deg, var(--theme-color, #872c00) 0%, #a03802 100%) !important;
        color: #ffffff !important;
        font-size: 11.5px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        padding: 12px 10px !important;
        border: none !important;
        vertical-align: middle !important;
        text-align: center;
    }
    .procurement-matrix-table thead th:first-child {
        text-align: left;
        padding-left: 16px !important;
    }
    .procurement-matrix-table tbody tr {
        transition: background-color 0.15s ease;
        border-bottom: 1px solid #f1f5f9;
    }
    .procurement-matrix-table tbody tr:hover {
        background-color: #f8fafc;
    }
    .dark-theme .procurement-matrix-table tbody tr:hover {
        background-color: #1a130f;
    }
    .procurement-matrix-table tbody td {
        padding: 12px 10px !important;
        vertical-align: middle !important;
        font-size: 13px !important;
        border-top: 1px solid #e2e8f0 !important;
    }
    .dark-theme .procurement-matrix-table tbody td {
        border-top-color: #2b1b14 !important;
        color: #e2e8f0;
    }

    .product-cell-name {
        font-weight: 700;
        color: #0f172a;
        font-size: 13.5px;
        margin-bottom: 2px;
    }
    .dark-theme .product-cell-name {
        color: #ffffff;
    }
    .product-cell-sku {
        display: inline-block;
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        background: #f1f5f9;
        padding: 1px 6px;
        border-radius: 4px;
    }
    .dark-theme .product-cell-sku {
        background: #1e293b;
        color: #94a3b8;
    }

    .stock-chip-pill {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        color: #059669;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        padding: 2px 7px;
        border-radius: 6px;
    }
    .dark-theme .stock-chip-pill {
        background: rgba(16, 185, 129, 0.15);
        border-color: rgba(16, 185, 129, 0.3);
        color: #34d399;
    }

    .btn-action-delete {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1.5px solid #fecaca;
        background: #fef2f2;
        color: #dc2626;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .btn-action-delete:hover {
        background: #dc2626;
        color: #ffffff;
        transform: scale(1.05);
    }
    .dark-theme .btn-action-delete {
        background: rgba(239, 68, 68, 0.15);
        border-color: rgba(239, 68, 68, 0.3);
    }

    /* Executive Settlement Card */
    .settlement-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1.5px solid #e2e8f0;
        box-shadow: 0 4px 24px -4px rgba(15, 23, 42, 0.08);
        overflow: hidden;
        position: sticky;
        top: 20px;
    }
    .dark-theme .settlement-card {
        background: #140e0b;
        border-color: #2b1b14;
    }
    .settlement-card-header {
        background: linear-gradient(135deg, var(--theme-color, #872c00) 0%, #a03802 100%);
        padding: 14px 18px;
        color: #ffffff;
        font-weight: 800;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid rgba(255, 255, 255, 0.15);
    }
    .settlement-card-body {
        padding: 20px 18px;
    }
    .summary-calc-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
    }
    .summary-calc-row label {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        margin: 0;
    }
    .dark-theme .summary-calc-row label {
        color: #cbd5e1;
    }
    .summary-calc-input {
        width: 150px;
        height: 38px;
        border-radius: 8px !important;
        border: 1.5px solid #cbd5e1 !important;
        text-align: right;
        font-weight: 700 !important;
        font-size: 14px !important;
        padding: 4px 10px !important;
    }
    .summary-calc-input:focus {
        border-color: #dc2626 !important;
    }

    /* Hero Net Payable Banner */
    .hero-payable-box {
        background: linear-gradient(135deg, var(--theme-color, #872c00) 0%, #682200 100%);
        border-radius: 12px;
        padding: 16px;
        margin: 16px 0;
        color: #ffffff;
        border: 1.5px solid rgba(223, 183, 108, 0.35);
        text-align: center;
        box-shadow: 0 4px 16px rgba(135, 44, 0, 0.25);
    }
    .hero-payable-title {
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #fed7aa;
        font-weight: 800;
        margin-bottom: 4px;
    }
    .hero-payable-amount {
        font-size: 26px;
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -0.5px;
        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.25);
    }
    .hero-payable-amount .currency-symbol {
        color: #fed7aa;
        font-size: 18px;
        font-weight: 700;
        margin-right: 2px;
    }

    .btn-submit-return {
        width: 100%;
        height: 48px;
        background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
        color: #ffffff !important;
        font-weight: 800;
        font-size: 15px;
        border-radius: 10px;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 16px rgba(220, 38, 38, 0.35);
        transition: all 0.25s ease;
        cursor: pointer;
    }
    .btn-submit-return:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 22px rgba(220, 38, 38, 0.45);
        color: #ffffff !important;
    }
</style>
@endpush

@section('content')
<div class="return-terminal-wrapper">
    <form action="{{ route('rtnPurchase.update', $purchase->id) }}" id="pur_rtn_form" method="POST">
        @csrf
        @method('PUT')
        <input type="hidden" name="purchase_id" value="{{ $purchase->id }}">
        <input type="hidden" name="branch_id" value="{{ $purchase->branch_id }}">
        <input type="hidden" name="date" value="{{ date('Y-m-d') }}">
        <input type="hidden" name="supplier_id" value="{{ $purchase->supplier_id }}">

        {{-- 1. TOP BENTO PROCUREMENT HEADER --}}
        <div class="procurement-header-bento">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <div class="voucher-pill-badge">
                        <span class="dot-live"></span>
                        <span>{{ __('Return For PO') }}:</span>
                        <span>{{ $purchase->purchase_no ?? ('#'.$purchase->id) }}</span>
                    </div>
                    <div class="return-meta-chip">
                        <i class="feather icon-user text-primary"></i>
                        <span>{{ $purchase->supplier?->name ?? __('Unknown Supplier') }}</span>
                    </div>
                    <div class="return-meta-chip">
                        <i class="feather icon-phone text-muted"></i>
                        <span>{{ $purchase->supplier?->phone ?? 'N/A' }}</span>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge badge-light border px-3 py-2 text-dark font-weight-bold" style="font-size: 12px; border-radius: 8px;">
                        <i class="feather icon-calendar mr-1 text-primary"></i>
                        {{ __('Return Date') }}: {{ date('d M, Y') }}
                    </span>
                    <span class="badge badge-light border px-3 py-2 text-dark font-weight-bold" style="font-size: 12px; border-radius: 8px;">
                        <i class="feather icon-map-pin mr-1 text-primary"></i>
                        {{ __('Branch') }}: {{ $purchase->branch?->name ?? ('Branch #'.$purchase->branch_id) }}
                    </span>
                </div>
            </div>
        </div>

        {{-- 2. TWO-COLUMN RETURN TERMINAL --}}
        <div class="row">
            {{-- LEFT COLUMN: RETURN LINE ITEMS MATRIX (COL-XL-8 COL-LG-7) --}}
            <div class="col-xl-8 col-lg-7">
                <div class="procurement-table-card">
                    <div class="card-title-bar">
                        <h6>
                            <i class="feather icon-corner-up-left text-danger"></i>
                            {{ __('Select Items & Quantities to Return') }}
                        </h6>
                        <span class="badge badge-danger px-2 py-1 font-weight-bold small">{{ __('Stock Synchronized') }}</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table procurement-matrix-table">
                            <thead>
                                <tr>
                                    <th width="26%">{{ __('Product Details') }}</th>
                                    @if (env('APP_IMEI') == 'yes')
                                        <th width="15%">{{ __('IMEI Serial') }}</th>
                                    @endif
                                    <th width="14%">{{ __('Variation') }}</th>
                                    <th width="18%">{{ __('Return Qty') }}</th>
                                    <th width="12%">{{ __('Rate') }}</th>
                                    <th width="12%">{{ __('Subtotal') }}</th>
                                    <th width="3%"><i class="fa fa-trash text-muted"></i></th>
                                </tr>
                            </thead>
                            @php
                                $purchaseItems = App\Models\PurchaseItem::where('purchase_id', $purchase->id)->where('stock_qty', '>', '0')->get();
                            @endphp
                            <tbody id="tbody">
                                @forelse ($purchaseItems as $key => $item)
                                    @php
                                        $isImei = ($item->product && ($item->product->imei == 1 || $item->product->imei == '1'));
                                    @endphp
                                    <tr>
                                        <input type="hidden" name="item_id[]" value="{{ $item->id }}">
                                        <td class="text-left">
                                            <div class="product-cell-name">{{ $item->product?->name }}</div>
                                            <div class="d-flex align-items-center gap-1 mt-1">
                                                <span class="product-cell-sku"><i class="feather icon-hash mr-1"></i>{{ $item->product?->barcode }}</span>
                                                <span class="stock-chip-pill">{{ __('Avail Stock') }}: {{ $item->stock_qty }}</span>
                                            </div>
                                            <input type="hidden" value="{{ $item->product?->id }}" name="product_id[]" />
                                        </td>

                                        @if (env('APP_IMEI') == 'yes')
                                            <td>
                                                @if ($isImei)
                                                    @php
                                                        $imeis = \App\Models\SerialNumber::where('purchase_id', $item->purchase_id)
                                                            ->where('product_id', $item->product_id)
                                                            ->where('status', 1)
                                                            ->pluck('serial')
                                                            ->toArray();
                                                    @endphp
                                                    <select class="select2 form-control return-imei" multiple="multiple" name="return_imei[{{ $item->id }}][]" style="width: 100%;">
                                                        @foreach ($imeis as $imei)
                                                            <option value="{{ $imei }}">{{ $imei }}</option>
                                                        @endforeach
                                                    </select>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                        @endif

                                        <td class="text-center">
                                            @if ($item->product_variation)
                                                <span class="badge badge-light border font-weight-bold px-2 py-1">
                                                    {{ $item->product_variation->size?->size ?? '-' }} / {{ $item->product_variation->color?->color ?? '-' }}
                                                </span>
                                                <input type="hidden" value="{{ $item->product_variation_id }}" name="product_variation_id[]" />
                                            @else
                                                <span class="text-muted">-</span>
                                                <input type="hidden" value="" name="product_variation_id[]" />
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            <div class="d-flex align-items-center justify-content-center">
                                                @if ($item->product->unit->related_unit == null)
                                                    <input type="text" class="has_sub_unit" hidden value="false">
                                                    <input type="number" value="{{ $isImei ? 0 : $item->stock_qty }}" class="form-control main_qty text-center font-weight-bold" name="main_qty[]" data-value="{{ $item->stock_qty }}" data-related="{{ $item->product->unit->related_value }}" {{ $isImei ? 'readonly' : '' }} onkeydown="return event.keyCode !== 190" min="0" style="width: 75px; height: 36px; border-radius: 8px; border: 1.5px solid #cbd5e1;">
                                                    <input type="hidden" name="sub_qty[]" value="{{ $isImei ? 0 : $item->sub_qty }}">
                                                    <span class="text-muted small ml-1">{{ $item->product->unit->name }}</span>
                                                @else
                                                    <input type="text" class="has_sub_unit" hidden value="true">
                                                    <input type="text" class="conversion" hidden value="{{ $item->product->unit->related_value }}">
                                                    @php
                                                        $conv = $item->product->unit->related_value;
                                                        $main = $isImei ? 0 : (int)($item->stock_qty / $conv);
                                                        $sub = $isImei ? 0 : ($item->stock_qty % $conv);
                                                    @endphp
                                                    <input type="number" value="{{ $main }}" class="form-control main_qty text-center font-weight-bold mr-1" name="main_qty[]" data-value="{{ $item->stock_qty }}" data-related="{{ $item->product->unit->related_value }}" {{ $isImei ? 'readonly' : '' }} onkeydown="return event.keyCode !== 190" min="0" style="width: 65px; height: 36px; border-radius: 8px; border: 1.5px solid #cbd5e1;">
                                                    <input type="number" value="{{ $sub }}" class="form-control sub_qty text-center font-weight-bold" name="sub_qty[]" data-value="{{ $item->stock_qty }}" data-related="{{ $item->product->unit->related_value }}" {{ $isImei ? 'readonly' : '' }} onkeydown="return event.keyCode !== 190" min="0" style="width: 55px; height: 36px; border-radius: 8px; border: 1.5px solid #cbd5e1;">
                                                @endif
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <input type="number" step="any" class="form-control rate font-weight-bold text-right" name="new_rate[]" value="{{ $item->rate }}" readonly style="width: 85px; height: 36px; border-radius: 8px; border: 1.5px solid #e2e8f0; background: #f8fafc;" />
                                        </td>

                                        <td class="text-right font-weight-bold text-danger">
                                            <input type="text" name="sub_total[]" class="sub_total form-control font-weight-bold text-right text-danger" value="{{ $item->subtotal }}" readonly style="width: 95px; height: 36px; border-radius: 8px; border: 1.5px solid #fecaca; background: #fef2f2;">
                                        </td>

                                        <td class="text-center">
                                            <button type="button" class="btn-action-delete delete-btn" title="{{ __('Remove Item') }}">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <p class="text-danger font-weight-bold mb-0">{{ __('No available stock to return for this purchase.') }}</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- RIGHT COLUMN: EXECUTIVE SETTLEMENT BENTO DRAWER (COL-XL-4 COL-LG-5) --}}
            <div class="col-xl-4 col-lg-5">
                <div class="settlement-card">
                    <div class="settlement-card-header">
                        <span><i class="feather icon-corner-down-left mr-2 text-danger"></i>{{ __('Return Financial Settlement') }}</span>
                        <span class="badge badge-danger px-2 py-1 small">{{ __('Debit Adjustment') }}</span>
                    </div>
                    <div class="settlement-card-body">
                        {{-- Estimated Return Subtotal --}}
                        <div class="summary-calc-row">
                            <label>{{ __('Return Subtotal') }}:</label>
                            <input type="number" step="any" name="estimated_amount" value="0" class="form-control summary-calc-input bg-light" readonly>
                        </div>

                        {{-- Discount Adjustment --}}
                        <div class="summary-calc-row">
                            <label>{{ __('Discount Adj') }}:</label>
                            <div>
                                <input type="text" name="discount" placeholder="0" class="form-control summary-calc-input discount_percent" value="0">
                                <input type="hidden" name="discount_amount" class="discount_amount" value="0">
                            </div>
                        </div>

                        @if (($purchase->discount_amount ?? 0) > 0)
                            <div class="alert alert-info py-2 px-3 mb-2" style="border-radius: 8px; font-size: 12px; line-height: 1.4;">
                                <i class="feather icon-info mr-1"></i>
                                {{ __('Original Purchase Discount') }}: <strong>{{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }} {{ number_format($purchase->discount_amount, 2) }}</strong>. {{ __('Proportional discount is auto-adjusted.') }}
                            </div>
                        @endif

                        <div id="payable_warning" class="alert alert-warning py-2 px-3 mb-2" style="border-radius: 8px; font-size: 12px; line-height: 1.4; display: none;">
                            <i class="feather icon-alert-triangle mr-1"></i>
                            {{ __('Warning: Return amount exceeds remaining net purchase amount!') }}
                        </div>

                        {{-- HERO REFUNDABLE TOTAL --}}
                        <div class="hero-payable-box" style="border-color: #7f1d1d;">
                            <div class="hero-payable-title" style="color: #fca5a5;">{{ __('Total Return Credit / Refund') }}</div>
                            <div class="hero-payable-amount">
                                <span class="currency-symbol">{{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }}</span>
                                <span id="hero_total_display">0.00</span>
                            </div>
                            <input type="hidden" step="any" name="payable_amount" min="0" value="0" class="form-control payable_amount">
                        </div>

                        {{-- Submit CTA --}}
                        <div class="mt-4">
                            <button type="submit" class="btn-submit-return submit_button">
                                <i class="feather icon-check-circle"></i> {{ __('Process Purchase Return') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('js')
<script>
    $(document).ready(function() {
        const purchaseEstTotal = {{ (float)($purchase->estimated_amount ?? 0) }};
        const purchaseDiscTotal = {{ (float)($purchase->discount_amount ?? 0) }};
        const purchaseNetTotal = {{ (float)($purchase->total_amount ?? 0) }};
        const discRatio = purchaseEstTotal > 0 ? (purchaseDiscTotal / purchaseEstTotal) : 0;
        let userModifiedDiscount = false;

        function calculateRowSubtotal(row) {
            let mainQty = parseFloat(row.find(".main_qty").val()) || 0;
            let subQty = parseFloat(row.find(".sub_qty").val()) || 0;
            let rate = parseFloat(row.find(".rate").val()) || 0;
            let hasSubUnit = row.find(".has_sub_unit").val() === "true";
            let conversion = parseFloat(row.find(".conversion").val()) || 1;

            let totalQty = mainQty;
            if (hasSubUnit) {
                totalQty += (subQty / conversion);
            }

            let subtotal = (totalQty * rate).toFixed(2);
            row.find(".sub_total").val(subtotal);
            updateTotals();
        }

        function updateTotals() {
            let estimatedTotal = 0;
            $(".sub_total").each(function() {
                estimatedTotal += parseFloat($(this).val()) || 0;
            });

            $("input[name='estimated_amount']").val(estimatedTotal.toFixed(2));

            if (!userModifiedDiscount && discRatio > 0) {
                let autoDisc = Math.round(estimatedTotal * discRatio * 100) / 100;
                $(".discount_percent").val(autoDisc.toFixed(2));
            }

            let discountInput = $(".discount_percent").val() || '0';
            let discountAmount = 0;
            if (discountInput.includes("%")) {
                let percent = parseFloat(discountInput.replace("%", "")) || 0;
                discountAmount = (estimatedTotal * percent) / 100;
            } else {
                discountAmount = parseFloat(discountInput) || 0;
            }

            $(".discount_amount").val(discountAmount.toFixed(2));
            let payable = Math.max(0, estimatedTotal - discountAmount);

            if (purchaseNetTotal > 0 && payable > purchaseNetTotal) {
                $("#payable_warning").show();
            } else {
                $("#payable_warning").hide();
            }

            $("input[name='payable_amount']").val(payable.toFixed(2));
            $("#hero_total_display").text(payable.toFixed(2));
        }

        $(document).on("input", ".main_qty, .sub_qty", function() {
            let row = $(this).closest("tr");
            calculateRowSubtotal(row);
        });

        $(document).on("input", ".discount_percent", function() {
            userModifiedDiscount = true;
            updateTotals();
        });

        // IMEI Select Change
        $(document).on('change', '.return-imei', function() {
            let count = $(this).val() ? $(this).val().length : 0;
            let row = $(this).closest('tr');
            row.find('.main_qty').val(count);
            calculateRowSubtotal(row);
        });

        // Delete Row
        $(document).on('click', '.delete-btn', function() {
            $(this).closest('tr').remove();
            updateTotals();
        });

        // Initial Calculation
        $("#tbody tr").each(function() {
            calculateRowSubtotal($(this));
        });
    });
</script>
@endpush