<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cloud POS & ERP Subscription Plans</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f8fafc; font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; color: #1e293b; }
        .hero-banner { background: linear-gradient(135deg, #872c00 0%, #1e1b18 100%); color: #ffffff; padding: 60px 0; text-align: center; }
        .pricing-card { background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; transition: transform 0.2s, box-shadow 0.2s; }
        .pricing-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.08); }
        .pricing-card.featured { border: 2px solid #872c00; }
        .btn-brand { background: #872c00; color: #ffffff; border-radius: 8px; font-weight: 700; padding: 10px 20px; }
        .btn-brand:hover { background: #9e3602; color: #ffffff; }
    </style>
</head>
<body>
    @include('backend.layouts.includes.preloader')
    <div class="hero-banner">
        <div class="container">
            <span class="badge badge-warning px-3 py-1 font-weight-bold mb-2">SM CLOUD SAAS PLATFORM</span>
            <h1 class="font-weight-bold display-5">Simple, Transparent Pricing for Growing Businesses</h1>
            <p class="lead opacity-9 mb-0">From single retail checkout counters to multi-branch omnichannel enterprises.</p>
        </div>
    </div>

    <div class="container my-5">
        <div class="row justify-content-center">
            @foreach($plans as $plan)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="pricing-card p-4 h-100 d-flex flex-column justify-content-between {{ $plan->is_featured ? 'featured' : '' }}">
                    <div>
                        @if($plan->is_featured)
                            <span class="badge badge-warning font-weight-bold px-2 py-1 mb-2">★ MOST POPULAR</span>
                        @endif
                        <h4 class="font-weight-bold">{{ $plan->name }}</h4>
                        <p class="text-muted small">{{ $plan->description }}</p>
                        
                        <div class="my-4">
                            <span class="display-4 font-weight-bold" style="color: #872c00;">৳{{ number_format($plan->price_monthly, 0) }}</span>
                            <span class="text-muted">/ mo</span>
                        </div>

                        <ul class="list-unstyled" style="font-size: 0.9rem; line-height: 2.2;">
                            <li><i class="fas fa-check text-success mr-2"></i> <b>{{ $plan->max_branches == 0 ? 'Unlimited' : $plan->max_branches }}</b> Branches / Outlets</li>
                            <li><i class="fas fa-check text-success mr-2"></i> <b>{{ $plan->max_products == 0 ? 'Unlimited' : number_format($plan->max_products) }}</b> Product SKUs</li>
                            <li><i class="fas fa-check text-success mr-2"></i> <b>{{ $plan->max_invoices_per_month == 0 ? 'Unlimited' : number_format($plan->max_invoices_per_month) }}</b> Invoices / Month</li>
                            <li><i class="fas {{ $plan->has_online_store ? 'fa-check text-success' : 'fa-times text-muted' }} mr-2"></i> E-Commerce Online Store</li>
                            <li><i class="fas {{ $plan->has_courier_booking ? 'fa-check text-success' : 'fa-times text-muted' }} mr-2"></i> Automated Courier Integration</li>
                            <li><i class="fas {{ $plan->has_crm ? 'fa-check text-success' : 'fa-times text-muted' }} mr-2"></i> WhatsApp CRM & Retention</li>
                        </ul>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('saas.signup', ['plan' => $plan->slug]) }}" class="btn btn-brand btn-block">
                            {{ __('Start 14-Day Free Trial') }} &rarr;
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</body>
</html>