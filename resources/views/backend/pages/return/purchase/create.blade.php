@extends('backend.layouts.master')
@section('section-title', __('Return'))
@section('page-title', __('Return Purchase'))
@section('action-button')
    <a href="{{ route('purchase.index') }}" class="btn add_list_btn">
        <i class="mr-2 feather icon-list"></i>
        {{ __('Purchase List') }}
    </a>
@endsection

@push('css')
    <style>
        .return-wrapper {
            max-width: 1400px;
            margin: 0 auto;
        }
        .pos-modern-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1.5px solid #94a3b8;
            box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.08);
            margin-bottom: 22px;
            overflow: hidden;
            transition: all 0.2s ease;
        }
        .dark-theme .pos-modern-card {
            background: #130f2e !important;
            border-color: #334155 !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4) !important;
        }
        .pos-modern-card-header {
            padding: 14px 20px;
            background: #f1f5f9;
            border-bottom: 1.5px solid #94a3b8;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }
        .dark-theme .pos-modern-card-header {
            background: #171338 !important;
            border-bottom-color: #334155 !important;
        }
        .pos-card-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: #ffffff;
            background: linear-gradient(135deg, #334155 0%, #0f172a 100%);
        }
        .pos-modern-card-header h5 {
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .dark-theme .pos-modern-card-header h5 {
            color: #ffffff !important;
        }
        .return-meta-badge {
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 700;
            color: #1e293b;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .dark-theme .return-meta-badge {
            background: #1e293b !important;
            border-color: #475569 !important;
            color: #e2e8f0 !important;
        }
        .return-meta-badge i {
            color: #475569;
        }

        /* High-Contrast Table with Darker Borders */
        .pos-table {
            border-collapse: collapse !important;
            border-spacing: 0 !important;
            border-radius: 8px !important;
            overflow: hidden !important;
            border: 1.5px solid #64748b !important;
            margin-bottom: 0 !important;
            width: 100% !important;
        }
        .pos-table thead th {
            background: #0f172a !important;
            color: #ffffff !important;
            font-weight: 800 !important;
            font-size: 12px !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
            padding: 12px 10px !important;
            border: 1px solid #334155 !important;
            vertical-align: middle !important;
            text-align: center;
        }
        .pos-table tbody tr {
            transition: all 0.15s ease;
        }
        .pos-table tbody tr:hover {
            background-color: #f8fafc;
        }
        .dark-theme .pos-table tbody tr:hover {
            background-color: #1e293b !important;
        }
        .pos-table tbody td {
            vertical-align: middle !important;
            padding: 10px 8px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 13px;
        }
        .dark-theme .pos-table tbody td {
            border: 1px solid #334155 !important;
            color: #e2e8f0 !important;
        }
        .product-title-cell {
            font-weight: 800;
            color: #0f172a;
            font-size: 13.5px;
            text-align: left;
        }
        .dark-theme .product-title-cell {
            color: #f1f5f9 !important;
        }
        .barcode-chip {
            display: inline-block;
            background: #f1f5f9;
            color: #334155;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 5px;
            margin-top: 3px;
            border: 1.5px solid #cbd5e1;
        }
        .dark-theme .barcode-chip {
            background: #1e293b !important;
            color: #cbd5e1 !important;
            border-color: #475569 !important;
        }
        .variation-chip {
            display: inline-block;
            background: #f8fafc;
            color: #1e293b;
            font-size: 11.5px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
            border: 1.5px solid #cbd5e1;
        }
        .dark-theme .variation-chip {
            background: #1e293b !important;
            color: #e2e8f0 !important;
            border-color: #475569 !important;
        }
        .unit-label {
            font-size: 11.5px;
            font-weight: 800;
            color: #1e293b;
            background: #e2e8f0;
            padding: 4px 7px;
            border-radius: 6px;
            border: 1.5px solid #cbd5e1;
            white-space: nowrap;
        }
        .dark-theme .unit-label {
            background: #1e293b !important;
            color: #cbd5e1 !important;
            border-color: #475569 !important;
        }
        .pos-table .form-control {
            border-radius: 6px !important;
            border: 1.5px solid #94a3b8 !important;
            font-size: 13.5px !important;
            font-weight: 700 !important;
            padding: 4px 6px !important;
            height: 36px !important;
            text-align: center;
            transition: all 0.2s ease;
            background: #ffffff;
            color: #0f172a;
        }
        .pos-table .form-control:focus {
            border-color: #0f172a !important;
            box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.15) !important;
        }
        .dark-theme .pos-table .form-control {
            background-color: #171338 !important;
            border-color: #475569 !important;
            color: #ffffff !important;
        }
        .pos-table .form-control[readonly] {
            background-color: #f1f5f9 !important;
            color: #0f172a !important;
            font-weight: 800 !important;
        }
        .dark-theme .pos-table .form-control[readonly] {
            background-color: #0d1220 !important;
            color: #38bdf8 !important;
        }
        .btn-trash-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #fef2f2;
            color: #dc2626;
            border: 1.5px solid #fca5a5;
            transition: all 0.2s ease;
        }
        .btn-trash-action:hover {
            background: #dc2626;
            color: #ffffff;
            transform: scale(1.05);
        }
        .dark-theme .btn-trash-action {
            background: #3c1626 !important;
            color: #f87171 !important;
            border-color: #5c1d35 !important;
        }

        /* Billing / Summary */
        .summary-card {
            background: #ffffff;
            border: 1.5px solid #94a3b8;
            border-radius: 12px;
            box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.06);
            overflow: hidden;
        }
        .dark-theme .summary-card {
            background: #171338 !important;
            border-color: #334155 !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4) !important;
        }
        .summary-card .summary-header {
            padding: 12px 18px;
            background: #0f172a;
            color: #ffffff;
            font-weight: 800;
            font-size: 13.5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .summary-card .summary-body {
            padding: 18px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        .summary-row:last-child {
            margin-bottom: 0;
        }
        .summary-row label {
            font-weight: 800;
            font-size: 13px;
            color: #1e293b;
            margin-bottom: 0;
        }
        .dark-theme .summary-row label {
            color: #cbd5e1 !important;
        }
        .summary-row .form-control {
            width: 175px;
            height: 38px;
            border-radius: 8px !important;
            border: 1.5px solid #94a3b8 !important;
            font-weight: 800 !important;
            font-size: 14px !important;
            text-align: right;
            background: #ffffff;
            color: #0f172a;
        }
        .dark-theme .summary-row .form-control {
            background: #130f2e !important;
            border-color: #475569 !important;
            color: #ffffff !important;
        }
        .return-action-bar {
            background: #ffffff;
            border: 1.5px solid #94a3b8;
            border-radius: 12px;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
            margin-top: 18px;
            flex-wrap: wrap;
            gap: 12px;
        }
        .dark-theme .return-action-bar {
            background: #130f2e !important;
            border-color: #334155 !important;
        }
        .total-display-pill {
            background: #0f172a;
            color: #ffffff;
            border-radius: 10px;
            padding: 8px 22px;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.2);
            border: 1px solid #334155;
        }
        .total-display-pill .title {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #cbd5e1;
            font-weight: 700;
        }
        .total-display-pill .amount {
            font-size: 22px;
            font-weight: 800;
            color: #10b981;
        }
        .btn-submit-return {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff !important;
            font-weight: 700;
            font-size: 15px;
            padding: 11px 28px;
            border-radius: 10px;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .btn-submit-return:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
            color: #ffffff !important;
        }

        /* Chrome, Safari, Edge, Opera */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        /* Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
@endpush

@section('content')
    <div class="return-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <form action="{{ route('rtnPurchase.update', $purchase->id) }}" id="pur_rtn_form" method="post">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="purchase_id" value="{{ $purchase->id }}">
                    <input type="hidden" name="branch_id" value="{{ $purchase->branch_id }}">
                    <input type="hidden" name="date" value="{{ date('Y-m-d') }}">
                    <input type="hidden" name="supplier_id" value="{{ $purchase->supplier_id }}">

                    {{-- Header Information Card --}}
                    <div class="pos-modern-card">
                        <div class="pos-modern-card-header">
                            <h5>
                                <span class="pos-card-icon"><i class="feather icon-corner-up-left"></i></span>
                                {{ __('Purchase Details & Return Items') }}
                            </h5>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <div class="return-meta-badge">
                                    <i class="feather icon-file-text"></i>
                                    <span>{{ __('Ref') }}: <strong>{{ $purchase->purchase_no ?? ('#'.$purchase->id) }}</strong></span>
                                </div>
                                <div class="return-meta-badge">
                                    <i class="feather icon-user"></i>
                                    <span>{{ __('Supplier') }}: <strong>{{ $purchase->supplier?->name ?? __('N/A') }}</strong></span>
                                </div>
                                <div class="return-meta-badge">
                                    <i class="feather icon-calendar"></i>
                                    <span>{{ __('Date') }}: <strong>{{ date('d M, Y') }}</strong></span>
                                </div>
                            </div>
                        </div>

                        <div class="p-3">
                            <div class="table-responsive">
                                <table class="table pos-table text-center">
                                    <thead>
                                        <tr>
                                            <th class="text-left" width="22%">{{ __('Product') }}</th>
                                            @if (env('APP_IMEI') == 'yes')
                                                <th width="15%">{{ __('IMEI') }}</th>
                                            @endif
                                            <th width="15%">{{ __('Variation') }}</th>
                                            <th width="24%">{{ __('Return Quantity') }}</th>
                                            <th width="12%">{{ __('Rate') }}</th>
                                            <th width="12%">{{ __('Subtotal') }}</th>
                                            <th width="5%">{{ __('Action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody">
                                        @php
                                            $purchaseItem = App\Models\PurchaseItem::where('purchase_id', $purchase->id)->where('stock_qty','>','0')->get();
                                        @endphp
                                        @forelse ($purchaseItem as $item)
                                            <tr>
                                                <input type="hidden" name="item_id[]" value="{{ $item->id }}">
                                                <td class="text-left">
                                                    <div class="product-title-cell">{{ $item->product?->name }}</div>
                                                    @if($item->product?->barcode)
                                                        <span class="barcode-chip"><i class="feather icon-hash mr-1"></i>{{ $item->product->barcode }}</span>
                                                    @endif
                                                    <input type="hidden" value="{{ $item->product?->id }}" name="product_id[]" />
                                                </td>

                                                @if (env('APP_IMEI') == 'yes')
                                                    <td>
                                                        @if ($item->product->imei == 1 || $item->product->imei == '1')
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

                                                <td>
                                                    @if ($item->product_variation)
                                                        <span class="variation-chip">
                                                            {{ $item->product_variation->size?->size ?? '-' }} / {{ $item->product_variation->color?->color ?? '-' }}
                                                        </span>
                                                        <input type="hidden" value="{{ $item->product_variation_id }}" name="product_variation_id[]" />
                                                    @else
                                                        <span class="text-muted">-</span>
                                                        <input type="hidden" value="" name="product_variation_id[]" />
                                                    @endif
                                                </td>

                                                <td>
                                                    <div class="d-flex align-items-center justify-content-center gap-1">
                                                        @if ($item->product->unit->related_unit == null)
                                                            {{-- ONLY MAIN UNIT --}}
                                                            <input type="text" class="has_sub_unit" hidden value="false">
                                                            <span class="unit-label">{{ $item->product->unit->name }}:</span>

                                                            @php
                                                                $isImei = ($item->product->imei == 1 || $item->product->imei == '1');
                                                            @endphp
                                                            <input type="number" value="{{ $isImei ? 0 : $item->stock_qty }}"
                                                                class="form-control main_qty" name="main_qty[]"
                                                                data-value="{{ $item->stock_qty }}"
                                                                data-related="{{ $item->product->unit->related_value }}"
                                                                {{ $isImei ? 'readonly' : '' }}
                                                                onkeydown="return event.keyCode !== 190" min="0" style="max-width: 90px;">
                                                            <input type="hidden" name="sub_qty[]" value="{{ $isImei ? 0 : $item->sub_qty }}">
                                                        @else
                                                            {{-- HAS SUB UNIT --}}
                                                            <input type="text" class="has_sub_unit" hidden value="true">
                                                            <input type="text" class="conversion" hidden value="{{ $item->product->unit->related_value }}">

                                                            <span class="unit-label">{{ $item->product->unit->name }}:</span>
                                                            @php
                                                                $isImei = ($item->product->imei == 1 || $item->product->imei == '1');
                                                                $conv = $item->product->unit->related_value;
                                                                $main = $isImei ? 0 : (int)($item->stock_qty / $conv);
                                                                $sub = $isImei ? 0 : ($item->stock_qty % $conv);
                                                            @endphp
                                                            <input type="number" value="{{ $main }}"
                                                                class="form-control main_qty" name="main_qty[]"
                                                                data-value="{{ $item->stock_qty }}"
                                                                data-related="{{ $item->product->unit->related_value }}"
                                                                {{ $isImei ? 'readonly' : '' }}
                                                                onkeydown="return event.keyCode !== 190" min="0" style="max-width: 75px;">

                                                            <span class="unit-label ml-1">{{ $item->product->unit->related_unit->name }}:</span>
                                                            <input type="number" value="{{ $sub }}"
                                                                class="form-control sub_qty" name="sub_qty[]"
                                                                {{ $isImei ? 'readonly' : '' }}
                                                                onkeydown="return event.keyCode !== 190" min="0"
                                                                max="{{ $item->product->unit->related_value - 1 }}" style="max-width: 75px;">
                                                        @endif
                                                    </div>
                                                </td>

                                                <td>
                                                    <input type="number" step="any" class="form-control rate" name="new_rate[]" value="{{ $item->rate }}" style="min-width: 80px;" />
                                                </td>

                                                <td>
                                                    <input type="number" step="any" readonly name="sub_total[]" class="form-control sub_total font-weight-bold" value="{{ $item->subtotal }}" style="min-width: 85px;" />
                                                </td>

                                                <td>
                                                    <a href="#" class="btn-trash-action remove-btn" title="{{ __('Remove Item') }}">
                                                        <i class="feather icon-trash-2"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="10" class="text-center py-4 text-muted">
                                                    <i class="feather icon-inbox mr-1"></i> {{ __('No Returnable Items Found in this Purchase') }}
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            {{-- Financial & Payment Details --}}
                            <div class="row mt-4 justify-content-end">
                                <div class="col-lg-7 mb-3 mb-lg-0">
                                    <div class="summary-card h-100">
                                        <div class="summary-header">
                                            <i class="feather icon-credit-card"></i>
                                            <span>{{ __('Refund / Payment Account') }}</span>
                                        </div>
                                        <div class="summary-body d-flex flex-column justify-content-center">
                                            <label class="font-weight-bold text-dark mb-2" style="font-size: 13px;">{{ __('Select Account') }} *</label>
                                            <select class="select2 form-control" name="bank_id" required style="width: 100%;">
                                                @foreach ($bank_accounts as $bank_account)
                                                    <option value="{{ $bank_account->id }}">
                                                        {{ $bank_account->bank_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="text-muted mt-2">
                                                <i class="feather icon-info mr-1"></i> {{ __('Funds will be returned to this selected payment account.') }}
                                            </small>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-5">
                                    <div class="summary-card">
                                        <div class="summary-header">
                                            <i class="feather icon-file-text"></i>
                                            <span>{{ __('Return Summary') }}</span>
                                        </div>
                                        <div class="summary-body">
                                            <div class="summary-row">
                                                <label>{{ __('Return Total') }}</label>
                                                <input type="number" step="any" name="estimated_amount" value="0" class="form-control estimated_amount" readonly>
                                            </div>
                                            <div class="summary-row">
                                                <label>{{ __('Return Discount') }}</label>
                                                <div>
                                                    <input type="text" class="form-control discount_amount" readonly name="discount_amount" placeholder="0%" value="0">
                                                    <input type="hidden" class="form-control discount" name="discount" placeholder="0%">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Bottom Action Bar --}}
                            <div class="return-action-bar">
                                <div class="total-display-pill">
                                    <span class="title">{{ __('Payable Refund') }}:</span>
                                    <span class="amount">৳ <span id="grand_total">0.00</span></span>
                                    <input type="hidden" name="payable_amount" id="payable_amount" value="0">
                                </div>

                                <button type="button" id="purchaseBtn" class="btn-submit-return">
                                    <i class="feather icon-check-circle"></i>
                                    <span>{{ __('Return Now') }}</span>
                                </button>
                            </div>

                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $('#purchaseBtn').click(function(e) {
            e.preventDefault();
            
            let hasNegative = false;
            let totalQty = 0;

            $('.main_qty').each(function() {
                let val = parseFloat($(this).val()) || 0;
                if (val < 0) {
                    hasNegative = true;
                }
                totalQty += val;
            });

            $('.sub_qty').each(function() {
                let val = parseFloat($(this).val()) || 0;
                if (val < 0) {
                    hasNegative = true;
                }
                totalQty += val;
            });

            $('.rate').each(function() {
                let val = parseFloat($(this).val()) || 0;
                if (val < 0) {
                    hasNegative = true;
                }
            });

            let discount = parseFloat(empty_field_check($(".discount_amount").val())) || 0;
            if (discount < 0) {
                hasNegative = true;
            }

            let payable = parseFloat($('#payable_amount').val()) || 0;
            if (payable < 0) {
                hasNegative = true;
            }

            if (hasNegative) {
                iziToast.warning({
                    title: "{{ __('Negative numbers are not allowed.') }}",
                    position: "topRight",
                });
                return false;
            }

            if (totalQty <= 0) {
                iziToast.warning({
                    title: "{{ __('At least one item must have return quantity greater than zero.') }}",
                    position: "topRight",
                });
                return false;
            }

            $('#pur_rtn_form').submit();
        });

        // Page Load
        var empty = '';
        estimatedAmount();

        // Helper Functions
        function empty_field_check(placeholder) {
            if (typeof placeholder == NaN || placeholder == null || (typeof placeholder === 'string' && placeholder.trim() == "") || placeholder == 'null') {
                placeholder = 0;
            }
            return placeholder;
        }

        function to_sub_unit(main_val, sub_val, related_by, has_sub_unit) {
            if (has_sub_unit == 'true') {
                return (main_val * related_by) + sub_val;
            }
            return main_val;
        }

        function convert_to_main_and_sub(quantity, has_sub_unit, related_by) {
            var main_qty = 0;
            var main_qty_as_sub = 0;
            var sub_qty = 0;

            main_qty = parseInt(quantity);

            if (has_sub_unit == "true" && quantity != 0 && related_by != 0) {
                main_qty = parseInt(quantity / related_by);
                main_qty_as_sub = main_qty * related_by;
                sub_qty = quantity - main_qty_as_sub;
            }

            return {
                'main_qty': main_qty,
                'sub_qty': sub_qty
            };
        }

        function calculate_sub_total(main_qty, sub_qty, unit_price, related_by, has_sub_unit) {
            var sub_unit_price = 0;

            if (has_sub_unit == "true" && related_by != 0) {
                sub_unit_price = parseFloat(unit_price / related_by);
            }
            var main_price = main_qty * unit_price;
            var sub_price = sub_qty * sub_unit_price;

            return parseFloat(main_price + sub_price).toFixed(2);
        }

        $(document).on('click', '.remove-btn', function(e) {
            e.preventDefault();
            let tr = $(this).closest('tr');
            tr.remove();
            estimatedAmount();
        });

        function handle_change(obj) {
            var main_val = parseInt(empty_field_check(obj.parents('tr').find('.main_qty').val()));
            var sub_val = parseInt(empty_field_check(obj.parents('tr').find('.sub_qty').val()));
            let related_by = parseInt(empty_field_check(obj.parents('tr').find('.main_qty').attr('data-related')));
            var has_sub_unit = obj.parents('tr').find('.has_sub_unit').val();

            if (main_val < 0) {
                obj.parents('tr').find('.main_qty').val(0);
                main_val = 0;
            }
            if (sub_val < 0) {
                obj.parents('tr').find('.sub_qty').val(0);
                sub_val = 0;
            }

            let converted_sub = to_sub_unit(main_val, sub_val, related_by, has_sub_unit);
            let stock = obj.parents('tr').find('.main_qty').attr('data-value');

            if (stock < converted_sub) {
                var converted;
                if (has_sub_unit == "true") {
                    converted = convert_to_main_and_sub(stock, has_sub_unit, related_by);
                    obj.parents('tr').find('.main_qty').val(converted.main_qty);
                    obj.parents('tr').find('.sub_qty').val(converted.sub_qty);
                } else {
                    converted = convert_to_main_and_sub(stock, has_sub_unit, related_by);
                    obj.parents('tr').find('.main_qty').val(converted.main_qty);
                }

                let price = parseFloat(obj.parents('tr').find('.rate').val()) || 0;
                if (price < 0) {
                    obj.parents('tr').find('.rate').val(0);
                    price = 0;
                }

                let subTotal = calculate_sub_total(converted.main_qty, converted.sub_qty, price, related_by, has_sub_unit);
                obj.parents('tr').find('.sub_total').val(subTotal);
                estimatedAmount();

                iziToast.warning({
                    title: "{{ __('Not Enough Stock.') }}",
                    position: "topRight",
                });
            } else {
                let price = parseFloat(obj.parents('tr').find('.rate').val()) || 0;
                if (price < 0) {
                    obj.parents('tr').find('.rate').val(0);
                    price = 0;
                }
                let subTotal = calculate_sub_total(main_val, sub_val, price, related_by, has_sub_unit);
                obj.parents('tr').find('.sub_total').val(subTotal);
                estimatedAmount();
            }
        }

        $(document).on('keyup change', '.main_qty', function(e) {
            handle_change($(this));
        });

        $(document).on('change', '.return-imei', function() {
            var selectedImeis = $(this).val();
            var qty = selectedImeis ? selectedImeis.length : 0;
            if (qty > 0 || selectedImeis === null) {
                var tr = $(this).closest('tr');
                tr.find('.main_qty').val(qty);
                tr.find('.main_qty').trigger('change');
            }
        });

        $(document).on('keyup change', '.sub_qty', function(e) {
            handle_change($(this));
        });

        $(document).on('keyup change', '.rate', function(e) {
            handle_change($(this));
        });

        function estimatedAmount() {
            var sum = 0;
            $(".sub_total").each(function() {
                var value = $(this).val();
                if (!isNaN(value) && value.length != 0) {
                    sum += parseFloat(value);
                }
            });
            $("input[name='estimated_amount']").val(sum.toFixed(2));
            totalCalculate();
        }

        $(document).on("keyup change", "input[name='discount_amount']", function() {
            totalCalculate();
        });

        function totalCalculate() {
            let discount = $(".discount_amount").val();
            let estimated_amount = parseFloat($("input[name='estimated_amount']").val()) || 0;

            discount = empty_field_check(discount);

            let discountAmount = 0;
            if ((typeof discount === 'string' || discount instanceof String) && discount.includes("%")) {
                let removed_percent_discount = discount.replace('%', '');
                discount = parseFloat(removed_percent_discount) || 0;
                discountAmount = Math.round(estimated_amount * (discount / 100));
            } else {
                discountAmount = parseFloat(discount) || 0;
            }

            let total_amount = estimated_amount - discountAmount;
            if (total_amount < 0) total_amount = 0;

            $("#grand_total").text(total_amount.toFixed(2));
            $(".discount").val(discountAmount.toFixed(2));
            $("#payable_amount").val(total_amount.toFixed(2));
        }
    </script>
@endpush
