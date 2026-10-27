<?php

namespace App\Http\Controllers\Saas;

use App\Http\Controllers\Controller;
use App\Models\SaasPlan;
use App\Models\SaasTenant;
use App\Models\SaasSubscription;
use App\Models\User;
use App\Models\Branch;
use App\Models\BankAccount;
use App\Models\Unit;
use App\Services\TenantManager;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SaasSignupController extends Controller
{
    public function __construct()
    {
        TenantManager::ensureTablesExist();
    }

    public function pricing()
    {
        if (is_frontend_landing_disabled()) {
            return redirect()->route('login');
        }

        $plans = SaasPlan::where('is_active', true)->orderBy('sort_order')->get();
        return view('saas.frontend.pricing', compact('plans'));
    }

    public function showSignup(Request $request)
    {
        if (is_frontend_landing_disabled()) {
            return redirect()->route('login');
        }

        $plans = SaasPlan::where('is_active', true)->orderBy('sort_order')->get();
        $selectedPlan = $request->has('plan') ? SaasPlan::where('slug', $request->plan)->first() : $plans->first();

        return view('saas.frontend.signup', compact('plans', 'selectedPlan'));
    }

    public function processSignup(Request $request)
    {
        // Auto-sanitize slug from raw inputs (handles URLs, domains, spaces, uppercase, etc.)
        $domainSlug = SaasTenant::sanitizeSlug($request->domain_slug, $request->company_name);
        $request->merge(['domain_slug' => $domainSlug]);

        $request->validate([
            'company_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:saas_tenants,email|unique:users,email',
            'phone' => 'required|string|max:20',
            'domain_slug' => 'required|string|max:60|unique:saas_tenants,domain_slug',
            'password' => 'required|string|min:6|confirmed',
            'plan_id' => 'required|exists:saas_plans,id',
        ], [
            'domain_slug.unique' => 'The shop address "' . $domainSlug . '" is already taken. Please choose another name or identifier.',
            'domain_slug.required' => 'Please provide a shop name or web address.',
        ]);

        $plan = SaasPlan::findOrFail($request->plan_id);

        // 1. Create Tenant Record
        $tenant = SaasTenant::create([
            'name' => $request->name,
            'company_name' => $request->company_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'domain_slug' => $domainSlug,
            'plan_id' => $plan->id,
            'status' => 'trial',
            'trial_ends_at' => Carbon::now()->addDays(14),
            'subscription_ends_at' => Carbon::now()->addDays(14),
        ]);

        // 2. Create Trial Subscription
        SaasSubscription::create([
            'tenant_id' => $tenant->id,
            'plan_id' => $plan->id,
            'starts_at' => Carbon::now(),
            'ends_at' => Carbon::now()->addDays(14),
            'billing_cycle' => 'trial',
            'amount' => 0,
            'payment_status' => 'paid',
            'payment_method' => 'trial',
            'invoice_no' => 'TRIAL-' . strtoupper(Str::random(6)),
            'notes' => '14-Day Free Trial Onboarding',
        ]);

        // 3. Create Dedicated Branch for This New Tenant
        $branch = Branch::create([
            'name' => $request->company_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => 'Head Office',
            'tenant_id' => $tenant->id,
            'status' => 1,
        ]);

        // Create default Walk-in Customer for this new branch
        \App\Models\Customer::firstOrCreate(
            ['name' => 'Walk-in Customer', 'branch_id' => $branch->id],
            [
                'phone' => $request->phone ?: '0000000000',
                'address' => 'Dhaka, Bangladesh',
                'status' => 1,
            ]
        );

        // 4. Create Tenant Administrator User Linked to Their Own Branch & Tenant
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'branch_id' => $branch->id,
            'tenant_id' => $tenant->id,
            'role_id' => 1,
            'status' => 1,
        ]);

        // 5. Establish Isolated Session Context
        session([
            'branch_id' => $branch->id,
            'branch_name' => $branch->name,
            'branch_filter_id' => $branch->id,
            'saas_active_tenant_id' => $tenant->id,
        ]);

        // 6. Log in the newly registered merchant
        auth()->login($user);
        TenantManager::setTenant($tenant);

        return redirect()->route('dashboard')
            ->with('success', "Welcome to {$tenant->company_name}! Your 14-day free trial has been activated.");
    }
}