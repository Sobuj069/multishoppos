@extends('backend.layouts.master')
@section('page-title', __('SaaS Subscription Billing Ledger'))

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap: 12px;">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #872c00;"><i class="fas fa-receipt mr-1"></i> {{ __('SaaS Subscription Billing Ledger') }}</h4>
            <p class="text-muted small mb-0">{{ __('Audit all incoming merchant subscription payments & approve manual transfers') }}</p>
        </div>
        <div class="d-flex" style="gap: 10px;">
            <div class="badge badge-success p-2 font-weight-bold" style="font-size: 0.85rem;">
                {{ __('Total Collected:') }} ৳ {{ number_format($totalCollected, 2) }}
            </div>
        </div>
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
                        <th>{{ __('Gateway / TRX') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Date') }}</th>
                        <th class="text-right">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                    <tr>
                        <td>{{ $payment->id }}</td>
                        <td>
                            <div class="font-weight-bold">{{ $payment->tenant?->company_name ?? 'N/A' }}</div>
                            <small class="text-muted">{{ $payment->tenant?->name }}</small>
                        </td>
                        <td>
                            <span class="badge badge-primary">{{ $payment->subscription?->plan?->name ?? 'Plan' }}</span>
                            <small class="d-block text-muted">{{ ucfirst($payment->subscription?->billing_cycle ?? 'monthly') }}</small>
                        </td>
                        <td class="font-weight-bold text-success">
                            ৳ {{ number_format($payment->amount, 2) }}
                        </td>
                        <td>
                            <span class="badge badge-light border font-weight-bold">{{ strtoupper($payment->payment_method) }}</span>
                            @if($payment->gateway_trx_id)
                                <div class="small text-muted font-monospace">{{ $payment->gateway_trx_id }}</div>
                            @endif
                        </td>
                        <td>
                            @if($payment->status === 'success')
                                <span class="badge badge-success">{{ __('Paid') }}</span>
                            @elseif($payment->status === 'pending')
                                <span class="badge badge-warning">{{ __('Pending Approval') }}</span>
                            @else
                                <span class="badge badge-danger">{{ ucfirst($payment->status) }}</span>
                            @endif
                        </td>
                        <td class="small">{{ $payment->created_at->format('d M Y, h:i A') }}</td>
                        <td class="text-right">
                            @if($payment->status === 'pending')
                                <form action="{{ route('saas.billing.approve', $payment->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success font-weight-bold">
                                        <i class="fas fa-check mr-1"></i> {{ __('Approve') }}
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small"><i class="fas fa-check-double text-success"></i> Verified</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">{{ __('No subscription payment transactions recorded.') }}</td>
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