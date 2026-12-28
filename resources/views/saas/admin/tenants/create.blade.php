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
                        @php
                            $currentHost = request()->getHost();
                            $hostParts = explode('.', $currentHost);
                            $rootDomain = (count($hostParts) > 2 && !filter_var($currentHost, FILTER_VALIDATE_IP) && $currentHost !== 'localhost')
                                ? implode('.', array_slice($hostParts, -2))
                                : $currentHost;
                        @endphp
                        <div class="input-group">
                            <input type="text" name="domain_slug" id="domain_slug" class="form-control" required placeholder="shopname" value="{{ old('domain_slug') }}">
                            <div class="input-group-append">
                                <span class="input-group-text">.{{ $rootDomain }}</span>
                            </div>
                        </div>
                        <small class="text-muted">{{ __('Clean shop URL:') }} <strong><span id="slug-preview">{{ old('domain_slug', 'shopname') }}</span>.{{ $rootDomain }}</strong></small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">{{ __('Custom Domain (Optional)') }}</label>
                        <input type="text" name="custom_domain" id="custom_domain" class="form-control" placeholder="e.g. pos.apex.com" value="{{ old('custom_domain') }}">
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

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">
                            <i class="fas fa-lock text-warning mr-1"></i> {{ __('Merchant Store Password') }} <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="text" name="password" id="merchant_password" class="form-control font-weight-bold" required placeholder="{{ __('e.g. 12345678') }}" value="{{ old('password', '12345678') }}" minlength="6">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" onclick="generateRandomPass()" title="Generate Random Password">
                                    <i class="fas fa-random"></i> {{ __('Generate') }}
                                </button>
                            </div>
                        </div>
                        <small class="text-muted">{{ __('Initial login password for this merchant. Default is ') }}<strong>12345678</strong></small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">{{ __('Initial Branch Name (Optional)') }}</label>
                        <input type="text" name="branch_name" class="form-control" placeholder="{{ __('e.g. Main Branch / Head Office') }}" value="{{ old('branch_name') }}">
                        <small class="text-muted">{{ __('Leave blank to use the Company Name.') }}</small>
                    </div>
                </div>

                {{-- Website & Storefront CMS Permission (Temporarily Hidden) --}}
                @if(false)
                <div class="row mt-2">
                    <div class="col-md-12 mb-3">
                        <div class="p-3 rounded border" style="background-color: #f0fdf4; border-color: #bbf7d0 !important;">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="create_website_permission" name="website_permission" value="1">
                                <label class="custom-control-label font-weight-bold text-success" for="create_website_permission">
                                    <i class="fas fa-globe mr-1"></i> {{ __('Grant Website & Storefront CMS Permission to this Merchant') }}
                                </label>
                            </div>
                            <small class="text-muted d-block mt-1">
                                {{ __('If unchecked, this merchant will NOT see the Website Content module or have a public storefront.') }}
                            </small>
                        </div>
                    </div>
                </div>
                @endif

                <div class="d-flex justify-content-end mt-4" style="gap: 10px;">
                    <a href="{{ route('saas.tenants.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
                    <button type="submit" class="btn btn-primary px-4" style="background: #872c00; border-color: #872c00;">{{ __('Provision Merchant Account') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function() {
        var slugInput = document.getElementById('domain_slug');
        var customInput = document.getElementById('custom_domain');
        var slugPreview = document.getElementById('slug-preview');
        var rootDomain = '{{ $rootDomain }}';

        function cleanSlug(val) {
            if (!val) return '';
            val = val.trim().toLowerCase();
            val = val.replace(/^https?:\/\//i, '').replace(/^\/\/+/, '');
            val = val.split('/')[0].split(':')[0];
            if (val.endsWith('.' + rootDomain)) {
                val = val.slice(0, -(rootDomain.length + 1));
            } else if (val.indexOf('.') !== -1) {
                val = val.split('.')[0];
            }
            return val.replace(/[^a-z0-9-_]/g, '-').replace(/-+/g, '-').replace(/^-|-$/g, '');
        }

        if (slugInput) {
            slugInput.addEventListener('input', function() {
                var cleaned = cleanSlug(slugInput.value);
                if (slugPreview) slugPreview.textContent = cleaned || 'shopname';
            });
            slugInput.addEventListener('blur', function() {
                slugInput.value = cleanSlug(slugInput.value);
                if (slugPreview) slugPreview.textContent = slugInput.value || 'shopname';
            });
        }

        if (customInput) {
            customInput.addEventListener('blur', function() {
                var val = customInput.value.trim().toLowerCase();
                val = val.replace(/^https?:\/\//i, '').replace(/^\/\/+/, '');
                val = val.split('/')[0].split(':')[0];
                customInput.value = val;
            });
        }
    })();

    function generateRandomPass() {
        var chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789!@#$';
        var pass = '';
        for (var i = 0; i < 10; i++) {
            pass += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        var el = document.getElementById('merchant_password');
        if (el) {
            el.value = pass;
            el.type = 'text';
        }
    }
</script>
@endsection