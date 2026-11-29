@extends('backend.layouts.master')
@section('page-title', __('Invoice Return'))

@push('css')
    <style>
        .invoice-contentbar {
            margin: 15px 15px 40px 15px !important;
            padding: 0 !important;
        }
        .sale-return-wrapper {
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
            gap: 12px;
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
        .product-name-title {
            font-weight: 800;
            color: #0f172a;
            font-size: 13.5px;
            text-align: left;
        }
        .dark-theme .product-name-title {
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
        .unit-badge {
            font-size: 11.5px;
            font-weight: 800;
            color: #1e293b;
            background: #e2e8f0;
            padding: 4px 7px;
            border-radius: 6px;
            border: 1.5px solid #cbd5e1;
            white-space: nowrap;
        }
        .dark-theme .unit-badge {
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

        /* Summary / Billing */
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

@section('invoice')
    <div class="invoice-contentbar">
        <div class="sale-return-wrapper">
            <form action="{{ route('return.insert') }}" id="sale_return_form" method="POST">
                @csrf
                <input type="hidden" name="invoice_id" id="invoice_id" value="{{ $invoice->id }}">
                <input type="hidden" name="estimate_amount" id="estimate_amount" value="{{ $invoice->estimated_amount }}">
                <input type="hidden" name="customer_id" value="{{ $invoice->customer_id }}">
                <input type="hidden" name="return_cus_amount" value="{{ $invoice->total_paid }}">

                {{-- Header & Meta Information Card --}}
                <div class="pos-modern-card">
                    <div class="pos-modern-card-header">
                        <h5>
                            <span class="pos-card-icon"><i class="feather icon-corner-up-left"></i></span>
                            {{ __('Return Product / Invoice Return') }}
                        </h5>
                        
                        <div class="d-flex align-items-center gap-2">
                            <label class="mb-0 font-weight-bold text-dark mr-1" for="date_input" style="font-size: 13px;">{{ __('Return Date') }}:</label>
                            <input type="date" id="date_input" name="date" value="{{ date('Y-m-d') }}" class="form-control form-control-sm font-weight-bold" style="width: 150px; border-radius: 8px; border: 1.5px solid #94a3b8;" required>
                            <a href="{{ route('return.sale') }}" class="btn btn-sm btn-outline-secondary ml-2 py-1 px-2 font-weight-bold" style="border-radius: 6px; font-size: 12px;">
                                <i class="feather icon-list mr-1"></i> {{ __('Return List') }}
                            </a>
                        </div>
                    </div>

                    <div class="px-4 py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" style="background: #f8fafc; border-bottom: 1.5px solid #cbd5e1 !important;">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <div class="return-meta-badge">
                                <i class="feather icon-file-text"></i>
                                <span>{{ __('Invoice #') }}: <strong>{{ $invoice->invoice_no }}</strong></span>
                            </div>
                            <div class="return-meta-badge">
                                <i class="feather icon-user"></i>
                                <span>{{ __('Customer') }}: <strong>{{ $invoice->customer?->name ?? __('Unknown Customer') }}</strong></span>
                            </div>
                            @if($invoice->customer?->phone)
                                <div class="return-meta-badge">
                                    <i class="feather icon-phone"></i>
                                    <span>{{ $invoice->customer->phone }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="return-meta-badge">
                            <i class="feather icon-credit-card"></i>
                            <span>{{ __('Paid on Invoice') }}: <strong>৳ {{ number_format($invoice->total_paid ?? 0, 2) }}</strong></span>
                        </div>
                    </div>

                    <div class="p-3">
                        <div class="table-responsive">
                            <table class="table pos-table text-center">
                                <thead>
                                    <tr>
                                        <th class="text-left" width="26%">{{ __('Product') }}</th>
                                        <th width="24%">{{ __('Return Quantity') }}</th>
                                        <th width="12%">{{ __('Rate') }}</th>
                                        <th width="12%">{{ __('Discount') }}</th>
                                        <th width="14%">{{ __('Subtotal') }}</th>
                                        <th width="5%">{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody">
                                    @php
                                        $returnProductIds = App\Models\ReturnItem::where('invoice_id', $invoice->id)->pluck('product_id');
                                        $invoiceItems = App\Models\InvoiceItem::where('invoice_id', $invoice->id)
                                            ->where('is_return', 0)
                                            ->get();
                                    @endphp
                                    @forelse ($invoiceItems as $key => $item)
                                        @php
                                            $product = App\Models\Product::where('id', $item->product_id)->with('unit')->first();
                                            $total_qty_main = $item->main_qty;
                                            if ($product && $product->unit && $product->unit->related_value > 0) {
                                                $total_qty_main += ($item->sub_qty ?? 0) / $product->unit->related_value;
                                            }
                                            $purchase_price = $total_qty_main > 0 ? $item->pur_subtotal / $total_qty_main : 0;
                                        @endphp
                                        @if($product && $product->is_service == 0)
                                            <tr>
                                                <input type="hidden" name="item_id[]" value="{{ $item->id }}">
                                                <input type="hidden" name="purchase_price[]" value="{{ $purchase_price }}">
                                                <input type="hidden" value="{{ $item->product?->id }}" name="product_id[]" />
                                                <input type="hidden" value="{{ $item->product_variation_id }}" name="product_variation_id[]" />

                                                <td class="text-left">
                                                    <div class="product-name-title">{{ $item->product?->name }}</div>
                                                    @if($item->product?->barcode)
                                                        <span class="barcode-chip"><i class="feather icon-hash mr-1"></i>{{ $item->product->barcode }}</span>
                                                    @endif
                                                    @if ($item->product_variation_id != null)
                                                        <span class="variation-chip ml-1">
                                                            {{ $item->product_variation?->size?->size ?? '-' }} / {{ $item->product_variation?->color?->color ?? '-' }}
                                                        </span>
                                                    @endif

                                                    {{-- IMEI Multi-select --}}
                                                    @if (env('APP_IMEI') == 'yes' && $item->product?->imei == 1)
                                                        <div class="mt-2 text-left">
                                                            <small class="text-danger font-weight-bold d-block mb-1">
                                                                <i class="fa fa-barcode mr-1"></i>{{ __('Select IMEIs to Return') }}:
                                                            </small>
                                                            <select name="imei[{{ $key }}][]" class="form-control select2 return-imei-select" multiple style="width: 100%;">
                                                                @if($item->imei)
                                                                    @php
                                                                        $imeis = array_filter(array_map('trim', preg_split('/[\r\n,]+/', (string)$item->imei)));
                                                                    @endphp
                                                                    @foreach($imeis as $imei)
                                                                        @if($imei)
                                                                            @php
                                                                                $repurchased = isImeiRepurchased($item->product_id, $imei, $invoice);
                                                                            @endphp
                                                                            @if($repurchased)
                                                                                <option value="{{ $imei }}" disabled>{{ $imei }} ({{ __('Repurchased') }})</option>
                                                                            @else
                                                                                <option value="{{ $imei }}">{{ $imei }}</option>
                                                                            @endif
                                                                        @endif
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                        </div>
                                                    @else
                                                        <input type="hidden" name="imei[{{ $key }}][]">
                                                    @endif
                                                </td>

                                                <td>
                                                    <div class="d-flex align-items-center justify-content-center gap-1">
                                                        @if ($item->product->unit->related_unit == null)
                                                            {{-- ONLY MAIN UNIT --}}
                                                            <input type="text" class="has_sub_unit" hidden value="false">
                                                            <span class="unit-badge">{{ $item->product->unit->name }}:</span>
                                                            <input type="number"
                                                                value="{{ $item->actual_main }}"
                                                                class="form-control main_qty" name="main_qty[]"
                                                                data-value="{{ $item->actual_main }}"
                                                                data-max-main="{{ $item->actual_main }}"
                                                                data-max-sub="0"
                                                                data-related="{{ $item->product->unit->related_value }}"
                                                                onkeydown="return event.keyCode !== 190" min="1" max="{{ $item->actual_main }}" style="max-width: 85px;">
                                                            <input type="hidden" name="sub_qty[]" value="0">
                                                        @else
                                                            {{-- HAS SUB UNIT --}}
                                                            <input type="text" class="has_sub_unit" hidden value="true">
                                                            <input type="text" class="conversion" hidden value="{{ $item->product->unit->related_value }}">

                                                            <span class="unit-badge">{{ $item->product->unit->name }}:</span>
                                                            <input type="number"
                                                                value="{{ $item->actual_main }}"
                                                                class="form-control main_qty" name="main_qty[]"
                                                                data-value="{{ $item->actual_main }}"
                                                                data-max-main="{{ $item->actual_main }}"
                                                                data-max-sub="{{ $item->actual_sub }}"
                                                                data-related="{{ $item->product->unit->related_value }}"
                                                                onkeydown="return event.keyCode !== 190" min="0" max="{{ $item->actual_main }}" style="max-width: 75px;">

                                                            <span class="unit-badge ml-1">{{ $item->product->unit->related_unit->name }}:</span>
                                                            <input type="number"
                                                                value="{{ $item->actual_sub }}"
                                                                class="form-control sub_qty" name="sub_qty[]"
                                                                data-max-sub="{{ $item->actual_sub }}"
                                                                onkeydown="return event.keyCode !== 190" min="0"
                                                                max="{{ $item->actual_sub }}" style="max-width: 75px;">
                                                        @endif
                                                    </div>
                                                </td>

                                                <td>
                                                    <input type="number" step="any" class="form-control rate" name="new_rate[]" value="{{ $item->rate }}" style="min-width: 80px;" />
                                                </td>

                                                <td>
                                                    <input type="text" class="form-control product_discount"
                                                        name="product_discount[]" value="{{ $item->product_discount }}"
                                                        data-original-qty="{{ $total_qty_main }}"
                                                        data-original-discount="{{ $item->product_discount }}" style="min-width: 75px;" />
                                                </td>

                                                <td>
                                                    <input type="number" step="any" readonly name="sub_total[]" class="form-control sub_total font-weight-bold" value="{{ $item->subtotal }}" style="min-width: 85px;" />
                                                </td>

                                                <td>
                                                    <a href="#" class="btn-trash-action remove-btn" data-value="{{ $item->id }}" title="{{ __('Remove Item') }}">
                                                        <i class="feather icon-trash-2"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endif
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center py-4 text-muted">
                                                <i class="feather icon-inbox mr-1"></i> {{ __('No Active Returnable Items Found in this Invoice') }}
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
                                            <i class="feather icon-info mr-1"></i> {{ __('Select the cash or bank account used to issue this customer refund.') }}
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
                                                @php
                                                    $rtn_discount_amount = $invoice->discount_amount;
                                                    if (!is_numeric($rtn_discount_amount) || str_contains($rtn_discount_amount, '%')) {
                                                        $rtn_discount_amount = $invoice->discount;
                                                    }
                                                @endphp
                                                <input type="number" step="any" name="discount_amount" value="{{ $rtn_discount_amount }}" class="form-control discount_amount font-weight-bold" style="border-radius: 8px;">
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
                                <span class="title">{{ __('Total Refund') }}:</span>
                                <span class="amount">৳ <span id="grand_total">0.00</span></span>
                                <input type="hidden" name="payable_amount" id="payable_amount" value="0">
                            </div>

                            <button type="submit" class="btn-submit-return">
                                <i class="feather icon-corner-up-left"></i>
                                <span>{{ __('Process Return') }}</span>
                            </button>
                        </div>

                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('js')
    <script>
        var empty = '';
        estimatedAmount();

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
            var main_qty = parseInt(quantity) || 0;
            var main_qty_as_sub = 0;
            var sub_qty = 0;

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

        function calculate_sub_total(main_qty, sub_qty, unit_price, related_by, has_sub_unit, discount = 0) {
            var sub_unit_price = 0;
            if (has_sub_unit == "true" && related_by != 0) {
                sub_unit_price = parseFloat(unit_price / related_by);
            }
            let main_price = main_qty * unit_price;
            let sub_price = sub_qty * sub_unit_price;
            let total = main_price + sub_price;

            let discountAmount = 0;
            discount = (discount || '0').toString();
            if (discount.includes("%")) {
                let percent = parseFloat(discount.replace('%', '')) || 0;
                discountAmount = total * (percent / 100);
            } else {
                discountAmount = parseFloat(discount) || 0;
            }

            return parseFloat(total - discountAmount).toFixed(2);
        }

        $(document).on('click', '.remove-btn', function(e) {
            e.preventDefault();
            $(this).closest('tr').remove();
            estimatedAmount();
        });

        function handle_change(obj) {
            var main_val = parseInt(empty_field_check(obj.parents('tr').find('.main_qty').val())) || 0;
            var sub_val = parseInt(empty_field_check(obj.parents('tr').find('.sub_qty').val())) || 0;
            let related_by = parseInt(empty_field_check(obj.parents('tr').find('.main_qty').attr('data-related'))) || 1;
            var has_sub_unit = obj.parents('tr').find('.has_sub_unit').val();
            let converted_sub = to_sub_unit(main_val, sub_val, related_by, has_sub_unit);

            let max_main = parseInt(obj.parents('tr').find('.main_qty').attr('data-max-main')) || 0;
            let max_sub  = parseInt(obj.parents('tr').find('.main_qty').attr('data-max-sub')) || 0;
            let max_allowed_sub = to_sub_unit(max_main, max_sub, related_by, has_sub_unit);

            let discount_input = obj.parents('tr').find('.product_discount');
            let orig_qty = parseFloat(discount_input.attr('data-original-qty')) || 1;
            let orig_discount = parseFloat(discount_input.attr('data-original-discount')) || 0;
            let orig_qty_normalized = has_sub_unit == 'true' ? orig_qty * related_by : orig_qty;
            
            if (obj.hasClass('main_qty') || obj.hasClass('sub_qty')) {
                let proportional_discount = (converted_sub / orig_qty_normalized) * orig_discount;
                discount_input.val(proportional_discount.toFixed(2));
            }

            if (converted_sub > max_allowed_sub) {
                var converted = convert_to_main_and_sub(max_allowed_sub, has_sub_unit, related_by);
                obj.parents('tr').find('.main_qty').val(converted.main_qty);
                if (has_sub_unit == "true") {
                    obj.parents('tr').find('.sub_qty').val(converted.sub_qty);
                }

                let price = parseFloat(obj.parents('tr').find('.rate').val()) || 0;
                let discount = discount_input.val() || '0';
                let subTotal = calculate_sub_total(converted.main_qty, converted.sub_qty, price, related_by, has_sub_unit, discount);

                obj.parents('tr').find('.sub_total').val(subTotal);
                estimatedAmount();

                iziToast.warning({
                    title: "{{ __('Return quantity cannot exceed remaining sold quantity.') }}",
                    position: "topRight",
                });
            } else {
                let price = parseFloat(obj.parents('tr').find('.rate').val()) || 0;
                let discount = discount_input.val() || '0';
                let subTotal = calculate_sub_total(main_val, sub_val, price, related_by, has_sub_unit, discount);
                obj.parents('tr').find('.sub_total').val(subTotal);
                estimatedAmount();
            }
        }

        $(document).on('change', '.return-imei-select', function() {
            var selectedImeis = $(this).val();
            var qty = selectedImeis ? selectedImeis.length : 0;
            var tr = $(this).closest('tr');
            var mainQty = tr.find('.main_qty');
            if (mainQty.length) {
                mainQty.val(qty);
                handle_change(mainQty);
            }
        });

        $(document).on('keyup change', '.main_qty, .sub_qty, .rate, .product_discount', function(e) {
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
            let discount = parseFloat($(".discount_amount").val()) || 0;
            let estimated_amount = parseFloat($("input[name='estimated_amount']").val()) || 0;

            let total_amount = estimated_amount - discount;
            if (total_amount < 0) total_amount = 0;

            $("#grand_total").text(total_amount.toFixed(2));
            $(".discount").val(discount.toFixed(2));
            $("#payable_amount").val(total_amount.toFixed(2));
        }

        $('#sale_return_form').on('submit', function(e) {
            let hasNegative = false;
            let totalQty = 0;

            $('.main_qty').each(function() {
                let val = parseFloat($(this).val()) || 0;
                if (val < 0) hasNegative = true;
                totalQty += val;
            });

            $('.sub_qty').each(function() {
                let val = parseFloat($(this).val()) || 0;
                if (val < 0) hasNegative = true;
                totalQty += val;
            });

            let discount = parseFloat($(".discount_amount").val()) || 0;
            if (discount < 0) hasNegative = true;

            let payable = parseFloat($('#payable_amount').val()) || 0;
            if (payable < 0) hasNegative = true;

            if (hasNegative) {
                e.preventDefault();
                iziToast.warning({
                    title: "{{ __('Negative numbers are not allowed.') }}",
                    position: "topRight",
                });
                return false;
            }

            if (totalQty <= 0) {
                e.preventDefault();
                iziToast.warning({
                    title: "{{ __('At least one item must have return quantity greater than zero.') }}",
                    position: "topRight",
                });
                return false;
            }
        });
    </script>
@endpush
