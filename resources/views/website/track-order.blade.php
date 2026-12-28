@extends('website.layouts.tech')

@section('title', 'Track Your Order — ' . ($brand['company_name'] ?? 'SM Cloud IT'))

@section('content')
    <div class="max-w-3xl mx-auto px-3 sm:px-5 py-8">
        <div class="ryans-section-bar">
            <h1 class="ryans-section-tag">Track Your Order</h1>
        </div>

        <div class="bg-white rounded-md border border-neutral-200 p-5 sm:p-6">
            <p class="text-xs sm:text-sm text-neutral-600 mb-4">
                Enter your Order Reference (e.g. <strong>SMC-2026...</strong>) or the Mobile Number you used at checkout to check live order status.
            </p>
            <form action="{{ route('store.track') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5">
                <input
                    type="text"
                    name="order_number"
                    value="{{ $queryStr }}"
                    required
                    placeholder="Order Ref (SMC-...) or Phone Number"
                    class="flex-1 h-11 px-3.5 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]"
                >
                <button type="submit" class="h-11 px-6 rounded smc-btn-primary text-sm font-extrabold cursor-pointer">
                    Track Order
                </button>
            </form>

            @if($queryStr !== '')
                <div class="mt-6 pt-5 border-t border-neutral-200 space-y-4">
                    @forelse($orders as $ord)
                        @php
                            $statusLabels = [
                                'new'       => ['Received & Pending Verification', 'bg-emerald-100 text-[#0B1F13]'],
                                'contacted' => ['Confirmed & Processing', 'bg-amber-100 text-amber-800'],
                                'quoted'    => ['Dispatched / Ready for Delivery', 'bg-indigo-100 text-indigo-800'],
                                'closed'    => ['Delivered & Completed', 'bg-emerald-100 text-emerald-800'],
                            ];
                            $st = $statusLabels[$ord->status] ?? ['Processing', 'bg-neutral-100 text-neutral-700'];
                        @endphp
                        <div class="rounded border border-neutral-200 p-4 bg-neutral-50">
                            <div class="flex flex-wrap items-center justify-between gap-2 pb-2.5 border-b border-neutral-200">
                                <div>
                                    <h3 class="text-sm font-extrabold text-[#0B1F13]">{{ $ord->interest }}</h3>
                                    <p class="text-[11px] text-neutral-500">Placed on {{ $ord->created_at?->format('d M Y, h:i A') }} &bull; {{ $ord->name }}</p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-extrabold {{ $st[1] }}">{{ $st[0] }}</span>
                            </div>
                            @if($ord->estimated_capacity)
                                <p class="mt-2.5 text-xs font-bold text-neutral-900">Amount / Payment: {{ $ord->estimated_capacity }}</p>
                            @endif
                            <pre class="mt-2 text-xs text-neutral-700 whitespace-pre-wrap font-sans leading-relaxed bg-white p-3 rounded border border-neutral-200">{{ $ord->message }}</pre>
                        </div>
                    @empty
                        <div class="rounded border border-amber-200 bg-amber-50 p-4 text-xs text-amber-900">
                            No orders found matching <strong>&ldquo;{{ $queryStr }}&rdquo;</strong>. Please check your reference number or contact hotline <strong>{{ $contact['hotline'] ?? '01721-551970' }}</strong>.
                        </div>
                    @endforelse
                </div>
            @endif
        </div>
    </div>
@endsection
