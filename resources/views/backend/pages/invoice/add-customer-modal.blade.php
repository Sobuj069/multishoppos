{{-- ==============================================================================
     ADD CUSTOMER MODAL - MODERN POS RETAIL & WHOLESALE UI
     Based on Tailwind / iOS Clean Design Guidelines with Native AJAX & Offline Sync
     ============================================================================== --}}

<style data-purpose="pos-customer-modal-styles">
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    .pos-customer-modal-dialog {
        max-width: 480px;
        margin: 1.75rem auto;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
        -webkit-font-smoothing: antialiased;
    }
    .pos-customer-modal .modal-content {
        border: none !important;
        border-radius: 20px !important;
        overflow: hidden !important;
        background-color: #F8FAFC !important;
        box-shadow: 0 20px 40px -15px rgba(15, 23, 42, 0.15) !important;
    }
    .pos-cust-header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        padding: 14px 18px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 20;
    }
    .pos-cust-body {
        padding: 16px 18px;
        max-height: calc(85vh - 140px);
        overflow-y: auto;
    }
    .pos-cust-footer {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(10px);
        border-top: 1px solid #f1f5f9;
        padding: 12px 18px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 -4px 24px -2px rgba(15, 23, 42, 0.06);
    }
    .pos-card-section {
        background: #ffffff;
        border: 1px solid #f1f5f9;
        border-radius: 16px;
        padding: 16px;
        margin-bottom: 14px;
        box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.03);
    }
    .pos-section-title {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #94a3b8;
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 14px;
    }
    .pos-form-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }
    .pos-input-group {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
    }
    .pos-input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
        color: #94a3b8;
        z-index: 5;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .pos-input-icon-top {
        position: absolute;
        left: 14px;
        top: 14px;
        pointer-events: none;
        color: #94a3b8;
        z-index: 5;
    }
    .pos-control {
        width: 100%;
        background-color: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        color: #0f172a !important;
        padding: 10px 14px 10px 42px !important;
        height: 44px !important;
        transition: all 0.15s ease !important;
        outline: none !important;
    }
    .pos-control:focus {
        background-color: #ffffff !important;
        border-color: #10b981 !important;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15) !important;
    }
    .pos-control-textarea {
        height: auto !important;
        min-height: 68px !important;
        padding-top: 10px !important;
        resize: none !important;
    }
    .pos-pill-selector {
        background: #f1f5f9;
        padding: 4px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }
    .pos-pill-option {
        flex: 1;
        text-align: center;
        padding: 8px 4px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        margin: 0 2px;
        transition: all 0.15s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        user-select: none;
    }
    .pos-pill-option.active {
        background: #ffffff;
        color: #047857;
        font-weight: 700;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    }
    .pos-pill-option input[type="radio"] {
        display: none;
    }
    .pos-avatar-ring {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: linear-gradient(135deg, #d1fae5 0%, #ecfdf5 50%, #f8fafc 100%);
        border: 2px dashed #6ee7b7;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        position: relative;
    }
    .pos-btn-touch {
        transition: transform 0.12s ease, opacity 0.12s ease;
        border-radius: 12px;
    }
    .pos-btn-touch:active {
        transform: scale(0.97);
        opacity: 0.92;
    }
    .pos-badge-sms {
        font-size: 10.5px;
        font-weight: 600;
        background: #ecfdf5;
        color: #059669;
        padding: 2px 8px;
        border-radius: 9999px;
    }
    .pos-badge-due {
        font-size: 10.5px;
        font-weight: 600;
        background: #fffbeb;
        color: #d97706;
        padding: 2px 8px;
        border-radius: 9999px;
    }
    .pos-prefix-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-right: none;
        border-radius: 12px 0 0 12px;
        padding: 0 12px;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        height: 44px;
        white-space: nowrap;
    }
    .pos-control-with-prefix {
        border-radius: 0 12px 12px 0 !important;
        padding-left: 12px !important;
    }
</style>

<form id="customerForm" action="{{ route('customer.store') }}" method="POST">
    @csrf
    <div class="modal fade pos-customer-modal" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addCustomerModalLabel" aria-hidden="true" style="z-index: 10050;">
        <div class="modal-dialog pos-customer-modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                
                {{-- BEGIN: Navigation Header --}}
                <div class="pos-cust-header">
                    <button type="button" class="btn btn-sm btn-light pos-btn-touch text-muted d-flex align-items-center justify-content-center" data-dismiss="modal" aria-label="Close" style="width: 36px; height: 36px; border-radius: 50%; border: none; background: #f1f5f9;">
                        <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M15 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"></path>
                        </svg>
                    </button>
                    
                    <div class="text-center">
                        <h6 class="mb-0 font-weight-bold text-dark" style="font-size: 15px; letter-spacing: -0.2px;">{{ __('Add Customer') }}</h6>
                        <p class="mb-0 text-muted" style="font-size: 11px; font-weight: 500;">{{ __('Retail & Wholesale POS') }}</p>
                    </div>

                    <button type="button" id="pos_btn_reset_customer" class="btn btn-sm btn-light pos-btn-touch text-muted d-flex align-items-center justify-content-center" title="{{ __('Reset Form') }}" style="width: 36px; height: 36px; border-radius: 50%; border: none; background: #f1f5f9;">
                        <svg style="width: 15px; height: 15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                    </button>
                </div>
                {{-- END: Navigation Header --}}

                {{-- BEGIN: Main Content Body --}}
                <div class="pos-cust-body">

                    {{-- Customer Avatar & Type Selector --}}
                    <div class="text-center mb-3">
                        <div class="pos-avatar-ring">
                            <svg style="width: 34px; height: 34px; color: #10b981;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"></path>
                            </svg>
                            <span style="position: absolute; bottom: -2px; right: -2px; width: 24px; height: 24px; background: #059669; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 4px rgba(0,0,0,0.15);">
                                <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"></path>
                                    <path d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"></path>
                                </svg>
                            </span>
                        </div>
                        <p class="text-muted mt-1 mb-0" style="font-size: 11px; font-weight: 500;">{{ __('Customer Profile') }} <span class="text-secondary">({{ __('Quick Registration') }})</span></p>
                    </div>

                    {{-- Customer Segment Selector (Pills) --}}
                    <div class="pos-pill-selector" id="pos_cust_type_group">
                        <label class="pos-pill-option active" data-type="regular">
                            <input type="radio" name="customer_type" value="regular" checked>
                            <span>{{ __('Regular') }}</span>
                        </label>
                        <label class="pos-pill-option" data-type="wholesale">
                            <input type="radio" name="customer_type" value="wholesale">
                            <span>{{ __('Wholesale') }}</span>
                        </label>
                        <label class="pos-pill-option" data-type="vip">
                            <input type="radio" name="customer_type" value="vip">
                            <span>{{ __('VIP') }}</span>
                            <svg style="width: 12px; height: 12px; fill: #f59e0b;" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                            </svg>
                        </label>
                    </div>

                    {{-- SECTION 1: ESSENTIAL DETAILS --}}
                    <div class="pos-card-section">
                        <div class="pos-section-title">
                            <svg style="width: 14px; height: 14px; color: #64748b;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                            <span>{{ __('Essential Details') }}</span>
                        </div>

                        {{-- Multi-Branch Selector --}}
                        @if (auth()->user()->branch_id == 1 && isset($allBranch))
                        <div class="mb-3">
                            <label class="pos-form-label">{{ __('Branch') }} <span class="text-danger">*</span></label>
                            <div class="pos-input-group">
                                <div class="pos-input-icon">
                                    <i class="fas fa-building" style="font-size: 13px;"></i>
                                </div>
                                <select class="pos-control" name="branch_id" required>
                                    @foreach ($allBranch as $branch_opt)
                                        <option value="{{ $branch_opt->id }}" {{ (auth()->user()->branch_id == $branch_opt->id) ? 'selected' : '' }}>{{ $branch_opt->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @endif

                        @php $phoneOnlyAllowed = (env('APP_CUSTOMER_PHONE_ONLY') == 'yes' && env('APP_ONLINE') != 'yes'); @endphp

                        {{-- Customer Name --}}
                        @if(env('APP_COMPACT_CUSTOMER') != 'yes')
                        <div class="mb-3">
                            <label class="pos-form-label" for="cust_modal_name">
                                {{ __('Customer Name') }} {!! $phoneOnlyAllowed ? '' : '<span class="text-danger">*</span>' !!}
                            </label>
                            <div class="pos-input-group">
                                <div class="pos-input-icon">
                                    <svg style="width: 15px; height: 15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                    </svg>
                                </div>
                                <input type="text" id="cust_modal_name" name="name" class="pos-control" placeholder="{{ __('e.g. Tanvir Ahmed') }}" {!! $phoneOnlyAllowed ? '' : 'required' !!} autocomplete="off">
                            </div>
                        </div>
                        @endif

                        {{-- Phone Number --}}
                        <div class="mb-0">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <label class="pos-form-label mb-0" for="cust_modal_phone">
                                    {{ __('Phone Number') }} <span class="text-danger">*</span>
                                </label>
                                <span class="pos-badge-sms">{{ __('SMS Ready • 11 Digits') }}</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="pos-prefix-pill">
                                    <span>🇧🇩 +880</span>
                                </div>
                                <input type="tel" id="cust_modal_phone" name="phone" class="pos-control pos-control-with-prefix font-weight-bold" placeholder="1712-345678" required minlength="11" maxlength="15" autocomplete="off">
                            </div>
                        </div>
                    </div>

                    {{-- SECTION 2: CONTACT & LOCATION --}}
                    @if(env('APP_COMPACT_CUSTOMER') != 'yes')
                    <div class="pos-card-section">
                        <div class="pos-section-title">
                            <svg style="width: 14px; height: 14px; color: #64748b;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                            <span>{{ __('Contact & Location') }}</span>
                        </div>

                        {{-- Email Address --}}
                        <div class="mb-3">
                            <label class="pos-form-label" for="cust_modal_email">{{ __('Email Address') }}</label>
                            <div class="pos-input-group">
                                <div class="pos-input-icon">
                                    <svg style="width: 15px; height: 15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                    </svg>
                                </div>
                                <input type="email" id="cust_modal_email" name="email" class="pos-control" placeholder="customer@example.com" autocomplete="off">
                            </div>
                        </div>

                        {{-- Delivery Address --}}
                        <div class="mb-3">
                            <label class="pos-form-label" for="cust_modal_address">{{ __('Delivery & Store Address') }}</label>
                            <div class="pos-input-group">
                                <div class="pos-input-icon-top">
                                    <svg style="width: 15px; height: 15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                        <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                    </svg>
                                </div>
                                <textarea id="cust_modal_address" name="address" rows="2" class="pos-control pos-control-textarea" placeholder="{{ __('House #12, Road #4, Dhanmondi, Dhaka') }}"></textarea>
                            </div>
                        </div>

                        {{-- Birth Date & Anniversary Date --}}
                        @if(!is_hide_customer_dates())
                        <div class="row">
                            <div class="col-6 pr-1">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <label class="pos-form-label mb-0">{{ __('Birth Date') }}</label>
                                </div>
                                <div class="pos-input-group">
                                    <div class="pos-input-icon">
                                        <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                        </svg>
                                    </div>
                                    <input type="date" name="birth_date" class="pos-control" style="padding-left: 36px !important; font-size: 12px !important;">
                                </div>
                            </div>
                            <div class="col-6 pl-1">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <label class="pos-form-label mb-0">{{ __('Anniversary') }}</label>
                                </div>
                                <div class="pos-input-group">
                                    <div class="pos-input-icon">
                                        <svg style="width: 14px; height: 14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                        </svg>
                                    </div>
                                    <input type="date" name="anni_date" class="pos-control" style="padding-left: 36px !important; font-size: 12px !important;">
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    @endif

                    {{-- SECTION 3: LEDGER & ACCOUNTS --}}
                    <div class="pos-card-section">
                        <div class="pos-section-title">
                            <svg style="width: 14px; height: 14px; color: #64748b;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                            </svg>
                            <span>{{ __('Ledger & Accounts') }}</span>
                        </div>

                        {{-- Opening Due Amount --}}
                        <div class="mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <label class="pos-form-label mb-0" for="cust_modal_due">{{ __('Opening Due Amount') }}</label>
                                <span class="pos-badge-due">{{ __('Baki / Receivable') }}</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="pos-prefix-pill" style="font-size: 15px;">
                                    <span>৳</span>
                                </div>
                                <input type="number" id="cust_modal_due" name="due_amount" step="0.01" min="0" value="0" class="pos-control pos-control-with-prefix font-weight-bold" placeholder="0.00">
                            </div>
                            <p class="text-muted mt-1 mb-0" style="font-size: 10.5px;">{{ __('Initial pending credit balance from previous ledger book.') }}</p>
                        </div>

                        {{-- Discount Group --}}
                        @if (env('APP_DISCOUNT_GROUP') == 'yes' && isset($discountGroups))
                        <div class="mb-0">
                            <label class="pos-form-label">{{ __('Discount Group') }}</label>
                            <div class="pos-input-group">
                                <div class="pos-input-icon">
                                    <i class="fas fa-percent text-success" style="font-size: 12px;"></i>
                                </div>
                                <select name="discount_group_id" class="pos-control">
                                    <option value="">{{ __('No Discount Group (Default)') }}</option>
                                    @foreach ($discountGroups as $dg)
                                        <option value="{{ $dg->id }}">{{ $dg->name }} ({{ $dg->type == 'percentage' ? number_format($dg->value, 0).'%' : 'Tk '.number_format($dg->value, 0) }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @endif
                    </div>

                    {{-- SECTION 4: VEHICLE / AUTOMOBILE DETAILS (if enabled) --}}
                    @if(env('APP_AUTOMOBILE') == 'yes')
                    <div class="pos-card-section">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="pos-section-title mb-0">
                                <i class="fas fa-car mr-1 text-info"></i>
                                <span>{{ __('Vehicle Details') }}</span>
                            </div>
                            <button type="button" class="btn btn-outline-info btn-xs add-vehicle-btn" style="border-radius: 6px; font-size: 10.5px; padding: 2px 8px;">
                                <i class="fa fa-plus mr-1"></i> {{ __('Add') }}
                            </button>
                        </div>
                        <div class="vehicle-container">
                            <div class="row vehicle-block position-relative border p-2 mb-2 rounded bg-light" style="border-style: dashed !important; border-width: 1.5px !important; margin: 0;">
                                <button type="button" class="btn btn-sm btn-danger remove-vehicle-btn position-absolute" style="top: -8px; right: -8px; z-index: 10; border-radius: 50%; width: 22px; height: 22px; padding: 0; display: none;"><i class="fa-solid fa-xmark" style="font-size: 10px;"></i></button>
                                <div class="col-6 mb-2 px-1"><input type="text" name="vehicle_name[]" class="form-control form-control-sm" placeholder="{{ __('Vehicle Name') }}"></div>
                                <div class="col-6 mb-2 px-1"><input type="text" name="reg_no[]" class="form-control form-control-sm" placeholder="{{ __('Reg No') }}"></div>
                                <div class="col-4 mb-2 px-1"><input type="text" name="model[]" class="form-control form-control-sm" placeholder="{{ __('Model') }}"></div>
                                <div class="col-4 mb-2 px-1"><input type="text" name="made_in[]" class="form-control form-control-sm" placeholder="{{ __('Made In') }}"></div>
                                <div class="col-4 mb-2 px-1"><input type="text" name="milage[]" class="form-control form-control-sm" placeholder="{{ __('Mileage') }}"></div>
                                <div class="col-6 mb-1 px-1"><input type="text" name="driver_name[]" class="form-control form-control-sm" placeholder="{{ __('Driver Name') }}"></div>
                                <div class="col-6 mb-1 px-1"><input type="text" name="driver_phone[]" class="form-control form-control-sm" placeholder="{{ __('Driver Phone') }}"></div>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- POS Checkout Hint --}}
                    <div class="d-flex align-items-center justify-content-center text-muted text-center py-1" style="font-size: 11px; gap: 4px;">
                        <svg style="width: 13px; height: 13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                        </svg>
                        <span>{{ __('Customer will be immediately available in POS checkout') }}</span>
                    </div>

                </div>
                {{-- END: Main Content Body --}}

                {{-- BEGIN: Sticky Action Bar / Footer --}}
                <div class="pos-cust-footer">
                    <button type="button" class="btn btn-light pos-btn-touch text-muted font-weight-bold flex-fill py-2.5" data-dismiss="modal" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; font-size: 13px;">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" id="btn_save_customer_pos" class="btn text-white pos-btn-touch font-weight-bold flex-fill py-2.5 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); border: none; border-radius: 12px; font-size: 13px; box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35); flex: 2;">
                        <span class="spinner-border spinner-border-sm mr-1 d-none" id="save_cust_spinner" role="status" aria-hidden="true"></span>
                        <span id="save_cust_btn_text" class="d-flex align-items-center" style="gap: 6px;">
                            <svg style="width: 15px; height: 15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path>
                            </svg>
                            <span>{{ __('Save Customer') }}</span>
                        </span>
                    </button>
                </div>
                {{-- END: Sticky Action Bar / Footer --}}

            </div>
        </div>
    </div>
</form>

@push('js')
<script>
    $(document).ready(function() {
        // Customer segment pill toggle
        $(document).on('click', '#pos_cust_type_group .pos-pill-option', function() {
            $('#pos_cust_type_group .pos-pill-option').removeClass('active');
            $(this).addClass('active');
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        // Reset customer form
        $('#pos_btn_reset_customer').on('click', function() {
            $('#customerForm')[0].reset();
            $('#pos_cust_type_group .pos-pill-option').removeClass('active');
            $('#pos_cust_type_group .pos-pill-option[data-type="regular"]').addClass('active');
            $('#pos_cust_type_group .pos-pill-option[data-type="regular"] input').prop('checked', true);
            var $name = $('#cust_modal_name');
            if ($name.length && $name.is(':visible')) {
                $name.focus();
            } else {
                $('#cust_modal_phone').focus();
            }
        });

        // Autofocus when modal opens
        $('#addModal').on('shown.bs.modal', function () {
            var $name = $('#cust_modal_name');
            var $phone = $('#cust_modal_phone');
            if ($name.length && $name.is(':visible')) {
                $name.focus();
            } else if ($phone.length) {
                $phone.focus();
            }
        });

        // Customer AJAX submit handler
        $("#customerForm").on('submit', function(e) {
            e.preventDefault();

            var $btn = $("#btn_save_customer_pos");
            var $spinner = $("#save_cust_spinner");
            var $btnText = $("#save_cust_btn_text");

            $btn.prop("disabled", true);
            $spinner.removeClass("d-none");
            $btnText.find('span').text("{{ __('Saving Customer...') }}");

            function resetSaveBtn() {
                $btn.prop("disabled", false);
                $spinner.addClass("d-none");
                $btnText.html(`
                    <svg style="width: 15px; height: 15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path>
                    </svg>
                    <span>{{ __('Save Customer') }}</span>
                `);
            }

            // Offline POS Support
            if (!navigator.onLine) {
                let name = $(this).find('input[name="name"]').val() || '';
                let phone = $(this).find('input[name="phone"]').val();
                let id = 'OFF-CUST-' + Date.now();
                
                let newCust = { id: id, name: name, phone: phone };
                let offlineCusts = JSON.parse(localStorage.getItem('pos-offline-customers-new') || '[]');
                offlineCusts.push(newCust);
                localStorage.setItem('pos-offline-customers-new', JSON.stringify(offlineCusts));
                
                let isCompact = "{{ env('APP_COMPACT_CUSTOMER') == 'yes' }}";
                let displayName = isCompact ? phone : ((name ? name + " - " : "") + phone);
                let option = `<option value="${id}" selected>${displayName}</option>`;
                $("#customer_id").append(option).val(id).trigger("change");
                
                $("#addModal").modal("hide");
                $("#customerForm")[0].reset();
                resetSaveBtn();
                if (typeof iziToast !== 'undefined') {
                    iziToast.success({ title: "{{ __('Customer saved offline!') }}", position: "topRight" });
                }
                return;
            }

            let formData = $(this).serialize();

            $.ajax({
                url: $(this).attr("action"),
                type: "POST",
                data: formData,
                success: function(res) {
                    resetSaveBtn();
                    if (res.success && res.customer) {
                        $("#addModal").modal("hide");
                        $("#customerForm")[0].reset();

                        var c = res.customer;
                        var dg = c.discount_group || {};
                        var dgType = dg.type || '';
                        var dgVal = dg.value || '';
                        var dgText = dg.name ? ' (Discount: ' + (dgType === 'percentage' ? parseInt(dgVal) + '%' : 'Tk ' + parseInt(dgVal)) + ')' : '';
                        var isCompact = "{{ env('APP_COMPACT_CUSTOMER') == 'yes' }}";
                        var displayName = (isCompact ? c.phone : (c.name + " - " + c.phone)) + dgText;

                        if ($("#customer_id option[value='" + c.id + "']").length > 0) {
                            $("#customer_id").val(c.id).trigger("change");
                        } else {
                            var newOption = new Option(displayName, c.id, true, true);
                            $(newOption).attr('data-discount-type', dgType);
                            $(newOption).attr('data-discount-value', dgVal);
                            $('#customer_id').append(newOption).trigger('change');
                        }

                        if (typeof iziToast !== 'undefined') {
                            iziToast.success({ title: "{{ __('Customer added and selected successfully!') }}", position: "topRight" });
                        }
                    } else {
                        $('#customer_id').load(location.href + ' #customer_id>*', function() {
                            $('#customer_id').trigger('change');
                        });
                        $("#addModal").modal("hide");
                    }
                },
                error: function(xhr) {
                    resetSaveBtn();
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        var errors = xhr.responseJSON.errors;
                        var errMsgs = [];
                        $.each(errors, function(key, val) {
                            errMsgs.push(val.join(' '));
                        });
                        if (typeof iziToast !== 'undefined') {
                            iziToast.error({ title: errMsgs.join("\n"), position: "topRight" });
                        } else {
                            alert(errMsgs.join("\n"));
                        }
                    } else {
                        var errorMsg = "{{ __('Failed to create customer. Please enter a valid name and 11-digit phone.') }}";
                        if (typeof iziToast !== 'undefined') {
                            iziToast.error({ title: errorMsg, position: "topRight" });
                        } else {
                            alert(errorMsg);
                        }
                    }
                }
            });
        });
    });
</script>
@endpush
