@extends('backend.layouts.master')
@section('section-title', __('User Profile'))
@section('page-title', __('Profile'))

@section('content')
    <div class="flex md:hidden items-center justify-center p-1 bg-slate-100 dark:bg-slate-800/50 rounded-2xl mt-3 mb-4 border border-slate-200 dark:border-slate-700 mx-2">
        <button onclick="switchTab('basic-info', this)" class="tab-btn active-tab flex-1 py-2.5 px-4 rounded-xl text-[12px] font-black uppercase tracking-wider transition-all flex items-center justify-center gap-2 focus:outline-none focus:ring-0">
            <i class="feather icon-user text-sm"></i> {{ __('Info') }}
        </button>
        <button onclick="switchTab('security-settings', this)" class="tab-btn flex-1 py-2.5 px-4 rounded-xl text-[12px] font-black uppercase tracking-wider transition-all text-slate-500 flex items-center justify-center gap-2 focus:outline-none focus:ring-0">
            <i class="feather icon-lock text-sm"></i> {{ __('Security') }}
        </button>
    </div>

    <style>
        .tab-btn { -webkit-tap-highlight-color: transparent !important; }
        .tab-btn:focus, .tab-btn:active, .tab-btn:visited { outline: none !important; box-shadow: none !important; border: none !important; -webkit-tap-highlight-color: transparent !important; }
        .tight-gap > [class*="col-"] { padding-left: 8px !important; padding-right: 8px !important; }
        .tight-gap { margin-left: -8px !important; margin-right: -8px !important; }
    </style>

    <div class="row tight-gap pt-1">
        {{-- Profile Information Card --}}
        <div id="basic-info-pane" class="col-md-6 mb-4 tab-pane active">
            <div class="card card_style border-0 shadow-sm overflow-hidden text-left">
                <div class="card-header flex items-center gap-3 bg-slate-50/50 dark:bg-slate-800/50 py-4 px-4 border-b border-slate-100 dark:border-slate-700">
                    <div class="w-10 h-10 flex items-center justify-center bg-blue-500/10 text-blue-500 rounded-xl">
                        <i class="feather icon-user text-lg"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 text-[15px] font-black text-slate-700 dark:text-slate-200 uppercase tracking-widest">{{ __('Basic Information') }}</h5>
                        <p class="mb-0 text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mt-0.5">{{ __('Manage your identity details') }}</p>
                    </div>
                </div>
                <div class="card-body p-4 pt-1">
                    <form action="{{ route('profile.update') }}" method="POST" class="mt-3">
                        @csrf
                        <input type="hidden" name="id" value="{{ $data->id }}">
                        
                        <div class="form-group mb-4">
                            <label class="text-[12px] font-bold text-slate-600 dark:text-slate-400 mb-2 block uppercase tracking-wide">{{ __('Full Name / Username') }} <span class="text-danger">*</span></label>
                            <div class="relative">
                                <i class="feather icon-edit-2 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                                <input class="form-control !pl-11 h-12 bg-slate-50 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700 focus:border-blue-400 rounded-xl transition-all font-semibold" type="text" name="name" value="{{ $data->name }}" placeholder="Enter username / full name" required>
                            </div>
                            @if($errors->has('name'))
                                <div class="errors text-red-500 text-[11px] mt-1 font-bold italic">{{ $errors->first('name') }}</div>
                            @endif
                        </div>

                        <div class="form-group mb-4">
                            <label class="text-[12px] font-bold text-slate-600 dark:text-slate-400 mb-2 block uppercase tracking-wide">{{ __('Authentic Email Address') }} <span class="text-danger">*</span></label>
                            <div class="relative">
                                <i class="feather icon-mail absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                                <input class="form-control !pl-11 h-12 bg-slate-50 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700 focus:border-blue-400 rounded-xl transition-all font-semibold" type="email" value="{{ $data->email }}" name="email" placeholder="email@example.com" required>
                            </div>
                            @if($errors->has('email'))
                                <div class="errors text-red-500 text-[11px] mt-1 font-bold italic">{{ $errors->first('email') }}</div>
                            @endif
                        </div>

                        <div class="form-group mb-4">
                            <label class="text-[12px] font-bold text-slate-600 dark:text-slate-400 mb-2 block uppercase tracking-wide">{{ __('Phone Number') }} <span class="text-danger">*</span></label>
                            <div class="relative">
                                <i class="feather icon-phone absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                                <input type="text" class="form-control !pl-11 h-12 bg-slate-50 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700 focus:border-blue-400 rounded-xl transition-all font-semibold" name="phone" value="{{ $data->phone }}" placeholder="+880 1XXX XXXXXX" required>
                            </div>
                            @if($errors->has('phone'))
                                <div class="errors text-red-500 text-[11px] mt-1 font-bold italic">{{ $errors->first('phone') }}</div>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-primary !bg-blue-600 !text-white w-full h-12 flex items-center justify-center gap-2 rounded-xl text-[13px] font-black uppercase tracking-widest shadow-lg shadow-blue-500/30 hover:-translate-y-0.5 transition-all active:scale-[0.98] border-0">
                            <i class="feather icon-check-circle"></i> {{ __('Save Changes') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Password Change Card --}}
        <div id="security-settings-pane" class="col-md-6 mb-4 tab-pane">
            <div class="card card_style border-0 shadow-sm overflow-hidden text-left">
                <div class="card-header flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50 py-4 px-4 border-b border-slate-100 dark:border-slate-700">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 flex items-center justify-center bg-orange-500/10 text-orange-500 rounded-xl">
                            <i class="feather icon-lock text-lg"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 text-[15px] font-black text-slate-700 dark:text-slate-200 uppercase tracking-widest">{{ __('Security Settings') }}</h5>
                            <p class="mb-0 text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mt-0.5">{{ __('Ensure your account security') }}</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-950/40 dark:text-amber-300 dark:border-amber-800/50">
                        <i class="feather icon-shield text-[10px]"></i> Gmail OTP Protected
                    </span>
                </div>

                <div class="card-body p-4 pt-3">
                    {{-- Alert Banner --}}
                    <div class="mb-4 p-3 rounded-xl bg-blue-50/60 dark:bg-blue-950/30 border border-blue-100 dark:border-blue-900/40 text-left">
                        <div class="flex items-start gap-2.5">
                            <i class="feather icon-shield text-blue-600 dark:text-blue-400 text-sm mt-0.5"></i>
                            <div class="text-[12px] text-slate-600 dark:text-slate-300 leading-relaxed font-medium">
                                সর্বোচ্চ সুরক্ষার জন্য পাসওয়ার্ড পরিবর্তন করার সময় আপনার রেজিস্টার্ড জিমেইলে (<strong class="text-blue-600 dark:text-blue-400 font-bold">{{ $data->email }}</strong>) ৬-ডিজিটের ভেরিফিকেশন কোড পাঠানো হবে।
                            </div>
                        </div>
                    </div>

                    {{-- Step 1: Password Inputs Form --}}
                    <div id="pwd-step-1">
                        <form id="pwd-request-form" onsubmit="handleSendPwdOtp(event)">
                            @csrf
                            <input type="hidden" name="id" value="{{ $data->id }}">
                            
                            <div class="form-group mb-4">
                                <label class="text-[12px] font-bold text-slate-600 dark:text-slate-400 mb-2 block uppercase tracking-wide">{{ __('Current Password') }} <span class="text-danger">*</span></label>
                                <div class="relative">
                                    <i class="feather icon-shield absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                                    <input class="form-control !pl-11 h-12 bg-slate-50 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700 focus:border-blue-400 rounded-xl transition-all" type="password" name="password" id="current_password" placeholder="বর্তমান পাসওয়ার্ড লিখুন" required>
                                    <button type="button" onclick="togglePassword('current_password', this)" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-blue-500 transition-colors">
                                        <i class="feather icon-eye text-sm"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <label class="text-[12px] font-bold text-slate-600 dark:text-slate-400 mb-2 block uppercase tracking-wide">{{ __('New Password') }} <span class="text-danger">*</span></label>
                                <div class="relative">
                                    <i class="feather icon-key absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                                    <input class="form-control !pl-11 h-12 bg-slate-50 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700 focus:border-blue-400 rounded-xl transition-all" type="password" name="new_password" id="new_password" placeholder="নতুন পাসওয়ার্ড লিখুন (কমপক্ষে ৬ অক্ষর)" minlength="6" required>
                                    <button type="button" onclick="togglePassword('new_password', this)" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-blue-500 transition-colors">
                                        <i class="feather icon-eye text-sm"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="form-group mb-4">
                                <label class="text-[12px] font-bold text-slate-600 dark:text-slate-400 mb-2 block uppercase tracking-wide">{{ __('Confirm New Password') }} <span class="text-danger">*</span></label>
                                <div class="relative">
                                    <i class="feather icon-check-square absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                                    <input type="password" class="form-control !pl-11 h-12 bg-slate-50 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700 focus:border-blue-400 rounded-xl transition-all" name="con_password" id="con_password" placeholder="নতুন পাসওয়ার্ড পুনরায় লিখুন" minlength="6" required>
                                    <button type="button" onclick="togglePassword('con_password', this)" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-blue-500 transition-colors">
                                        <i class="feather icon-eye text-sm"></i>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" id="btn-send-pwd-otp" class="btn btn-warning !bg-orange-500 !text-white w-full h-12 flex items-center justify-center gap-2 rounded-xl text-[13px] font-black uppercase tracking-widest shadow-lg shadow-orange-500/30 hover:-translate-y-0.5 transition-all active:scale-[0.98] border-0">
                                <i class="feather icon-mail"></i> <span id="btn-send-pwd-otp-text">জিমেইলে ভেরিফিকেশন কোড পাঠান (Get OTP)</span>
                            </button>
                        </form>
                    </div>

                    {{-- Step 2: OTP Verification Form (Hidden until OTP is sent) --}}
                    <div id="pwd-step-2" style="display: none;">
                        <div class="p-3.5 mb-4 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/40 text-left">
                            <div class="flex items-start gap-2.5">
                                <span class="text-xl">📩</span>
                                <div>
                                    <div class="text-[13px] font-black text-amber-800 dark:text-amber-300">ভেরিফিকেশন কোড পাঠানো হয়েছে!</div>
                                    <div class="text-[11.5px] text-slate-600 dark:text-slate-300 mt-0.5 leading-relaxed">
                                        আপনার জিমেইল <span id="pwd-masked-email" class="font-bold text-amber-700 dark:text-amber-400">{{ $data->email }}</span>-এ ৬ ডিজিটের কোড পাঠানো হয়েছে। ইনবক্স অথবা স্প্যাম ফোল্ডার চেক করুন।
                                    </div>
                                </div>
                            </div>
                        </div>

                        <form id="pwd-verify-form" onsubmit="handleVerifyPwdOtp(event)">
                            @csrf
                            <input type="hidden" name="id" value="{{ $data->id }}">
                            
                            <div class="form-group mb-4">
                                <label class="text-[12px] font-black text-slate-700 dark:text-slate-300 mb-2 block uppercase tracking-wide text-center">
                                    ৬-ডিজিট ভেরিফিকেশন কোড (OTP) লিখুন <span class="text-danger">*</span>
                                </label>
                                <div class="relative">
                                    <input type="text" id="pwd_otp_input" name="otp" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" autocomplete="one-time-code" placeholder="0 0 0 0 0 0" required
                                        class="form-control h-14 text-center font-mono font-black text-2xl tracking-[0.4em] bg-white dark:bg-slate-800 border-2 border-orange-400 focus:border-orange-500 focus:ring-4 focus:ring-orange-400/20 rounded-xl transition-all shadow-sm">
                                </div>
                            </div>

                            <div class="flex items-center justify-between mb-4 px-1 text-xs text-slate-500 font-semibold">
                                <button type="button" onclick="cancelPwdOtp()" class="text-slate-500 hover:text-slate-700 dark:hover:text-slate-300 flex items-center gap-1">
                                    <i class="feather icon-arrow-left"></i> পূর্ববর্তী পেজে ফিরুন
                                </button>
                                <div>
                                    <button type="button" id="btn-resend-pwd-otp" onclick="resendPwdOtp()" class="text-orange-600 dark:text-orange-400 hover:underline font-bold" disabled>
                                        পুনরায় কোড পাঠান (<span id="resend-countdown">60</span>s)
                                    </button>
                                </div>
                            </div>

                            <button type="submit" id="btn-confirm-pwd-change" class="btn btn-success !bg-emerald-600 !text-white w-full h-12 flex items-center justify-center gap-2 rounded-xl text-[13px] font-black uppercase tracking-widest shadow-lg shadow-emerald-500/30 hover:-translate-y-0.5 transition-all active:scale-[0.98] border-0">
                                <i class="feather icon-check-circle"></i> <span id="btn-confirm-pwd-text">পাসওয়ার্ড পরিবর্তন সম্পন্ন করুন (Confirm)</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media (max-width: 767px) {
            .tab-pane { display: none; }
            .tab-pane.active { display: block; animation: fadeIn 0.3s ease-in-out; }
            .active-tab { background: white !important; box-shadow: 0 4px 12px rgba(0,0,0,0.08); color: #2563eb !important; border: 1px solid #e2e8f0; }
            body.dark-theme .active-tab { background: #334155 !important; color: #60a5fa !important; border-color: #475569 !important; box-shadow: 0 4px 12px rgba(0,0,0,0.2); }
        }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>

    <script>
        function switchTab(paneId, btn) {
            // Hide all panes on mobile
            document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
            // Show selected pane
            document.getElementById(paneId + '-pane').classList.add('active');
            
            // Toggle button styles
            document.querySelectorAll('.tab-btn').forEach(b => {
                b.classList.remove('active-tab');
                b.classList.remove('text-blue-600');
                b.classList.add('text-slate-500');
            });
            btn.classList.add('active-tab');
            btn.classList.remove('text-slate-500');
        }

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

        // --- PASSWORD CHANGE OTP LOGIC ---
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
            btnText.innerHTML = '<i class="fa fa-spinner fa-spin"></i> ভেরিফিকেশন কোড পাঠানো হচ্ছে...';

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
                btnText.innerText = 'জিমেইলে ভেরিফিকেশন কোড পাঠান (Get OTP)';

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
                btnText.innerText = 'জিমেইলে ভেরিফিকেশন কোড পাঠান (Get OTP)';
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
            btnText.innerHTML = '<i class="fa fa-spinner fa-spin"></i> যাচাই করা হচ্ছে...';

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
                btnText.innerText = 'পাসওয়ার্ড পরিবর্তন সম্পন্ন করুন (Confirm)';

                if (!res.ok || res.data.status === 'error') {
                    showNotification('error', res.data.message || 'ভেরিফিকেশন কোডটি সঠিক নয়!');
                    return;
                }

                // Success!
                showNotification('success', res.data.message || 'পাসওয়ার্ড সফলভাবে পরিবর্তন করা হয়েছে!');
                
                // Reset inputs and return to Step 1
                document.getElementById('current_password').value = '';
                document.getElementById('new_password').value = '';
                document.getElementById('con_password').value = '';
                document.getElementById('pwd_otp_input').value = '';
                pendingNewPassword = '';

                setTimeout(() => {
                    cancelPwdOtp();
                }, 1000);
            })
            .catch(err => {
                btn.disabled = false;
                btnText.innerText = 'পাসওয়ার্ড পরিবর্তন সম্পন্ন করুন (Confirm)';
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
