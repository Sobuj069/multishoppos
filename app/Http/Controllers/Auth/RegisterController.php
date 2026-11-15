<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\SaasPlan;
use App\Models\SaasSubscription;
use App\Models\SaasTenant;
use App\Models\User;
use App\Services\RegistrationMailService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    /**
     * Show the unified edge-to-edge registration form
     */
    public function showRegisterForm()
    {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }

        $comName = 'SM Cloud IT POS';
        $systemLogo = url('backend/images/pwa-icon-192-v3.png');

        try {
            $setting = DB::table('business_settings')->where('type', 'system_logo')->first();
            if ($setting && !empty($setting->value)) {
                $customPath = 'uploads/system/' . $setting->value;
                if (file_exists(public_path($customPath))) {
                    $systemLogo = url($customPath);
                }
            }
            $nameSetting = DB::table('business_settings')->where('type', 'com_name')->first();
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
    }

    /**
     * Send OTP Verification code to Gmail
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'name' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'company_name' => 'nullable|string|max:150',
        ], [
            'email.required' => 'একটি সঠিক জিমেইল বা ইমেইল এড্রেস প্রদান করুন।',
            'email.email' => 'দয়া করে একটি সঠিক ও সক্রিয় জিমেইল এড্রেস লিখুন।',
        ]);

        $email = strtolower(trim($request->email));

        // Enforce valid email syntax
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json([
                'status' => 'error',
                'message' => 'অনুগ্রহ করে একটি সঠিক ও অথেনটিক জিমেইল এড্রেস লিখুন।',
            ], 422);
        }

        // Check if email already registered
        if (User::where('email', $email)->exists()) {
            return response()->json([
                'status' => 'error',
                'message' => 'এই জিমেইল আইডি দিয়ে ইতিমধ্যে একাউন্ট খোলা রয়েছে! অনুগ্রহ করে সরাসরি লগইন করুন।',
            ], 422);
        }

        // Generate 6-digit OTP
        $otp = (string) mt_rand(100000, 999999);
        $cacheKey = 'reg_otp_' . md5($email);

        Cache::put($cacheKey, [
            'otp' => $otp,
            'name' => $request->name ?: '',
            'email' => $email,
            'phone' => $request->phone ?: '',
            'company_name' => $request->company_name ?: '',
        ], 600); // 10 minutes

        // Send OTP via Mail Service
        $mailResult = RegistrationMailService::sendOtp($email, $request->name ?: '', $otp);

        if (empty($mailResult['email_sent'])) {
            $errDetail = !empty($mailResult['error']) ? ' (' . substr($mailResult['error'], 0, 100) . ')' : '';
            return response()->json([
                'status' => 'error',
                'message' => 'জিমেইলে ভেরিফিকেশন কোড পাঠানো সম্ভব হয়নি' . $errDetail . '। অনুগ্রহ করে সার্ভারের ইন্টারনেট/মেইল কনফিগারেশন চেক করুন।',
            ], 422);
        }

        return response()->json([
            'status' => 'success',
            'message' => '৬-ডিজিটের ভেরিফিকেশন কোড আপনার জিমেইলে (' . $email . ') পাঠানো হয়েছে। আপনার ইনবক্স অথবা স্প্যাম ফোল্ডার চেক করুন।',
            'email' => $email,
        ]);
    }

    /**
     * Verify OTP, Auto-generate Username & Password, Create Account & Send Credentials
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string|size:6',
        ], [
            'otp.required' => '৬-ডিজিটের ভেরিফিকেশন কোড লিখুন।',
            'otp.size' => 'ভেরিফিকেশন কোডটি অবশ্যই ৬ ডিজিটের হতে হবে।',
        ]);

        $email = strtolower(trim($request->email));
        $cacheKey = 'reg_otp_' . md5($email);
        $cached = Cache::get($cacheKey);

        if (!$cached) {
            return response()->json([
                'status' => 'error',
                'message' => 'ভেরিফিকেশন কোডের মেয়াদ শেষ হয়ে গেছে বা পাওয়া যায়নি। অনুগ্রহ করে আবার কোড পাঠান।',
            ], 422);
        }

        if (trim($cached['otp']) !== trim($request->otp)) {
            return response()->json([
                'status' => 'error',
                'message' => 'ভেরিফিকেশন কোডটি সঠিক নয়! অনুগ্রহ করে জিমেইল চেক করে পুনরায় চেষ্টা করুন।',
            ], 422);
        }

        // OTP is valid! Remove from cache
        Cache::forget($cacheKey);

        // 1. Auto-generate Username matching Gmail info
        $emailParts = explode('@', $email);
        $baseHandle = strtolower($emailParts[0]);
        // Remove dots, underscores, special characters for clean alphanumeric username
        $cleanHandle = preg_replace('/[^a-z0-9]/', '', $baseHandle);
        if (strlen($cleanHandle) < 3) {
            $cleanHandle = 'user';
        }

        $username = $cleanHandle;
        $counter = 1;
        while (User::where('name', $username)->orWhere('email', $username)->exists()) {
            $username = $cleanHandle . mt_rand(10, 999);
            $counter++;
            if ($counter > 20) {
                $username = $cleanHandle . time();
                break;
            }
        }

        // 2. Auto-generate strong secure initial password
        $plainPassword = 'Sm@' . mt_rand(100000, 999999);

        $name = !empty($cached['name']) ? $cached['name'] : $username;
        $phone = !empty($cached['phone']) ? $cached['phone'] : '017' . mt_rand(10000000, 99999999);
        $companyName = !empty($cached['company_name']) ? $cached['company_name'] : ($name . ' POS');

        $tenantId = null;
        $branchId = 1;

        // 3. Create Tenant & Branch if SaaS tables exist
        try {
            if (class_exists(SaasTenant::class)) {
                $domainSlug = SaasTenant::sanitizeSlug($username, $companyName);
                $origSlug = $domainSlug;
                $sCount = 1;
                while (SaasTenant::where('domain_slug', $domainSlug)->exists()) {
                    $domainSlug = $origSlug . '-' . mt_rand(10, 99);
                    $sCount++;
                }

                $plan = SaasPlan::where('is_active', true)->orderBy('sort_order')->first();
                $planId = $plan ? $plan->id : 1;

                $tenant = SaasTenant::create([
                    'name' => $name,
                    'company_name' => $companyName,
                    'email' => $email,
                    'phone' => $phone,
                    'domain_slug' => $domainSlug,
                    'plan_id' => $planId,
                    'status' => 'trial',
                    'trial_ends_at' => Carbon::now()->addDays(14),
                    'subscription_ends_at' => Carbon::now()->addDays(14),
                ]);
                $tenantId = $tenant->id;

                if (class_exists(SaasSubscription::class)) {
                    SaasSubscription::create([
                        'tenant_id' => $tenant->id,
                        'plan_id' => $planId,
                        'starts_at' => Carbon::now(),
                        'ends_at' => Carbon::now()->addDays(14),
                        'billing_cycle' => 'trial',
                        'amount' => 0,
                        'payment_status' => 'paid',
                        'payment_method' => 'trial',
                        'invoice_no' => 'TRIAL-' . strtoupper(Str::random(6)),
                        'notes' => '14-Day Free Trial Auto-Registration',
                    ]);
                }

                // Dedicated Branch
                $branch = Branch::create([
                    'name' => $companyName,
                    'phone' => $phone,
                    'email' => $email,
                    'address' => 'Head Office',
                    'tenant_id' => $tenant->id,
                    'status' => 1,
                ]);
                $branchId = $branch->id;

                // Walk-in Customer
                if (class_exists(Customer::class)) {
                    Customer::firstOrCreate(
                        ['name' => 'Walk-in Customer', 'branch_id' => $branch->id],
                        ['phone' => $phone, 'address' => 'Dhaka, Bangladesh', 'status' => 1]
                    );
                }
            } else {
                $firstBranch = Branch::first();
                $branchId = $firstBranch ? $firstBranch->id : 1;
            }
        } catch (\Throwable $te) {
            Log::warning("SaaS tenant auto-creation fallback: " . $te->getMessage());
            $firstBranch = Branch::first();
            $branchId = $firstBranch ? $firstBranch->id : 1;
        }

        // 4. Create User Record
        $user = User::create([
            'name' => $username,
            'email' => $email,
            'phone' => $phone,
            'password' => Hash::make($plainPassword),
            'branch_id' => $branchId,
            'tenant_id' => $tenantId,
            'role_id' => 1,
            'status' => 1,
        ]);

        // 5. Send Credentials directly to user's Gmail
        RegistrationMailService::sendCredentials($email, $name, $username, $plainPassword);

        return response()->json([
            'status' => 'success',
            'message' => 'অভিনন্দন! আপনার একাউন্ট সফলভাবে তৈরি হয়েছে এবং লগইন ইউজারনেম ও পাসওয়ার্ড আপনার জিমেইলে পাঠানো হয়েছে।',
            'username' => $username,
            'password' => $plainPassword,
            'email' => $email,
            'login_url' => route('login'),
        ]);
    }
}
