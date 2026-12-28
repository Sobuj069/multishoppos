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
                        @php
                            $currentHost = request()->getHost();
                            $hostParts = explode('.', $currentHost);
                            $rootDomain = (count($hostParts) > 2 && !filter_var($currentHost, FILTER_VALIDATE_IP) && $currentHost !== 'localhost')
                                ? implode('.', array_slice($hostParts, -2))
                                : $currentHost;
                        @endphp
                        <div class="input-group">
                            <input type="text" name="domain_slug" id="domain_slug" class="form-control" required value="{{ $tenant->domain_slug }}">
                            <div class="input-group-append">
                                <span class="input-group-text">.{{ $rootDomain }}</span>
                            </div>
                        </div>
                        <small class="text-muted">{{ __('Clean URL:') }} <strong><span id="slug-preview">{{ $tenant->domain_slug }}</span>.{{ $rootDomain }}</strong></small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label font-weight-bold">{{ __('Custom Domain (Optional)') }}</label>
                        <input type="text" name="custom_domain" id="custom_domain" class="form-control" value="{{ $tenant->custom_domain }}" placeholder="e.g. pos.apex.com">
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
                            <option value="cancelled" {{ $tenant->status === 'cancelled' ? 'selected' : '' }}>{{ __('Cancelled') }}</option>
                            <option value="expired" {{ $tenant->status === 'expired' ? 'selected' : '' }}>{{ __('Expired') }}</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label font-weight-bold">{{ __('Subscription Expiry Date') }}</label>
                        <input type="date" name="subscription_ends_at" class="form-control" value="{{ $tenant->subscription_ends_at?->format('Y-m-d') }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <div class="p-3 rounded border" style="background-color: #fff9f5; border-color: #ffe8db !important;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label font-weight-bold mb-0" style="color: #872c00;">
                                    <i class="fas fa-key mr-1"></i> {{ __('Merchant Admin Password (Reset / Change)') }}
                                </label>
                                @php
                                    $owner = $tenant->ownerUser();
                                @endphp
                                @if($owner)
                                    <span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> {{ __('Linked User:') }} {{ $owner->email }}</span>
                                @else
                                    <span class="badge badge-warning px-2 py-1"><i class="fas fa-exclamation-triangle mr-1"></i> {{ __('No User Linked Yet') }}</span>
                                @endif
                            </div>
                            <div class="input-group">
                                <input type="text" name="password" id="reset_password" class="form-control font-weight-bold" placeholder="{{ __('Type new password to change (leave blank to keep unchanged)...') }}" minlength="6" autocomplete="new-password">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" onclick="generateRandomPass()" title="Generate Random Password">
                                        <i class="fas fa-random"></i> {{ __('Generate') }}
                                    </button>
                                </div>
                            </div>
                            <small class="text-muted d-block mt-1">
                                {{ __('Entering a new password here will immediately update this merchant store\'s login password. If left blank, the existing password remains unchanged.') }}
                                @if(!$owner)
                                    <span class="text-danger font-weight-bold ml-1">{{ __('Saving will automatically create the admin login account for this merchant.') }}</span>
                                @endif
                            </small>
                        </div>
                    </div>
                </div>

                {{-- Website & Storefront CMS Permission (Temporarily Hidden) --}}
                @if(false)
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <div class="p-3 rounded border" style="background-color: #f0fdf4; border-color: #bbf7d0 !important;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label font-weight-bold mb-0 text-success">
                                    <i class="fas fa-globe mr-1"></i> {{ __('Website & Storefront CMS Permission (SuperAdmin Only)') }}
                                </label>
                                @if($tenant->hasWebsitePermission())
                                    <span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> {{ __('Allowed') }}</span>
                                @else
                                    <span class="badge badge-secondary px-2 py-1"><i class="fas fa-lock mr-1"></i> {{ __('Restricted') }}</span>
                                @endif
                            </div>
                            <div class="custom-control custom-switch mb-2">
                                <input type="checkbox" class="custom-control-input" id="tenant_website_permission" name="website_permission" value="1" {{ $tenant->hasWebsitePermission() ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="tenant_website_permission">
                                    {{ __('Allow this merchant to run their own isolated Website & Website Content CMS') }}
                                </label>
                            </div>
                            <small class="text-muted d-block">
                                {{ __('When enabled, this merchant gets their own isolated storefront, banners, SEO, analytics, orders & products at:') }}
                                <a href="{{ $tenant->storefront_url }}" target="_blank" class="font-weight-bold text-success">{{ $tenant->storefront_url }}</a>
                            </small>
                        </div>
                    </div>
                </div>
                @endif

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <div class="p-3 rounded border" style="background-color: #f8fafc; border-color: #e2e8f0 !important;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label font-weight-bold mb-0 text-primary">
                                    <i class="fas fa-shield-alt mr-1"></i> {{ __('SSLCommerz Gateway Permission (SuperAdmin Only)') }}
                                </label>
                                @if((int)($tenant->ssl_permission ?? 0) === 1)
                                    <span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> {{ __('Allowed') }}</span>
                                @else
                                    <span class="badge badge-secondary px-2 py-1"><i class="fas fa-ban mr-1"></i> {{ __('Restricted') }}</span>
                                @endif
                            </div>
                            <div class="custom-control custom-switch mb-2">
                                <input type="checkbox" class="custom-control-input" id="tenant_ssl_permission" name="ssl_permission" value="1" {{ (int)($tenant->ssl_permission ?? 0) === 1 ? 'checked' : '' }}>
                                <label class="custom-control-label font-weight-bold" for="tenant_ssl_permission">
                                    {{ __('Grant permission to accept bKash / Nagad / Cards via SSLCommerz') }}
                                </label>
                            </div>
                            <small class="text-muted d-block mb-3">
                                {{ __('Only merchants granted permission by SuperAdmin are allowed to use SSLCommerz. If unchecked, online payment is strictly blocked.') }}
                            </small>

                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <label class="form-label font-weight-bold small">{{ __('Custom Store ID (Optional)') }}</label>
                                    <input type="text" class="form-control form-control-sm" name="ssl_store_id" value="{{ $tenant->ssl_store_id }}" placeholder="{{ __('Leave blank to use default') }}">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label font-weight-bold small">{{ __('Custom Store Password (Optional)') }}</label>
                                    <input type="password" class="form-control form-control-sm" name="ssl_store_password" value="{{ $tenant->ssl_store_password }}" placeholder="{{ __('Leave blank to use default') }}">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label font-weight-bold small">{{ __('Gateway Mode') }}</label>
                                    <select class="form-control form-control-sm" name="ssl_mode">
                                        <option value="sandbox" {{ ($tenant->ssl_mode ?? 'sandbox') === 'sandbox' ? 'selected' : '' }}>Sandbox (Test Mode)</option>
                                        <option value="live" {{ ($tenant->ssl_mode ?? '') === 'live' ? 'selected' : '' }}>Live (Production)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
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
        var el = document.getElementById('reset_password');
        if (el) {
            el.value = pass;
            el.type = 'text';
        }
    }
</script>
@endsection