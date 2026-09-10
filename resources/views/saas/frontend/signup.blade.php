<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Your Merchant Account - Cloud POS SaaS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f1f5f9; font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; }
        .signup-container { max-width: 650px; margin: 40px auto; }
        .signup-card { background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .btn-brand { background: #872c00; color: #ffffff; border-radius: 8px; font-weight: 700; padding: 12px; }
        .btn-brand:hover { background: #9e3602; color: #ffffff; }
    </style>
</head>
<body>
    @include('backend.layouts.includes.preloader')
    <div class="container signup-container">
        <div class="text-center mb-4">
            <h3 class="font-weight-bold" style="color: #872c00;"><i class="fas fa-cloud mr-1"></i> MultiShop POS Cloud</h3>
            <p class="text-muted">Start your 14-day free trial. No credit card required.</p>
        </div>

        <div class="signup-card p-4 p-md-5">
            @if(isset($errors) && $errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif

            @php
                $currentHost = request()->getHost();
                $hostParts = explode('.', $currentHost);
                if (count($hostParts) > 2 && !filter_var($currentHost, FILTER_VALIDATE_IP) && $currentHost !== 'localhost') {
                    $rootDomain = implode('.', array_slice($hostParts, -2));
                } else {
                    $rootDomain = $currentHost;
                }
            @endphp

            <form action="{{ route('saas.signup.process') }}" method="POST">
                @csrf
                <div class="form-group mb-3">
                    <label class="font-weight-bold">{{ __('Business / Shop Name') }} <span class="text-danger">*</span></label>
                    <input type="text" name="company_name" id="company_name" class="form-control" required placeholder="e.g. Dhaka Fashion House" value="{{ old('company_name') }}">
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">{{ __('Subdomain Web Address') }} <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="text" name="domain_slug" id="domain_slug" class="form-control" required placeholder="yourbrand" value="{{ old('domain_slug') }}">
                        <div class="input-group-append">
                            <span class="input-group-text">.{{ $rootDomain }}</span>
                        </div>
                    </div>
                    <small class="form-text text-muted mt-1">
                        {{ __('Your shop link:') }} <strong class="text-primary"><span id="slug-preview">{{ old('domain_slug') ?: 'yourbrand' }}</span>.{{ $rootDomain }}</strong>
                    </small>
                </div>

                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label class="font-weight-bold">{{ __('Owner Full Name') }} <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="John Doe" value="{{ old('name') }}">
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="font-weight-bold">{{ __('Mobile Number') }} <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" required placeholder="017xxxxxxxx" value="{{ old('phone') }}">
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">{{ __('Email Address') }} <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" required placeholder="owner@store.com" value="{{ old('email') }}">
                </div>

                <div class="row">
                    <div class="col-md-6 form-group mb-3">
                        <label class="font-weight-bold">{{ __('Password') }} <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" required placeholder="Min 6 characters">
                    </div>
                    <div class="col-md-6 form-group mb-3">
                        <label class="font-weight-bold">{{ __('Confirm Password') }} <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control" required placeholder="Re-type password">
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label class="font-weight-bold">{{ __('Choose Plan') }} <span class="text-danger">*</span></label>
                    <select name="plan_id" class="form-control font-weight-bold">
                        @foreach($plans as $p)
                            <option value="{{ $p->id }}" {{ (isset($selectedPlan) && $selectedPlan->id === $p->id) ? 'selected' : '' }}>
                                {{ $p->name }} — ৳{{ number_format($p->price_monthly) }}/mo
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-brand btn-block">{{ __('Create My Store Account (14-Day Free Trial)') }}</button>
            </form>
        </div>
    </div>

    <script>
        (function() {
            var companyInput = document.getElementById('company_name');
            var slugInput = document.getElementById('domain_slug');
            var slugPreview = document.getElementById('slug-preview');
            var rootDomain = '{{ $rootDomain }}';
            var userManuallyEditedSlug = false;

            function cleanSlug(val) {
                if (!val) return '';
                val = val.trim().toLowerCase();
                // Strip http://, https://, //
                val = val.replace(/^https?:\/\//i, '').replace(/^\/\/+/, '');
                // Strip path or port
                val = val.split('/')[0].split(':')[0];
                // If user pasted a full domain ending with rootDomain, strip rootDomain
                if (val.endsWith('.' + rootDomain)) {
                    val = val.slice(0, -(rootDomain.length + 1));
                } else if (val.indexOf('.') !== -1) {
                    val = val.split('.')[0];
                }
                // Convert non-alphanumeric to dash
                val = val.replace(/[^a-z0-9-_]/g, '-').replace(/-+/g, '-').replace(/^-|-$/g, '');
                return val;
            }

            function updatePreview(slug) {
                if (slugPreview) {
                    slugPreview.textContent = slug || 'yourbrand';
                }
            }

            if (slugInput) {
                slugInput.addEventListener('input', function() {
                    userManuallyEditedSlug = true;
                    var cleaned = cleanSlug(slugInput.value);
                    updatePreview(cleaned);
                });

                slugInput.addEventListener('blur', function() {
                    var cleaned = cleanSlug(slugInput.value);
                    slugInput.value = cleaned;
                    updatePreview(cleaned);
                });

                slugInput.addEventListener('paste', function(e) {
                    userManuallyEditedSlug = true;
                    setTimeout(function() {
                        var cleaned = cleanSlug(slugInput.value);
                        slugInput.value = cleaned;
                        updatePreview(cleaned);
                    }, 50);
                });
            }

            if (companyInput && slugInput) {
                companyInput.addEventListener('input', function() {
                    if (!userManuallyEditedSlug || !slugInput.value) {
                        var generated = cleanSlug(companyInput.value);
                        slugInput.value = generated;
                        updatePreview(generated);
                    }
                });
            }
        })();
    </script>
</body>
</html>