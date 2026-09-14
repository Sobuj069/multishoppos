@extends('backend.layouts.master')
@section('page-title', __('SaaS SuperAdmin Command Center'))

@section('content')
<div class="container-fluid py-3">
    {{-- SaaS Top Header --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap" style="gap: 12px;">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #872c00;">
                <i class="fas fa-cloud mr-1"></i> {{ __('SaaS Platform Command Center') }}
            </h4>
            <p class="text-muted small mb-0">{{ __('Global merchant ecosystem, subscription revenue & tenant health monitor') }}</p>
        </div>
        <div class="d-flex align-items-center" style="gap: 8px;">
            <a href="{{ route('saas.product-importer.index') }}" class="btn btn-sm btn-warning font-weight-bold px-3 text-dark shadow-sm" style="border-radius: 8px;">
                <i class="fas fa-robot mr-1"></i> {{ __('AI Product Importer') }}
            </a>
            <a href="{{ route('saas.tenants.create') }}" class="btn btn-sm text-white font-weight-bold px-3" style="background: #872c00; border-radius: 8px;">
                <i class="fas fa-plus mr-1"></i> {{ __('New Tenant') }}
            </a>
            <a href="{{ route('saas.plans.index') }}" class="btn btn-sm btn-outline-secondary font-weight-bold px-3" style="border-radius: 8px;">
                <i class="fas fa-cubes mr-1"></i> {{ __('Manage Plans') }}
            </a>
            <a href="{{ route('saas.billing.index') }}" class="btn btn-sm btn-outline-success font-weight-bold px-3" style="border-radius: 8px;">
                <i class="fas fa-receipt mr-1"></i> {{ __('Billing Ledger') }}
            </a>
        </div>
    </div>

    {{-- SaaS Metrics Cards --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm rounded-lg p-3 h-100" style="border-left: 4px solid #872c00 !important;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted font-weight-bold small uppercase">{{ __('Total Merchants') }}</span>
                    <span class="p-2 rounded-circle bg-light text-primary"><i class="fas fa-store"></i></span>
                </div>
                <h3 class="font-weight-bold mb-0" style="color: #872c00;">{{ number_format($total_tenants) }}</h3>
                <span class="text-muted small mt-1"><i class="fas fa-check-circle text-success mr-1"></i> {{ $active_tenants }} Active Stores</span>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm rounded-lg p-3 h-100" style="border-left: 4px solid #10b981 !important;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted font-weight-bold small uppercase">{{ __('Monthly Recurring (MRR)') }}</span>
                    <span class="p-2 rounded-circle bg-light text-success"><i class="fas fa-bangladeshi-taka-sign"></i></span>
                </div>
                <h3 class="font-weight-bold mb-0 text-success">৳ {{ number_format($mrr, 2) }}</h3>
                <span class="text-muted small mt-1">{{ __('Estimated Monthly Subscription Run-Rate') }}</span>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm rounded-lg p-3 h-100" style="border-left: 4px solid #ff6b00 !important;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted font-weight-bold small uppercase">{{ __('Free Trials') }}</span>
                    <span class="p-2 rounded-circle bg-light text-warning"><i class="fas fa-stopwatch"></i></span>
                </div>
                <h3 class="font-weight-bold mb-0" style="color: #ff6b00;">{{ number_format($trial_tenants) }}</h3>
                <span class="text-muted small mt-1">{{ __('Active 14-day trial evaluations') }}</span>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-3">
            <div class="card border-0 shadow-sm rounded-lg p-3 h-100" style="border-left: 4px solid #3b82f6 !important;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted font-weight-bold small uppercase">{{ __('Total Revenue') }}</span>
                    <span class="p-2 rounded-circle bg-light text-info"><i class="fas fa-sack-dollar"></i></span>
                </div>
                <h3 class="font-weight-bold mb-0 text-info">৳ {{ number_format($total_revenue, 2) }}</h3>
                <span class="text-muted small mt-1">{{ __('Lifetime collected subscription payments') }}</span>
            </div>
        </div>
    </div>

    {{-- Recent Tenants & Active Plans --}}
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm rounded-lg">
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                    <h6 class="font-weight-bold mb-0"><i class="fas fa-users mr-1 text-warning"></i> {{ __('Recent Merchant Stores') }}</h6>
                    <a href="{{ route('saas.tenants.index') }}" class="small font-weight-bold text-primary">{{ __('View All Tenants') }} &rarr;</a>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>{{ __('Shop / Company') }}</th>
                                <th>{{ __('Subdomain') }}</th>
                                <th>{{ __('Plan') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Expiry') }}</th>
                                <th class="text-right">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_tenants as $tenant)
                            <tr>
                                <td>
                                    <div class="font-weight-bold">{{ $tenant->company_name }}</div>
                                    <small class="text-muted">{{ $tenant->name }} ({{ $tenant->phone ?? $tenant->email }})</small>
                                </td>
                                <td>
                                    <span class="badge badge-light border font-weight-bold">{{ $tenant->domain_slug }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-primary px-2 py-1">{{ $tenant->plan?->name ?? 'None' }}</span>
                                </td>
                                <td>
                                    @if($tenant->status === 'active')
                                        <span class="badge badge-success">{{ __('Active') }}</span>
                                    @elseif($tenant->status === 'trial')
                                        <span class="badge badge-warning">{{ __('Trial') }}</span>
                                    @elseif($tenant->status === 'suspended')
                                        <span class="badge badge-danger">{{ __('Suspended') }}</span>
                                    @else
                                        <span class="badge badge-secondary">{{ ucfirst($tenant->status) }}</span>
                                    @endif
                                </td>
                                <td class="small">
                                    {{ $tenant->status === 'trial' ? ($tenant->trial_ends_at?->format('d M Y') ?? 'N/A') : ($tenant->subscription_ends_at?->format('d M Y') ?? 'N/A') }}
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('saas.tenants.impersonate', $tenant->id) }}" class="btn btn-xs btn-outline-primary" title="{{ __('Login into Store Dashboard') }}">
                                        <i class="fas fa-right-to-bracket mr-1"></i> {{ __('Login') }}
                                    </a>
                                    <a href="{{ route('saas.tenants.edit', $tenant->id) }}" class="btn btn-xs btn-outline-secondary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">{{ __('No merchants registered yet.') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm rounded-lg mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="font-weight-bold mb-0"><i class="fas fa-cubes mr-1 text-primary"></i> {{ __('Subscription Tiers') }}</h6>
                </div>
                <div class="card-body p-3">
                    @foreach($plans as $plan)
                    <div class="p-3 mb-2 rounded border" style="background: #f8fafc;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="font-weight-bold mb-0">{{ $plan->name }}</h6>
                                <small class="text-muted">{{ $plan->tenants_count }} Active Stores</small>
                            </div>
                            <div class="text-right">
                                <span class="font-weight-bold text-success">৳ {{ number_format($plan->price_monthly, 0) }}/mo</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection