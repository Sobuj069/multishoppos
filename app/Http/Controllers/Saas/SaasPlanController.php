<?php

namespace App\Http\Controllers\Saas;

use App\Http\Controllers\Controller;
use App\Models\SaasPlan;
use App\Services\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SaasPlanController extends Controller
{
    public function __construct()
    {
        TenantManager::ensureTablesExist();
    }

    public function index()
    {
        $plans = SaasPlan::withCount('tenants')->orderBy('sort_order')->get();
        return view('saas.admin.plans.index', compact('plans'));
    }

    public function create()
    {
        return view('saas.admin.plans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price_monthly' => 'required|numeric|min:0',
            'price_yearly' => 'required|numeric|min:0',
            'max_branches' => 'required|integer|min:0',
            'max_products' => 'required|integer|min:0',
            'max_invoices_per_month' => 'required|integer|min:0',
            'max_users' => 'required|integer|min:0',
        ]);

        SaasPlan::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price_monthly' => $request->price_monthly,
            'price_yearly' => $request->price_yearly,
            'max_branches' => $request->max_branches,
            'max_products' => $request->max_products,
            'max_invoices_per_month' => $request->max_invoices_per_month,
            'max_users' => $request->max_users,
            'has_online_store' => $request->boolean('has_online_store'),
            'has_courier_booking' => $request->boolean('has_courier_booking'),
            'has_crm' => $request->boolean('has_crm'),
            'has_fraud_check' => $request->boolean('has_fraud_check'),
            'has_custom_domain' => $request->boolean('has_custom_domain'),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => (int) ($request->sort_order ?? 1),
        ]);

        return redirect()->route('saas.plans.index')->with('success', 'Plan created successfully!');
    }

    public function edit(SaasPlan $plan)
    {
        return view('saas.admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, SaasPlan $plan)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price_monthly' => 'required|numeric|min:0',
            'price_yearly' => 'required|numeric|min:0',
            'max_branches' => 'required|integer|min:0',
            'max_products' => 'required|integer|min:0',
            'max_invoices_per_month' => 'required|integer|min:0',
            'max_users' => 'required|integer|min:0',
        ]);

        $plan->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price_monthly' => $request->price_monthly,
            'price_yearly' => $request->price_yearly,
            'max_branches' => $request->max_branches,
            'max_products' => $request->max_products,
            'max_invoices_per_month' => $request->max_invoices_per_month,
            'max_users' => $request->max_users,
            'has_online_store' => $request->boolean('has_online_store'),
            'has_courier_booking' => $request->boolean('has_courier_booking'),
            'has_crm' => $request->boolean('has_crm'),
            'has_fraud_check' => $request->boolean('has_fraud_check'),
            'has_custom_domain' => $request->boolean('has_custom_domain'),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => (int) ($request->sort_order ?? $plan->sort_order ?? 1),
        ]);

        return redirect()->route('saas.plans.index')->with('success', 'Plan updated successfully!');
    }

    public function destroy(SaasPlan $plan)
    {
        if ($plan->tenants()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete plan because active merchants are subscribed to it.');
        }
        $plan->delete();
        return redirect()->route('saas.plans.index')->with('success', 'Plan deleted successfully.');
    }
}