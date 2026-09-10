@extends('backend.layouts.master')
@section('page-title', __('SaaS Subscription Billing Ledger'))

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap: 12px;">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #872c00;"><i class="fas fa-receipt mr-1"></i> {{ __('SaaS Subscription Billing Ledger') }}</h4>
            <p class="text-muted small mb-0">{{ __('Audit all incoming merchant subscription payments & approve/reject manual transfers') }}</p>
        </div>
        <div class="d-flex" style="gap: 10px;">
            @if($pendingPayments > 0)
            <div class="badge badge-warning p-2 font-weight-bold" style="font-size: 0.85rem;">
                <i class="fas fa-clock mr-1"></i> {{ $pendingPayments }} {{ __('Pending Approval') }}
            </div>
            @endif
            <div class="badge badge-success p-2 font-weight-bold" style="font-size: 0.85rem;">
                {{ __('Total Collected:') }} ৳ {{ number_format($totalCollected, 2) }}
            </div>
        </div>
    </div>

    {{-- Filter Tabs --}}
    <div class="mb-3 d-flex flex-wrap" style="gap: 8px;">
        <a href="{{ route('saas.billing.index') }}" class="btn btn-sm {{ !request()->filled('status') ? 'btn-dark' : 'btn-outline-dark' }}">
            {{ __('All Payments') }} ({{ $payments->total() }})
        </a>
        <a href="{{ route('saas.billing.index', ['status' => 'pending']) }}" class="btn btn-sm {{ request('status') === 'pending' ? 'btn-warning text-dark font-weight-bold' : 'btn-outline-warning text-dark' }}">
            {{ __('Pending Approval') }} @if($pendingPayments > 0) <span class="badge badge-danger ml-1">{{ $pendingPayments }}</span> @endif
        </a>
        <a href="{{ route('saas.billing.index', ['status' => 'success']) }}" class="btn btn-sm {{ request('status') === 'success' ? 'btn-success' : 'btn-outline-success' }}">
            {{ __('Verified / Paid') }}
        </a>
        <a href="{{ route('saas.billing.index', ['status' => 'failed']) }}" class="btn btn-sm {{ request('status') === 'failed' ? 'btn-danger' : 'btn-outline-danger' }}">
            {{ __('Rejected / Failed') }}
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-lg">
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>{{ __('Merchant Store') }}</th>
                        <th>{{ __('Plan / Cycle') }}</th>
                        <th>{{ __('Amount') }}</th>
                        <th>{{ __('Gateway / TRX ID') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Date') }}</th>
                        <th class="text-right">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                    <tr class="{{ $payment->status === 'pending' ? 'table-warning' : '' }}">
                        <td>{{ $payment->id }}</td>
                        <td>
                            <div class="font-weight-bold">{{ $payment->tenant?->company_name ?? 'N/A' }}</div>
                            <small class="text-muted">{{ $payment->tenant?->name }} ({{ $payment->tenant?->phone ?? $payment->tenant?->email }})</small>
                        </td>
                        <td>
                            <span class="badge badge-primary">{{ $payment->subscription?->plan?->name ?? 'Plan' }}</span>
                            <small class="d-block text-muted">{{ ucfirst($payment->subscription?->billing_cycle ?? 'monthly') }}</small>
                        </td>
                        <td class="font-weight-bold text-success" style="font-size: 0.95rem;">
                            ৳ {{ number_format($payment->amount, 2) }}
                        </td>
                        <td>
                            <span class="badge badge-light border font-weight-bold text-uppercase">{{ $payment->payment_method }}</span>
                            @if($payment->sender_number)
                                <div class="small font-weight-bold text-primary mt-1" title="{{ __('Sender Mobile / Account') }}">
                                    <i class="fas fa-mobile-alt mr-1"></i> {{ $payment->sender_number }}
                                </div>
                            @endif
                            @if($payment->gateway_trx_id)
                                <div class="small font-weight-bold text-dark font-monospace mt-1" title="{{ __('Transaction ID') }}">
                                    <i class="fas fa-receipt mr-1 text-muted"></i> {{ $payment->gateway_trx_id }}
                                </div>
                            @endif
                        </td>
                        <td>
                            @if($payment->status === 'success')
                                <span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> {{ __('Paid') }}</span>
                            @elseif($payment->status === 'pending')
                                <span class="badge badge-warning px-2 py-1 text-dark font-weight-bold"><i class="fas fa-hourglass-half mr-1"></i> {{ __('Pending Approval') }}</span>
                            @else
                                <span class="badge badge-danger px-2 py-1"><i class="fas fa-times-circle mr-1"></i> {{ ucfirst($payment->status) }}</span>
                            @endif
                        </td>
                        <td class="small">{{ $payment->created_at->format('d M Y, h:i A') }}</td>
                        <td class="text-right">
                            @if($payment->status === 'pending')
                                <div class="d-inline-flex" style="gap: 5px;">
                                    <form action="{{ route('saas.billing.approve', $payment->id) }}" method="POST" onsubmit="return confirm('Confirm that you have received this payment in your account?');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success font-weight-bold shadow-sm" title="{{ __('Verify & Activate Plan') }}">
                                            <i class="fas fa-check mr-1"></i> {{ __('Approve') }}
                                        </button>
                                    </form>
                                    <form action="{{ route('saas.billing.reject', $payment->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to reject this transaction?');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="{{ __('Reject') }}">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                </div>
                            @elseif($payment->status === 'success')
                                <span class="text-success small font-weight-bold"><i class="fas fa-check-double text-success"></i> Verified</span>
                            @else
                                <span class="text-danger small font-weight-bold"><i class="fas fa-ban text-danger"></i> Rejected</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">{{ __('No subscription payment transactions found.') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
        <div class="card-footer bg-white py-2">
            {{ $payments->links() }}
        </div>
        @endif
    </div>
</div>
@endsection