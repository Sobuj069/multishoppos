<?php

namespace App\Http\Controllers\Saas;

use App\Http\Controllers\Controller;
use App\Models\SaasTenant;
use App\Models\SaasPlan;
use App\Models\SaasSubscription;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\User;
use App\Services\TenantManager;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class SaasTenantController extends Controller
{
    public function __construct()
    {
        TenantManager::ensureTablesExist();
    }

    public function index(Request $request)
    {
        $query = SaasTenant::with(['plan', 'activeSubscription'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('company_name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('domain_slug', 'like', "%{$s}%");
            });
        }

        $tenants = $query->paginate(15);
        $plans = SaasPlan::where('is_active', true)->orderBy('sort_order')->get();
        if ($plans->isEmpty()) {
            $plans = SaasPlan::orderBy('sort_order')->get();
        }

        return view('saas.admin.tenants.index', compact('tenants', 'plans'));
    }

    public function create()
    {
        $plans = SaasPlan::where('is_active', true)->orderBy('sort_order')->get();
        if ($plans->isEmpty()) {
            $plans = SaasPlan::orderBy('sort_order')->get();
        }
        return view('saas.admin.tenants.create', compact('plans'));
    }

    public function store(Request $request)
    {
        $domainSlug = SaasTenant::sanitizeSlug($request->domain_slug, $request->company_name);
        $customDomain = SaasTenant::sanitizeCustomDomain($request->custom_domain);
        $request->merge([
            'domain_slug' => $domainSlug,
            'custom_domain' => $customDomain,
        ]);

        $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'email' => 'required|email|unique:saas_tenants,email',
            'phone' => 'nullable|string|max:30',
            'password' => 'nullable|string|min:6',
            'domain_slug' => 'required|string|max:60|unique:saas_tenants,domain_slug',
            'custom_domain' => 'nullable|string|max:255|unique:saas_tenants,custom_domain',
            'plan_id' => 'required|exists:saas_plans,id',
            'status' => 'required|in:trial,active,suspended,expired,cancelled',
        ], [
            'domain_slug.unique' => 'The subdomain identifier "' . $domainSlug . '" is already in use.',
            'custom_domain.unique' => 'The custom domain "' . $customDomain . '" is already assigned to another tenant.',
        ]);

        $plan = SaasPlan::findOrFail($request->plan_id);

        $tenant = SaasTenant::create([
            'name' => $request->name,
            'company_name' => $request->company_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'domain_slug' => $domainSlug,
            'custom_domain' => $customDomain,
            'plan_id' => $plan->id,
            'status' => $request->status,
            'trial_ends_at' => $request->status === 'trial' ? Carbon::now()->addDays(14) : null,
            'subscription_ends_at' => $request->status === 'active' ? Carbon::now()->addMonths(1) : null,
            'settings_json' => [
                'website_permission' => $request->has('website_permission'),
            ],
        ]);

        if ($request->status === 'active') {
            SaasSubscription::create([
                'tenant_id' => $tenant->id,
                'plan_id' => $plan->id,
                'starts_at' => Carbon::now(),
                'ends_at' => Carbon::now()->addMonths(1),
                'billing_cycle' => 'monthly',
                'amount' => $plan->price_monthly,
                'payment_status' => 'paid',
                'payment_method' => 'manual',
                'invoice_no' => 'INV-' . strtoupper(Str::random(8)),
                'notes' => 'Admin manual provision',
            ]);
        } elseif ($request->status === 'trial') {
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
                'notes' => '14-Day Free Trial Provision',
            ]);
        }

        // Dedicated Branch for this Merchant Store
        $branch = Branch::create([
            'name' => $request->branch_name ?: $request->company_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => 'Head Office',
            'tenant_id' => $tenant->id,
            'status' => 1,
        ]);

        // Default Unknown Customer for POS operations
        Customer::firstOrCreate(
            ['name' => 'Unknown Customer', 'branch_id' => $branch->id],
            [
                'phone' => $request->phone ?: '0000000000',
                'address' => 'Dhaka, Bangladesh',
                'status' => 1,
            ]
        );

        // Merchant Admin User
        $plainPassword = $request->filled('password') ? $request->password : '12345678';
        $user = User::where('email', $request->email)->first();
        if ($user) {
            $user->update([
                'name' => $request->name,
                'phone' => $request->phone,
                'password' => Hash::make($plainPassword),
                'branch_id' => $branch->id,
                'tenant_id' => $tenant->id,
                'role_id' => 1,
                'status' => 1,
            ]);
        } else {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($plainPassword),
                'branch_id' => $branch->id,
                'tenant_id' => $tenant->id,
                'role_id' => 1,
                'status' => 1,
            ]);
        }

        return redirect()->route('saas.tenants.index')->with('success', "Tenant account for '{$tenant->company_name}' provisioned successfully! Login: {$user->email} | Password: {$plainPassword}");
    }

    public function edit(SaasTenant $tenant)
    {
        $plans = SaasPlan::where('is_active', true)->orderBy('sort_order')->get();
        if ($plans->isEmpty()) {
            $plans = SaasPlan::orderBy('sort_order')->get();
        }
        return view('saas.admin.tenants.edit', compact('tenant', 'plans'));
    }

    public function update(Request $request, SaasTenant $tenant)
    {
        $domainSlug = SaasTenant::sanitizeSlug($request->domain_slug, $request->company_name ?: $tenant->company_name);
        $customDomain = SaasTenant::sanitizeCustomDomain($request->custom_domain);
        $request->merge([
            'domain_slug' => $domainSlug,
            'custom_domain' => $customDomain,
        ]);

        $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'email' => 'required|email|unique:saas_tenants,email,' . $tenant->id,
            'phone' => 'nullable|string|max:30',
            'password' => 'nullable|string|min:6',
            'domain_slug' => 'required|string|max:60|unique:saas_tenants,domain_slug,' . $tenant->id,
            'custom_domain' => 'nullable|string|max:255|unique:saas_tenants,custom_domain,' . $tenant->id,
            'plan_id' => 'required|exists:saas_plans,id',
            'status' => 'required|in:trial,active,suspended,expired,cancelled',
        ], [
            'domain_slug.unique' => 'The subdomain identifier "' . $domainSlug . '" is already in use.',
            'custom_domain.unique' => 'The custom domain "' . $customDomain . '" is already assigned to another tenant.',
        ]);

        $settingsJson = is_array($tenant->settings_json) ? $tenant->settings_json : [];
        if ($request->has('website_permission_field')) {
            $settingsJson['website_permission'] = $request->has('website_permission');
        }

        $tenant->update([
            'name' => $request->name,
            'company_name' => $request->company_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'domain_slug' => $domainSlug,
            'custom_domain' => $customDomain,
            'plan_id' => $request->plan_id,
            'status' => $request->status,
            'settings_json' => $settingsJson,
            'ssl_permission' => $request->has('ssl_permission') ? 1 : 0,
            'ssl_store_id' => $request->ssl_store_id,
            'ssl_store_password' => $request->ssl_store_password,
            'ssl_mode' => $request->ssl_mode ?: 'sandbox',
        ]);

        Branch::where('tenant_id', $tenant->id)->update([
            'ssl_permission' => $request->has('ssl_permission') ? 1 : 0,
            'ssl_store_id' => $request->ssl_store_id,
            'ssl_store_password' => $request->ssl_store_password,
            'ssl_mode' => $request->ssl_mode ?: 'sandbox',
        ]);

        // Sync active/inactive status across all users belonging to this tenant
        if (in_array($request->status, ['suspended', 'cancelled', 'inactive'])) {
            User::where('tenant_id', $tenant->id)->update(['status' => 0]);
        } elseif ($request->status === 'active' || $request->status === 'trial') {
            User::where('tenant_id', $tenant->id)->update(['status' => 1]);
        }

        if ($request->filled('subscription_ends_at')) {
            $tenant->update(['subscription_ends_at' => Carbon::parse($request->subscription_ends_at)]);
        }

        // Ensure Branch exists for this tenant
        $branch = Branch::where('tenant_id', $tenant->id)->first();
        if (!$branch) {
            $branch = Branch::create([
                'name' => $tenant->company_name,
                'phone' => $tenant->phone,
                'email' => $tenant->email,
                'address' => 'Head Office',
                'tenant_id' => $tenant->id,
                'status' => 1,
            ]);
            Customer::firstOrCreate(
                ['name' => 'Unknown Customer', 'branch_id' => $branch->id],
                ['phone' => $tenant->phone ?: '0000000000', 'address' => 'Dhaka, Bangladesh', 'status' => 1]
            );
        }

        // Ensure Owner User exists and update password if provided
        $tenantUser = $tenant->ownerUser() ?? User::where('email', $tenant->email)->first();
        if ($tenantUser) {
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'tenant_id' => $tenant->id,
                'branch_id' => $branch->id,
            ];
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }
            $tenantUser->update($userData);
        } else {
            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password ?: '12345678'),
                'branch_id' => $branch->id,
                'tenant_id' => $tenant->id,
                'role_id' => 1,
                'status' => 1,
            ]);
        }

        $msg = 'Merchant account updated successfully!';
        if ($request->filled('password')) {
            $msg .= ' Password has been reset to: ' . $request->password;
        }

        return redirect()->route('saas.tenants.index')->with('success', $msg);
    }

    public function resetPassword(Request $request, SaasTenant $tenant)
    {
        $request->validate([
            'password' => 'required|string|min:6',
        ]);

        $branch = Branch::where('tenant_id', $tenant->id)->first();
        if (!$branch) {
            $branch = Branch::create([
                'name' => $tenant->company_name,
                'phone' => $tenant->phone,
                'email' => $tenant->email,
                'address' => 'Head Office',
                'tenant_id' => $tenant->id,
                'status' => 1,
            ]);
            Customer::firstOrCreate(
                ['name' => 'Unknown Customer', 'branch_id' => $branch->id],
                ['phone' => $tenant->phone ?: '0000000000', 'address' => 'Dhaka, Bangladesh', 'status' => 1]
            );
        }

        $tenantUser = $tenant->ownerUser() ?? User::where('email', $tenant->email)->first();
        if ($tenantUser) {
            $tenantUser->update([
                'password' => Hash::make($request->password),
                'tenant_id' => $tenant->id,
                'branch_id' => $branch->id,
            ]);
        } else {
            $tenantUser = User::create([
                'name' => $tenant->name,
                'email' => $tenant->email,
                'phone' => $tenant->phone,
                'password' => Hash::make($request->password),
                'branch_id' => $branch->id,
                'tenant_id' => $tenant->id,
                'role_id' => 1,
                'status' => 1,
            ]);
        }

        return redirect()->back()->with('success', "Password for merchant '{$tenant->company_name}' ({$tenantUser->email}) has been updated to: {$request->password}");
    }

    public function approveTenant(Request $request, SaasTenant $tenant)
    {
        $days = (int) ($request->input('days', 30));
        if ($days <= 0) {
            $days = 30;
        }

        // Calculate new expiration date
        $currentEnd = $tenant->subscription_ends_at && $tenant->subscription_ends_at->isFuture()
            ? $tenant->subscription_ends_at
            : Carbon::now();

        $newEndsAt = $currentEnd->copy()->addDays($days);

        $tenant->update([
            'status' => 'active',
            'subscription_ends_at' => $newEndsAt,
        ]);

        // Activate all users belonging to this tenant
        User::where('tenant_id', $tenant->id)->update(['status' => 1]);

        // Ensure Branch is active
        Branch::where('tenant_id', $tenant->id)->update(['status' => 1]);

        // Log subscription activation
        $plan = $tenant->plan ?: SaasPlan::first();
        SaasSubscription::create([
            'tenant_id' => $tenant->id,
            'plan_id' => $plan ? $plan->id : 1,
            'starts_at' => Carbon::now(),
            'ends_at' => $newEndsAt,
            'billing_cycle' => $days >= 365 ? 'yearly' : 'monthly',
            'amount' => $plan ? $plan->price_monthly : 0,
            'payment_status' => 'paid',
            'payment_method' => 'admin_approval',
            'invoice_no' => 'APPV-' . strtoupper(Str::random(8)),
            'notes' => "Approved by Superadmin for {$days} days. Active until " . $newEndsAt->format('d M Y'),
        ]);

        return redirect()->back()->with('success', "Merchant '{$tenant->company_name}' successfully APPROVED and ACTIVATED for {$days} days (Valid until: " . $newEndsAt->format('d M Y') . ")! The merchant can now use the app immediately.");
    }

    public function extendTrial(Request $request, SaasTenant $tenant)
    {
        $days = (int) ($request->input('days', 14));
        if ($days <= 0) {
            $days = 14;
        }

        $currentTrialEnd = $tenant->trial_ends_at && $tenant->trial_ends_at->isFuture()
            ? $tenant->trial_ends_at
            : Carbon::now();

        $newTrialEnd = $currentTrialEnd->copy()->addDays($days);

        $tenant->update([
            'status' => 'trial',
            'trial_ends_at' => $newTrialEnd,
            'subscription_ends_at' => $newTrialEnd,
        ]);

        // Ensure users are active
        User::where('tenant_id', $tenant->id)->update(['status' => 1]);

        return redirect()->back()->with('success', "Trial for '{$tenant->company_name}' extended by {$days} days (Valid until: " . $newTrialEnd->format('d M Y') . ")!");
    }

    public function toggleStatus(SaasTenant $tenant)
    {
        $newStatus = $tenant->status === 'active' ? 'suspended' : 'active';
        $tenant->update(['status' => $newStatus]);

        // Automatically sync all users belonging to this tenant
        User::where('tenant_id', $tenant->id)->update([
            'status' => $newStatus === 'active' ? 1 : 0
        ]);

        return redirect()->back()->with('success', "Merchant status changed to {$newStatus}. Associated users " . ($newStatus === 'active' ? 'activated.' : 'deactivated.'));
    }

    public function toggleSsl(Request $request, SaasTenant $tenant)
    {
        $tenant->ssl_permission = $tenant->ssl_permission ? 0 : 1;
        $tenant->save();

        Branch::where('tenant_id', $tenant->id)->update([
            'ssl_permission' => $tenant->ssl_permission,
        ]);

        return redirect()->back()->with('success', $tenant->ssl_permission
            ? "SSLCommerz enabled for merchant '{$tenant->company_name}'."
            : "SSLCommerz disabled for merchant '{$tenant->company_name}'.");
    }

    public function toggleWebsite(Request $request, SaasTenant $tenant)
    {
        $newState = !$tenant->hasWebsitePermission();
        $tenant->setWebsitePermission($newState);
        $tenant->save();

        return redirect()->back()->with('success', $newState
            ? "Website & CMS permission GRANTED for merchant '{$tenant->company_name}'. Live URL: {$tenant->storefront_url}"
            : "Website & CMS permission REVOKED for merchant '{$tenant->company_name}'.");
    }

    public function impersonate(SaasTenant $tenant)
    {
        TenantManager::impersonate($tenant);

        $primaryBranch = Branch::withoutGlobalScopes()->where('tenant_id', $tenant->id)->first();
        if ($primaryBranch) {
            session([
                'branch_id' => $primaryBranch->id,
                'branch_name' => $primaryBranch->name,
                'branch_filter_id' => $primaryBranch->id,
            ]);
        } else {
            session()->forget(['branch_id', 'branch_name', 'branch_filter_id']);
        }

        return redirect()->route('dashboard')->with('success', "You are now logged in as {$tenant->company_name} (Impersonation Mode).");
    }

    public function stopImpersonation()
    {
        TenantManager::stopImpersonating();
        session()->forget(['branch_id', 'branch_name', 'branch_filter_id']);

        return redirect()->route('saas.tenants.index')->with('success', 'Exited tenant impersonation mode. Returned to SaaS SuperAdmin.');
    }

    public function destroy(SaasTenant $tenant)
    {
        $tenant->delete();
        return redirect()->route('saas.tenants.index')->with('success', 'Tenant deleted successfully.');
    }
}