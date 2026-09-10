@extends('backend.layouts.master')
@section('page-title', __('SaaS Subscription Plans'))

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap" style="gap: 12px;">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #872c00;"><i class="fas fa-cubes mr-1"></i> {{ __('SaaS Pricing Plans & Feature Tiers') }}</h4>
            <p class="text-muted small mb-0">{{ __('Define branch limits, product quotas, e-commerce access, and billing rates') }}</p>
        </div>
        <div>
            <a href="{{ route('saas.plans.create') }}" class="btn btn-sm text-white font-weight-bold px-3" style="background: #872c00; border-radius: 8px;">
                <i class="fas fa-plus mr-1"></i> {{ __('Create New Plan') }}
            </a>
        </div>
    </div>

    <div class="row">
        @foreach($plans as $plan)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card border-0 shadow-sm rounded-lg h-100 position-relative {{ $plan->is_featured ? 'border-primary' : '' }}" style="{{ $plan->is_featured ? 'border: 2px solid #872c00 !important;' : '' }}">
                @if($plan->is_featured)
                    <span class="badge badge-warning position-absolute px-3 py-1 font-weight-bold" style="top: -10px; right: 15px; border-radius: 20px;">
                        ★ {{ __('POPULAR') }}
                    </span>
                @endif
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="font-weight-bold mb-0">{{ $plan->name }}</h5>
                            <span class="badge badge-light border">{{ $plan->tenants_count }} {{ __('Subscribers') }}</span>
                        </div>
                        <p class="text-muted small mb-3">{{ $plan->description }}</p>
                        
                        <div class="mb-4">
                            <span class="h3 font-weight-bold" style="color: #872c00;">৳ {{ number_format($plan->price_monthly, 0) }}</span>
                            <span class="text-muted">/ month</span>
                            <div class="small text-muted">or ৳ {{ number_format($plan->price_yearly, 0) }} / year</div>
                        </div>

                        <hr>

                        <div class="plan-feature-list" style="font-size: 0.85rem; line-height: 2;">
                            <div><i class="fas fa-check text-success mr-2"></i> <b>{{ $plan->max_branches == 0 ? 'Unlimited' : $plan->max_branches }}</b> {{ __('Branches') }}</div>
                            <div><i class="fas fa-check text-success mr-2"></i> <b>{{ $plan->max_products == 0 ? 'Unlimited' : number_format($plan->max_products) }}</b> {{ __('Products') }}</div>
                            <div><i class="fas fa-check text-success mr-2"></i> <b>{{ $plan->max_invoices_per_month == 0 ? 'Unlimited' : number_format($plan->max_invoices_per_month) }}</b> {{ __('Invoices / Mo') }}</div>
                            <div><i class="fas {{ $plan->has_online_store ? 'fa-check text-success' : 'fa-times text-muted' }} mr-2"></i> {{ __('E-Commerce Online Store') }}</div>
                            <div><i class="fas {{ $plan->has_courier_booking ? 'fa-check text-success' : 'fa-times text-muted' }} mr-2"></i> {{ __('Courier API Booking (Steadfast/Pathao)') }}</div>
                            <div><i class="fas {{ $plan->has_crm ? 'fa-check text-success' : 'fa-times text-muted' }} mr-2"></i> {{ __('WhatsApp CRM & Retention') }}</div>
                            <div><i class="fas {{ $plan->has_custom_domain ? 'fa-check text-success' : 'fa-times text-muted' }} mr-2"></i> {{ __('Custom Domain SSL') }}</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top" style="gap: 8px;">
                        <a href="{{ route('saas.plans.edit', $plan->id) }}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-edit mr-1"></i> {{ __('Edit') }}</a>
                        <form action="{{ route('saas.plans.destroy', $plan->id) }}" method="POST" onsubmit="return confirm('Delete this plan?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection