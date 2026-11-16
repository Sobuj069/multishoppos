@extends('backend.layouts.master')
@section('page-title', __('My SaaS Subscription'))

@section('content')
@php
    try {
        $dbPlans = \App\Models\SaasPlan::all();
        if ($dbPlans->isNotEmpty()) {
            if ($dbPlans->where('is_active', true)->isEmpty()) {
                \App\Models\SaasPlan::query()->update(['is_active' => true]);
                $plans = \App\Models\SaasPlan::orderBy('sort_order')->get();
            } else {
                $plans = $dbPlans->where('is_active', true)->sortBy('sort_order');
            }
        }
    } catch (\Throwable $e) {}

    if (!isset($plans) || $plans->isEmpty()) {
        try {
            $plans = \App\Models\SaasPlan::where('is_active', true)->orderBy('sort_order')->get();
            if ($plans->isEmpty()) {
                $plans = \App\Models\SaasPlan::orderBy('sort_order')->get();
            }
        } catch (\Throwable $e) {
            $plans = collect();
        }
    }
    if ($plans->isEmpty()) {
        $plans = collect([
            (object)[
                'id' => 1,
                'name' => 'Starter Plan',
                'price_monthly' => 999,
                'price_yearly' => 9990,
                'max_branches' => 1,
                'max_products' => 300,
                'max_invoices_per_month' => 600,
                'is_featured' => false
            ],
            (object)[
                'id' => 2,
                'name' => 'Growth Business',
                'price_monthly' => 2499,
                'price_yearly' => 24990,
                'max_branches' => 3,
                'max_products' => 2000,
                'max_invoices_per_month' => 0,
                'is_featured' => true
            ],
            (object)[
                'id' => 3,
                'name' => 'Enterprise Cloud',
                'price_monthly' => 4999,
                'price_yearly' => 49990,
                'max_branches' => 0,
                'max_products' => 0,
                'max_invoices_per_month' => 0,
                'is_featured' => false
            ]
        ]);
    }
@endphp
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap" style="gap: 12px;">
        <div>
            <h4 class="font-weight-bold mb-1" style="color: #872c00;"><i class="fas fa-shield-halved mr-1"></i> {{ __('Subscription & Plan Quotas') }}</h4>
            <p class="text-muted small mb-0">{{ __('Manage your cloud subscription, track resource usage quotas, and upgrade your tier') }}</p>
        </div>
        <div>
            <button type="button" class="btn btn-sm text-white font-weight-bold px-3" style="background: #872c00; border-radius: 8px;" data-toggle="modal" data-target="#upgradePlanModal">
                <i class="fas fa-arrow-up-right-dots mr-1"></i> {{ __('Upgrade Plan') }}
            </button>
        </div>
    </div>

    {{-- Subscription Banner --}}
    <div class="card border-0 shadow-sm rounded-lg mb-4 text-white p-4" style="background: linear-gradient(135deg, #872c00 0%, #ff6b00 100%);">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge badge-light text-dark font-weight-bold px-3 py-1 mb-2">
                    {{ $tenant?->status === 'trial' ? '14-DAY TRIAL PLAN' : 'ACTIVE SUBSCRIPTION' }}
                </span>
                <h3 class="font-weight-bold mb-1">{{ $plan?->name ?? 'Default Starter' }}</h3>
                <p class="mb-0 opacity-9">
                    {{ __('Your plan renewal date:') }} <b>{{ $tenant?->status === 'trial' ? ($tenant?->trial_ends_at?->format('d M Y') ?? 'N/A') : ($tenant?->subscription_ends_at?->format('d M Y') ?? 'N/A') }}</b>
                </p>
            </div>
            <div class="col-md-4 text-md-right mt-3 mt-md-0">
                <a href="https://wa.me/88017121551970?text={{ urlencode('Hello SuperAdmin, amar store ' . ($tenant?->company_name ?? 'POS') . ' er subscription niye kotha bolte chai.') }}" target="_blank" class="btn btn-success font-weight-bold px-3 py-2 mr-2" style="background: #25D366; border-color: #25D366; border-radius: 8px;">
                    <i class="fab fa-whatsapp mr-1"></i> WhatsApp
                </a>
                <button type="button" class="btn btn-light text-dark font-weight-bold px-4 py-2" data-toggle="modal" data-target="#upgradePlanModal" style="border-radius: 8px;">
                    <i class="fas fa-crown mr-1 text-warning"></i> {{ __('Change / Upgrade') }}
                </button>
            </div>
        </div>
    </div>

    {{-- Quota Usage Bars --}}
    <div class="card border-0 shadow-sm rounded-lg mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="font-weight-bold mb-0"><i class="fas fa-chart-pie mr-1 text-warning"></i> {{ __('Live Resource Consumption vs Plan Limits') }}</h6>
        </div>
        <div class="card-body p-4">
            <div class="row">
                {{-- Branches Quota --}}
                <div class="col-md-4 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1 font-weight-bold small">
                        <span><i class="fas fa-code-branch mr-1 text-info"></i> {{ __('Branches Used') }}</span>
                        <span>{{ $branch_count }} / {{ $plan?->max_branches == 0 ? 'Unlimited' : $plan?->max_branches }}</span>
                    </div>
                    @php 
                        $branchMax = $plan?->max_branches ?: 10;
                        $branchPct = min(100, round(($branch_count / $branchMax) * 100));
                    @endphp
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-info" style="width: {{ $branchPct }}%"></div>
                    </div>
                </div>

                {{-- Products Quota --}}
                <div class="col-md-4 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1 font-weight-bold small">
                        <span><i class="fas fa-boxes-stacked mr-1 text-success"></i> {{ __('Product Catalog') }}</span>
                        <span>{{ $product_count }} / {{ $plan?->max_products == 0 ? 'Unlimited' : number_format($plan?->max_products) }}</span>
                    </div>
                    @php 
                        $prodMax = $plan?->max_products ?: 1000;
                        $prodPct = min(100, round(($product_count / $prodMax) * 100));
                    @endphp
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success" style="width: {{ $prodPct }}%"></div>
                    </div>
                </div>

                {{-- Monthly Invoices Quota --}}
                <div class="col-md-4 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1 font-weight-bold small">
                        <span><i class="fas fa-file-invoice mr-1 text-primary"></i> {{ __('Invoices This Month') }}</span>
                        <span>{{ $invoice_month_count }} / {{ $plan?->max_invoices_per_month == 0 ? 'Unlimited' : number_format($plan?->max_invoices_per_month) }}</span>
                    </div>
                    @php 
                        $invMax = $plan?->max_invoices_per_month ?: 500;
                        $invPct = min(100, round(($invoice_month_count / $invMax) * 100));
                    @endphp
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-primary" style="width: {{ $invPct }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Subscription History & Payment Requests --}}
    <div class="card border-0 shadow-sm rounded-lg mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="font-weight-bold mb-0"><i class="fas fa-history mr-1 text-primary"></i> {{ __('Subscription & Payment History') }}</h6>
            <span class="badge badge-light text-muted small">{{ __('Recent requests') }}</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th>{{ __('Date') }}</th>
                            <th>{{ __('Subscription Plan') }}</th>
                            <th>{{ __('Billing Cycle') }}</th>
                            <th>{{ __('Amount') }}</th>
                            <th>{{ __('Method / Sender') }}</th>
                            <th>{{ __('TrxID') }}</th>
                            <th>{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subscriptions as $sub)
                        <tr>
                            <td class="small">{{ $sub->created_at->format('d M Y, h:i A') }}</td>
                            <td>
                                <span class="font-weight-bold text-dark">{{ $sub->plan?->name ?? 'Custom Plan' }}</span>
                                <div class="small text-muted">{{ $sub->invoice_no }}</div>
                            </td>
                            <td>
                                <span class="badge badge-light border">{{ ucfirst($sub->billing_cycle) }}</span>
                            </td>
                            <td class="font-weight-bold text-success">৳ {{ number_format($sub->amount, 2) }}</td>
                            <td>
                                <span class="badge badge-secondary text-uppercase">{{ $sub->payment_method }}</span>
                                @if($sub->sender_number)
                                    <div class="small text-primary font-weight-bold mt-1">
                                        <i class="fas fa-mobile-alt mr-1"></i> {{ $sub->sender_number }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="font-monospace small font-weight-bold text-dark">{{ $sub->transaction_id ?? 'N/A' }}</span>
                            </td>
                            <td>
                                @if($sub->payment_status === 'paid')
                                    <span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> {{ __('Active / Paid') }}</span>
                                @elseif($sub->payment_status === 'pending')
                                    <span class="badge badge-warning px-2 py-1 text-dark font-weight-bold" title="{{ __('SuperAdmin is verifying your transaction') }}">
                                        <i class="fas fa-hourglass-half mr-1"></i> {{ __('Pending Verification') }}
                                    </span>
                                @elseif($sub->payment_status === 'failed')
                                    <span class="badge badge-danger px-2 py-1"><i class="fas fa-times-circle mr-1"></i> {{ __('Failed / Rejected') }}</span>
                                @else
                                    <span class="badge badge-secondary px-2 py-1">{{ ucfirst($sub->payment_status) }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted small">
                                <i class="fas fa-receipt fa-2x mb-2 text-muted opacity-50 d-block"></i>
                                {{ __('No subscription payment requests yet. Click "Upgrade Plan" above to activate your plan.') }}
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modern Interactive Upgrade Modal --}}
<div class="modal fade" id="upgradePlanModal" tabindex="-1" role="dialog" aria-labelledby="upgradePlanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg rounded-lg overflow-hidden">
            
            {{-- Modal Header --}}
            <div class="modal-header text-white px-4 py-3" style="background: linear-gradient(135deg, #872c00 0%, #ff6b00 100%);">
                <div>
                    <h5 class="modal-title font-weight-bold text-white mb-0" id="upgradePlanModalLabel">
                        <i class="fas fa-crown mr-2 text-warning"></i> {{ __('Upgrade SaaS Subscription Tier') }}
                    </h5>
                    <small class="text-white-50">{{ __('Choose plan, select billing cycle, and submit your payment details for instant verification') }}</small>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.9;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="{{ route('saas.tenant.subscription.upgrade') }}" method="POST" id="subscriptionUpgradeForm">
                @csrf
                <div class="modal-body p-4">
                    
                    {{-- 1. Step: Select Plan --}}
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="font-weight-bold text-dark mb-0 text-uppercase small tracking-wide">
                            <span class="badge badge-dark mr-1">1</span> {{ __('Select Subscription Plan (কোন প্যাকেজটি নিতে চান)') }} <span class="text-danger">*</span>
                        </label>
                        <span class="small text-muted" id="selectedPlanLabel">Starter Plan</span>
                    </div>

                    <div class="row mb-3" id="planCardsContainer">
                        @foreach($plans as $index => $p)
                        @php
                            $isSelected = ($plan?->id === $p->id) || (!$plan && $loop->first);
                        @endphp
                        <div class="col-md-4 mb-3">
                            <div class="plan-card card h-100 border p-3 rounded-xl cursor-pointer text-left position-relative transition-all {{ $isSelected ? 'border-orange shadow-sm bg-orange-light' : '' }}" 
                                 onclick="selectPlanCard({{ $p->id }})"
                                 id="planCard_{{ $p->id }}"
                                 style="cursor: pointer; border-width: 2px !important; border-radius: 12px;">
                                
                                @if($p->is_featured)
                                    <span class="badge badge-warning text-dark font-weight-bold position-absolute" style="top: -10px; right: 12px; font-size: 10px; padding: 4px 8px; border-radius: 10px;">
                                        <i class="fas fa-fire mr-1"></i> POPULAR
                                    </span>
                                @endif

                                <div class="custom-control custom-radio mb-2">
                                    <input type="radio" 
                                           id="planRadio_{{ $p->id }}" 
                                           name="plan_id" 
                                           value="{{ $p->id }}" 
                                           class="custom-control-input plan-radio"
                                           data-name="{{ $p->name }}"
                                           data-monthly="{{ $p->price_monthly }}"
                                           data-yearly="{{ $p->price_yearly }}"
                                           data-branches="{{ $p->max_branches == 0 ? 'Unlimited' : $p->max_branches }}"
                                           data-products="{{ $p->max_products == 0 ? 'Unlimited' : number_format($p->max_products) }}"
                                           data-invoices="{{ $p->max_invoices_per_month == 0 ? 'Unlimited' : number_format($p->max_invoices_per_month) }}"
                                           {{ $isSelected ? 'checked' : '' }} 
                                           required 
                                           onchange="syncPlanSelection()">
                                    <label class="custom-control-label font-weight-bold text-dark" for="planRadio_{{ $p->id }}">
                                        {{ $p->name }}
                                    </label>
                                </div>

                                <div class="price-display my-2">
                                    <span class="h4 font-weight-bold text-success plan-price-val" id="priceDisplay_{{ $p->id }}">
                                        ৳ {{ number_format($p->price_monthly) }}
                                    </span>
                                    <small class="text-muted plan-cycle-label" id="cycleLabel_{{ $p->id }}">/ month</small>
                                </div>

                                <ul class="list-unstyled small text-muted mb-0 mt-2" style="font-size: 12px; line-height: 1.8;">
                                    <li><i class="fas fa-check text-success mr-1"></i> <b>{{ $p->max_branches == 0 ? 'Unlimited' : $p->max_branches }}</b> {{ __('Branches') }}</li>
                                    <li><i class="fas fa-check text-success mr-1"></i> <b>{{ $p->max_products == 0 ? 'Unlimited' : number_format($p->max_products) }}</b> {{ __('Products') }}</li>
                                    <li><i class="fas fa-check text-success mr-1"></i> <b>{{ $p->max_invoices_per_month == 0 ? 'Unlimited' : number_format($p->max_invoices_per_month) }}</b> {{ __('Invoices/mo') }}</li>
                                </ul>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- 2. Step: Plan Selection Dropdown, Billing Cycle & Payment Method --}}
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold text-dark small text-uppercase tracking-wide mb-1">
                                <span class="badge badge-dark mr-1">1</span> {{ __('Subscription Plan (প্যাকেজ)') }} <span class="text-danger">*</span>
                            </label>
                            <select name="plan_id" id="planSelectDropdown" class="form-control font-weight-bold" style="height: 44px; border-radius: 8px;" onchange="onPlanDropdownChange(this.value)">
                                @foreach($plans as $p)
                                    <option value="{{ $p->id }}" {{ ($plan?->id === $p->id || (!$plan && $loop->first)) ? 'selected' : '' }}>
                                        {{ $p->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold text-dark small text-uppercase tracking-wide mb-1">
                                <span class="badge badge-dark mr-1">2</span> {{ __('Billing Cycle (মেয়াদ)') }} <span class="text-danger">*</span>
                            </label>
                            <select name="billing_cycle" id="billingCycleSelect" class="form-control font-weight-bold" style="height: 44px; border-radius: 8px;" onchange="onBillingCycleChange(this.value)">
                                <option value="monthly" selected>{{ __('Monthly Billing (১ মাস মেয়াদ)') }}</option>
                                <option value="yearly">{{ __('Yearly Billing (১ বছর মেয়াদ - 20% ছাড়)') }}</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="font-weight-bold text-dark small text-uppercase tracking-wide mb-1">
                                <span class="badge badge-dark mr-1">3</span> {{ __('Payment Method (পেমেন্ট মাধ্যম)') }} <span class="text-danger">*</span>
                            </label>
                            <select name="payment_method" id="paymentMethodSelect" class="form-control font-weight-bold" style="height: 44px; border-radius: 8px;" onchange="syncPaymentMethod()">
                                <option value="bkash" data-number="01721551970" data-type="Personal / Send Money" data-color="#D12053" selected>bKash (বিকাশ Send Money)</option>
                                <option value="nagad" data-number="01721551970" data-type="Personal / Send Money" data-color="#F7941D">Nagad (নগদ Send Money)</option>
                                <option value="rocket" data-number="01721551970-8" data-type="Personal / Send Money" data-color="#8C3494">Rocket (রকেট Send Money)</option>
                                <option value="bank" data-number="City Bank (A/C: 1102938491001)" data-type="Bank Transfer" data-color="#1A365D">Bank Transfer (ব্যাংক ট্রান্সফার)</option>
                            </select>
                        </div>
                    </div>

                    {{-- 3. Step: Auto Calculated Summary & Payment Instructions Box --}}
                    <div class="card border-0 mb-4 rounded-lg overflow-hidden" style="background: #f8fafc; border: 1px solid #e2e8f0 !important;">
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center flex-wrap" style="background: #f1f5f9; gap: 8px;">
                            <div>
                                <span class="small font-weight-bold text-muted text-uppercase">{{ __('Total Payable Amount (মোট প্রদেয় টাকা):') }}</span>
                                <div class="d-flex align-items-baseline" style="gap: 8px;">
                                    <span class="h3 font-weight-bold text-success mb-0" id="autoPayableAmountText">৳ 999</span>
                                    <span class="badge badge-success" id="autoPlanBadge">Starter Plan - Monthly</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="small text-muted d-block">{{ __('Selected Subscription:') }}</span>
                                <span class="font-weight-bold text-dark" id="summaryPlanNameText">Starter Plan</span>
                                <span class="badge badge-light border ml-1" id="summaryCycleBadge">1 Month</span>
                            </div>
                        </div>

                        {{-- Dynamic Instructions --}}
                        <div class="p-3">
                            <div class="alert mb-0 border shadow-sm" style="background: #fffdf2; border-color: #fde68a !important; border-radius: 8px;">
                                <div class="d-flex align-items-center justify-content-between flex-wrap pb-2 mb-2 border-bottom" style="border-color: #fef3c7 !important; gap: 8px;">
                                    <div class="font-weight-bold text-dark d-flex align-items-center" style="font-size: 14px;">
                                        <span class="badge badge-warning text-dark p-1 mr-2" style="font-size: 11px;">
                                            <i class="fas fa-hand-holding-dollar mr-1"></i> পেমেন্ট নির্দেশিকা
                                        </span>
                                        <span><span id="instructionMethodName">bKash</span> পেমেন্ট ও লেনদেন করার নিয়ম:</span>
                                    </div>
                                    <div class="d-flex align-items-center" style="gap: 6px;">
                                        <a href="tel:01721551970" id="callNumberBtn" class="btn btn-sm btn-success font-weight-bold shadow-sm px-2 py-1" style="font-size: 12px;" title="কল দিয়ে নিশ্চিত হোন">
                                            <i class="fas fa-phone-alt mr-1"></i> কল করুন
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-dark font-weight-bold shadow-sm px-2 py-1" style="font-size: 12px;" onclick="copyReceivingNumber()">
                                            <i class="far fa-copy mr-1"></i> <span id="copyBtnText">Copy</span>
                                        </button>
                                    </div>
                                </div>

                                <div class="small text-dark" style="line-height: 1.8;">
                                    <div class="d-flex align-items-start mb-2" style="background: #fef2f2; padding: 6px 10px; border-radius: 6px; border: 1px dashed #fca5a5;">
                                        <i class="fas fa-phone-volume text-danger mt-1 mr-2" style="font-size: 15px;"></i>
                                        <div>
                                            <b class="text-danger">১. কল দিয়ে নম্বর নিশ্চিত হোন:</b> টাকা বা লেনদেন পাঠানোর পূর্বে অবশ্যই <b class="text-dark font-monospace mx-1 px-1 bg-white border rounded" style="font-size: 14px;" id="receivingNumberText">01721551970</b> (<span id="receivingAccountType">Personal / Send Money</span>) নম্বরে <u>কল দিয়ে নম্বরটি কনফার্ম (Confirm)</u> হয়ে নিন।
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-start mb-1">
                                        <i class="fas fa-arrow-circle-right text-primary mt-1 mr-2"></i>
                                        <div>
                                            <b>২. লেনদেন ও টাকা পাঠান (Send Money):</b> কল করে নম্বর নিশ্চিত হওয়ার পর আপনার <span id="instructionMethodNameText">bKash</span> অ্যাপ থেকে নির্ধারিত পরিমাণ <b class="text-success font-weight-bold" style="font-size: 14px;" id="instructionAmountText">৳ 999</b> Send Money করুন।
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-check-circle text-success mt-1 mr-2"></i>
                                        <div>
                                            <b>৩. পেমেন্ট তথ্য দিয়ে নিশ্চিত করুন:</b> টাকা পাঠানো সফল হলে নিচের ফর্মে <b>প্রেরক নম্বর (Sender Number)</b> ও <b>TrxID</b> লিখে কনফার্ম করুন।
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 4. Step: Sender Information (যে নম্বর থেকে টাকা পাঠানো হয়েছে) --}}
                    <div class="p-3 rounded-lg border mb-3" style="background: #ffffff; border-color: #cbd5e1 !important;">
                        <h6 class="font-weight-bold text-dark mb-3">
                            <span class="badge badge-dark mr-1">4</span> {{ __('Payment Verification Details (পেমেন্ট তথ্য প্রদান করুন)') }}
                        </h6>

                        <div class="row">
                            {{-- Sender Phone / Account Number --}}
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold text-dark small mb-1">
                                    {{ __('Sender Number (যে নম্বর থেকে টাকা পাঠিয়েছেন) *') }}
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light"><i class="fas fa-mobile-alt text-muted"></i></span>
                                    </div>
                                    <input type="text" 
                                           name="sender_number" 
                                           id="senderNumberInput" 
                                           class="form-control font-weight-bold" 
                                           placeholder="যেমন: 017XXXXXXXX" 
                                           required
                                           style="height: 44px;">
                                </div>
                                <small class="text-muted mt-1 d-block">
                                    <i class="fas fa-info-circle mr-1"></i> {{ __('যেই বিকাশ/নগদ নম্বর থেকে টাকা পাঠিয়েছেন সেই নম্বরটি লিখুন।') }}
                                </small>
                            </div>

                            {{-- Transaction ID --}}
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold text-dark small mb-1">
                                    {{ __('Transaction ID (TrxID) *') }}
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light"><i class="fas fa-receipt text-muted"></i></span>
                                    </div>
                                    <input type="text" 
                                           name="transaction_id" 
                                           id="transactionIdInput" 
                                           class="form-control font-monospace font-weight-bold text-uppercase" 
                                           placeholder="যেমন: BKA87X991Z" 
                                           required
                                           style="height: 44px; letter-spacing: 1px;">
                                </div>
                                <small class="text-muted mt-1 d-block">
                                    <i class="fas fa-info-circle mr-1"></i> {{ __('টাকা পাঠানোর পর প্রাপ্ত SMS থেকে TrxID এখানে লিখুন।') }}
                                </small>
                            </div>

                            {{-- Optional Notes --}}
                            <div class="col-md-12">
                                <label class="font-weight-bold text-dark small mb-1">
                                    {{ __('Customer Note / Reference (ঐচ্ছিক মন্তব্য)') }}
                                </label>
                                <input type="text" 
                                       name="customer_notes" 
                                       class="form-control" 
                                       placeholder="{{ __('আপনার দোকান বা প্রতিষ্ঠান সম্পর্কিত কোনো নোট থাকলে লিখতে পারেন...') }}"
                                       style="height: 40px;">
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Modal Footer --}}
                <div class="modal-footer bg-light px-4 py-3 d-flex justify-content-between align-items-center">
                    <button type="button" class="btn btn-outline-secondary px-4 font-weight-bold" data-dismiss="modal" style="border-radius: 8px;">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" class="btn text-white font-weight-bold px-4 py-2 shadow" style="background: linear-gradient(135deg, #872c00 0%, #ff6b00 100%); border-radius: 8px; font-size: 14px;">
                        <i class="fas fa-check-circle mr-1 text-warning"></i> {{ __('Confirm & Request Activation') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .border-orange {
        border-color: #ff6b00 !important;
    }
    .bg-orange-light {
        background-color: #fffaf5 !important;
    }
    .plan-card:hover {
        border-color: #ea580c !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(234, 88, 12, 0.12) !important;
    }
</style>

<script>
    var plansData = {
        @foreach($plans as $p)
        "{{ $p->id }}": {
            id: {{ $p->id }},
            name: "{{ $p->name }}",
            monthly: {{ (float)$p->price_monthly }},
            yearly: {{ (float)$p->price_yearly }}
        },
        @endforeach
    };

    if (Object.keys(plansData).length === 0) {
        plansData = {
            "1": { id: 1, name: "Starter Plan", monthly: 999, yearly: 9990 },
            "2": { id: 2, name: "Growth Business", monthly: 2499, yearly: 24990 },
            "3": { id: 3, name: "Enterprise Cloud", monthly: 4999, yearly: 49990 }
        };
    }

    var selectedPlanId = "{{ $plan?->id ?? 1 }}";
    if (!plansData[selectedPlanId]) {
        selectedPlanId = Object.keys(plansData)[0];
    }
    var selectedCycle = "monthly";

    function selectPlanCard(planId) {
        selectedPlanId = String(planId);
        recalculateEverything();
    }

    function onPlanDropdownChange(planId) {
        selectedPlanId = String(planId);
        recalculateEverything();
    }

    function syncPlanSelection() {
        var checkedRadio = document.querySelector('.plan-radio:checked');
        if (checkedRadio) {
            selectedPlanId = String(checkedRadio.value);
        }
        recalculateEverything();
    }

    function onBillingCycleChange(cycle) {
        selectedCycle = cycle || (document.getElementById('billingCycleSelect') ? document.getElementById('billingCycleSelect').value : 'monthly');
        recalculateEverything();
    }

    function recalculateEverything() {
        var cycleEl = document.getElementById('billingCycleSelect');
        if (cycleEl) {
            selectedCycle = cycleEl.value || 'monthly';
        }

        var planDropdown = document.getElementById('planSelectDropdown');
        if (planDropdown && planDropdown.value && planDropdown.value != selectedPlanId) {
            if (document.activeElement === planDropdown) {
                selectedPlanId = planDropdown.value;
            } else {
                planDropdown.value = selectedPlanId;
            }
        }

        if (!plansData[selectedPlanId]) {
            selectedPlanId = Object.keys(plansData)[0];
        }

        var plan = plansData[selectedPlanId];

        // 1. Update dropdown value
        if (planDropdown && planDropdown.value != selectedPlanId) {
            planDropdown.value = selectedPlanId;
        }

        // 2. Update radio & card borders
        Object.keys(plansData).forEach(function(pId) {
            var card = document.getElementById('planCard_' + pId);
            var radio = document.getElementById('planRadio_' + pId);
            if (pId === selectedPlanId) {
                if (card) card.classList.add('border-orange', 'shadow-sm', 'bg-orange-light');
                if (radio) radio.checked = true;
            } else {
                if (card) card.classList.remove('border-orange', 'shadow-sm', 'bg-orange-light');
                if (radio) radio.checked = false;
            }

            // Update card price
            var priceElem = document.getElementById('priceDisplay_' + pId);
            var cycleElem = document.getElementById('cycleLabel_' + pId);
            var pObj = plansData[pId];
            if (pObj) {
                if (selectedCycle === 'yearly') {
                    if (priceElem) priceElem.textContent = '৳ ' + Number(pObj.yearly).toLocaleString();
                    if (cycleElem) cycleElem.textContent = '/ year';
                } else {
                    if (priceElem) priceElem.textContent = '৳ ' + Number(pObj.monthly).toLocaleString();
                    if (cycleElem) cycleElem.textContent = '/ month';
                }
            }
        });

        // 3. Compute payable amount
        var payableAmount = (selectedCycle === 'yearly') ? plan.yearly : plan.monthly;
        var formattedAmount = '৳ ' + Number(payableAmount).toLocaleString();
        var cycleLabel = (selectedCycle === 'yearly') ? 'Yearly' : 'Monthly';
        var durationBadgeText = (selectedCycle === 'yearly') ? '1 Year (Save 20%)' : '1 Month';
        var cycleText = (selectedCycle === 'yearly') ? 'Yearly (১ বছর)' : 'Monthly (১ মাস)';

        // 4. Update Summary box
        var autoPayableAmountText = document.getElementById('autoPayableAmountText');
        if (autoPayableAmountText) autoPayableAmountText.textContent = formattedAmount;

        var instructionAmountText = document.getElementById('instructionAmountText');
        if (instructionAmountText) instructionAmountText.textContent = formattedAmount;

        var autoPlanBadge = document.getElementById('autoPlanBadge');
        if (autoPlanBadge) autoPlanBadge.textContent = plan.name + ' - ' + cycleLabel;

        var summaryPlanNameText = document.getElementById('summaryPlanNameText');
        if (summaryPlanNameText) summaryPlanNameText.textContent = plan.name;

        var summaryCycleBadge = document.getElementById('summaryCycleBadge');
        if (summaryCycleBadge) summaryCycleBadge.textContent = durationBadgeText;

        var selectedPlanLabel = document.getElementById('selectedPlanLabel');
        if (selectedPlanLabel) selectedPlanLabel.textContent = plan.name + ' (' + cycleText + ')';
    }

    function syncPaymentMethod() {
        var select = document.getElementById('paymentMethodSelect');
        if (!select) return;

        var option = select.options[select.selectedIndex];
        if (!option) return;

        var number = option.getAttribute('data-number') || '01721551970';
        var type = option.getAttribute('data-type') || 'Personal';
        var methodName = option.text.split('(')[0].trim();

        var receivingNumberText = document.getElementById('receivingNumberText');
        if (receivingNumberText) receivingNumberText.textContent = number;

        var receivingAccountType = document.getElementById('receivingAccountType');
        if (receivingAccountType) receivingAccountType.textContent = type;

        var instructionMethodName = document.getElementById('instructionMethodName');
        if (instructionMethodName) instructionMethodName.textContent = methodName;

        var instructionMethodNameText = document.getElementById('instructionMethodNameText');
        if (instructionMethodNameText) instructionMethodNameText.textContent = methodName;

        var callNumberBtn = document.getElementById('callNumberBtn');
        if (callNumberBtn) {
            callNumberBtn.href = 'tel:' + number.replace(/[^0-9+]/g, '');
        }
    }

    function copyReceivingNumber() {
        var el = document.getElementById('receivingNumberText');
        var num = el ? el.textContent.trim() : '01721551970';
        if (navigator.clipboard) {
            navigator.clipboard.writeText(num).then(function() {
                var btn = document.getElementById('copyBtnText');
                if (btn) {
                    var original = btn.textContent;
                    btn.textContent = 'Copied!';
                    setTimeout(function() { btn.textContent = original; }, 2000);
                }
            });
        } else {
            var temp = document.createElement('input');
            temp.value = num;
            document.body.appendChild(temp);
            temp.select();
            document.execCommand('copy');
            document.body.removeChild(temp);
            var btn = document.getElementById('copyBtnText');
            if (btn) {
                var original = btn.textContent;
                btn.textContent = 'Copied!';
                setTimeout(function() { btn.textContent = original; }, 2000);
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        recalculateEverything();
        syncPaymentMethod();

        var cycleEl = document.getElementById('billingCycleSelect');
        if (cycleEl) {
            cycleEl.addEventListener('change', function() { onBillingCycleChange(this.value); });
        }
        var planEl = document.getElementById('planSelectDropdown');
        if (planEl) {
            planEl.addEventListener('change', function() { onPlanDropdownChange(this.value); });
        }
        var payEl = document.getElementById('paymentMethodSelect');
        if (payEl) {
            payEl.addEventListener('change', syncPaymentMethod);
        }
    });

    if (window.jQuery) {
        $(document).on('shown.bs.modal', '#upgradePlanModal', function () {
            recalculateEverything();
            syncPaymentMethod();
        });
        $(document).on('change select2:select', '#billingCycleSelect', function() {
            onBillingCycleChange($(this).val());
        });
        $(document).on('change select2:select', '#planSelectDropdown', function() {
            onPlanDropdownChange($(this).val());
        });
        $(document).on('change select2:select', '#paymentMethodSelect', function() {
            syncPaymentMethod();
        });
    }
</script>
@endsection