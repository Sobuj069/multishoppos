@extends('backend.layouts.master')
@section('page-title', 'POS 80c Invoice Print (IMEI)')
@push('css')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&display=swap');
        
        #print-area, #print-area * {
            font-family: 'Courier Prime', Courier, monospace !important;
            color: #000 !important;
            box-sizing: border-box;
        }
        
        #print-area {
            font-size: 13px;
            max-width: 80mm;
            width: 100%;
            margin: 0 auto;
            padding: 10px 8px;
            background: #fff;
        }

        .pos-header {
            width: 100%;
            text-align: center;
            margin-bottom: 12px;
            line-height: 1.35;
        }

        .pos-shop-title {
            font-weight: 900;
            font-size: 24px;
            margin: 0;
            padding: 0;
            letter-spacing: 1.5px;
            color: #1e3a5f !important;
            text-transform: uppercase;
        }

        .pos-meta-box {
            text-align: left;
            font-size: 13px;
            line-height: 1.45;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .pos-table {
            width: 100%;
            font-size: 13px;
            font-weight: bold;
            border-collapse: collapse;
            table-layout: fixed;
            word-wrap: break-word;
        }

        .pos-summary-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 2px;
        }

        .pos-summary-table td {
            border: 1px solid #d1d5db;
            padding: 3px 6px;
        }

        .pos-terms {
            margin-top: 12px;
            font-size: 13px;
            font-weight: bold;
            text-align: left;
            line-height: 1.5;
        }

        .dashed-line {
            border-bottom: 1px dashed #000;
            width: 100%;
        }

        @media print {
            @page {
                margin: 0;
                size: 80mm auto;
            }
            html, body {
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
            }
            body {
                width: 80mm !important;
                max-width: 80mm !important;
                margin: 0 auto !important;
                padding: 0 2mm !important;
            }
            #print-area {
                width: 100% !important;
                max-width: 80mm !important;
                margin: 0 !important;
                padding: 4px 0 !important;
            }
            .print_hidden, .btn, hr, .card-header, .navbar, .leftbar, .topbar {
                display: none !important;
            }
        }
    </style>
@endpush

