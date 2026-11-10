<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital E-Receipt — #{{ $invoice->invoice_no }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Courier+Prime:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-print-color-adjust: exact;
        }

        body {
            background-color: #0f172a;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 12px;
        }

        .receipt-card {
            max-width: 480px;
            width: 100%;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
            overflow: hidden;
            position: relative;
        }

        /* Top Header */
        .receipt-header {
            background: linear-gradient(135deg, #1e1b4b 0%, #0f172a 100%);
            color: #ffffff;
            text-align: center;
            padding: 26px 20px 22px 20px;
            position: relative;
        }

        .receipt-header::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            right: 0;
            height: 20px;
            background: #ffffff;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }

        .store-logo {
            max-height: 55px;
            max-width: 180px;
            object-fit: contain;
            margin-bottom: 8px;
        }

        .store-name {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }

        .store-meta {
            font-size: 12px;
            color: #94a3b8;
            line-height: 1.4;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(16, 185, 129, 0.2);
            border: 1px solid rgba(16, 185, 129, 0.4);
            color: #34d399;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            padding: 4px 14px;
            border-radius: 999px;
            margin-top: 10px;
            letter-spacing: 0.5px;
        }

        .receipt-body {
            padding: 12px 22px 26px 22px;
        }

        .meta-row {
            display: flex;
            justify-content: space-between;
            font-size: 12.5px;
            margin-bottom: 6px;
            color: #64748b;
        }

        .meta-row strong {
            color: #0f172a;
            font-weight: 700;
        }

        .font-mono {
            font-family: 'Courier Prime', monospace, sans-serif !important;
            letter-spacing: 0.5px;
        }

        .divider {
            border-top: 1.5px dashed #cbd5e1;
            margin: 14px 0;
        }

        /* Items List */
        .items-header {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            color: #94a3b8;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
            padding-bottom: 4px;
            border-bottom: 1px solid #f1f5f9;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
            font-size: 13px;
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
            font-size: 12px;
            color: #64748b;
            font-weight: 600;
            margin-top: 2px;
        }

        .item-total {
            font-weight: 800;
            font-family: 'Courier Prime', monospace;
            font-size: 14px;
            color: #0f172a;
            text-align: right;
            white-space: nowrap;
        }

        /* Summary Total Rows */
        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 6px;
            color: #475569;
            font-weight: 600;
        }

        .summary-row.grand-total {
            font-size: 17px;
            font-weight: 900;
            color: #0f172a;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 2px solid #0f172a;
        }

        .grand-total .total-amt {
            font-family: 'Courier Prime', monospace;
            color: #047857;
            font-size: 19px;
            font-weight: 900;
        }

        /* Payment Breakdown Box */
        .payment-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px 12px;
            margin: 12px 0;
            font-size: 12px;
        }

        /* Action Buttons */
        .receipt-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 18px;
        }

        .btn-rcpt {
            padding: 10px 14px;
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

        .btn-print { background: #0f172a; color: #ffffff !important; }
        .btn-print:hover { background: #1e293b; }

        .btn-wa { background: #10b981; color: #ffffff !important; }
        .btn-wa:hover { background: #059669; }

        .receipt-footer {
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
            margin-top: 16px;
            line-height: 1.5;
        }

        @media print {
            body { 
                background: #fff !important; 
                padding: 0 !important; 
                display: block !important; 
                min-height: auto !important; 
            }
            .top-nav-bar, .receipt-actions { 
                display: none !important; 
            }
            .receipt-card { 
                box-shadow: none !important; 
                max-width: 100% !important; 
                width: 100% !important; 
                margin: 0 !important; 
                border-radius: 0 !important; 
            }
            .receipt-header {
                border-radius: 0 !important;
            }
            .receipt-header::after {
                display: none !important;
            }
        }
    </style>
</head>
<body>

@php
    $currency = get_setting('com_currency') ?: 'Tk.';
    $branch = $invoice->branch;
    $comName = ($branch && $branch->shop_name) ? $branch->shop_name : (get_setting('com_name') ?: 'CAR SPARES');
    $comPhone = ($branch && $branch->phone) ? $branch->phone : (get_setting('com_phone') ?: '');
    $comAddress = ($branch && $branch->address) ? $branch->address : (get_setting('com_address') ?: '');
    $sysLogo = ($branch && $branch->logo) ? asset('uploads/logo/' . $branch->logo) : (!empty(get_setting('system_logo')) ? url('uploads/logo/' . get_setting('system_logo')) : null);

    $cash = App\Models\BankTransaction::where('invoice_id', $invoice->id)->get();
@endphp

<!-- Top Nav Bar: 1-Click Switch to Full A4 Invoice Print -->
<div class="top-nav-bar" style="max-width: 480px; width: 100%; margin-bottom: 12px; display: flex; gap: 8px;">
    <a href="{{ route('invoice.print', ['id' => $invoice->id, 'design' => 'a4']) }}" target="_blank" 
       style="flex: 1; background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #fff; text-decoration: none; padding: 11px 16px; border-radius: 12px; font-weight: 800; font-size: 13.5px; text-align: center; display: inline-flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 14px rgba(37,99,235,0.35);">
        <i class="fa fa-file-invoice"></i> {{ __('View / Print Official A4 Invoice') }}
    </a>
</div>

<div class="receipt-card">
    
    <!-- Top Header -->
    <div class="receipt-header">
        @if($sysLogo)
            <img src="{{ $sysLogo }}" alt="Logo" class="store-logo">
        @endif
        <div class="store-name">{{ strtoupper($comName) }}</div>
        @if($comAddress)
            <div class="store-meta">{{ $comAddress }}</div>
        @endif
        @if($comPhone)
            <div class="store-meta">CONTACT: {{ $comPhone }}</div>
        @endif
        <div class="status-pill">
            <i class="fa fa-check-circle"></i> {{ __('Verified Digital Receipt') }}
        </div>
    </div>

    <!-- Receipt Content -->
    <div class="receipt-body">
        
        <div class="meta-row">
            <span>{{ __('Invoice No') }}:</span>
            <strong class="font-mono">{{ $invoice->invoice_no }}</strong>
        </div>
        <div class="meta-row">
            <span>{{ __('Date & Time') }}:</span>
            <strong>{{ date('Y/m/d H:i:s', strtotime($invoice->created_at)) }}</strong>
        </div>
        <div class="meta-row">
            <span>{{ __('Customer') }}:</span>
            <strong>{{ ($invoice->customer && stripos($invoice->customer->name, 'walk') === false) ? strtoupper($invoice->customer->name) : 'WALK-IN CUSTOMER' }}</strong>
        </div>
        @if($invoice->customer?->phone)
        <div class="meta-row">
            <span>{{ __('Phone') }}:</span>
            <strong>{{ $invoice->customer->phone }}</strong>
        </div>
        @endif
        @if($invoice->user)
        <div class="meta-row">
            <span>{{ __('User / Cashier') }}:</span>
            <strong>{{ strtoupper($invoice->user->name) }}</strong>
        </div>
        @endif

        <div class="divider"></div>

        <!-- Purchased Items Header -->
        <div class="items-header">
            <span>Item Description</span>
            <span>Total</span>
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

        <div class="summary-row" style="margin-top: 8px;">
            <span>{{ __('Paid Amount') }}</span>
            <strong class="font-mono" style="color: #047857;">{{ number_format($invoice->total_paid, 2) }} {{ $currency }}</strong>
        </div>

        <div class="summary-row">
            <span>{{ __('Current Due') }}</span>
            <strong class="font-mono" style="{{ $invoice->total_due > 0 ? 'color: #dc2626;' : '' }}">{{ number_format($invoice->total_due, 2) }} {{ $currency }}</strong>
        </div>

        @if((float)$invoice->total_due > 0 && is_ssl_enabled_for_branch($invoice->branch_id))
        <div style="margin: 16px 0; padding: 14px; background: linear-gradient(135deg, rgba(226, 19, 110, 0.08) 0%, rgba(247, 148, 29, 0.08) 100%); border: 1.5px dashed rgba(226, 19, 110, 0.4); border-radius: 12px; text-align: center;">
            <div style="font-size: 13px; font-weight: 700; color: #1e293b; margin-bottom: 6px;">
                💳 {{ __('Pay Outstanding Due Online') }}
            </div>
            <div style="font-size: 11px; color: #64748b; margin-bottom: 10px;">
                {{ __('Instant verification via bKash, Nagad, Rocket, or Cards') }}
            </div>
            <a href="{{ route('payment.sslcommerz.checkout', $invoice->id) }}" style="display: inline-block; width: 100%; padding: 12px 16px; background: linear-gradient(135deg, #e2136e 0%, #f7941d 100%); color: #ffffff; text-decoration: none; font-weight: 800; font-size: 14px; border-radius: 10px; box-shadow: 0 4px 12px rgba(226, 19, 110, 0.35);">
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
            <div style="font-weight: 700; color: #475569; margin-bottom: 4px;">{{ __('Payment Modes') }}:</div>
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
            <div style="font-weight: 800; color: #1e1b4b; margin-bottom: 6px;">{{ __('Installment Plan') }}</div>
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
        <div style="margin-top: 14px; font-size: 11.5px; color: #64748b; line-height: 1.5; background: #f8fafc; border-radius: 8px; padding: 8px 12px;">
            <strong style="color: #0f172a;">Terms & Conditions:</strong>
            <div># Product can be exchange but not refund.</div>
            <div># Exchange should be done within 7 days with good condition at Once.</div>
        </div>

        <!-- Action Buttons -->
        <div class="receipt-actions" style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 20px;">
            <a href="{{ route('invoice.print', ['id' => $invoice->id, 'design' => 'a4']) }}" target="_blank" class="btn-rcpt" style="background: #2563eb; color: #ffffff !important; display: flex; align-items: center; justify-content: center; gap: 6px; text-decoration: none; font-weight: 700; grid-column: span 2;">
                <i class="fa fa-file-invoice"></i> {{ __('Print Official A4 Invoice') }}
            </a>
            <button onclick="window.print()" class="btn-rcpt btn-print">
                <i class="fa fa-print"></i> {{ __('Print Slip') }}
            </button>
            @if($comPhone)
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $comPhone) }}" target="_blank" class="btn-rcpt btn-wa">
                <i class="fa-brands fa-whatsapp"></i> {{ __('Help / WhatsApp') }}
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
