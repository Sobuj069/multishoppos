<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Models\User;
use App\Models\SaasTenant;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Contracts\LogoutResponse;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::loginView(function () {
            return view('auth.login');
        });

        Fortify::registerView(function () {
            $comName = 'SM Cloud IT POS';
            $systemLogo = url('backend/images/pwa-icon-192-v3.png');
            try {
                $setting = \Illuminate\Support\Facades\DB::table('business_settings')->where('type', 'system_logo')->first();
                if ($setting && !empty($setting->value)) {
                    $customPath = 'uploads/system/' . $setting->value;
                    if (file_exists(public_path($customPath))) {
                        $systemLogo = url($customPath);
                    }
                }
                $nameSetting = \Illuminate\Support\Facades\DB::table('business_settings')->where('type', 'com_name')->first();
                if ($nameSetting && !empty($nameSetting->value)) {
                    $comName = $nameSetting->value;
                }
            } catch (\Throwable $e) {}

            $slides = [
                'https://images.unsplash.com/photo-1556742049-0a67e557224d?q=80&w=1600&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1600&auto=format&fit=crop',
                url('backend/images/default_login_bg.png')
            ];

            return view('auth.register', compact('comName', 'systemLogo', 'slides'));
        });

        // Strict Multi-Tenant & User Inactivity Verification on Login
        Fortify::authenticateUsing(function (Request $request) {
            $username = $request->input(Fortify::username());

            $user = User::where('email', $username)
                ->orWhere('phone', $username)
                ->orWhere('name', $username)
                ->first();

            if ($user && Hash::check($request->password, $user->password)) {
                // Check 1: User active status
                if ((int)$user->status !== 1) {
                    throw ValidationException::withMessages([
                        Fortify::username() => ['আপনার অ্যাকাউন্টটি নিষ্ক্রিয় (Inactive) করা রয়েছে। অনুগ্রহ করে অ্যাডমিনের সাথে যোগাযোগ করুন।'],
                    ]);
                }

                // Check 2: Strict Tenant 14-Day Free Trial & Approval Verification
                // SuperAdmins & Platform Owners are 100% exempt from any lock
                $systemEmails = [
                    'demopos@smcloud.com',
                    'superadmin@smcloud.com',
                    'admin@smcloud.com',
                    'demouser@gmail.com',
                    'dreampos@smcloud.com',
                    'demopos@smcloudit.top',
                    'johirulsobuj03@gmail.com',
                    'johirulsobuj341@gmail.com',
                ];

                if (!empty($user->tenant_id) && !$user->isSuperAdmin() && (int)$user->id !== 1 && !in_array(strtolower(trim($user->email)), $systemEmails)) {
                    $tenant = SaasTenant::find($user->tenant_id);
                    if ($tenant) {
                        if ($tenant->isLocked() || $tenant->isTrialExpired() || $tenant->isExpired()) {
                            $whatsappNumber = '017121551970';
                            $storeName = $tenant->company_name ?: $tenant->name;
                            $userEmail = $user->email;
                            $waMessage = "Hello SuperAdmin, amar store '{$storeName}' ({$userEmail}) er 14-days free trial sesh hoyeche. Please amar account approve kore din.";
                            $waUrl = "https://wa.me/88{$whatsappNumber}?text=" . urlencode($waMessage);

                            session()->flash('trial_expired_modal', true);
                            session()->flash('trial_expired_tenant_name', $storeName);
                            session()->flash('trial_expired_user_email', $userEmail);
                            session()->flash('trial_expired_whatsapp', $whatsappNumber);
                            session()->flash('trial_expired_wa_url', $waUrl);
                            session()->flash('trial_expired_date', $tenant->trial_ends_at ? $tenant->trial_ends_at->format('d M Y') : ($tenant->created_at ? $tenant->created_at->copy()->addDays(14)->format('d M Y') : '14 Days'));

                            throw ValidationException::withMessages([
                                Fortify::username() => [
                                    "আপনার ১৪ দিনের ফ্রি ট্রায়ালের মেয়াদ শেষ হয়েছে! অ্যাকাউন্ট চালু করতে সুপারঅ্যাডমিনের সাথে হোয়াটসঅ্যাপে ({$whatsappNumber}) যোগাযোগ করুন।"
                                ],
                            ]);
                        }

                        if (in_array($tenant->status, ['suspended', 'cancelled', 'inactive'])) {
                            $whatsappNumber = '017121551970';
                            $storeName = $tenant->company_name ?: $tenant->name;
                            $userEmail = $user->email;
                            $waMessage = "Hello SuperAdmin, amar store '{$storeName}' ({$userEmail}) suspended ache. Please check.";
                            $waUrl = "https://wa.me/88{$whatsappNumber}?text=" . urlencode($waMessage);

                            session()->flash('trial_expired_modal', true);
                            session()->flash('trial_expired_tenant_name', $storeName);
                            session()->flash('trial_expired_user_email', $userEmail);
                            session()->flash('trial_expired_whatsapp', $whatsappNumber);
                            session()->flash('trial_expired_wa_url', $waUrl);

                            throw ValidationException::withMessages([
                                Fortify::username() => ['আপনার মার্চেন্ট স্টোর সাময়িকভাবে স্থগিত বা নিষ্ক্রিয় (Suspended) করা হয়েছে। সুপারঅ্যাডমিনের হোয়াটসঅ্যাপে (' . $whatsappNumber . ') যোগাযোগ করুন।'],
                            ]);
                        }
                    }
                }

                return $user;
            }

            return null;
        });

        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        Fortify::authenticateThrough(function (Request $request) {
            return array_filter([
                config('fortify.limiters.login') ? null : null,
                \Laravel\Fortify\Actions\AttemptToAuthenticate::class,
                \Laravel\Fortify\Actions\PrepareAuthenticatedSession::class,
            ]);
        });

        // Custom Logout Response to flash message correctly after session invalidation
        $this->app->instance(LogoutResponse::class, new class implements LogoutResponse {
            public function toResponse($request)
            {
                return redirect('/')->with('success', 'You have been logged out safely.');
            }
        });
    }
}
