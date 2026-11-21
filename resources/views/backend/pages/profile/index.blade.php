@extends('backend.layouts.master')
@section('section-title', __('User Profile'))
@section('page-title', __('Profile'))

@section('content')
<div class="profile-modern-container pt-2 pb-5">

    {{-- Top Hero Overview Banner --}}
    <div class="profile-hero-banner mb-4">
        <div class="profile-hero-inner">
            <div class="profile-hero-avatar-box" onclick="if(typeof openAvatarSetupModal === 'function') openAvatarSetupModal(event)" style="cursor: pointer;" title="{{ __('Click to Change Avatar or Upload Photo') }}">
                <img src="{{ $data->getAvatarUrl() }}" alt="{{ $data->name }}" class="profile-hero-avatar js-user-avatar-img" style="object-fit: cover; padding: 0;">
                <span class="profile-hero-online-dot" title="Active & Verified"></span>
            </div>

            <div class="profile-hero-info">
                <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                    <h2 class="profile-hero-title mb-0">{{ $data->name }}</h2>
                    <button type="button" onclick="if(typeof openAvatarSetupModal === 'function') openAvatarSetupModal(event)" class="profile-pill-badge badge-role" style="cursor: pointer;">
                        <i class="feather icon-camera"></i> {{ $data->hasAvatarConfigured() ? __('Change Avatar / Photo') : __('Setup System Avatar') }}
                    </button>
                    <span class="profile-pill-badge badge-verified">
                        <i class="feather icon-check-circle"></i> {{ __('Verified G-mail') }}
                    </span>
                    <span class="profile-pill-badge badge-role">
                        <i class="feather icon-award"></i> {{ $data->role?->name ?? __('Admin') }}
                    </span>
                    <span class="profile-pill-badge badge-status">
                        <i class="feather icon-activity"></i> {{ __('Active Account') }}
                    </span>
                </div>

                <div class="profile-hero-submeta mt-2">
                    <span class="profile-submeta-item">
                        <i class="feather icon-mail text-primary"></i> {{ $data->email }}
                    </span>
                    <span class="profile-submeta-dot">•</span>
                    <span class="profile-submeta-item">
                        <i class="feather icon-phone text-success"></i> {{ $data->phone ?: __('Not set') }}
                    </span>
                    @if($data->tenant)
                    <span class="profile-submeta-dot">•</span>
                    <span class="profile-submeta-item">
                        <i class="feather icon-briefcase text-warning"></i> {{ $data->tenant->company_name ?? 'Business' }}
                    </span>
                    @endif
                    <span class="profile-submeta-dot">•</span>
                    <span class="profile-submeta-item">
                        <i class="feather icon-shield text-danger"></i> {{ __('2FA OTP Shield') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Mobile Tab Switcher --}}
    <div class="d-flex d-md-none align-items-center p-1.5 rounded-2xl mb-4 profile-mobile-tab-bar">
        <button onclick="switchTab('basic-info', this)" class="tab-btn active-tab flex-fill">
            <i class="feather icon-user mr-1.5"></i> {{ __('Personal Details') }}
        </button>
        <button onclick="switchTab('security-settings', this)" class="tab-btn flex-fill">
            <i class="feather icon-lock mr-1.5"></i> {{ __('Security & Password') }}
        </button>
    </div>

    {{-- Main Cards Row --}}
    <div class="row profile-cards-row">
        
        {{-- CARD 1: Basic Information --}}
        <div id="basic-info-pane" class="col-lg-6 mb-4 tab-pane active">
            <div class="profile-card h-100 shadow-sm">
                <div class="profile-card-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center" style="gap: 12px;">
                        <div class="profile-icon-badge badge-blue">
                            <i class="feather icon-user"></i>
                        </div>
                        <div>
                            <h4 class="profile-card-title mb-0">{{ __('Personal Details') }}</h4>
                            <p class="profile-card-subtitle mb-0">{{ __('Manage your display username, email and contact') }}</p>
                        </div>
                    </div>
                    <span class="badge badge-light-blue px-2.5 py-1 rounded-pill">
                        <i class="feather icon-edit-3"></i> {{ __('Editable') }}
                    </span>
                </div>

                <div class="profile-card-body p-4">
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{ $data->id }}">
                        <input type="hidden" name="avatar_preset" id="profileFormAvatarPreset" value="{{ (!empty($data->image) && str_starts_with($data->image, 'avatar:')) ? $data->image : '' }}">

                        {{-- Profile Avatar / System Avatar Quick Bar --}}
                        <div class="modern-form-group mb-4 p-3 rounded-xl d-flex align-items-center justify-content-between flex-wrap" style="gap: 12px; border: 1px solid #d8e0e8; background: rgba(148, 163, 184, 0.08);">
                            <div class="d-flex align-items-center" style="gap: 12px;">
                                <img src="{{ $data->getAvatarUrl() }}" alt="{{ $data->name }}" class="js-user-avatar-img" style="width: 48px; height: 48px; border-radius: 50%; object-fit: cover; border: 2px solid #dfb76c; background: #14181f;">
                                <div>
                                    <div class="font-weight-bold" style="font-size: 0.84rem;">{{ __('Profile Image / System Avatar') }}</div>
                                    <div class="text-muted" style="font-size: 0.73rem;">{{ $data->hasUploadedImage() ? __('Custom uploaded photo active') : __('System-generated vector avatar active') }}</div>
                                </div>
                            </div>
                            <button type="button" onclick="if(typeof openAvatarSetupModal === 'function') openAvatarSetupModal(event)" class="btn btn-sm font-weight-bold" style="background: #872c00; color: #ffffff; border-radius: 8px; padding: 6px 12px; font-size: 0.76rem;">
                                <i class="feather icon-image mr-1"></i> {{ __('Setup Avatar / Photo') }}
                            </button>
                        </div>

                        {{-- Username / Full Name --}}
                        <div class="modern-form-group mb-4">
                            <label class="modern-label">
                                <span>{{ __('Username / Full Name') }}</span>
                                <span class="text-danger">*</span>
                            </label>
                            <div class="modern-input-wrapper">
                                <span class="modern-input-icon">
                                    <i class="feather icon-user"></i>
                                </span>
                                <input class="modern-input form-control" type="text" name="name" value="{{ $data->name }}" placeholder="Enter username / display name" required autocomplete="name">
                            </div>
                            <span class="modern-help-text">
                                <i class="feather icon-info"></i> {{ __('This username is used for system login and POS invoices.') }}
                            </span>
                            @if($errors->has('name'))
                                <div class="text-danger text-xs font-bold mt-1.5">{{ $errors->first('name') }}</div>
                            @endif
                        </div>

                        {{-- Authentic Email Address --}}
                        <div class="modern-form-group mb-4">
                            <label class="modern-label d-flex align-items-center justify-content-between">
                                <span>
                                    {{ __('Authentic G-mail Address') }}
                                    <span class="text-danger">*</span>
                                </span>
                                <span class="badge badge-pill badge-success-soft text-xs">
                                    <i class="feather icon-check-circle"></i> {{ __('Verified') }}
                                </span>
                            </label>
                            <div class="modern-input-wrapper">
                                <span class="modern-input-icon">
                                    <i class="feather icon-mail"></i>
                                </span>
                                <input class="modern-input form-control font-weight-bold" type="email" value="{{ $data->email }}" name="email" placeholder="name@gmail.com" required autocomplete="email">
                            </div>
                            <span class="modern-help-text text-amber-700">
                                <i class="feather icon-shield"></i> {{ __('Security OTP codes & login credentials will be delivered to this Gmail.') }}
                            </span>
                            @if($errors->has('email'))
                                <div class="text-danger text-xs font-bold mt-1.5">{{ $errors->first('email') }}</div>
                            @endif
                        </div>

                        {{-- Phone Number --}}
                        <div class="modern-form-group mb-4">
                            <label class="modern-label">
                                <span>{{ __('Phone Number') }}</span>
                                <span class="text-danger">*</span>
                            </label>
                            <div class="modern-input-wrapper">
                                <span class="modern-input-icon">
                                    <i class="feather icon-phone"></i>
                                </span>
                                <input type="text" class="modern-input form-control" name="phone" value="{{ $data->phone }}" placeholder="+880 1XXXXXXXXX" required autocomplete="tel">
                            </div>
                            @if($errors->has('phone'))
                                <div class="text-danger text-xs font-bold mt-1.5">{{ $errors->first('phone') }}</div>
                            @endif
                        </div>

                        {{-- Save Changes Button --}}
                        <button type="submit" class="btn btn-modern-primary w-100 py-3 mt-2">
                            <i class="feather icon-check-circle mr-1.5"></i> {{ __('Save Profile Changes') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- CARD 2: Security & Password Settings --}}
        <div id="security-settings-pane" class="col-lg-6 mb-4 tab-pane">
            <div class="profile-card h-100 shadow-sm">
                <div class="profile-card-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center" style="gap: 12px;">
                        <div class="profile-icon-badge badge-orange">
                            <i class="feather icon-shield"></i>
                        </div>
                        <div>
                            <h4 class="profile-card-title mb-0">{{ __('Security & Credentials') }}</h4>
                            <p class="profile-card-subtitle mb-0">{{ __('Protected with 2-Factor 6-Digit Gmail OTP') }}</p>
                        </div>
                    </div>
                    <span class="badge badge-pill badge-warning-soft px-2.5 py-1 text-xs">
                        <i class="feather icon-lock mr-1"></i> OTP Protected
                    </span>
                </div>

                <div class="profile-card-body p-4">
                    {{-- Informative Shield Banner --}}
                    <div class="profile-shield-notice mb-4">
                        <div class="d-flex align-items-start" style="gap: 12px;">
                            <div class="notice-icon-box">
                                <i class="feather icon-lock"></i>
                            </div>
                            <div class="notice-text-content">
                                <div class="notice-title">{{ __('End-to-End Security Guard') }}</div>
                                <div class="notice-desc">
                                    আপনার অ্যাকাউন্টের সুরক্ষার স্বার্থে পাসওয়ার্ড পরিবর্তনের সময় আপনার ভেরিফাইড জিমেইলে (<strong class="text-primary">{{ $data->email }}</strong>) ৬-ডিজিটের ভেরিফিকেশন কোড পাঠানো হবে।
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Step 1: Input Passwords Form --}}
                    <div id="pwd-step-1">
                        <form id="pwd-request-form" onsubmit="handleSendPwdOtp(event)">
                            @csrf
                            <input type="hidden" name="id" value="{{ $data->id }}">

                            {{-- Current Password --}}
                            <div class="modern-form-group mb-3">
                                <label class="modern-label">
                                    <span>{{ __('Current Password') }}</span>
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="modern-input-wrapper">
                                    <span class="modern-input-icon">
                                        <i class="feather icon-shield"></i>
                                    </span>
                                    <input class="modern-input form-control pr-5" type="password" name="password" id="current_password" placeholder="বর্তমান পাসওয়ার্ড লিখুন" required autocomplete="current-password">
                                    <button type="button" onclick="togglePassword('current_password', this)" class="modern-eye-btn" title="Toggle Visibility">
                                        <i class="feather icon-eye"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- New Password --}}
                            <div class="modern-form-group mb-3">
                                <label class="modern-label d-flex align-items-center justify-content-between">
                                    <span>
                                        {{ __('New Password') }}
                                        <span class="text-danger">*</span>
                                    </span>
                                    <span id="pwd-strength-label" class="text-xs font-weight-bold text-muted"></span>
                                </label>
                                <div class="modern-input-wrapper">
                                    <span class="modern-input-icon">
                                        <i class="feather icon-key"></i>
                                    </span>
                                    <input class="modern-input form-control pr-5" type="password" name="new_password" id="new_password" placeholder="নতুন পাসওয়ার্ড লিখুন (কমপক্ষে ৬ অক্ষর)" minlength="6" required autocomplete="new-password" oninput="checkPasswordStrength(this.value)">
                                    <button type="button" onclick="togglePassword('new_password', this)" class="modern-eye-btn" title="Toggle Visibility">
                                        <i class="feather icon-eye"></i>
                                    </button>
                                </div>
                                {{-- Password Strength Meter Bar --}}
                                <div class="strength-meter-bar mt-2">
                                    <div class="meter-segment" id="meter-1"></div>
                                    <div class="meter-segment" id="meter-2"></div>
                                    <div class="meter-segment" id="meter-3"></div>
                                    <div class="meter-segment" id="meter-4"></div>
                                </div>
                            </div>

                            {{-- Confirm New Password --}}
                            <div class="modern-form-group mb-4">
                                <label class="modern-label d-flex align-items-center justify-content-between">
                                    <span>
                                        {{ __('Confirm New Password') }}
                                        <span class="text-danger">*</span>
                                    </span>
                                    <span id="pwd-match-indicator" class="text-xs font-weight-bold"></span>
                                </label>
                                <div class="modern-input-wrapper">
                                    <span class="modern-input-icon">
                                        <i class="feather icon-check-square"></i>
                                    </span>
                                    <input type="password" class="modern-input form-control pr-5" name="con_password" id="con_password" placeholder="নতুন পাসওয়ার্ড পুনরায় লিখুন" minlength="6" required autocomplete="new-password" oninput="checkPasswordMatch()">
                                    <button type="button" onclick="togglePassword('con_password', this)" class="modern-eye-btn" title="Toggle Visibility">
                                        <i class="feather icon-eye"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Request OTP Button --}}
                            <button type="submit" id="btn-send-pwd-otp" class="btn btn-modern-warning w-100 py-3 mt-1">
                                <i class="feather icon-send mr-1.5"></i>
                                <span id="btn-send-pwd-otp-text">{{ __('জিমেইলে ভেরিফিকেশন কোড পাঠান (Get 6-Digit OTP)') }}</span>
                            </button>
                        </form>
                    </div>

                    {{-- Step 2: OTP Verification Card (Revealed after OTP is sent) --}}
                    <div id="pwd-step-2" style="display: none;" class="fade-in">
                        <div class="otp-status-badge mb-4">
                            <div class="d-flex align-items-center" style="gap: 12px;">
                                <div class="otp-pulse-icon">
                                    <i class="feather icon-mail"></i>
                                </div>
                                <div>
                                    <div class="font-weight-bold text-dark text-sm">{{ __('ভেরিফিকেশন কোড পাঠানো হয়েছে!') }}</div>
                                    <div class="text-muted text-xs mt-0.5">
                                        আপনার জিমেইল <span id="pwd-masked-email" class="font-weight-bold text-warning">{{ $data->email }}</span>-এ ৬-ডিজিটের ওটিপি পাঠানো হয়েছে।
                                    </div>
                                </div>
                            </div>
                        </div>

                        <form id="pwd-verify-form" onsubmit="handleVerifyPwdOtp(event)">
                            @csrf
                            <input type="hidden" name="id" value="{{ $data->id }}">

                            <div class="modern-form-group mb-4 text-center">
                                <label class="modern-label mb-2 d-block text-center font-weight-bold text-dark">
                                    {{ __('Enter 6-Digit Verification Code') }} <span class="text-danger">*</span>
                                </label>
                                <div class="d-flex justify-content-center">
                                    <input type="text" id="pwd_otp_input" name="otp" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" autocomplete="one-time-code" placeholder="• • • • • •" required class="modern-otp-large-input">
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between mb-4 px-1 text-xs">
                                <button type="button" onclick="cancelPwdOtp()" class="btn-link-action text-muted font-weight-bold">
                                    <i class="feather icon-arrow-left"></i> {{ __('পূর্ববর্তী ধাপে ফিরুন') }}
                                </button>
                                <div>
                                    <button type="button" id="btn-resend-pwd-otp" onclick="resendPwdOtp()" class="btn-link-action text-warning font-weight-bold" disabled>
                                        {{ __('পুনরায় কোড পাঠান') }} (<span id="resend-countdown">60</span>s)
                                    </button>
                                </div>
                            </div>

                            <button type="submit" id="btn-confirm-pwd-change" class="btn btn-modern-success w-100 py-3">
                                <i class="feather icon-check-circle mr-1.5"></i>
                                <span id="btn-confirm-pwd-text">{{ __('পাসওয়ার্ড পরিবর্তন সম্পন্ন করুন (Confirm & Update)') }}</span>
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

{{-- MODERN STYLES --}}
<style>
    /* Container styling */
    .profile-modern-container {
        max-width: 1350px;
        margin: 0 auto;
    }

    /* Hero Banner Card */
    .profile-hero-banner {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #eef2f6;
        box-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.05);
        padding: 24px 28px;
        transition: all 0.3s ease;
    }
    .dark-theme .profile-hero-banner {
        background: #181c24;
        border-color: #2c3445;
        box-shadow: 0 4px 25px rgba(0,0,0,0.4);
    }
    .profile-hero-inner {
        display: flex;
        align-items: center;
        gap: 22px;
        flex-wrap: wrap;
    }
    .profile-hero-avatar-box {
        position: relative;
        flex-shrink: 0;
    }
    .profile-hero-avatar {
        width: 72px;
        height: 72px;
        border-radius: 22px;
        background: linear-gradient(135deg, #872c00 0%, #ff6b00 100%);
        color: #ffffff;
        font-size: 1.85rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 20px rgba(135, 44, 0, 0.28);
        border: 3px solid #ffffff;
    }
    .dark-theme .profile-hero-avatar {
        border-color: #2c3445;
    }
    .profile-hero-online-dot {
        position: absolute;
        bottom: -2px;
        right: -2px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #10b981;
        border: 3px solid #ffffff;
        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.3);
    }
    .dark-theme .profile-hero-online-dot {
        border-color: #181c24;
    }
    .profile-hero-name,
    .profile-hero-title {
        font-size: 1.45rem;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.02em;
    }
    .dark-theme .profile-hero-name,
    .dark-theme .profile-hero-title {
        color: #f8fafc;
    }

    /* Pill Badges */
    .profile-pill-badge {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 30px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .badge-verified {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }
    .dark-theme .badge-verified {
        background: rgba(5, 150, 105, 0.15);
        color: #34d399;
        border-color: rgba(5, 150, 105, 0.3);
    }
    .badge-role {
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #fed7aa;
    }
    .dark-theme .badge-role {
        background: rgba(194, 65, 12, 0.15);
        color: #fb923c;
        border-color: rgba(194, 65, 12, 0.3);
    }
    .badge-status {
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
    }
    .dark-theme .badge-status {
        background: rgba(37, 99, 235, 0.15);
        color: #60a5fa;
        border-color: rgba(37, 99, 235, 0.3);
    }

    .profile-hero-submeta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 0.82rem;
        color: #64748b;
        font-weight: 600;
    }
    .dark-theme .profile-hero-submeta {
        color: #94a3b8;
    }
    .profile-submeta-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .profile-submeta-dot {
        color: #cbd5e1;
    }

    /* Cards Structure */
    .profile-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #eef2f6;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        overflow: hidden;
    }
    .dark-theme .profile-card {
        background: #181c24;
        border-color: #2c3445;
    }
    .profile-card-header {
        padding: 20px 24px;
        background: #fbfcfe;
        border-bottom: 1px solid #f1f5f9;
    }
    .dark-theme .profile-card-header {
        background: #14181f;
        border-bottom-color: #2c3445;
    }
    .profile-card-title {
        font-size: 1.05rem;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.01em;
    }
    .dark-theme .profile-card-title {
        color: #f8fafc;
    }
    .profile-card-subtitle {
        font-size: 0.76rem;
        font-weight: 600;
        color: #94a3b8;
        margin-top: 2px;
    }

    /* Icon Badges */
    .profile-icon-badge {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: #ffffff;
        flex-shrink: 0;
    }
    .badge-blue {
        background: linear-gradient(135deg, #1d4ed8 0%, #3b82f6 100%);
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.32);
    }
    .badge-orange {
        background: linear-gradient(135deg, #872c00 0%, #ea580c 100%);
        box-shadow: 0 4px 14px rgba(234, 88, 12, 0.32);
    }
    .badge-light-blue {
        background: #eff6ff;
        color: #2563eb;
        font-size: 0.7rem;
        font-weight: 700;
        border: 1px solid #bfdbfe;
    }
    .badge-warning-soft {
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #fed7aa;
        font-weight: 700;
    }

    /* Form Inputs */
    .modern-form-group {
        position: relative;
    }
    .modern-label {
        font-size: 0.8rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
        display: block;
        letter-spacing: 0.01em;
    }
    .dark-theme .modern-label {
        color: #cbd5e1;
    }
    .modern-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }
    .modern-input-icon {
        position: absolute;
        left: 16px;
        color: #94a3b8;
        font-size: 1rem;
        pointer-events: none;
        transition: color 0.2s ease;
    }
    .modern-input {
        height: 48px;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        padding-left: 44px;
        font-size: 0.88rem;
        font-weight: 600;
        color: #1e293b;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .dark-theme .modern-input {
        background: #1e2430;
        border-color: #2c3445;
        color: #f1f5f9;
    }
    .modern-input:focus {
        background: #ffffff;
        border-color: #872c00;
        box-shadow: 0 0 0 4px rgba(135, 44, 0, 0.12);
        outline: none;
    }
    .dark-theme .modern-input:focus {
        background: #14181f;
        border-color: #dfb76c;
        box-shadow: 0 0 0 4px rgba(223, 183, 108, 0.18);
    }
    .modern-input:focus + .modern-input-icon,
    .modern-input-wrapper:focus-within .modern-input-icon {
        color: #872c00;
    }
    .dark-theme .modern-input-wrapper:focus-within .modern-input-icon {
        color: #ff6b00;
    }
    .modern-eye-btn {
        position: absolute;
        right: 14px;
        background: none;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        padding: 4px;
        transition: color 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .modern-eye-btn:hover {
        color: #872c00;
    }
    .modern-help-text {
        font-size: 0.72rem;
        color: #64748b;
        font-weight: 600;
        margin-top: 4px;
        display: block;
    }

    /* Buttons */
    .btn-modern-primary {
        background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-size: 0.86rem;
        font-weight: 800;
        letter-spacing: 0.02em;
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.32);
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .btn-modern-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.45);
        color: #ffffff;
    }
    .btn-modern-primary:active {
        transform: scale(0.98);
    }

    .btn-modern-warning {
        background: linear-gradient(135deg, #872c00 0%, #ea580c 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-size: 0.86rem;
        font-weight: 800;
        letter-spacing: 0.02em;
        box-shadow: 0 4px 14px rgba(135, 44, 0, 0.32);
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .btn-modern-warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(234, 88, 12, 0.45);
        color: #ffffff;
    }
    .btn-modern-warning:active {
        transform: scale(0.98);
    }

    .btn-modern-success {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-size: 0.86rem;
        font-weight: 800;
        letter-spacing: 0.02em;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.32);
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .btn-modern-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.45);
        color: #ffffff;
    }

    /* Shield Notice Box */
    .profile-shield-notice {
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 14px;
        padding: 14px 16px;
    }
    .dark-theme .profile-shield-notice {
        background: rgba(245, 158, 11, 0.1);
        border-color: rgba(245, 158, 11, 0.25);
    }
    .notice-icon-box {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #fef3c7;
        color: #d97706;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .dark-theme .notice-icon-box {
        background: rgba(245, 158, 11, 0.2);
    }
    .notice-title {
        font-size: 0.82rem;
        font-weight: 800;
        color: #92400e;
    }
    .dark-theme .notice-title {
        color: #fcd34d;
    }
    .notice-desc {
        font-size: 0.74rem;
        color: #78350f;
        line-height: 1.5;
        margin-top: 2px;
        font-weight: 500;
    }
    .dark-theme .notice-desc {
        color: #fde68a;
    }

    /* Password Strength Meter */
    .strength-meter-bar {
        display: flex;
        gap: 4px;
        height: 4px;
    }
    .meter-segment {
        flex: 1;
        background: #e2e8f0;
        border-radius: 2px;
        transition: background 0.3s ease;
    }
    .dark-theme .meter-segment {
        background: #334155;
    }

    /* OTP Screen */
    .otp-status-badge {
        background: #fff7ed;
        border: 1px solid #fed7aa;
        border-radius: 14px;
        padding: 14px 18px;
    }
    .dark-theme .otp-status-badge {
        background: rgba(234, 88, 12, 0.12);
        border-color: rgba(234, 88, 12, 0.3);
    }
    .otp-pulse-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #ffedd5;
        color: #ea580c;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        animation: pulse 2s infinite;
        flex-shrink: 0;
    }
    .modern-otp-large-input {
        width: 100%;
        max-width: 320px;
        height: 56px;
        text-align: center;
        font-family: monospace;
        font-weight: 900;
        font-size: 1.8rem;
        letter-spacing: 0.45em;
        border-radius: 14px;
        border: 2px solid #ea580c;
        background: #ffffff;
        color: #0f172a;
        box-shadow: 0 4px 16px rgba(234, 88, 12, 0.15);
        transition: all 0.2s ease;
    }
    .dark-theme .modern-otp-large-input {
        background: #231913;
        color: #ffffff;
        border-color: #ff6b00;
    }
    .modern-otp-large-input:focus {
        border-color: #ff6b00;
        box-shadow: 0 0 0 5px rgba(234, 88, 12, 0.25);
        outline: none;
    }
    .btn-link-action {
        background: none;
        border: none;
        cursor: pointer;
        padding: 0;
        text-decoration: none;
    }
    .btn-link-action:hover {
        text-decoration: underline;
    }

    /* Mobile Tabs */
    .profile-mobile-tab-bar {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
    }
    .dark-theme .profile-mobile-tab-bar {
        background: #1e1510;
        border-color: #3a281d;
    }
    .tab-btn {
        border: none;
        background: none;
        padding: 9px 12px;
        border-radius: 10px;
        font-size: 0.76rem;
        font-weight: 800;
        color: #64748b;
        transition: all 0.2s ease;
    }
    .tab-btn.active-tab {
        background: #ffffff;
        color: #872c00;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    .dark-theme .tab-btn.active-tab {
        background: #2a1c14;
        color: #ff8c3a;
    }

    @media (max-width: 991px) {
        .tab-pane {
            display: none;
        }
        .tab-pane.active {
            display: block;
            animation: fadeIn 0.3s ease-in-out;
        }
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.08); }
    }
</style>

{{-- JAVASCRIPT LOGIC --}}
<script>
    // Tab switching for mobile
    function switchTab(paneId, btn) {
        document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
        const target = document.getElementById(paneId + '-pane');
        if (target) target.classList.add('active');

        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active-tab'));
        btn.classList.add('active-tab');
    }

    // Toggle password eye icon
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('icon-eye');
            icon.classList.add('icon-eye-off');
        } else {
            input.type = 'password';
            icon.classList.remove('icon-eye-off');
            icon.classList.add('icon-eye');
        }
    }

    // Live Password Strength Meter
    function checkPasswordStrength(password) {
        const meter1 = document.getElementById('meter-1');
        const meter2 = document.getElementById('meter-2');
        const meter3 = document.getElementById('meter-3');
        const meter4 = document.getElementById('meter-4');
        const label = document.getElementById('pwd-strength-label');

        let strength = 0;
        if (password.length >= 6) strength++;
        if (password.length >= 8) strength++;
        if (/[A-Z]/.test(password) || /[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;

        // Reset
        [meter1, meter2, meter3, meter4].forEach(m => m.style.backgroundColor = '');

        if (password.length === 0) {
            label.textContent = '';
            return;
        }

        if (strength === 1) {
            meter1.style.backgroundColor = '#ef4444';
            label.textContent = 'দুর্বল (Weak)';
            label.style.color = '#ef4444';
        } else if (strength === 2) {
            meter1.style.backgroundColor = '#f97316';
            meter2.style.backgroundColor = '#f97316';
            label.textContent = 'মোটামুটি (Fair)';
            label.style.color = '#f97316';
        } else if (strength === 3) {
            meter1.style.backgroundColor = '#3b82f6';
            meter2.style.backgroundColor = '#3b82f6';
            meter3.style.backgroundColor = '#3b82f6';
            label.textContent = 'ভালো (Good)';
            label.style.color = '#3b82f6';
        } else if (strength >= 4) {
            meter1.style.backgroundColor = '#10b981';
            meter2.style.backgroundColor = '#10b981';
            meter3.style.backgroundColor = '#10b981';
            meter4.style.backgroundColor = '#10b981';
            label.textContent = 'শক্তিশালী (Strong)';
            label.style.color = '#10b981';
        }
        checkPasswordMatch();
    }

    // Live Password Match Indicator
    function checkPasswordMatch() {
        const newPwd = document.getElementById('new_password').value;
        const conPwd = document.getElementById('con_password').value;
        const indicator = document.getElementById('pwd-match-indicator');

        if (!conPwd) {
            indicator.textContent = '';
            return;
        }

        if (newPwd === conPwd) {
            indicator.textContent = '✔ পাসওয়ার্ড মিলেছে';
            indicator.className = 'text-xs font-weight-bold text-success';
        } else {
            indicator.textContent = '✖ পাসওয়ার্ড মিলছে না';
            indicator.className = 'text-xs font-weight-bold text-danger';
        }
    }

    // --- OTP LOGIC & AJAX ---
    let pwdCountdownTimer = null;
    let pendingNewPassword = '';

    function getCsrfToken() {
        return document.querySelector('input[name="_token"]')?.value || '{{ csrf_token() }}';
    }

    function showNotification(type, message) {
        if (typeof ToastMagic !== 'undefined' && window.toastMagic) {
            if (type === 'success') window.toastMagic.success(message);
            else if (type === 'error') window.toastMagic.error(message);
            else window.toastMagic.info(message);
        } else if (typeof toastr !== 'undefined') {
            toastr[type](message);
        } else {
            alert(message);
        }
    }

    function handleSendPwdOtp(e) {
        e.preventDefault();
        const currentPwd = document.getElementById('current_password').value.trim();
        const newPwd = document.getElementById('new_password').value.trim();
        const conPwd = document.getElementById('con_password').value.trim();

        if (!currentPwd) {
            showNotification('error', 'বর্তমান পাসওয়ার্ড লিখুন।');
            return;
        }
        if (newPwd.length < 6) {
            showNotification('error', 'নতুন পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে।');
            return;
        }
        if (newPwd !== conPwd) {
            showNotification('error', 'নতুন পাসওয়ার্ড এবং কনফার্ম পাসওয়ার্ড মিলছে না!');
            return;
        }

        const btn = document.getElementById('btn-send-pwd-otp');
        const btnText = document.getElementById('btn-send-pwd-otp-text');
        btn.disabled = true;
        btnText.innerHTML = '<i class="fa fa-spinner fa-spin mr-1"></i> ভেরিফিকেশন কোড পাঠানো হচ্ছে...';

        pendingNewPassword = newPwd;
        const csrfToken = getCsrfToken();

        fetch("{{ route('profile.password.sendOtp') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
                "Accept": "application/json"
            },
            body: JSON.stringify({
                _token: csrfToken,
                password: currentPwd,
                new_password: newPwd,
                con_password: conPwd
            })
        })
        .then(res => res.json().then(data => ({ status: res.status, ok: res.ok, data })))
        .then(res => {
            btn.disabled = false;
            btnText.innerText = 'জিমেইলে ভেরিফিকেশন কোড পাঠান (Get 6-Digit OTP)';

            if (!res.ok || res.data.status === 'error') {
                showNotification('error', res.data.message || 'ভেরিফিকেশন কোড পাঠানো যায়নি।');
                return;
            }

            // Success: Switch to Step 2
            showNotification('success', res.data.message);
            if (res.data.masked_email) {
                document.getElementById('pwd-masked-email').innerText = res.data.masked_email;
            }
            document.getElementById('pwd-step-1').style.display = 'none';
            document.getElementById('pwd-step-2').style.display = 'block';
            document.getElementById('pwd_otp_input').value = '';
            document.getElementById('pwd_otp_input').focus();

            startResendCountdown(60);
        })
        .catch(err => {
            btn.disabled = false;
            btnText.innerText = 'জিমেইলে ভেরিফিকেশন কোড পাঠান (Get 6-Digit OTP)';
            showNotification('error', 'নেটওয়ার্ক এরর! অনুগ্রহ করে আবার চেষ্টা করুন।');
        });
    }

    function handleVerifyPwdOtp(e) {
        e.preventDefault();
        const otp = document.getElementById('pwd_otp_input').value.trim();
        if (otp.length !== 6) {
            showNotification('error', '৬-ডিজিটের ভেরিফিকেশন কোডটি সঠিকভাবে লিখুন।');
            return;
        }

        const btn = document.getElementById('btn-confirm-pwd-change');
        const btnText = document.getElementById('btn-confirm-pwd-text');
        btn.disabled = true;
        btnText.innerHTML = '<i class="fa fa-spinner fa-spin mr-1"></i> যাচাই করা হচ্ছে...';

        const csrfToken = getCsrfToken();

        fetch("{{ route('profile.password') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
                "Accept": "application/json"
            },
            body: JSON.stringify({
                _token: csrfToken,
                otp: otp,
                new_password: pendingNewPassword
            })
        })
        .then(res => res.json().then(data => ({ status: res.status, ok: res.ok, data })))
        .then(res => {
            btn.disabled = false;
            btnText.innerText = 'পাসওয়ার্ড পরিবর্তন সম্পন্ন করুন (Confirm & Update)';

            if (!res.ok || res.data.status === 'error') {
                showNotification('error', res.data.message || 'ভেরিফিকেশন কোডটি সঠিক নয়!');
                return;
            }

            // Success!
            showNotification('success', res.data.message || 'অভিনন্দন! আপনার পাসওয়ার্ড সফলভাবে পরিবর্তন করা হয়েছে!');
            
            // Reset inputs and return to Step 1
            document.getElementById('current_password').value = '';
            document.getElementById('new_password').value = '';
            document.getElementById('con_password').value = '';
            document.getElementById('pwd_otp_input').value = '';
            pendingNewPassword = '';

            setTimeout(() => {
                cancelPwdOtp();
            }, 1200);
        })
        .catch(err => {
            btn.disabled = false;
            btnText.innerText = 'পাসওয়ার্ড পরিবর্তন সম্পন্ন করুন (Confirm & Update)';
            showNotification('error', 'সার্ভার রেসপন্স করছে না। অনুগ্রহ করে আবার চেষ্টা করুন।');
        });
    }

    function cancelPwdOtp() {
        document.getElementById('pwd-step-2').style.display = 'none';
        document.getElementById('pwd-step-1').style.display = 'block';
        if (pwdCountdownTimer) clearInterval(pwdCountdownTimer);
    }

    function resendPwdOtp() {
        const currentPwd = document.getElementById('current_password').value.trim();
        const newPwd = pendingNewPassword || document.getElementById('new_password').value.trim();

        const resendBtn = document.getElementById('btn-resend-pwd-otp');
        resendBtn.disabled = true;
        resendBtn.innerText = 'কোড পাঠানো হচ্ছে...';

        const csrfToken = getCsrfToken();

        fetch("{{ route('profile.password.sendOtp') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
                "Accept": "application/json"
            },
            body: JSON.stringify({
                _token: csrfToken,
                password: currentPwd,
                new_password: newPwd,
                con_password: newPwd
            })
        })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(res => {
            if (res.ok && res.data.status === 'success') {
                showNotification('success', 'নতুন ভেরিফিকেশন কোড আপনার জিমেইলে পাঠানো হয়েছে!');
                startResendCountdown(60);
            } else {
                resendBtn.disabled = false;
                resendBtn.innerText = 'পুনরায় কোড পাঠান';
                showNotification('error', res.data.message || 'কোড পাঠানো সম্ভব হয়নি।');
            }
        })
        .catch(err => {
            resendBtn.disabled = false;
            resendBtn.innerText = 'পুনরায় কোড পাঠান';
            showNotification('error', 'নেটওয়ার্ক এরর!');
        });
    }

    function startResendCountdown(seconds) {
        const resendBtn = document.getElementById('btn-resend-pwd-otp');
        resendBtn.disabled = true;
        let remaining = seconds;

        if (pwdCountdownTimer) clearInterval(pwdCountdownTimer);

        pwdCountdownTimer = setInterval(() => {
            remaining--;
            resendBtn.innerText = `পুনরায় কোড পাঠান (${remaining}s)`;
            if (remaining <= 0) {
                clearInterval(pwdCountdownTimer);
                resendBtn.disabled = false;
                resendBtn.innerText = 'পুনরায় কোড পাঠান';
            }
        }, 1000);
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (window.location.hash === '#security' || window.location.search.includes('tab=security')) {
            const secBtn = document.querySelectorAll('.tab-btn')[1];
            if (secBtn) {
                switchTab('security-settings', secBtn);
            }
        }
    });
</script>
@endsection
