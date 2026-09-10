@extends('backend.layouts.master')
@section('page-title', __('Edit Merchant Account'))

@section('content')
<div class="container-fluid py-3" style="max-width: 900px;">
    <div class="card border-0 shadow-sm rounded-lg">
        <div class="card-header bg-white py-3">
            <h5 class="font-weight-bold mb-0" style="color: #872c00;">
                <i class="fas fa-edit mr-1"></i> {{ __('Edit Merchant Store') }}: {{ $tenant->company_name }}
            </h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('saas.tenants.update', $tenant->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">{{ __('Company / Shop Name') }} <span class="text-danger">*</span></label>
                        <input type="text" name="company_name" class="form-control" required value="{{ $tenant->company_name }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">{{ __('Merchant Owner Name') }} <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required value="{{ $tenant->name }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">{{ __('Merchant Email') }} <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required value="{{ $tenant->email }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">{{ __('Mobile Number') }}</label>
                        <input type="text" name="phone" class="form-control" value="{{ $tenant->phone }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">{{ __('Subdomain Identifier') }} <span class="text-danger">*</span></label>
                        <input type="text" name="domain_slug" class="form-control" required value="{{ $tenant->domain_slug }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">{{ __('Custom Domain (Optional)') }}</label>
                        <input type="text" name="custom_domain" class="form-control" value="{{ $tenant->custom_domain }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label font-weight-bold">{{ __('Subscription Plan') }} <span class="text-danger">*</span></label>
                        <select name="plan_id" class="form-control" required>
                            @foreach($plans as $plan)
                                <option value="{{ $plan->id }}" {{ $tenant->plan_id == $plan->id ? 'selected' : '' }}>
                                    {{ $plan->name }} (৳{{ number_format($plan->price_monthly) }}/mo)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label font-weight-bold">{{ __('Account Status') }} <span class="text-danger">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="active" {{ $tenant->status === 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                            <option value="trial" {{ $tenant->status === 'trial' ? 'selected' : '' }}>{{ __('Trial') }}</option>
                            <option value="suspended" {{ $tenant->status === 'suspended' ? 'selected' : '' }}>{{ __('Suspended') }}</option>
                            <option value="expired" {{ $tenant->status === 'expired' ? 'selected' : '' }}>{{ __('Expired') }}</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label font-weight-bold">{{ __('Subscription Expiry Date') }}</label>
                        <input type="date" name="subscription_ends_at" class="form-control" value="{{ $tenant->subscription_ends_at?->format('Y-m-d') }}">
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4" style="gap: 10px;">
                    <a href="{{ route('saas.tenants.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
                    <button type="submit" class="btn btn-primary px-4" style="background: #872c00; border-color: #872c00;">{{ __('Update Merchant') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection