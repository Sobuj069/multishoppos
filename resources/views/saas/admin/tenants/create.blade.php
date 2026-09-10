@extends('backend.layouts.master')
@section('page-title', __('Provision New SaaS Tenant'))

@section('content')
<div class="container-fluid py-3" style="max-width: 900px;">
    <div class="card border-0 shadow-sm rounded-lg">
        <div class="card-header bg-white py-3">
            <h5 class="font-weight-bold mb-0" style="color: #872c00;">
                <i class="fas fa-plus-circle mr-1"></i> {{ __('Provision New Merchant Store') }}
            </h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('saas.tenants.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">{{ __('Company / Shop Name') }} <span class="text-danger">*</span></label>
                        <input type="text" name="company_name" class="form-control" required placeholder="e.g. Apex Footwear Ltd">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">{{ __('Merchant Owner Name') }} <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Tanvir Ahmed">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">{{ __('Merchant Email') }} <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required placeholder="merchant@brand.com">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">{{ __('Mobile Number') }}</label>
                        <input type="text" name="phone" class="form-control" placeholder="017xxxxxxxx">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">{{ __('Subdomain Identifier') }} <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" name="domain_slug" class="form-control" required placeholder="shopname">
                            <div class="input-group-append">
                                <span class="input-group-text">.{{ parse_url(config('app.url'), PHP_URL_HOST) ?? 'yourdomain.com' }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">{{ __('Custom Domain (Optional)') }}</label>
                        <input type="text" name="custom_domain" class="form-control" placeholder="e.g. pos.apex.com">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">{{ __('Subscription Plan') }} <span class="text-danger">*</span></label>
                        <select name="plan_id" class="form-control" required>
                            @foreach($plans as $plan)
                                <option value="{{ $plan->id }}">{{ $plan->name }} (৳{{ number_format($plan->price_monthly) }}/mo)</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">{{ __('Initial Account Status') }} <span class="text-danger">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="active">{{ __('Active (1-Month Paid)') }}</option>
                            <option value="trial">{{ __('14-Day Free Trial') }}</option>
                            <option value="suspended">{{ __('Suspended') }}</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4" style="gap: 10px;">
                    <a href="{{ route('saas.tenants.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
                    <button type="submit" class="btn btn-primary px-4" style="background: #872c00; border-color: #872c00;">{{ __('Provision Merchant Account') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection