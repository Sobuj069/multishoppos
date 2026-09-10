<?php

namespace App\Http\Controllers\Saas;

use App\Http\Controllers\Controller;
use App\Models\SaasTenant;
use App\Models\SaasPlan;
use App\Models\SaasSubscription;
use App\Services\TenantManager;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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
        $plans = SaasPlan::where('is_active', true)->get();

        return view('saas.admin.tenants.index', compact('tenants', 'plans'));
    }

    public function create()
    {
        $plans = SaasPlan::where('is_active', true)->get();
        return view('saas.admin.tenants.create', compact('plans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'email' => 'required|email|unique:saas_tenants,email',
            'phone' => 'nullable|string|max:30',
            'domain_slug' => 'required|string|alpha_dash|unique:saas_tenants,domain_slug',
            'plan_id' => 'required|exists:saas_plans,id',
            'status' => 'required|in:trial,active,suspended,expired,cancelled',
        ]);

        $plan = SaasPlan::findOrFail($request->plan_id);

        $tenant = SaasTenant::create([
            'name' => $request->name,
            'company_name' => $request->company_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'domain_slug' => Str::slug($request->domain_slug),
            'custom_domain' => $request->custom_domain ?: null,
            'plan_id' => $plan->id,
            'status' => $request->status,
            'trial_ends_at' => $request->status === 'trial' ? Carbon::now()->addDays(14) : null,
            'subscription_ends_at' => $request->status === 'active' ? Carbon::now()->addMonths(1) : null,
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
        }

        return redirect()->route('saas.tenants.index')->with('success', 'Tenant account provisioned successfully!');
    }

    public function edit(SaasTenant $tenant)
    {
        $plans = SaasPlan::where('is_active', true)->get();
        return view('saas.admin.tenants.edit', compact('tenant', 'plans'));
    }

    public function update(Request $request, SaasTenant $tenant)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'email' => 'required|email|unique:saas_tenants,email,' . $tenant->id,
            'phone' => 'nullable|string|max:30',
            'domain_slug' => 'required|string|alpha_dash|unique:saas_tenants,domain_slug,' . $tenant->id,
            'plan_id' => 'required|exists:saas_plans,id',
            'status' => 'required|in:trial,active,suspended,expired,cancelled',
        ]);

        $tenant->update([
            'name' => $request->name,
            'company_name' => $request->company_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'domain_slug' => Str::slug($request->domain_slug),
            'custom_domain' => $request->custom_domain ?: null,
            'plan_id' => $request->plan_id,
            'status' => $request->status,
        ]);

        if ($request->filled('subscription_ends_at')) {
            $tenant->update(['subscription_ends_at' => Carbon::parse($request->subscription_ends_at)]);
        }

        return redirect()->route('saas.tenants.index')->with('success', 'Tenant account updated successfully!');
    }

    public function toggleStatus(SaasTenant $tenant)
    {
        $newStatus = $tenant->status === 'active' ? 'suspended' : 'active';
        $tenant->update(['status' => $newStatus]);

        return redirect()->back()->with('success', "Tenant status changed to {$newStatus}.");
    }

    public function impersonate(SaasTenant $tenant)
    {
        TenantManager::impersonate($tenant);

        return redirect()->route('dashboard')->with('success', "You are now logged in as {$tenant->company_name} (Impersonation Mode).");
    }

    public function stopImpersonation()
    {
        TenantManager::stopImpersonating();

        return redirect()->route('saas.tenants.index')->with('success', 'Exited tenant impersonation mode. Returned to SaaS SuperAdmin.');
    }

    public function destroy(SaasTenant $tenant)
    {
        $tenant->delete();
        return redirect()->route('saas.tenants.index')->with('success', 'Tenant deleted successfully.');
    }
}