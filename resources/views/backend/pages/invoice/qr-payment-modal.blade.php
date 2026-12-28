@php
    $isSsl = is_ssl_enabled_for_branch($data->branch_id);
    $checkoutUrl = route('payment.sslcommerz.checkout', $data->unique_id ?: $data->id);
    $digitalReceiptUrl = route('receipt.digital', $data->unique_id ?: ($data->invoice_no ?: $data->id));
    $targetUrl = $isSsl ? $checkoutUrl : $digitalReceiptUrl;
    $custName = $data->customer?->name ?: __('Unknown Customer');
    $custPhone = $data->customer?->phone ?: '';
    $payable = (float)($data->total_due > 0 ? $data->total_due : $data->total_amount);
@endphp

<div class="modal fade" id="paymentQrModal-{{ $data->id }}" tabindex="-1" role="dialog" aria-labelledby="paymentQrModalLabel-{{ $data->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" style="max-width: 440px;" role="document">
        <div class="modal-content shadow-lg border-0" style="border-radius: 16px; overflow: hidden;">
            <!-- Header -->
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-bottom: 2px solid #e2136e; padding: 14px 18px;">
                <div class="d-flex align-items-center" style="gap: 10px;">
                    <div style="width: 38px; height: 38px; border-radius: 10px; background: rgba(226, 19, 110, 0.2); display: flex; align-items: center; justify-content: center; color: #f43f5e; font-size: 18px;">
                        <i class="feather icon-maximize-2"></i>
                    </div>
                    <div>
                        <h6 class="modal-title font-weight-bold text-white mb-0" id="paymentQrModalLabel-{{ $data->id }}" style="font-size: 15px;">
                            {{ __('Scan & Pay QR Code') }}
                        </h6>
                        <small class="text-light" style="font-size: 11px; opacity: 0.85;">
                            {{ $data->invoice_no }} &bull; {{ $custName }}
                        </small>
                    </div>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.9; text-shadow: none;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Body -->
            <div class="modal-body p-4 text-center" style="background: #f8fafc;">
                <!-- Amount Banner -->
                <div class="mb-3 p-2 rounded" style="background: #ffffff; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
                    <div class="text-muted small text-uppercase font-weight-bold" style="font-size: 10px; letter-spacing: 0.5px;">
                        {{ $data->total_due > 0 ? __('Payable Due Amount') : __('Invoice Grand Total') }}
                    </div>
                    <div class="font-weight-bold {{ $data->total_due > 0 ? 'text-danger' : 'text-success' }}" style="font-size: 24px; line-height: 1.2;">
                        ৳{{ number_format($payable, 2) }}
                    </div>
                    @if($data->total_due > 0 && (float)$data->total_paid > 0)
                        <div class="text-muted" style="font-size: 11px;">
                            {{ __('Total:') }} ৳{{ number_format($data->total_amount, 2) }} | {{ __('Paid:') }} ৳{{ number_format($data->total_paid, 2) }}
                        </div>
                    @endif
                </div>

                <!-- QR Frame -->
                <div class="qr-code-frame d-inline-block p-3 rounded shadow-sm" style="background: #ffffff; border: 2px solid #e2136e;">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data={{ urlencode($targetUrl) }}" 
                         alt="Payment QR" 
                         style="width: 190px; height: 190px; display: block; margin: 0 auto;" />
                    <div class="mt-2 font-weight-bold text-uppercase" style="font-size: 11px; color: #e2136e; letter-spacing: 0.4px;">
                        bKash • Nagad • Rocket • Cards
                    </div>
                </div>

                <div class="text-primary font-weight-bold mt-2 mb-0" style="font-size: 12px;">
                    <i class="feather icon-camera mr-1"></i> {{ __('ফোনের সাধারণ ক্যামেরা (Camera) দিয়ে স্ক্যান করুন') }}
                </div>
                <div class="text-muted small mb-1" style="font-size: 10.5px;">
                    {{ __('(বিকাশ অ্যাপের ভেতরের স্ক্যানার দিয়ে নয় — মোবাইল ক্যামেরা বা গুগল লেন্স দিয়ে স্ক্যান করুন)') }}
                </div>

                <!-- Action Button Group -->
                <div class="d-flex justify-content-center mt-3" style="gap: 8px; flex-wrap: wrap;">
                    <a href="{{ $targetUrl }}" target="_blank" class="btn btn-sm text-white font-weight-bold px-3" style="background: #e2136e; border-radius: 8px;">
                        <i class="feather icon-external-link mr-1"></i> {{ __('Open Checkout') }}
                    </a>
                    <a href="{{ route('invoice.print', ['id' => $data->id, 'design' => 'a4']) }}" target="_blank" class="btn btn-sm btn-outline-primary font-weight-bold px-3" style="border-radius: 8px;">
                        <i class="feather icon-file-text mr-1"></i> {{ __('A4 Invoice') }}
                    </a>
                    <button type="button" class="btn btn-sm btn-outline-secondary font-weight-bold px-3" style="border-radius: 8px;"
                            onclick="navigator.clipboard.writeText('{{ $targetUrl }}'); if(typeof toastr !== 'undefined'){ toastr.success('Payment Link copied!'); } else { alert('Payment Link copied!'); }">
                        <i class="feather icon-copy mr-1"></i> {{ __('Copy Link') }}
                    </button>
                    <button type="button" class="btn btn-sm btn-dark font-weight-bold px-3" style="border-radius: 8px;"
                            onclick="printQrSlip_{{ $data->id }}()">
                        <i class="feather icon-printer mr-1"></i> {{ __('Print QR Slip') }}
                    </button>
                </div>

                <!-- Hidden Mini Thermal Slip for Printing QR directly from modal -->
                <div id="qrPrintArea-{{ $data->id }}" style="display: none;">
                    <div style="font-family: monospace; text-align: center; width: 72mm; padding: 10px; margin: 0 auto; color: #000;">
                        <h3 style="margin: 0; font-size: 16px; font-weight: 900;">{{ get_setting('com_name') ?: config('app.name') }}</h3>
                        <div style="font-size: 11px; margin-top: 2px;">{{ get_setting('com_phone') }}</div>
                        <div style="border-top: 1px dashed #000; margin: 8px 0;"></div>
                        <div style="font-weight: 900; font-size: 13px;">⚡ SCAN TO PAY ⚡</div>
                        <div style="font-size: 11px; font-weight: bold;">bKash | Nagad | Cards</div>
                        <div style="margin: 8px auto;">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode($targetUrl) }}" 
                                 style="width: 150px; height: 150px; display: inline-block;" />
                        </div>
                        <div style="font-weight: 900; font-size: 12px;">Invoice: {{ $data->invoice_no }}</div>
                        <div style="font-size: 11px;">Customer: {{ $custName }}</div>
                        <div style="font-size: 14px; font-weight: 900; margin-top: 4px;">
                            {{ $data->total_due > 0 ? 'Due' : 'Payable' }}: ৳{{ number_format($payable, 2) }}
                        </div>
                        <div style="border-top: 1px dashed #000; margin: 8px 0;"></div>
                        <div style="font-size: 9.5px;">Thank you for shopping with us!</div>
                    </div>
                </div>

                <script>
                    function printQrSlip_{{ $data->id }}() {
                        let printContent = document.getElementById('qrPrintArea-{{ $data->id }}').innerHTML;
                        let win = window.open('', '', 'width=400,height=500');
                        win.document.write('<html><head><title>Print QR Slip</title>');
                        win.document.write('<style>@media print { @page { margin: 0; size: 80mm auto; } body { margin: 0; padding: 0; } }</style>');
                        win.document.write('</head><body>');
                        win.document.write(printContent);
                        win.document.write('</body></html>');
                        win.document.close();
                        win.focus();
                        setTimeout(function() {
                            win.print();
                            win.close();
                        }, 400);
                    }
                </script>
            </div>
            <div class="modal-footer p-2 bg-light border-top-0 d-flex justify-content-between">
                <span class="text-muted pl-2" style="font-size: 11px;">
                    <i class="feather icon-shield text-success mr-1"></i> {{ __('SSLCommerz Secured') }}
                </span>
                <button type="button" class="btn btn-sm btn-secondary font-weight-bold px-3" data-dismiss="modal">
                    {{ __('Close') }}
                </button>
            </div>
        </div>
    </div>
</div>
