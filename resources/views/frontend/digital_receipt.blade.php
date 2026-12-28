<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital E-Receipt — #{{ $invoice->invoice_no }}</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Courier+Prime:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: #f1f5f9;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 12px;
        }

        /* Top Action Buttons (A4 & POS Switch) */
        .top-nav-bar {
            max-width: 440px;
            width: 100%;
            margin-bottom: 14px;
            display: flex;
            gap: 8px;
        }

        .btn-top-a4 {
            flex: 1;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff !important;
            text-decoration: none;
            padding: 12px 16px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 13.5px;
            text-align: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
            transition: all 0.2s;
        }

        .btn-top-a4:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            transform: translateY(-1px);
        }

        /* Clean White Receipt Card */
        .receipt-card {
            max-width: 440px;
            width: 100%;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 15px 35px -5px rgba(15, 23, 42, 0.08), 0 0 0 1px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            position: relative;
        }

        /* Clean Retail Receipt Header (No dark purple/black block) */
        .receipt-header {
            background: #ffffff;
            color: #0f172a;
            text-align: center;
            padding: 24px 20px 16px;
            border-bottom: 1.5px dashed #e2e8f0;
            position: relative;
        }

        .store-logo {
            max-height: 52px;
            max-width: 170px;
            object-fit: contain;
            margin-bottom: 8px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        .store-name {
            font-size: 21px;
            font-weight: 900;
            letter-spacing: -0.01em;
            color: #0f172a;
            margin-bottom: 3px;
            text-transform: uppercase;
        }

        .store-meta {
            font-size: 12px;
            color: #64748b;
            line-height: 1.45;
            font-weight: 500;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #059669;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            padding: 4px 12px;
            border-radius: 20px;
            margin-top: 10px;
            letter-spacing: 0.04em;
        }

        .receipt-body {
            padding: 16px 20px 24px;
        }

        /* Clean Meta Rows (Fixed label widths so words never split) */
        .meta-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            font-size: 12.5px;
            margin-bottom: 6px;
            line-height: 1.4;
        }

        .meta-lbl {
            color: #64748b;
            font-weight: 600;
            min-width: 105px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .meta-val {
            color: #0f172a;
            font-weight: 700;
            text-align: right;
            word-break: break-word;
            flex: 1;
        }

        .font-mono {
            font-family: 'Courier Prime', monospace, sans-serif !important;
            letter-spacing: 0.5px;
        }

        .divider {
            border-top: 1.5px dashed #cbd5e1;
            margin: 12px 0;
        }

        /* Items List */
        .items-header {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            padding-bottom: 4px;
            border-bottom: 1px solid #f1f5f9;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
            font-size: 12.5px;
        }

        .item-info {
            flex: 1;
            padding-right: 12px;
        }

        .item-name {
            font-weight: 700;
            color: #0f172a;
            line-height: 1.35;
        }

        .item-qty-rate {
            font-size: 11.5px;
            color: #64748b;
            font-weight: 600;
            margin-top: 2px;
        }

        .item-total {
            font-weight: 800;
            font-family: 'Courier Prime', monospace;
            font-size: 13.5px;
            color: #0f172a;
            text-align: right;
            white-space: nowrap;
        }

        /* Financial Summary */
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12.5px;
            margin-bottom: 5px;
            color: #475569;
            font-weight: 600;
        }

        .summary-row.grand-total {
            font-size: 15.5px;
            font-weight: 900;
            color: #0f172a;
            margin-top: 8px;
            padding-top: 8px;
            border-top: 2px solid #0f172a;
        }

        .grand-total .total-amt {
            font-family: 'Courier Prime', monospace;
            color: #047857;
            font-size: 18px;
            font-weight: 900;
        }

        /* Payment Breakdown Box */
        .payment-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 12px;
            margin: 10px 0;
            font-size: 12px;
        }

        .payment-box-title {
            font-weight: 800;
            color: #475569;
            margin-bottom: 4px;
            font-size: 11.5px;
            text-transform: uppercase;
        }

        .terms-box {
            margin-top: 12px;
            font-size: 11px;
            color: #64748b;
            line-height: 1.45;
            background: #f8fafc;
            border-radius: 8px;
            padding: 8px 12px;
            border: 1px solid #f1f5f9;
        }

        /* Action Buttons */
        .receipt-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 18px;
        }

        .btn-rcpt {
            padding: 11px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .btn-print { 
            background: #0f172a; 
            color: #ffffff !important; 
        }
        .btn-print:hover { 
            background: #1e293b; 
        }

        .btn-wa { 
            background: #10b981; 
            color: #ffffff !important; 
        }
        .btn-wa:hover { 
            background: #059669; 
        }

        .receipt-footer {
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
            margin-top: 14px;
            line-height: 1.45;
        }

        /* ================================================================= */
        /* PERFECT 80MM POS THERMAL PRINT STYLES (POS-80C / THERMAL ROLL)    */
        /* ================================================================= */
        @media print {
            @page {
                size: 80mm auto;
                margin: 0;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            html, body {
                width: 76mm !important;
                max-width: 80mm !important;
                margin: 0 auto !important;
                padding: 1mm 1mm !important;
                background: #ffffff !important;
                color: #000000 !important;
                font-family: 'Courier Prime', monospace, sans-serif !important;
            }

            .top-nav-bar, 
            .receipt-actions, 
            .status-pill, 
            .receipt-footer, 
            .online-pay-box {
                display: none !important;
            }

            .receipt-card {
                width: 100% !important;
                max-width: 100% !important;
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
                padding: 0 !important;
                margin: 0 !important;
                background: #ffffff !important;
            }

            .receipt-header {
                background: #ffffff !important;
                color: #000000 !important;
                padding: 2px 0 6px 0 !important;
                border-bottom: 1.5px dashed #000000 !important;
            }

            .store-logo {
                max-height: 42px !important;
                margin-bottom: 4px !important;
                filter: grayscale(100%) contrast(150%) !important;
            }

            .store-name {
                color: #000000 !important;
                font-size: 17px !important;
                font-weight: 900 !important;
                margin-bottom: 2px !important;
            }

            .store-meta {
                color: #000000 !important;
                font-size: 10.5px !important;
                font-weight: 600 !important;
            }

            .receipt-body {
                padding: 6px 0 !important;
            }

            .meta-row {
                font-size: 11px !important;
                color: #000000 !important;
                margin-bottom: 2px !important;
                line-height: 1.35 !important;
            }

            .meta-lbl {
                color: #000000 !important;
                min-width: 90px !important;
                font-size: 11px !important;
                font-weight: bold !important;
            }

            .meta-val {
                color: #000000 !important;
                font-size: 11px !important;
                font-weight: bold !important;
            }

            .divider {
                border-top: 1px dashed #000000 !important;
                margin: 6px 0 !important;
            }

            .items-header {
                font-size: 10.5px !important;
                font-weight: bold !important;
                color: #000000 !important;
                border-bottom: 1px dashed #000000 !important;
                margin-bottom: 5px !important;
                padding-bottom: 2px !important;
            }

            .item-row {
                font-size: 11px !important;
                margin-bottom: 6px !important;
            }

            .item-name {
                font-size: 11px !important;
                font-weight: bold !important;
                color: #000000 !important;
            }

            .item-qty-rate {
                font-size: 10px !important;
                color: #000000 !important;
                font-weight: normal !important;
            }

            .item-total {
                font-size: 11px !important;
                font-weight: bold !important;
                color: #000000 !important;
            }

            .summary-row {
                font-size: 11px !important;
                color: #000000 !important;
                margin-bottom: 2px !important;
            }

            .summary-row.grand-total {
                border-top: 1.5px dashed #000000 !important;
                border-bottom: 1.5px dashed #000000 !important;
                padding: 4px 0 !important;
                margin: 5px 0 !important;
                font-size: 13px !important;
                color: #000000 !important;
                font-weight: bold !important;
            }

            .grand-total .total-amt {
                font-size: 14px !important;
                color: #000000 !important;
                font-weight: 900 !important;
            }

            .payment-box {
                background: transparent !important;
                border: 1px dashed #000000 !important;
                border-radius: 0 !important;
                padding: 4px 6px !important;
                margin: 6px 0 !important;
                font-size: 10px !important;
                color: #000000 !important;
            }

            .payment-box * {
                color: #000000 !important;
            }

            .terms-box {
                background: transparent !important;
                border: none !important;
                padding: 4px 0 0 0 !important;
                font-size: 9px !important;
                color: #000000 !important;
                line-height: 1.3 !important;
            }

            .terms-box * {
                color: #000000 !important;
            }

            .receipt-qr-box {
                margin-top: 6px !important;
                margin-bottom: 2px !important;
                padding: 4px !important;
                border: 1px dashed #000000 !important;
                background: transparent !important;
            }

            .receipt-qr-box img {
                width: 90px !important;
                height: 90px !important;
            }
        }
    </style>
</head>
<body>

@php
    $currency = get_setting('com_currency') ?: 'BDT';
    $branch = $invoice->branch;
    $comName = ($branch && $branch->shop_name) ? $branch->shop_name : (get_setting('com_name') ?: 'SM CLOUD POS');
    $comPhone = ($branch && $branch->phone) ? $branch->phone : (get_setting('com_phone') ?: '');
    $comAddress = ($branch && $branch->address) ? $branch->address : (get_setting('com_address') ?: 'Head Office');
    
    // Resolve clean store logo
    $sysLogo = null;
    if ($branch && !empty($branch->logo)) {
        if (file_exists(public_path('uploads/logo/' . $branch->logo))) {
            $sysLogo = asset('uploads/logo/' . $branch->logo);
        } elseif (file_exists(public_path('uploads/branch/' . $branch->logo))) {
            $sysLogo = asset('uploads/branch/' . $branch->logo);
        }
    } elseif (!empty(get_setting('system_logo'))) {
        $sysLogo = url('uploads/logo/' . get_setting('system_logo'));
    }

    $cash = App\Models\BankTransaction::where('invoice_id', $invoice->id)->get();
@endphp

<!-- Top Nav Bar: Switch to Official A4 Invoice Print -->
<div class="top-nav-bar">
    <a href="{{ route('invoice.print', ['id' => $invoice->id, 'design' => 'a4']) }}" target="_blank" class="btn-top-a4">
        <i class="fa fa-file-invoice"></i> {{ __('View / Print Official A4 Invoice') }}
    </a>
</div>

<div class="receipt-card">
    
    <!-- Clean Retail Receipt Header -->
    <div class="receipt-header">
        @if($sysLogo)
            <img src="{{ $sysLogo }}" alt="{{ $comName }}" class="store-logo">
        @endif
        <div class="store-name">{{ strtoupper($comName) }}</div>
        @if($comAddress)
            <div class="store-meta">{{ $comAddress }}</div>
        @endif
        @if($comPhone)
            <div class="store-meta">CONTACT: {{ $comPhone }}</div>
        @endif
        <div class="status-pill">
            <i class="fa fa-circle-check"></i> {{ __('Verified Digital Receipt') }}
        </div>
    </div>

    <!-- Receipt Content -->
    <div class="receipt-body">
        
        <div class="meta-row">
            <span class="meta-lbl">{{ __('Invoice No') }}:</span>
            <span class="meta-val font-mono">{{ $invoice->invoice_no }}</span>
        </div>
        <div class="meta-row">
            <span class="meta-lbl">{{ __('Date & Time') }}:</span>
            <span class="meta-val">{{ date('Y/m/d H:i:s', strtotime($invoice->created_at)) }}</span>
        </div>
        <div class="meta-row">
            <span class="meta-lbl">{{ __('Customer') }}:</span>
            <span class="meta-val">{{ ($invoice->customer && stripos($invoice->customer->name, 'walk') === false && stripos($invoice->customer->name, 'unknown') === false) ? strtoupper($invoice->customer->name) : 'UNKNOWN CUSTOMER' }}</span>
        </div>
        @if($invoice->customer?->phone)
        <div class="meta-row">
            <span class="meta-lbl">{{ __('Phone') }}:</span>
            <span class="meta-val font-mono">{{ $invoice->customer->phone }}</span>
        </div>
        @endif
        @if($invoice->user)
        <div class="meta-row">
            <span class="meta-lbl">{{ __('User / Cashier') }}:</span>
            <span class="meta-val">{{ strtoupper($invoice->user->name) }}</span>
        </div>
        @endif

        <div class="divider"></div>

        <!-- Purchased Items Header -->
        <div class="items-header">
            <span>ITEM DESCRIPTION</span>
            <span>TOTAL</span>
        </div>

        <!-- Purchased Items -->
        <div class="items-list">
            @php
                $printItems = $invoice->invoiceItems->groupBy(function($it) {
                    return $it->product_id . '_' . ($it->product_variation_id ?? 0);
                });
            @endphp
            @foreach($printItems as $group)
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
                    $dis = $item->product_discount ? (str_contains($item->product_discount, '%') ? $item->product_discount : (float)$item->product_discount) : 0;
                @endphp
                <div class="item-row">
                    <div class="item-info">
                        <div class="item-name">{{ $productName }}</div>
                        <div class="item-qty-rate">
                            {{ (float)$qty }} x {{ number_format($item->rate, 2) }} {{ $currency }}
                            @if($dis) <span style="color:#047857; font-size:11px;">(-{{ $dis }})</span> @endif
                            @if($barcode) <span style="font-size: 11px; color: #64748b; font-family: monospace;">#{{ $barcode }}</span> @endif
                        </div>
                        @if(!empty($item->imei))
                            <div style="font-size: 11px; color: #64748b;">IMEI: {{ $item->imei }}</div>
                        @endif
                    </div>
                    <div class="item-total">
                        {{ number_format($comb_subtotal, 2) }}
                    </div>
                </div>
            @endforeach
        </div>

        <div class="divider"></div>

        <!-- Financial Summary -->
        <div class="summary-row">
            <span>{{ __('Sub Total') }}</span>
            <strong class="font-mono">{{ number_format($invoice->estimated_amount, 2) }} {{ $currency }}</strong>
        </div>

        @if($invoice->discount_amount > 0)
        <div class="summary-row" style="color: #047857;">
            <span>{{ __('Discount') }} @if($invoice->discount) ({{ $invoice->discount }}) @endif</span>
            <strong class="font-mono">-{{ number_format($invoice->discount_amount, 2) }} {{ $currency }}</strong>
        </div>
        @endif

        @if($invoice->vat_amount > 0)
        <div class="summary-row">
            <span>{{ __('VAT') }} @if($invoice->vat) ({{ $invoice->vat }}) @endif</span>
            <strong class="font-mono">+{{ number_format($invoice->vat_amount, 2) }} {{ $currency }}</strong>
        </div>
        @endif

        @if($invoice->delivery_charge > 0)
        <div class="summary-row">
            <span>{{ __('Delivery Charge') }}</span>
            <strong class="font-mono">+{{ number_format($invoice->delivery_charge, 2) }} {{ $currency }}</strong>
        </div>
        @endif

        <div class="summary-row grand-total">
            <span>{{ __('Total Amount') }}</span>
            <span class="total-amt">{{ number_format($invoice->total_amount, 2) }} {{ $currency }}</span>
        </div>

        <div class="summary-row" style="margin-top: 6px;">
            <span>{{ __('Paid Amount') }}</span>
            <strong class="font-mono" style="color: #047857;">{{ number_format($invoice->total_paid, 2) }} {{ $currency }}</strong>
        </div>

        <div class="summary-row">
            <span>{{ __('Current Due') }}</span>
            <strong class="font-mono" style="{{ $invoice->total_due > 0 ? 'color: #dc2626;' : 'color: #047857;' }}">
                {{ number_format($invoice->total_due, 2) }} {{ $currency }}
            </strong>
        </div>

        @if((float)$invoice->total_due > 0 && is_ssl_enabled_for_branch($invoice->branch_id))
        <div class="online-pay-box" style="margin: 14px 0; padding: 12px; background: linear-gradient(135deg, rgba(226, 19, 110, 0.06) 0%, rgba(247, 148, 29, 0.06) 100%); border: 1.5px dashed rgba(226, 19, 110, 0.4); border-radius: 10px; text-align: center;">
            <div style="font-size: 12.5px; font-weight: 700; color: #1e293b; margin-bottom: 4px;">
                💳 {{ __('Pay Outstanding Due Online') }}
            </div>
            <a href="{{ route('payment.sslcommerz.checkout', $invoice->unique_id ?: $invoice->id) }}" style="display: inline-block; width: 100%; padding: 10px 14px; background: linear-gradient(135deg, #e2136e 0%, #f7941d 100%); color: #ffffff; text-decoration: none; font-weight: 800; font-size: 13.5px; border-radius: 8px; box-shadow: 0 4px 10px rgba(226, 19, 110, 0.3);">
                {{ __('Pay ৳:due Online Now', ['due' => number_format($invoice->total_due, 2)]) }} &rarr;
            </a>
        </div>
        @endif

        @if((float)$invoice->change_amount > 0)
        <div class="summary-row">
            <span>{{ __('Change Amount') }}</span>
            <strong class="font-mono">{{ number_format($invoice->change_amount, 2) }} {{ $currency }}</strong>
        </div>
        @endif

        {{-- Payment Methods Breakdown --}}
        @if($cash->count() > 0)
        <div class="payment-box">
            <div class="payment-box-title">{{ __('Payment Modes') }}:</div>
            @foreach ($cash as $bank)
                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                    <span>{{ $bank->bank_account?->bank_name ?? 'Cash' }} ({{ $bank->date ?: date('Y-m-d', strtotime($invoice->created_at)) }}):</span>
                    <strong class="font-mono">{{ number_format($bank->amount, 2) }} {{ $currency }}</strong>
                </div>
            @endforeach
        </div>
        @endif

        {{-- Installment Agreement (If applicable) --}}
        @if ($invoice->installment)
        <div class="payment-box">
            <div style="font-weight: 800; color: #1e1b4b; margin-bottom: 4px;">{{ __('Installment Plan') }}</div>
            <div style="display: flex; justify-content: space-between;">
                <span>{{ __('Down Payment') }}:</span>
                <strong class="font-mono">{{ number_format($invoice->installment->advance_pay, 2) }}</strong>
            </div>
            <div style="display: flex; justify-content: space-between;">
                <span>{{ __('Total with Interest') }}:</span>
                <strong class="font-mono">{{ number_format($invoice->installment->total_with_interest, 2) }}</strong>
            </div>
            <div style="display: flex; justify-content: space-between;">
                <span>{{ __('Per Installment') }}:</span>
                <strong class="font-mono">{{ number_format($invoice->installment->per_installment_amount, 2) }}</strong>
            </div>
        </div>
        @endif

        {{-- Terms & Conditions --}}
        <div class="terms-box">
            <strong style="color: #0f172a;">Terms & Conditions:</strong>
            <div># Product can be exchange but not refund.</div>
            <div># Exchange should be done within 7 days with good condition at Once.</div>
        </div>

        {{-- INVOICE QR CODE (PAYMENT WHEN DUE > 0, OR VERIFIED DIGITAL RECEIPT WHEN PAID) --}}
        @php
            $hasDue = (float)$invoice->total_due > 0;
            $sslActive = is_ssl_enabled_for_branch($invoice->branch_id);
            if ($hasDue && $sslActive) {
                $qrTargetUrl = route('payment.sslcommerz.checkout', $invoice->unique_id ?: $invoice->id);
                $qrHeading = '⚡ SCAN TO PAY ONLINE ⚡';
                $qrSubtext = 'bKash • Nagad • Rocket • Cards';
                $qrBadge = 'Due: ৳' . number_format($invoice->total_due, 2);
            } else {
                $qrTargetUrl = route('receipt.digital', $invoice->unique_id ?: ($invoice->invoice_no ?: $invoice->id));
                $qrHeading = '✔ SCAN FOR DIGITAL RECEIPT';
                $qrSubtext = 'Official Verification & Warranty';
                $qrBadge = 'Invoice #' . ($invoice->invoice_no ?: $invoice->id);
            }
        @endphp

        <div class="receipt-qr-box" style="margin-top: 14px; text-align: center; border: 1.5px dashed #0f172a; padding: 10px 8px; border-radius: 8px; background: #ffffff;">
            <div style="font-weight: 900; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; color: #0f172a;">
                {{ $qrHeading }}
            </div>
            <div style="font-size: 10.5px; font-weight: 700; color: #475569; margin-bottom: 4px;">
                {{ $qrSubtext }}
            </div>

            <img src="https://api.qrserver.com/v1/create-qr-code/?size=130x130&data={{ urlencode($qrTargetUrl) }}" 
                 alt="Invoice QR Code" 
                 style="width: 110px; height: 110px; display: inline-block; margin: 4px auto;" />

            <div style="font-size: 11px; font-weight: 800; color: #0f172a; margin-top: 3px;">
                {{ $qrBadge }}
            </div>
            <div style="font-size: 9.5px; font-weight: 600; color: #64748b; margin-top: 2px;">
                ফোনের ক্যামেরা (Camera/Lens) দিয়ে স্ক্যান করুন
            </div>
        </div>

        <!-- Action Buttons (Screen Only) -->
        <div class="receipt-actions">
            <a href="{{ route('invoice.print', ['id' => $invoice->id, 'design' => 'a4']) }}" target="_blank" class="btn-rcpt" style="background: #2563eb; color: #ffffff !important; grid-column: span 2;">
                <i class="fa fa-file-invoice"></i> {{ __('Print Official A4 Invoice') }}
            </a>
            <button onclick="window.print()" class="btn-rcpt btn-print">
                <i class="fa fa-print"></i> {{ __('Print Thermal Slip (80mm)') }}
            </button>
            @if($comPhone)
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $comPhone) }}" target="_blank" class="btn-rcpt btn-wa">
                <i class="fa-brands fa-whatsapp"></i> {{ __('WhatsApp Help') }}
            </a>
            @else
            <a href="{{ route('invoice.index') }}" class="btn-rcpt" style="background: #e2e8f0; color: #334155 !important;">
                <i class="fa fa-arrow-left"></i> {{ __('Back to POS') }}
            </a>
            @endif
        </div>

        <div class="receipt-footer">
            {{ __('Thank you for shopping with us! Please keep this digital receipt for warranty or return claims.') }}
        </div>

    </div>

</div>

</body>
</html>
