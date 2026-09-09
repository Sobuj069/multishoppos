@extends('backend.layouts.master')
@section('page-title', __('Call Center & Order Confirmation Pipeline'))

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-3 bg-white p-3 rounded-xl border border-slate-200 shadow-sm">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #872c00;">
                <i class="fas fa-headset mr-2"></i>{{ __('Integrated Order Confirmation & Telephony Pipeline') }}
            </h4>
            <p class="text-muted mb-0 font-12">{{ __('1-Click dialer, call disposition logging, and dynamic WhatsApp order confirmation.') }}</p>
        </div>
        <a href="{{ route('ecomdrive.callcenter.logs') }}" class="btn btn-sm btn-outline-dark">
            <i class="fas fa-list-alt mr-1"></i> {{ __('Agent Call Logs') }}
        </a>
    </div>

    <!-- Quick Status Cards -->
    <div class="row g-2 mb-3">
        <div class="col-md-3 col-6">
            <div class="p-3 bg-white rounded-xl border border-slate-200 shadow-sm">
                <span class="text-muted font-11 font-weight-bold uppercase">Pending Verification</span>
                <h4 class="font-weight-bold mb-0 text-primary">{{ $counts['pending'] }}</h4>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="p-3 bg-white rounded-xl border border-slate-200 shadow-sm">
                <span class="text-muted font-11 font-weight-bold uppercase">Call Later / Callback</span>
                <h4 class="font-weight-bold mb-0 text-warning">{{ $counts['callback'] }}</h4>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="p-3 bg-white rounded-xl border border-slate-200 shadow-sm">
                <span class="text-muted font-11 font-weight-bold uppercase">Confirmed & Ready</span>
                <h4 class="font-weight-bold mb-0 text-success">{{ $counts['confirmed'] }}</h4>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="p-3 bg-white rounded-xl border border-slate-200 shadow-sm">
                <span class="text-muted font-11 font-weight-bold uppercase">Fake / Rejected</span>
                <h4 class="font-weight-bold mb-0 text-danger">{{ $counts['fake'] }}</h4>
            </div>
        </div>
    </div>

    <!-- Orders Queue -->
    <div class="card border-0 shadow-sm rounded-xl bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                <thead style="background: #f8fafc; font-size: 11px; text-transform: uppercase;">
                    <tr>
                        <th>{{ __('Invoice #') }}</th>
                        <th>{{ __('Customer Name') }}</th>
                        <th>{{ __('Phone / Actions') }}</th>
                        <th>{{ __('Items Ordered') }}</th>
                        <th>{{ __('Amount') }}</th>
                        <th>{{ __('Order Status') }}</th>
                        <th>{{ __('Log Call') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $ord)
                    <tr>
                        <td class="font-weight-bold">
                            <a href="{{ route('invoice.show', $ord->id) }}" style="color: #872c00;">#{{ $ord->invoice_no }}</a>
                        </td>
                        <td>{{ $ord->customer?->name }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <a href="tel:{{ $ord->customer?->phone }}" class="btn btn-xs btn-outline-primary" title="Call Customer">
                                    <i class="fas fa-phone mr-1"></i> {{ $ord->customer?->phone }}
                                </a>
                                @php
                                    $waMsg = urlencode("Assalamu Alaikum " . ($ord->customer?->name ?: 'Sir') . ", your order #" . $ord->invoice_no . " of Tk " . number_format($ord->total_amount) . " is being processed. Please confirm your delivery address.");
                                    $waPhone = preg_replace('/[^0-9]/', '', (string)$ord->customer?->phone);
                                    if (str_starts_with($waPhone, '01')) $waPhone = '88' . $waPhone;
                                @endphp
                                <a href="https://wa.me/{{ $waPhone }}?text={{ $waMsg }}" target="_blank" class="btn btn-xs btn-outline-success" title="Send WhatsApp Confirmation">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            </div>
                        </td>
                        <td>
                            @if($ord->items)
                                @foreach($ord->items->take(2) as $it)
                                    <div class="font-12">• {{ $it->product?->name }} (x{{ $it->main_qty }})</div>
                                @endforeach
                            @endif
                        </td>
                        <td class="font-weight-bold text-emerald-600">Tk {{ number_format($ord->total_amount, 2) }}</td>
                        <td>
                            <span class="badge bg-slate-100 text-dark border font-11 px-2 py-1 uppercase">{{ $ord->order_status }}</span>
                        </td>
                        <td>
                            <button onclick="openCallModal({{ $ord->id }}, '{{ $ord->invoice_no }}', '{{ $ord->customer?->phone }}')" class="btn btn-xs text-white font-weight-bold" style="background: #872c00;">
                                <i class="fas fa-phone-alt mr-1"></i> Log Disposition
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">{{ __('No online orders in the verification queue.') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top">
            {{ $orders->links() }}
        </div>
    </div>
</div>

<!-- Modal Call Logger -->
<div class="modal fade" id="callLoggerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-xl border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-weight-bold" style="color: #872c00;">
                    <i class="fas fa-headset mr-1"></i> Log Call Outcome: <span id="modalInvoiceNo"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="modalInvoiceId">
                <div class="mb-2">
                    <label class="font-12 font-weight-bold">Call Status / Outcome</label>
                    <select id="modalCallStatus" class="form-select form-select-sm">
                        <option value="confirmed">✅ Confirmed (Ready for Delivery)</option>
                        <option value="callback">⏳ Call Back Later</option>
                        <option value="busy">📵 Busy / Line Engaged</option>
                        <option value="no_answer">🔇 No Answer / Ringing</option>
                        <option value="fake_order">🚨 Fake Order / Spam</option>
                        <option value="cancelled">❌ Cancelled by Customer</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="font-12 font-weight-bold">Call Duration (Seconds)</label>
                    <input type="number" id="modalCallDuration" value="30" class="form-control form-control-sm">
                </div>
                <div class="mb-3">
                    <label class="font-12 font-weight-bold">Call Note / Special Instructions</label>
                    <textarea id="modalCallNotes" class="form-control form-control-sm" rows="3" placeholder="Enter notes from customer call..."></textarea>
                </div>
                <button onclick="submitCallLog()" class="btn text-white font-weight-bold w-100" style="background: #872c00;">
                    <i class="fas fa-check-circle mr-1"></i> Save Disposition & Update Order
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let callModalInstance = null;
    function openCallModal(invId, invNo, phone) {
        document.getElementById('modalInvoiceId').value = invId;
        document.getElementById('modalInvoiceNo').innerText = '#' + invNo;
        if (!callModalInstance) {
            callModalInstance = new bootstrap.Modal(document.getElementById('callLoggerModal'));
        }
        callModalInstance.show();
    }

    function submitCallLog() {
        const invId = document.getElementById('modalInvoiceId').value;
        const status = document.getElementById('modalCallStatus').value;
        const duration = document.getElementById('modalCallDuration').value;
        const notes = document.getElementById('modalCallNotes').value;

        fetch('{{ route("ecomdrive.callcenter.log") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                invoice_id: invId,
                call_status: status,
                duration_seconds: duration,
                notes: notes
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert('Call logged successfully!');
                location.reload();
            } else {
                alert('Error saving call log.');
            }
        });
    }
</script>
@endsection