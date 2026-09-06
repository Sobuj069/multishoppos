@extends('backend.layouts.master')
@section('section-title', __('Installment'))
@section('page-title', __('Installment Payment Invoice / Money Receipt'))

@section('action-button')
    <a href="{{ route('installments.show', $installment->id) }}" class="btn btn-primary btn-sm">
        <i class="feather icon-arrow-left mr-1"></i> {{ __('Back to Agreement') }}
    </a>
@endsection

@push('css')
    <style>
        .receipt-wrapper {
            background: #ffffff !important;
            max-width: 760px;
            margin: 15px auto 40px auto;
            padding: 25px 30px;
            border: 1.5px solid #000000 !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            color: #000000 !important;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .receipt-wrapper * {
            color: #000000;
        }

        .receipt-header {
            text-align: center;
            margin-bottom: 12px;
            padding-bottom: 8px;
        }

        .receipt-logo {
            max-height: 48px;
            margin-bottom: 6px;
            filter: grayscale(100%);
        }

        .receipt-shop-name {
            font-size: 20px;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 2px;
            color: #000000 !important;
            letter-spacing: 0.5px;
        }

        .receipt-shop-info {
            font-size: 11.5px;
            color: #222222 !important;
            margin-bottom: 2px;
            line-height: 1.4;
        }

        .receipt-title-banner {
            display: inline-block;
            border: 2px solid #000000 !important;
            padding: 4px 20px;
            font-weight: 800;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 8px;
            background: #ffffff !important;
            color: #000000 !important;
        }

        /* Classic Bordered Tables */
        .table-classic {
            width: 100% !important;
            border-collapse: collapse !important;
            margin-bottom: 14px !important;
            font-size: 12px !important;
            color: #000000 !important;
            border: 1px solid #000000 !important;
        }

        .table-classic th,
        .table-classic td {
            border: 1px solid #000000 !important;
            padding: 6px 8px !important;
            vertical-align: middle !important;
            color: #000000 !important;
        }

        .table-classic th {
            background: #f0f0f0 !important;
            font-weight: 700 !important;
            color: #000000 !important;
            text-align: left;
        }

        .table-info-meta td {
            padding: 5px 8px !important;
            font-size: 12px !important;
        }

        .table-info-meta .meta-label {
            width: 18% !important;
            font-weight: 700 !important;
            background: #f5f5f5 !important;
            color: #000000 !important;
        }

        .table-info-meta .meta-val {
            width: 32% !important;
            font-weight: 600 !important;
            color: #000000 !important;
        }

        .highlight-row {
            background-color: #efefef !important;
            font-weight: 700 !important;
        }

        .highlight-row td {
            font-size: 13px !important;
            border-top: 2px solid #000000 !important;
            border-bottom: 2px solid #000000 !important;
            color: #000000 !important;
        }

        .note-box {
            border: 1px solid #000000 !important;
            padding: 6px 10px;
            font-size: 11.5px;
            margin-bottom: 14px;
            background: #fafafa !important;
            color: #000000 !important;
        }

        /* Signatures */
        .signature-container {
            display: flex;
            justify-content: space-between;
            margin-top: 45px;
            padding-top: 5px;
        }

        .sign-block {
            text-align: center;
            width: 180px;
        }

        .sign-line {
            border-top: 1px solid #000000 !important;
            margin-bottom: 4px;
        }

        .sign-title {
            font-size: 11.5px;
            font-weight: 700;
            color: #000000 !important;
        }

        .sign-sub {
            font-size: 10.5px;
            color: #333333 !important;
        }

        .footer-note {
            text-align: center;
            font-size: 10.5px;
            color: #444444 !important;
            margin-top: 20px;
            border-top: 1px dashed #888888 !important;
            padding-top: 6px;
        }

        @media print {
            body * {
                visibility: hidden;
            }
            #print-area, #print-area * {
                visibility: visible;
            }
            #print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                margin: 0;
                padding: 10px;
                box-shadow: none;
                border: none;
            }
            .no-print {
                display: none !important;
            }
            .receipt-wrapper {
                border: 1px solid #000000 !important;
                box-shadow: none !important;
                margin: 0 auto !important;
                padding: 15px !important;
                max-width: 100% !important;
            }
            .table-classic th,
            .table-classic td {
                border: 1px solid #000000 !important;
                color: #000000 !important;
            }
            .table-classic th,
            .table-info-meta .meta-label,
            .highlight-row {
                background-color: #f2f2f2 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
@endpush

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <!-- Action Toolbar (No Print) -->
            <div class="d-flex justify-content-between align-items-center mb-3 no-print">
                <a href="{{ route('installments.show', $installment->id) }}" class="btn btn-secondary btn-sm">
                    <i class="feather icon-arrow-left mr-1"></i> {{ __('Back to Agreement') }}
                </a>
                <div>
                    <button class="btn btn-dark btn-sm font-weight-bold" onclick="printReceiptArea()">
                        <i class="feather icon-printer mr-1"></i> {{ __('Print Receipt / Invoice') }} (F8)
                    </button>
                    <a href="{{ route('invoice.create') }}" class="btn btn-outline-secondary btn-sm ml-2">
                        <i class="feather icon-shopping-cart mr-1"></i> {{ __('POS Terminal') }}
                    </a>
                </div>
            </div>

            <!-- Receipt Container -->
            <div class="receipt-wrapper" id="print-area">
                <!-- Header -->
                <div class="receipt-header">
                    @php
                        $sysLogo = ($branch && !empty($branch->logo)) 
                            ? asset('uploads/logo/' . $branch->logo) 
                            : (!empty(get_setting('system_logo')) ? url('uploads/logo/' . get_setting('system_logo')) : url('backend/images/no_images.png'));
                        
                        $shopName = ($branch && !empty($branch->shop_name))
                            ? $branch->shop_name
                            : (empty(get_setting('com_name')) ? config('app.name', 'POS') : get_setting('com_name'));

                        $shopAddress = ($branch && !empty($branch->address))
                            ? $branch->address
                            : (empty(get_setting('com_address')) ? '' : get_setting('com_address'));

                        $shopPhone = ($branch && !empty($branch->phone))
                            ? $branch->phone
                            : (empty(get_setting('com_phone')) ? '' : get_setting('com_phone'));

                        $shopEmail = ($branch && !empty($branch->email))
                            ? $branch->email
                            : (empty(get_setting('com_email')) ? '' : get_setting('com_email'));

                        $currency = empty(get_setting('com_currency')) ? 'TK' : get_setting('com_currency');
                    @endphp

                    @if(!empty(get_setting('system_logo')) || ($branch && !empty($branch->logo)))
                        <img src="{{ $sysLogo }}" alt="Logo" class="receipt-logo"><br>
                    @endif
                    <div class="receipt-shop-name">{{ $shopName }}</div>
                    @if($shopAddress)<div class="receipt-shop-info">{{ $shopAddress }}</div>@endif
                    <div class="receipt-shop-info">
                        @if($shopPhone)<span><strong>Phone:</strong> {{ $shopPhone }}</span>@endif
                        @if($shopEmail)<span class="ml-2"><strong>Email:</strong> {{ $shopEmail }}</span>@endif
                    </div>
                    <div class="receipt-title-banner">
                        {{ __('MONEY RECEIPT (কিস্তি রশিদ)') }}
                    </div>
                </div>

                <!-- Customer & Receipt Meta (Classic Table Border) -->
                <table class="table-classic table-info-meta">
                    <tr>
                        <td class="meta-label">{{ __('Receipt No') }}:</td>
                        <td class="meta-val font-weight-bold">{{ $schedule->receipt_no ?? ('INS-' . ($invoice->invoice_no ?? $installment->id) . '-#' . $schedule->installment_no) }}</td>
                        <td class="meta-label">{{ __('Date & Time') }}:</td>
                        <td class="meta-val">{{ date('d M, Y h:i A', strtotime($schedule->paid_date ?? date('Y-m-d H:i:s'))) }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">{{ __('Sale Invoice') }}:</td>
                        <td class="meta-val font-weight-bold">{{ $invoice->invoice_no ?? 'N/A' }}</td>
                        <td class="meta-label">{{ __('Payment Mode') }}:</td>
                        <td class="meta-val">{{ $schedule->bankAccount->bank_name ?? __('Cash') }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">{{ __('Customer') }}:</td>
                        <td class="meta-val font-weight-bold">{{ $customer->name ?? 'Walk-in Customer' }}</td>
                        <td class="meta-label">{{ __('Received By') }}:</td>
                        <td class="meta-val">{{ $schedule->receiver->name ?? (auth()->user()->name ?? 'Admin') }}</td>
                    </tr>
                    <tr>
                        <td class="meta-label">{{ __('Phone No') }}:</td>
                        <td class="meta-val">{{ $customer->phone ?? 'N/A' }}</td>
                        <td class="meta-label">{{ __('Installment') }}:</td>
                        <td class="meta-val font-weight-bold">
                            #{{ $schedule->installment_no }} {{ __('of') }} {{ $installment->total_installments }} ({{ $remainingInstallmentsCount }} {{ __('Pending') }})
                        </td>
                    </tr>
                    @if(!empty($customer->address))
                    <tr>
                        <td class="meta-label">{{ __('Address') }}:</td>
                        <td colspan="3" class="meta-val">{{ $customer->address }}</td>
                    </tr>
                    @endif
                </table>

                <!-- Financial Statement / Particulars Table (Classic Bordered) -->
                <table class="table-classic">
                    <thead>
                        <tr>
                            <th style="width: 7%; text-align: center;">{{ __('SL') }}</th>
                            <th style="text-align: left;">{{ __('Description / Particulars (বিবরণ)') }}</th>
                            <th style="width: 25%; text-align: right;">{{ __('Amount') }} ({{ $currency }})</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="text-align: center;">01</td>
                            <td>
                                <strong>{{ __('Installment #') }}{{ $schedule->installment_no }} {{ __('Scheduled Payment') }}</strong>
                                <br><small style="color: #444;">{{ __('Scheduled Due Date') }}: {{ date('d M, Y', strtotime($schedule->due_date)) }}</small>
                            </td>
                            <td style="text-align: right; font-weight: 600;">
                                {{ number_format($schedule->amount, 2) }}
                            </td>
                        </tr>

                        <!-- Highlight Current Paid Row -->
                        <tr class="highlight-row">
                            <td style="text-align: center;">✓</td>
                            <td>
                                <strong>{{ __('AMOUNT RECEIVED IN THIS INSTALLMENT (বর্তমান জমা)') }}</strong>
                            </td>
                            <td style="text-align: right; font-size: 14px;">
                                <strong>{{ number_format($currentPaid, 2) }}</strong>
                            </td>
                        </tr>

                        <tr>
                            <td style="text-align: center;">02</td>
                            <td>{{ __('Total Agreement Value (including interest & charges)') }}</td>
                            <td style="text-align: right;">{{ number_format($totalAgreementAmount, 2) }}</td>
                        </tr>
                        <tr>
                            <td style="text-align: center;">03</td>
                            <td>{{ __('Advance Paid at Purchase (ডাউন পেমেন্ট)') }}</td>
                            <td style="text-align: right;">{{ number_format($installment->advance_pay, 2) }}</td>
                        </tr>
                        <tr>
                            <td style="text-align: center;">04</td>
                            <td>{{ __('Total Paid To Date (সর্বমোট পরিশোধিত)') }}</td>
                            <td style="text-align: right; font-weight: bold;">{{ number_format($totalPaidSoFar, 2) }}</td>
                        </tr>
                        <tr>
                            <td style="text-align: center;">05</td>
                            <td>
                                <strong>{{ __('Remaining Balance Outstanding (অবশিষ্ট বকেয়া)') }}</strong>
                                <br><small style="color: #444;">{{ $remainingInstallmentsCount }} {{ __('pending installment(s) remaining') }}</small>
                            </td>
                            <td style="text-align: right; font-weight: bold; font-size: 13.5px;">
                                {{ number_format($remainingDue, 2) }}
                            </td>
                        </tr>
                        @if($nextSchedule)
                        <tr style="background-color: #fafafa;">
                            <td style="text-align: center;">06</td>
                            <td>
                                <strong>{{ __('Next Installment (#:no) Due Date (পরবর্তী কিস্তির তারিখ)', ['no' => $nextSchedule->installment_no]) }}</strong>
                                <br><small style="color: #444;">{{ date('d M, Y', strtotime($nextSchedule->due_date)) }}</small>
                            </td>
                            <td style="text-align: right; font-weight: bold;">
                                {{ number_format($nextSchedule->amount, 2) }}
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>

                <!-- Note / Remarks Box (if available) -->
                @if(!empty($schedule->note))
                <div class="note-box">
                    <strong>{{ __('Note / Remarks') }}:</strong> {{ $schedule->note }}
                </div>
                @endif

                <!-- Items Purchased Summary Table (if items exist) -->
                @if($invoice && $invoice->invoiceItems && $invoice->invoiceItems->count() > 0)
                <table class="table-classic mb-2">
                    <thead>
                        <tr>
                            <th colspan="3" style="text-align: left;">
                                {{ __('Purchased Products / Services on this Agreement (পণ্য বিবরণ)') }}
                            </th>
                        </tr>
                        <tr style="font-size: 11px;">
                            <th style="width: 7%; text-align: center;">#</th>
                            <th style="text-align: left;">{{ __('Item Name') }}</th>
                            <th style="width: 20%; text-align: center;">{{ __('Qty') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->invoiceItems as $item)
                        <tr style="font-size: 11.5px;">
                            <td style="text-align: center;">{{ $loop->iteration }}</td>
                            <td>{{ $item->product->name ?? 'Product' }}</td>
                            <td style="text-align: center;">{{ $item->main_qty }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif

                <!-- Signatures -->
                <div class="signature-container">
                    <div class="sign-block">
                        <div class="sign-line"></div>
                        <div class="sign-title">{{ __('Customer Signature') }}</div>
                        <div class="sign-sub">({{ __('গ্রাহকের স্বাক্ষর') }})</div>
                    </div>
                    <div class="sign-block">
                        <div class="sign-line"></div>
                        <div class="sign-title">{{ __('Prepared / Received By') }}</div>
                        <div class="sign-sub">({{ __('আদায়কারীর স্বাক্ষর') }})</div>
                    </div>
                    <div class="sign-block">
                        <div class="sign-line"></div>
                        <div class="sign-title">{{ __('Authorized Signature') }}</div>
                        <div class="sign-sub">({{ __('কর্তৃপক্ষের স্বাক্ষর') }})</div>
                    </div>
                </div>

                <div class="footer-note">
                    {{ __('This is a computer generated money receipt. Thank you for your business!') }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        function printReceiptArea() {
            window.print();
        }

        $(document).on('keydown', function(e) {
            if (e.key === 'F8') {
                e.preventDefault();
                printReceiptArea();
            } else if (e.key === 'Escape') {
                window.location.href = "{{ route('installments.show', $installment->id) }}";
            }
        });

        @if(env('APP_AUTO_PRINT') == 'yes')
        $(document).ready(function() {
            setTimeout(function() {
                window.print();
            }, 500);
        });
        @endif
    </script>
@endpush

