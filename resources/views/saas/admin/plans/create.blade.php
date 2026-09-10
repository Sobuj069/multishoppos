@extends('backend.layouts.master')
@section('page-title', __('Create Subscription Plan'))

@section('content')
<div class="container-fluid py-3" style="max-width: 850px;">
    <div class="card border-0 shadow-sm rounded-lg">
        <div class="card-header bg-white py-3">
            <h5 class="font-weight-bold mb-0" style="color: #872c00;">
                <i class="fas fa-plus-circle mr-1"></i> {{ __('Create New SaaS Subscription Plan') }}
            </h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('saas.plans.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="font-weight-bold">{{ __('Plan Name') }} <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Starter Plan">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold">{{ __('Monthly Price (৳)') }} <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="price_monthly" class="form-control" required placeholder="999">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold">{{ __('Yearly Price (৳)') }} <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="price_yearly" class="form-control" required placeholder="9990">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="font-weight-bold">{{ __('Plan Description') }}</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Brief summary of what is included..."></textarea>
                </div>

                <h6 class="font-weight-bold text-muted border-bottom pb-2 my-3">{{ __('Resource Quotas (0 = Unlimited)') }}</h6>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold small">{{ __('Max Branches') }}</label>
                        <input type="number" name="max_branches" class="form-control" value="1" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold small">{{ __('Max Product SKUs') }}</label>
                        <input type="number" name="max_products" class="form-control" value="300" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold small">{{ __('Max Invoices / Mo') }}</label>
                        <input type="number" name="max_invoices_per_month" class="form-control" value="500" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="font-weight-bold small">{{ __('Max Staff Users') }}</label>
                        <input type="number" name="max_users" class="form-control" value="3" required>
                    </div>
                </div>

                <h6 class="font-weight-bold text-muted border-bottom pb-2 my-3">{{ __('Feature Gates') }}</h6>
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <label class="d-flex align-items-center cursor-pointer">
                            <input type="checkbox" name="has_online_store" value="1" class="mr-2"> {{ __('E-Commerce Online Store') }}
                        </label>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="d-flex align-items-center cursor-pointer">
                            <input type="checkbox" name="has_courier_booking" value="1" class="mr-2"> {{ __('Courier Integration (Steadfast)') }}
                        </label>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="d-flex align-items-center cursor-pointer">
                            <input type="checkbox" name="has_crm" value="1" class="mr-2"> {{ __('WhatsApp CRM & Retention') }}
                        </label>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="d-flex align-items-center cursor-pointer">
                            <input type="checkbox" name="has_fraud_check" value="1" class="mr-2"> {{ __('Customer Fraud Detection') }}
                        </label>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="d-flex align-items-center cursor-pointer">
                            <input type="checkbox" name="has_custom_domain" value="1" class="mr-2"> {{ __('Custom Domain Mapping') }}
                        </label>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="d-flex align-items-center cursor-pointer">
                            <input type="checkbox" name="is_featured" value="1" class="mr-2"> {{ __('Feature on Landing (Popular)') }}
                        </label>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="d-flex align-items-center cursor-pointer font-weight-bold text-success">
                            <input type="checkbox" name="is_active" value="1" class="mr-2" checked> {{ __('Active Plan (সক্রিয় প্যাকেজ)') }}
                        </label>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-4">
                        <label class="font-weight-bold small">{{ __('Display Order (প্রদর্শনের ক্রম)') }}</label>
                        <input type="number" name="sort_order" class="form-control" value="1">
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4" style="gap: 10px;">
                    <a href="{{ route('saas.plans.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
                    <button type="submit" class="btn btn-primary px-4" style="background: #872c00; border-color: #872c00;">{{ __('Save Plan') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection