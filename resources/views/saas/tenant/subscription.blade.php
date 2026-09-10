@extends('backend.layouts.master')
@section('page-title', __('My SaaS Subscription'))

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap" style="gap: 12px;">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #872c00;"><i class="fas fa-shield-halved mr-1"></i> {{ __('Subscription & Plan Quotas') }}</h4>
            <p class="text-muted small mb-0">{{ __('Manage your cloud subscription, track resource usage quotas, and upgrade your tier') }}</p>
        </div>
        <div>
            <button type="button" class="btn btn-sm text-white font-weight-bold px-3" style="background: #872c00; border-radius: 8px;" data-toggle="modal" data-target="#upgradePlanModal">
                <i class="fas fa-arrow-up-right-dots mr-1"></i> {{ __('Upgrade Plan') }}
            </button>
        </div>
    </div>

    {{-- Subscription Banner --}}
    <div class="card border-0 shadow-sm rounded-lg mb-4 text-white p-4" style="background: linear-gradient(135deg, #872c00 0%, #ff6b00 100%);">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge badge-light text-dark font-weight-bold px-3 py-1 mb-2">
                    {{ $tenant?->status === 'trial' ? '14-DAY TRIAL PLAN' : 'ACTIVE SUBSCRIPTION' }}
                </span>
                <h3 class="font-weight-bold mb-1">{{ $plan?->name ?? 'Default Starter' }}</h3>
                <p class="mb-0 opacity-9">
                    {{ __('Your plan renewal date:') }} <b>{{ $tenant?->status === 'trial' ? ($tenant?->trial_ends_at?->format('d M Y') ?? 'N/A') : ($tenant?->subscription_ends_at?->format('d M Y') ?? 'N/A') }}</b>
                </p>
            </div>
            <div class="col-md-4 text-md-right mt-3 mt-md-0">
                <button type="button" class="btn btn-light text-dark font-weight-bold px-4 py-2" data-toggle="modal" data-target="#upgradePlanModal" style="border-radius: 8px;">
                    <i class="fas fa-crown mr-1 text-warning"></i> {{ __('Change / Upgrade') }}
                </button>
            </div>
        </div>
    </div>

    {{-- Quota Usage Bars --}}
    <div class="card border-0 shadow-sm rounded-lg mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="font-weight-bold mb-0"><i class="fas fa-chart-pie mr-1 text-warning"></i> {{ __('Live Resource Consumption vs Plan Limits') }}</h6>
        </div>
        <div class="card-body p-4">
            <div class="row">
                {{-- Branches Quota --}}
                <div class="col-md-4 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1 font-weight-bold small">
                        <span><i class="fas fa-code-branch mr-1 text-info"></i> {{ __('Branches Used') }}</span>
                        <span>{{ $branch_count }} / {{ $plan?->max_branches == 0 ? 'Unlimited' : $plan?->max_branches }}</span>
                    </div>
                    @php 
                        $branchMax = $plan?->max_branches ?: 10;
                        $branchPct = min(100, round(($branch_count / $branchMax) * 100));
                    @endphp
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-info" style="width: {{ $branchPct }}%"></div>
                    </div>
                </div>

                {{-- Products Quota --}}
                <div class="col-md-4 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1 font-weight-bold small">
                        <span><i class="fas fa-boxes-stacked mr-1 text-success"></i> {{ __('Product Catalog') }}</span>
                        <span>{{ $product_count }} / {{ $plan?->max_products == 0 ? 'Unlimited' : number_format($plan?->max_products) }}</span>
                    </div>
                    @php 
                        $prodMax = $plan?->max_products ?: 1000;
                        $prodPct = min(100, round(($product_count / $prodMax) * 100));
                    @endphp
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success" style="width: {{ $prodPct }}%"></div>
                    </div>
                </div>

                {{-- Monthly Invoices Quota --}}
                <div class="col-md-4 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1 font-weight-bold small">
                        <span><i class="fas fa-file-invoice mr-1 text-primary"></i> {{ __('Invoices This Month') }}</span>
                        <span>{{ $invoice_month_count }} / {{ $plan?->max_invoices_per_month == 0 ? 'Unlimited' : number_format($plan?->max_invoices_per_month) }}</span>
                    </div>
                    @php 
                        $invMax = $plan?->max_invoices_per_month ?: 500;
                        $invPct = min(100, round(($invoice_month_count / $invMax) * 100));
                    @endphp
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-primary" style="width: {{ $invPct }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Upgrade Modal --}}
<div class="modal fade" id="upgradePlanModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title font-weight-bold" style="color: #872c00;"><i class="fas fa-crown mr-1 text-warning"></i> {{ __('Upgrade Subscription Tier') }}</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form action="{{ route('saas.tenant.subscription.upgrade') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row">
                        @foreach($plans as $p)
                        <div class="col-md-4 mb-3">
                            <label class="card h-100 border p-3 rounded-lg text-center cursor-pointer mb-0" style="cursor: pointer;">
                                <input type="radio" name="plan_id" value="{{ $p->id }}" {{ $plan?->id === $p->id ? 'checked' : '' }} required>
                                <div class="font-weight-bold mt-2">{{ $p->name }}</div>
                                <div class="h5 font-weight-bold text-success my-2">৳ {{ number_format($p->price_monthly) }} <small class="text-muted">/mo</small></div>
                                <div class="small text-muted">{{ $p->max_branches == 0 ? 'Unlimited' : $p->max_branches }} Branches</div>
                                <div class="small text-muted">{{ $p->max_products == 0 ? 'Unlimited' : $p->max_products }} Products</div>
                            </label>
                        </div>
                        @endforeach
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold small">{{ __('Billing Cycle') }}</label>
                            <select name="billing_cycle" class="form-control">
                                <option value="monthly">{{ __('Monthly Billing') }}</option>
                                <option value="yearly">{{ __('Yearly Billing (Save 20%)') }}</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="font-weight-bold small">{{ __('Payment Method') }}</label>
                            <select name="payment_method" class="form-control">
                                <option value="bkash">{{ __('bKash Direct Payment') }}</option>
                                <option value="nagad">{{ __('Nagad') }}</option>
                                <option value="sslcommerz">{{ __('Credit/Debit Card / NetBanking') }}</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn text-white font-weight-bold px-4" style="background: #872c00;">{{ __('Confirm & Activate') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection