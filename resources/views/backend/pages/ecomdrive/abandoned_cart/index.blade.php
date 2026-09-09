@extends('backend.layouts.master')
@section('page-title', __('Abandoned Cart & Incomplete Checkout Recovery'))

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-3 bg-white p-3 rounded-xl border border-slate-200 shadow-sm">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #872c00;">
                <i class="fas fa-shopping-basket mr-2"></i>{{ __('Abandoned Cart & Checkout Drop-off Recovery') }}
            </h4>
            <p class="text-muted mb-0 font-12">{{ __('Real-time customer keystroke phone capture and 1-click WhatsApp recovery.') }}</p>
        </div>
        <div class="d-flex gap-3">
            <div class="bg-rose-50 border border-rose-200 p-2 rounded-xl text-center px-3">
                <span class="font-11 text-muted uppercase">Unrecovered Lost Value</span>
                <div class="font-weight-bold text-rose-600 font-14">Tk {{ number_format($totalLost, 2) }}</div>
            </div>
            <div class="bg-emerald-50 border border-emerald-200 p-2 rounded-xl text-center px-3">
                <span class="font-11 text-muted uppercase">Orders Recovered</span>
                <div class="font-weight-bold text-emerald-600 font-14">{{ $recoveredCount }} Orders</div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-xl bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                <thead style="background: #f8fafc; font-size: 11px; text-transform: uppercase;">
                    <tr>
                        <th>{{ __('Customer') }}</th>
                        <th>{{ __('Phone / Recovery') }}</th>
                        <th>{{ __('Location') }}</th>
                        <th>{{ __('Amount') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Captured At') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($carts as $cart)
                    <tr>
                        <td class="font-weight-bold">{{ $cart->customer_name ?: 'Guest Shopper' }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="font-mono font-weight-bold">{{ $cart->customer_phone }}</span>
                                @php
                                    $waMsg = urlencode("Hello " . ($cart->customer_name ?: 'Dear') . ", you left items in your shopping cart. Click here to complete your order with free delivery!");
                                    $waPhone = preg_replace('/[^0-9]/', '', (string)$cart->customer_phone);
                                    if (str_starts_with($waPhone, '01')) $waPhone = '88' . $waPhone;
                                @endphp
                                <a href="https://wa.me/{{ $waPhone }}?text={{ $waMsg }}" target="_blank" onclick="logRecovery({{ $cart->id }})" class="btn btn-xs btn-outline-success font-weight-bold">
                                    <i class="fab fa-whatsapp mr-1"></i> WhatsApp
                                </a>
                                <a href="tel:{{ $cart->customer_phone }}" class="btn btn-xs btn-outline-primary"><i class="fas fa-phone"></i></a>
                            </div>
                        </td>
                        <td>{{ $cart->district ?: 'N/A' }}</td>
                        <td class="font-weight-bold text-emerald-600">Tk {{ number_format($cart->total_amount, 2) }}</td>
                        <td>
                            <span class="badge {{ $cart->status === 'recovered' ? 'bg-success' : 'bg-warning text-dark' }} px-2 py-1 uppercase">
                                {{ $cart->status }}
                            </span>
                        </td>
                        <td class="text-muted font-11">{{ $cart->created_at->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">{{ __('No abandoned carts captured yet.') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top">
            {{ $carts->links() }}
        </div>
    </div>
</div>

<script>
    function logRecovery(cartId) {
        fetch('{{ url("ecomdrive/abandoned-cart") }}/' + cartId + '/log', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ action_type: 'whatsapp', message_sent: 'WhatsApp Recovery Message' })
        });
    }
</script>
@endsection