@section('invoice')
    <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&display=swap" rel="stylesheet">
    <div class="invoice-contentbar">
        @include('backend.pages.invoice.partials.print-format-switcher', ['activeDesign' => 'pos'])
        <div class="row">
            <div class="col-md-12">
                <div class="row justify-content-center">
                    <div class="col-md-7 col-lg-6 card card-body print shadow-sm" style="background:#fff; border-radius: 8px;">
                        @php
                            $isSsl = is_ssl_enabled_for_branch($invoice->branch_id);
                            $checkoutUrl = route('payment.sslcommerz.checkout', $invoice->unique_id ?: $invoice->id);
                            $digitalReceiptUrl = route('receipt.digital', $invoice->unique_id ?: ($invoice->invoice_no ?: $invoice->id));
                            $targetQrUrl = $checkoutUrl;
                            $dueAmount = (float) $invoice->total_due;
                            $payableAmount = $dueAmount > 0 ? $dueAmount : (float)$invoice->total_amount;
                        @endphp

                        @if($isSsl && $dueAmount > 0)
                        <!-- COUNTER CUSTOMER SCAN & PAY DISPLAY (SCREEN ONLY) -->
                        <div class="card shadow border-0 mb-3 print_hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #fff; border-radius: 12px; overflow: hidden;">
                            <div class="card-body p-3 text-center">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <span class="badge badge-warning font-weight-bold px-2 py-1" style="font-size: 11.5px; border-radius: 6px;">
                                        <i class="feather icon-maximize-2 mr-1"></i> {{ __('COUNTER SCAN & PAY') }}
                                    </span>
                                    <span class="badge badge-light text-dark font-weight-bold px-2 py-1" style="font-size: 11.5px; border-radius: 6px;">
                                        {{ $invoice->invoice_no }}
                                    </span>
                                </div>

                                <div class="my-2">
                                    <span class="text-light small text-uppercase" style="letter-spacing: 0.5px; opacity: 0.85;">
                                        {{ __('Payable Due') }}
                                    </span>
                                    <div class="font-weight-bold text-warning" style="font-size: 26px; line-height: 1.2;">
                                        ৳{{ number_format($dueAmount, 2) }}
                                    </div>
                                    @if((float)$invoice->total_paid > 0)
                                        <small class="text-light" style="opacity: 0.8;">{{ __('Total:') }} ৳{{ number_format($invoice->total_amount, 2) }} | {{ __('Paid:') }} ৳{{ number_format($invoice->total_paid, 2) }}</small>
                                    @endif
                                </div>

                                <!-- Counter QR Code -->
                                <div class="d-inline-block bg-white p-2 rounded shadow-sm my-2" style="border: 3px solid #e2136e;">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data={{ urlencode($targetQrUrl) }}" 
                                         alt="Scan to Pay QR" 
                                         style="width: 175px; height: 175px; display: block; margin: 0 auto;" />
                                    <div class="font-weight-bold text-uppercase mt-1" style="font-size: 10.5px; color: #e2136e; letter-spacing: 0.4px;">
                                        bKash • Nagad • Rocket • Cards
                                    </div>
                                </div>

                                <div class="text-warning font-weight-bold mt-2 mb-0" style="font-size: 13px;">
                                    <i class="feather icon-camera mr-1"></i> {{ __('ফোনের ক্যামেরা (Phone Camera) দিয়ে স্ক্যান করুন') }}
                                </div>
                                <div class="text-light small mb-3" style="font-size: 11px; opacity: 0.9;">
                                    {{ __('(বিকাশ অ্যাপ দিয়ে নয় — ফোনের সাধারণ ক্যামেরা বা Google Lens দিয়ে স্ক্যান করলেই বিকাশ পেমেন্ট পেজ আসবে)') }}
                                </div>

                                <div class="d-flex justify-content-center" style="gap: 6px; flex-wrap: wrap;">
                                    <a href="{{ route('invoice.print', ['id' => $invoice->id, 'design' => 'a4']) }}" target="_blank" class="btn btn-sm btn-primary font-weight-bold px-3" style="border-radius: 6px;">
                                        <i class="feather icon-file-text mr-1"></i> {{ __('A4 Invoice') }}
                                    </a>
                                    <a href="{{ $targetQrUrl }}" target="_blank" class="btn btn-sm text-white font-weight-bold px-3" style="background: #e2136e; border-radius: 6px;">
                                        <i class="feather icon-external-link mr-1"></i> {{ __('Open Checkout') }}
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-light font-weight-bold px-3" style="border-radius: 6px;"
                                            onclick="navigator.clipboard.writeText('{{ $targetQrUrl }}'); alert('{{ __('Payment Link copied!') }}');">
                                        <i class="feather icon-copy mr-1"></i> {{ __('Copy Link') }}
                                    </button>
                                    <a href="{{ route('invoice.create') }}" class="btn btn-sm btn-success font-weight-bold px-3" style="border-radius: 6px;">
                                        <i class="feather icon-plus mr-1"></i> {{ __('New Sale (POS)') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        @else
                        <!-- BILL SETTLED CONFIRMATION BAR (SCREEN ONLY) -->
                        <div class="card shadow-sm border-0 mb-3 print_hidden" style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 10px;">
                            <div class="card-body p-3 d-flex align-items-center justify-content-between flex-wrap" style="gap: 10px;">
                                <div class="d-flex align-items-center" style="gap: 10px;">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: #10b981; color: #fff; font-size: 18px;">
                                        <i class="feather icon-check"></i>
                                    </div>
                                    <div>
                                        <div class="font-weight-bold text-dark" style="font-size: 14px;">{{ __('Invoice Paid in Full') }} (#{{ $invoice->invoice_no }})</div>
                                        <small class="text-muted">{{ __('Total Paid:') }} ৳{{ number_format($invoice->total_paid, 2) }} | {{ __('Due:') }} ৳0.00</small>
                                    </div>
                                </div>
                                <div class="d-flex" style="gap: 6px;">
                                    <a href="{{ route('invoice.print', ['id' => $invoice->id, 'design' => 'a4']) }}" target="_blank" class="btn btn-sm btn-primary font-weight-bold" style="border-radius: 6px;">
                                        <i class="feather icon-file-text mr-1"></i> {{ __('A4 Invoice') }}
                                    </a>
                                    <a href="{{ route('invoice.create') }}" class="btn btn-sm btn-success font-weight-bold" style="border-radius: 6px;">
                                        <i class="feather icon-plus mr-1"></i> {{ __('New Sale (POS)') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div id="print-area">
                            
                            {{-- SHOP HEADER --}}
                            <div class="pos-header">
                                @if (get_setting('inv_details') == 'branch' && $invoice->branch_id)
                                    @php
                                        $branch = App\Models\Branch::where('id', $invoice->branch_id)->first();
                                        $sysLogo = ($branch && !empty($branch->logo)) ? asset('uploads/logo/' . $branch->logo) : (!empty(get_setting('system_logo')) ? url('uploads/logo/' . get_setting('system_logo')) : null);
                                        $shopName = $branch ? ($branch->shop_name ?: 'CAR SPARES') : 'CAR SPARES';
                                        $shopAddress = $branch ? $branch->address : '';
                                        $shopPhone = $branch ? $branch->phone : '';
                                    @endphp
                                @else
                                    @php
                                        $sysLogo = !empty(get_setting('system_logo')) ? url('uploads/logo/' . get_setting('system_logo')) : null;
                                        $shopName = empty(get_setting('com_name')) ? 'CAR SPARES' : get_setting('com_name');
                                        $shopAddress = empty(get_setting('com_address')) ? '111JAN SMUTS AVENUE GREENFIELDS,\nEAST LONDON' : get_setting('com_address');
                                        $shopPhone = empty(get_setting('com_phone')) ? '0609735953' : get_setting('com_phone');
                                    @endphp
                                @endif

                                @if (get_setting('inv_logo') == 'logo' && $sysLogo)
                                    <img src="{{ $sysLogo }}" style="max-height: 60px; margin: 0 auto 5px auto; display: block;" alt="logo">
                                @elseif (get_setting('inv_logo') == 'both' && $sysLogo)
                                    <img src="{{ $sysLogo }}" style="max-height: 60px; margin: 0 auto 5px auto; display: block;" alt="logo">
                                    <div class="pos-shop-title">{{ strtoupper($shopName) }}</div>
                                @else
                                    <div class="pos-shop-title">{{ strtoupper($shopName) }}</div>
                                @endif

                                @if($shopAddress)
                                    <div style="font-size: 13px; font-weight: bold; text-transform: uppercase; margin-top: 4px;">{!! nl2br(e($shopAddress)) !!}</div>
                                @endif
                                @if($shopPhone)
                                    <div style="font-size: 13px; font-weight: bold; text-transform: uppercase;">CONTACT: {{ $shopPhone }}</div>
                                @endif
                            </div>

                            {{-- RECEIPT METADATA --}}
                            @php
                                $custName = 'UNKNOWN CUSTOMER';
                                $custPhone = '0000000000';
                                if ($invoice->customer) {
                                    $rawName = trim($invoice->customer->name);
                                    if ($rawName && stripos($rawName, 'walking') === false && stripos($rawName, 'walk-in') === false && stripos($rawName, 'unknown') === false && $invoice->customer_id != 1) {
                                        $custName = strtoupper($rawName);
                                    }
                                    if (!empty($invoice->customer->phone)) {
                                        $custPhone = $invoice->customer->phone;
                                    }
                                }
                            @endphp
                            <div class="pos-meta-box">
                                <div>RECEIPT NO.: {{ $invoice->invoice_no }}@if($invoice->is_edited == 1 || $invoice->edit_status == 'edited') (Edited)@elseif($invoice->is_edited == 2 || $invoice->edit_status == 'exchange') (Exchange)@endif</div> 
                                <div>{{ date('Y/m/d H:i:s', strtotime($invoice->created_at)) }}</div>
                                <div>USER: {{ strtoupper($invoice->user->name ?? 'SUPER ADMIN') }}</div>
                                <div>CUSTOMER: {{ $custName }} |</div>
                                <div>{{ $custPhone }}</div>
                            </div>

                            {{-- PRODUCT TABLE --}}
                            <div class="dashed-line" style="margin-bottom: 2px;"></div>
                            <table class="pos-table mb-1">
                                <thead>
                                    <tr style="border-bottom: 1px dashed #000;">
                                        <th style="text-align: left; padding: 3px 0; width: 44%;">Product</th>
                                        <th style="text-align: right; padding: 3px 2px; width: 12%;">Qty</th>
                                        <th style="text-align: right; padding: 3px 2px; width: 16%;">Rate</th>
                                        <th style="text-align: right; padding: 3px 2px; width: 12%;">Dis.</th>
                                        <th style="text-align: right; padding: 3px 0; width: 16%;">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @php
                                    $printItems = $invoice->invoiceItems->groupBy(function($it) {
                                        return $it->product_id . '_' . ($it->product_variation_id ?? 0);
                                    });
                                    $totalItems = $printItems->count();
                                    $totalQty = 0;
                                @endphp
                                @foreach ($printItems as $key => $group)
                                    @php
                                        $item = $group->first();
                                        $comb_main = $group->sum('actual_main');
                                        $comb_sub = $group->sum('actual_sub');
                                        $comb_subtotal = $group->sum('subtotal');
                                        $product = App\Models\Product::where('id', $item->product_id)->with('unit.related_unit')->first();
                                        if ($product && $product->is_service == 0) {
                                            if ($product->unit?->related_unit == null) {
                                                $qty = $comb_main;
                                            } else {
                                                $related_value = $product->unit->related_value ?: 1;
                                                $qty = $comb_main + $comb_sub / $related_value;
                                            }
                                        } else {
                                            $qty = $comb_main;
                                        }
                                        $totalQty += $qty;
                                        
                                        $productName = $item->product?->name ?? 'Product';
                                        if (env('APP_SC') == 'yes' && $item->product_variation_id != null) {
                                            $productName .= ' (' . $item->product_variation?->size?->size . '-' . $item->product_variation?->color?->color . ')';
                                        }
                                        if ($item->is_return == 1) {
                                            $productName .= ' (Return)';
                                        }
                                        if (!empty($item->new_details)) { 
                                            $productName .= ' [' . $item->new_details . ']'; 
                                        }
                                        $barcode = $item->product?->barcode ?? $item->product?->sku ?? '';
                                        $discountVal = $item->product_discount ? (str_contains($item->product_discount, '%') ? $item->product_discount : (float)$item->product_discount) : '0';
                                    @endphp
                                    <tr>
                                        <td style="text-align: left; padding: 3px 2px 2px 0; vertical-align: top; font-weight: bold;">
                                            <div>{{ $productName }}</div>
                                            @if($barcode)
                                                <div style="font-size: 12px; font-weight: normal; color: #000;">{{ $barcode }}</div>
                                            @endif
                                            @if(!empty($item->imei))
                                                <div style="font-size: 11px; font-weight: normal; color: #000;">IMEI: {{ $item->imei }}</div>
                                            @endif
                                        </td>
                                        <td style="text-align: right; padding: 3px 2px 2px 2px; vertical-align: top; font-weight: bold;">{{ (float) $qty }}</td>
                                        <td style="text-align: right; padding: 3px 2px 2px 2px; vertical-align: top; font-weight: bold;">{{ (float) $item->rate }}</td>
                                        <td style="text-align: right; padding: 3px 2px 2px 2px; vertical-align: top; font-weight: bold;">{{ $discountVal }}</td>
                                        <td style="text-align: right; padding: 3px 0 2px 2px; vertical-align: top; font-weight: bold;">{{ (float) $comb_subtotal }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            <div class="dashed-line" style="margin-top: 2px; margin-bottom: 6px;"></div>
                            <div style="font-size: 13px; font-weight: 900; margin-bottom: 8px; text-transform: uppercase;">ITEM QTY COUNT: {{ (float) $totalQty }}</div>

                            {{-- SUMMARY GRID (Bordered Grid Table matching POS 80c) --}}
                            @php
                                $cash = App\Models\BankTransaction::where('invoice_id', $invoice->id)->get();
                                $cash_amount = App\Models\BankTransaction::where('invoice_id', $invoice->id)
                                    ->where('bank_id', 1)
                                    ->sum('amount');
                                $return_amount_cash = (float) $cash_amount - $invoice->return_amount;

                                $displayPreviousDue = (float) $invoice->previous_due;
                                if ($displayPreviousDue <= 0 && $invoice->customer_id && $invoice->customer_id != 1) {
                                    $priorInvDue = (float) \App\Models\Invoice::where('customer_id', $invoice->customer_id)
                                        ->where('id', '<', $invoice->id)
                                        ->sum('total_due');
                                    $custObj = \App\Models\Customer::find($invoice->customer_id);
                                    $openBal = $custObj ? open_balance_customer($invoice->customer_id, $custObj->due_amount) : 0;
                                    $displayPreviousDue = $priorInvDue + $openBal;
                                }
                                $paymentDate = date('Y-m-d', strtotime($invoice->created_at));
                            @endphp

                            <table class="pos-summary-table">
                                <tbody>
                                    <tr>
                                        <td style="text-align: left; width: 68%;">Sub Total :</td>
                                        <td style="text-align: right; width: 32%;">{{ number_format($invoice->estimated_amount, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: left;">Discount :</td>
                                        <td style="text-align: right;">{{ number_format($invoice->discount_amount, 2) }}</td>
                                    </tr>
                                    @if ($invoice->vat_amount > 0)
                                    <tr>
                                        <td style="text-align: left;">Vat{{ (str_contains($invoice->vat, '%') && $invoice->vat) ? '(' . $invoice->vat . ')' : '' }} :</td>
                                        <td style="text-align: right;">{{ number_format($invoice->vat_amount, 2) }}</td>
                                    </tr>
                                    @endif
                                    @if ($invoice->return_amount != 0)
                                    <tr>
                                        <td style="text-align: left;">Return Amount :</td>
                                        <td style="text-align: right;">{{ number_format($invoice->return_amount, 2) }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <td style="text-align: left;">Total Amount :</td>
                                        <td style="text-align: right;">{{ number_format($invoice->total_amount, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: left;">Paid :</td>
                                        <td style="text-align: right;">{{ number_format($invoice->total_paid, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: left;">Current Due :</td>
                                        <td style="text-align: right;">{{ number_format($invoice->total_due, 2) }}</td>
                                    </tr>
                                    @if($displayPreviousDue > 0)
                                    <tr>
                                        <td style="text-align: left;">Previous Due :</td>
                                        <td style="text-align: right;">{{ number_format($displayPreviousDue, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: left;">Total Due :</td>
                                        <td style="text-align: right;">{{ number_format($invoice->total_due + $displayPreviousDue, 2) }}</td>
                                    </tr>
                                    @endif

                                    @if($cash->count() > 0)
                                        @foreach ($cash as $bank)
                                        <tr>
                                            <td style="text-align: left;">
                                                {{ $bank->bank_account?->bank_name ?? 'Cash' }} ({{ $bank->date ?: $paymentDate }}) :
                                            </td>
                                            <td style="text-align: right;">
                                                {{ number_format($bank->amount, 2) }}
                                            </td>
                                        </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td style="text-align: left;">
                                                Cash ({{ $paymentDate }}) :
                                            </td>
                                            <td style="text-align: right;">
                                                {{ number_format($invoice->total_paid, 2) }}
                                            </td>
                                        </tr>
                                    @endif

                                    @if (env('APP_LOYALTY') == 'yes' && $invoice->pay_point != 0)
                                    <tr>
                                        <td style="text-align: left;">Pay Point :</td>
                                        <td style="text-align: right;">{{ number_format($invoice->pay_point, 2) }}</td>
                                    </tr>
                                    @endif

                                    <tr>
                                        <td style="text-align: left;">Change Amount:</td>
                                        <td style="text-align: right;">{{ number_format((float)($invoice->change_amount ?? 0), 2) }}</td>
                                    </tr>

                                    @php
                                        $modeNames = [];
                                        if($cash->count() > 0) {
                                            foreach ($cash as $bank) {
                                                $modeNames[] = $bank->bank_account?->bank_name ?? 'Cash';
                                            }
                                        } else {
                                            $modeNames[] = 'Cash';
                                        }
                                        $modesStr = implode(' , ', array_unique($modeNames));
                                    @endphp
                                    <tr>
                                        <td style="text-align: left;">Mode of Payment ( {{ $modesStr }} )</td>
                                        <td style="text-align: right; border-bottom: 1px dashed #000;"></td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="dashed-line" style="margin-bottom: 12px;"></div>

                            {{-- REWARD POINTS (If enabled) --}}
                            @if (env('APP_LOYALTY') == 'yes' && $invoice->customer_id != 1 && ((float)($invoice->inv_point ?? 0) > 0 || (float)($invoice->pay_point ?? 0) > 0 || (float)($invoice->total_point ?? $invoice->customer?->total_point ?? 0) > 0))
                                @php
                                    $usedPts = (float)($invoice->pay_point ?? 0);
                                    $earnedPts = (float)($invoice->inv_point ?? 0);
                                    $remPts = (float)($invoice->total_point ?? $invoice->customer?->total_point ?? 0);
                                    $prevPts = max(0, $remPts + $usedPts - $earnedPts);
                                    $usedTk = round($usedPts * 0.75, 2);
                                    $remTk = round($remPts * 0.75, 2);
                                @endphp
                                <div style="border-top: 1px dashed #000; border-bottom: 1px dashed #000; margin: 8px 0; padding: 5px 0; font-size: 11px; font-weight: bold;">
                                    <div style="text-align: center; font-weight: 900; text-transform: uppercase; margin-bottom: 3px;">
                                        ⭐ REWARD POINTS SUMMARY ⭐
                                    </div>
                                    <table style="width: 100%; font-size: 11px; font-weight: bold;">
                                        <tr>
                                            <td style="text-align: left;">Previous Points:</td>
                                            <td style="text-align: right;">{{ number_format($prevPts, 0) }} pts</td>
                                        </tr>
                                        @if($usedPts > 0)
                                        <tr>
                                            <td style="text-align: left;">Points Used (Redeemed):</td>
                                            <td style="text-align: right; color: #dc2626;">-{{ number_format($usedPts, 0) }} pts (৳{{ number_format($usedTk, 2) }})</td>
                                        </tr>
                                        @endif
                                        @if($earnedPts > 0)
                                        <tr>
                                            <td style="text-align: left;">Points Earned:</td>
                                            <td style="text-align: right; color: #16a34a;">+{{ number_format($earnedPts, 0) }} pts</td>
                                        </tr>
                                        @endif
                                        <tr style="border-top: 1px dotted #ccc;">
                                            <td style="text-align: left;">Remaining Points Balance:</td>
                                            <td style="text-align: right; color: #2563eb;">{{ number_format($remPts, 0) }} pts (৳{{ number_format($remTk, 2) }})</td>
                                        </tr>
                                    </table>
                                </div>
                            @endif

                            {{-- INVOICE NOTE --}}
                            @if($invoice->note)
                                <div style="font-size: 12px; font-weight: bold; text-align: left; margin-top: 8px; border-bottom: 1px dashed #000; padding-bottom: 4px;">
                                    Note: {{ $invoice->note }}
                                </div>
                            @endif

                            {{-- INSTALLMENT DETAILS (If exists) --}}
                            @if ($invoice->installment)
                                <div class="dashed-line" style="margin: 8px 0;"></div>
                                <div style="font-size: 12px; font-weight: bold; text-align: left;">
                                    <div style="text-align: center; font-weight: 900; margin-bottom: 4px;">INSTALLMENT AGREEMENT</div>
                                    <table style="width: 100%; font-size: 11px; font-weight: bold;">
                                        <tr>
                                            <td>Down Payment:</td>
                                            <td style="text-align: right;">{{ number_format($invoice->installment->advance_pay, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td>Principal:</td>
                                            <td style="text-align: right;">{{ number_format($invoice->installment->remaining_amount, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td>Interest Rate:</td>
                                            <td style="text-align: right;">{{ $invoice->installment->interest_percentage }}% ({{ number_format($invoice->installment->interest_amount, 2) }})</td>
                                        </tr>
                                        <tr>
                                            <td>Total Payable:</td>
                                            <td style="text-align: right;">{{ number_format($invoice->installment->total_with_interest, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td>Per Installment:</td>
                                            <td style="text-align: right;">{{ number_format($invoice->installment->per_installment_amount, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td>Installments:</td>
                                            <td style="text-align: right;">{{ $invoice->installment->total_installments }} (Every {{ $invoice->installment->interval_days }} days)</td>
                                        </tr>
                                    </table>
                                    
                                    <div class="dashed-line" style="margin: 4px 0;"></div>
                                    <div style="text-align: center; font-weight: 900; margin-bottom: 4px;">SCHEDULE & STATUS</div>
                                    <table style="width: 100%; font-size: 10px; font-weight: bold; line-height: 1.3;">
                                        <thead>
                                            <tr style="border-bottom: 1px dashed #000;">
                                                <th style="text-align: left; width: 15%;">No</th>
                                                <th style="text-align: left; width: 35%;">Due Date</th>
                                                <th style="text-align: right; width: 25%;">Amount</th>
                                                <th style="text-align: right; width: 25%;">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($invoice->installment->schedules as $sched)
                                                <tr>
                                                    <td>#{{ $sched->installment_no }}</td>
                                                    <td>{{ $sched->due_date }}</td>
                                                    <td style="text-align: right;">{{ number_format($sched->amount, 2) }}</td>
                                                    <td style="text-align: right;">{{ strtoupper($sched->status) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            {{-- TERMS & CONDITIONS --}}
                            <div class="pos-terms">
                                <div style="margin-bottom: 6px;">Terms & Conditions:</div>
                                <div style="padding-left: 15px;"># Product can be exchange but not refund.</div>
                                <div style="padding-left: 15px;"># Exchange should be done within 7 days with good condition at Once.</div>
                            </div>

                            {{-- INVOICE QR CODE (PAYMENT WHEN DUE > 0, OR VERIFIED DIGITAL RECEIPT WHEN PAID) --}}
                            @if(is_invoice_qr_enabled())
                            @php
                                if ($isSsl && $dueAmount > 0) {
                                    $qrPrintUrl = $checkoutUrl;
                                    $qrPrintTitle = '⚡ SCAN TO PAY ONLINE ⚡';
                                    $qrPrintSub = 'bKash | Nagad | Upay | Cards';
                                    $qrPrintBadge = 'Payable Due: ৳' . number_format($dueAmount, 2);
                                } else {
                                    $qrPrintUrl = $digitalReceiptUrl;
                                    $qrPrintTitle = '✔ SCAN FOR DIGITAL RECEIPT';
                                    $qrPrintSub = 'Official Verification & Warranty';
                                    $qrPrintBadge = 'Invoice #' . ($invoice->invoice_no ?: $invoice->id);
                                }
                            @endphp

                            <div style="margin-top: 10px; margin-bottom: 6px; text-align: center; border: 1.5px dashed #000; padding: 6px 4px; border-radius: 4px;">
                                <div style="font-weight: 900; font-size: 12.5px; text-transform: uppercase; letter-spacing: 0.5px;">
                                    {{ $qrPrintTitle }}
                                </div>
                                <div style="font-size: 10.5px; font-weight: bold; margin-bottom: 3px;">
                                    {{ $qrPrintSub }}
                                </div>

                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=130x130&data={{ urlencode($qrPrintUrl) }}" 
                                     alt="Invoice QR" 
                                     style="width: 110px; height: 110px; display: inline-block; margin: 3px auto;" />

                                <div style="font-size: 11px; font-weight: 900; margin-top: 2px;">
                                    {{ $qrPrintBadge }}
                                </div>
                                <div style="font-size: 9.5px; font-weight: bold; color: #000; margin-top: 2px;">ফোনের ক্যামেরা (Camera/Lens) দিয়ে স্ক্যান করুন</div>
                            </div>
                            @endif

                        </div>
                        <hr>
                        <button class="btn btn-primary btn-block print_hidden" onclick="print_receipt('print-area')"> 
                            <i class="fa fa-print"></i> Print Receipt (Enter)
                        </button>
                        <a href="{{ route('invoice.print', ['id' => $invoice->id, 'design' => 'a4']) }}" target="_blank" class="btn btn-outline-primary btn-block mt-2 font-weight-bold print_hidden">
                            <i class="fa fa-file-invoice mr-1"></i> {{ __('Print A4 Invoice') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="{{ asset('backend/js/pos_soundbox.js') }}"></script>
    <script>
        // clear localstore
        localStorage.removeItem('pos-items');

        // Automatic Soundbox Voice Announcement & Customer Screen Sync
        try {
            var invId = {{ $invoice->id }};
            var invAmount = {{ (float) ($invoice->total_paid ?: $invoice->paid_amount ?: $invoice->total_amount ?: 0) }};
            var invMethod = "{{ $modesStr ?? ($invoice->bank?->bank_name ?? 'Cash') }}";

            // 1. Sync completed bill with Customer Display (CFD)
            var cfdPayload = {
                type: 'bill_completed',
                payment_mode: invMethod,
                payable: {{ (float) ($invoice->total_amount ?: 0) }},
                paid: invAmount
            };
            if ('BroadcastChannel' in window) {
                try {
                    var cfdChan = new BroadcastChannel('pos_cfd_channel');
                    cfdChan.postMessage(cfdPayload);
                } catch(e) {}
            }
            try {
                localStorage.setItem('pos_cfd_live_state', JSON.stringify(cfdPayload));
            } catch(e) {}

            // 2. Play Bangla Soundbox announcement on print view (Once per invoice)
            var announcedKey = 'pos_soundbox_announced_' + invId;
            var pendingData = null;
            try {
                var rawPending = sessionStorage.getItem('pos_soundbox_pending_bill');
                if (rawPending) {
                    pendingData = JSON.parse(rawPending);
                    sessionStorage.removeItem('pos_soundbox_pending_bill');
                }
            } catch(e) {}

            var shouldAnnounce = !sessionStorage.getItem(announcedKey);
            if (shouldAnnounce && window.PosSoundbox) {
                sessionStorage.setItem(announcedKey, '1');
                var finalMethod = (pendingData && pendingData.method) ? pendingData.method : invMethod;
                var finalAmount = (pendingData && pendingData.amount > 0) ? pendingData.amount : invAmount;
                setTimeout(function() {
                    window.PosSoundbox.announcePayment({
                        method: finalMethod,
                        amount: finalAmount
                    });
                }, 300);
            }
        } catch(err) {
            console.debug('Soundbox print hook:', err);
        }

        let hasPrinted = false;

        function print_receipt(divName) {
            hasPrinted = true;
            let printDoc = $('#' + divName).html();
            let originalContents = $('body').html();
            $("body").html(printDoc);
            window.print();
            $('body').html(originalContents);
        }

        $(document).on('keydown', function(e) {
            if (e.key === 'Enter' || e.keyCode === 13) {
                e.preventDefault();
                if (!hasPrinted) {
                    print_receipt('print-area');
                } else {
                    window.location.href = "{{ route('invoice.create') }}";
                }
            } else if (e.key === 'Escape' || e.keyCode === 27) {
                window.location.href = "{{ route('invoice.create') }}";
            }
        });

        window.onafterprint = function() {
            hasPrinted = true;
        };

        @if(env('APP_AUTO_PRINT') == 'yes')
        $(document).ready(function() {
            print_receipt('print-area');
            window.location.href = "{{ route('invoice.create') }}";
        });
        @endif
    </script>
@endpush
