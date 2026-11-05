@extends('backend.layouts.master')
@section('page-title', __('Executive Invoice Print'))
@push('css')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        .modern-inv-wrapper {
            max-width: 850px;
            margin: 25px auto;
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.06);
            overflow: hidden;
            font-family: 'Plus Jakarta Sans', Arial, sans-serif;
            color: #0f172a;
        }

        .modern-inv-hero {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: #ffffff;
            padding: 35px 40px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modern-inv-hero::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 300px;
            height: 100%;
            background: radial-gradient(circle at 100% 0%, rgba(135, 44, 0, 0.4) 0%, transparent 70%);
            pointer-events: none;
        }

        .modern-inv-body {
            padding: 35px 40px;
        }

        .inv-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .inv-table th {
            background: #f1f5f9;
            color: #334155;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px 14px;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #cbd5e1;
        }

        .inv-table td {
            padding: 14px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        .inv-summary-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
        }

        .inv-summary-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            font-size: 13px;
        }

        .inv-summary-total {
            border-top: 2px solid #0f172a;
            padding-top: 10px;
            margin-top: 6px;
            font-size: 16px;
            font-weight: 800;
            color: #872c00;
        }

        .inv-badge-paid {
            background: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 800;
            font-size: 12px;
            text-transform: uppercase;
        }

        .inv-badge-due {
            background: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 800;
            font-size: 12px;
            text-transform: uppercase;
        }

        @media print {
            body {
                background: #ffffff !important;
                padding: 0 !important;
            }
            .modern-inv-wrapper {
                border: none !important;
                box-shadow: none !important;
                max-width: 100% !important;
                margin: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            @page {
                size: A4;
                margin: 10mm;
            }
        }
    </style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-end mb-3 no-print gap-2" style="max-width: 850px; margin: 0 auto 15px auto;">
        <button onclick="window.print()" class="btn btn-dark btn-sm rounded-lg font-weight-bold px-3 py-2">
            <i class="feather icon-printer mr-1"></i> {{ __('Print Invoice') }}
        </button>
        <a href="{{ route('invoice.index') }}" class="btn btn-light border btn-sm rounded-lg font-weight-bold px-3 py-2">
            <i class="feather icon-arrow-left mr-1"></i> {{ __('Back to Invoices') }}
        </a>
    </div>

    <div class="modern-inv-wrapper">
        <!-- Hero Header -->
        <div class="modern-inv-hero">
            <div class="d-flex align-items-center gap-3">
                @if(get_setting('inv_logo', 'both') != 'name')
                    <img src="{{ !empty(get_setting('system_logo')) ? url('uploads/logo/' . get_setting('system_logo')) : (file_exists(public_path('backend/images/stitch_orange_logo.png')) ? url('backend/images/stitch_orange_logo.png') : url('backend/images/logo.png')) }}" 
                         alt="Logo" style="max-height: 50px; max-width: 150px; object-fit: contain; filter: brightness(0) invert(1);">
                @endif
                @if(get_setting('inv_logo', 'both') != 'logo')
                    <div>
                        <h3 class="font-weight-bold text-white mb-0" style="font-size: 1.4rem;">{{ get_setting('com_name') ?: 'SM Cloud POS' }}</h3>
                        <small class="text-white-50">{{ get_setting('com_phone') }} | {{ get_setting('com_email') }}</small>
                    </div>
                @endif
            </div>
            <div class="text-right">
                <div class="text-white-50 font-weight-bold uppercase small" style="letter-spacing: 1px;">{{ __('COMMERCIAL INVOICE') }}</div>
                <div class="text-white font-weight-bold" style="font-size: 1.3rem; font-family: monospace;">#{{ $invoice->invoice_no }}</div>
                <div class="text-white-50 small">{{ date('d M, Y', strtotime($invoice->created_at)) }}</div>
            </div>
        </div>

        <div class="modern-inv-body">
            <!-- Customer & Invoice Meta -->
            <div class="row mb-4">
                <div class="col-6">
                    <div class="text-muted font-weight-bold small uppercase mb-1">{{ __('Billed To:') }}</div>
                    <h5 class="font-weight-bold mb-1 text-dark">{{ $invoice->customer?->name ?? __('Walking Customer') }}</h5>
                    <div class="text-muted small">📞 {{ $invoice->customer?->phone ?? 'N/A' }}</div>
                    <div class="text-muted small">📍 {{ $invoice->customer?->address ?? __('Counter Checkout') }}</div>
                </div>
                <div class="col-6 text-right">
                    <div class="text-muted font-weight-bold small uppercase mb-1">{{ __('Payment Details:') }}</div>
                    <div class="mb-1">
                        @if($invoice->total_due > 0)
                            <span class="inv-badge-due"><i class="feather icon-clock mr-1"></i>{{ __('Due Payment') }}</span>
                        @else
                            <span class="inv-badge-paid"><i class="feather icon-check-circle mr-1"></i>{{ __('Paid In Full') }}</span>
                        @endif
                    </div>
                    <div class="text-muted small">{{ __('Payment Method:') }} <strong>{{ $invoice->payment_type ?? 'Cash' }}</strong></div>
                    <div class="text-muted small">{{ __('Issued By:') }} <strong>{{ $invoice->user?->name ?? 'Admin' }}</strong></div>
                </div>
            </div>

            <!-- Items Table -->
            <table class="inv-table">
                <thead>
                    <tr>
                        <th width="40">#</th>
                        <th>{{ __('Item Description') }}</th>
                        <th width="100" class="text-center">{{ __('Unit Price') }}</th>
                        <th width="80" class="text-center">{{ __('Qty') }}</th>
                        @if($invoice->invoiceItems->where('discount', '>', 0)->count() > 0)
                            <th width="90" class="text-center">{{ __('Discount') }}</th>
                        @endif
                        <th width="120" class="text-right">{{ __('Total Amount') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @php $subTotal = 0; @endphp
                    @foreach($invoice->invoiceItems as $key => $item)
                        @php $subTotal += ($item->price * $item->main_qty); @endphp
                        <tr>
                            <td class="text-muted font-weight-bold">{{ $key + 1 }}</td>
                            <td>
                                <strong class="text-dark">{{ $item->product?->name }}</strong>
                                @if($item->product_variation)
                                    <span class="badge badge-light border text-muted ml-1" style="font-size: 11px;">
                                        {{ $item->product_variation->size?->size }} {{ $item->product_variation->color?->color }}
                                    </span>
                                @endif
                                @if(!empty($item->new_details))
                                    <div class="mt-1"><span class="badge badge-warning text-dark font-weight-bold" style="font-size: 10px; background: #fef3c7; color: #92400e; border: 1px solid #fcd34d;">🎁 {{ $item->new_details }}</span></div>
                                @endif
                                @if(!empty($item->imei))
                                    <div class="text-muted font-mono" style="font-size: 11px;">IMEI/SN: {{ $item->imei }}</div>
                                @endif
                            </td>
                            <td class="text-center">{{ number_format($item->price, 2) }}</td>
                            <td class="text-center font-weight-bold">{{ $item->main_qty }}</td>
                            @if($invoice->invoiceItems->where('discount', '>', 0)->count() > 0)
                                <td class="text-center text-danger">{{ $item->discount > 0 ? number_format($item->discount, 2) : '-' }}</td>
                            @endif
                            <td class="text-right font-weight-bold text-dark">{{ number_format($item->price * $item->main_qty - ($item->discount ?? 0), 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Summary Breakdown -->
            <div class="row align-items-end">
                <div class="col-7">
                    <div class="p-3 bg-light rounded-xl border">
                        <div class="font-weight-bold text-dark small mb-1">{{ __('Terms & Store Policy:') }}</div>
                        <div class="text-muted" style="font-size: 11.5px; line-height: 1.4;">
                            {{ get_setting('com_address') ?: 'Thank you for your business. For warranty claims or exchanges, please retain this invoice.' }}
                        </div>
                    </div>
                </div>
                <div class="col-5">
                    <div class="inv-summary-box">
                        <div class="inv-summary-row">
                            <span class="text-muted">{{ __('Subtotal:') }}</span>
                            <strong>{{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }} {{ number_format($invoice->sub_total ?? $subTotal, 2) }}</strong>
                        </div>
                        @if($invoice->discount_amount > 0)
                            <div class="inv-summary-row text-danger">
                                <span>{{ __('Invoice Discount:') }}</span>
                                <strong>-{{ number_format($invoice->discount_amount, 2) }}</strong>
                            </div>
                        @endif
                        @if($invoice->tax_amount > 0)
                            <div class="inv-summary-row">
                                <span class="text-muted">{{ __('VAT / Tax:') }}</span>
                                <strong>+{{ number_format($invoice->tax_amount, 2) }}</strong>
                            </div>
                        @endif
                        <div class="inv-summary-row inv-summary-total">
                            <span>{{ __('Grand Total:') }}</span>
                            <span>{{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }} {{ number_format($invoice->grand_total, 2) }}</span>
                        </div>
                        <div class="inv-summary-row pt-2 text-success font-weight-bold">
                            <span>{{ __('Paid Amount:') }}</span>
                            <span>{{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }} {{ number_format($invoice->total_paid, 2) }}</span>
                        </div>
                        @if($invoice->total_due > 0)
                            <div class="inv-summary-row text-danger font-weight-bold">
                                <span>{{ __('Due Balance:') }}</span>
                                <span>{{ empty(get_setting('com_currency')) ?: get_setting('com_currency') }} {{ number_format($invoice->total_due, 2) }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Footer Signatures -->
            <div class="row mt-5 pt-3">
                <div class="col-6 text-center">
                    <div style="border-top: 1px dashed #94a3b8; width: 60%; margin: 0 auto; padding-top: 5px;" class="small text-muted font-weight-bold">
                        {{ __('Customer Signature') }}
                    </div>
                </div>
                <div class="col-6 text-center">
                    <div style="border-top: 1px dashed #94a3b8; width: 60%; margin: 0 auto; padding-top: 5px;" class="small text-muted font-weight-bold">
                        {{ __('Authorized Signatory') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection