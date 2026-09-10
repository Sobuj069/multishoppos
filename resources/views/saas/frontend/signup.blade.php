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

            <form action="{{ route('saas.signup.process') }}" method="POST">
                @csrf
                <div class="form-group mb-3">
                    <label class="font-weight-bold">{{ __('Business / Shop Name') }} <span class="text-danger">*</span></label>
                    <input type="text" name="company_name" class="form-control" required placeholder="e.g. Dhaka Fashion House" value="{{ old('company_name') }}">
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">{{ __('Subdomain Web Address') }} <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="text" name="domain_slug" class="form-control" required placeholder="yourbrand" value="{{ old('domain_slug') }}">
                        <div class="input-group-append">
                            <span class="input-group-text">.{{ parse_url(config('app.url'), PHP_URL_HOST) ?? 'multipos.com' }}</span>
                        </div>
                    </div>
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
</body>
</html>