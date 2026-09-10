<?php

namespace App\Http\Controllers\Saas;

use App\Http\Controllers\Controller;
use App\Models\SaasPlan;
use App\Models\SaasSubscription;
use App\Models\SaasPayment;
use App\Models\Branch;
use App\Models\Product;
use App\Models\Invoice;
use App\Services\TenantManager;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SaasTenantSubscriptionController extends Controller
{
    public function __construct()
    {
        TenantManager::ensureTablesExist();
    }

    public function index()
    {
        $tenant = TenantManager::getTenant();
        $plans = SaasPlan::where('is_active', true)->orderBy('sort_order')->get();

        $data['tenant'] = $tenant;
        $data['plan'] = $tenant?->plan;
        $data['plans'] = $plans;
        
        // Quota calculations
        $data['branch_count'] = Branch::count();
        $data['product_count'] = Product::count();
        $data['invoice_month_count'] = Invoice::whereMonth('date', Carbon::now()->month)
            ->whereYear('date', Carbon::now()->year)
            ->count();

        $data['subscriptions'] = $tenant ? $tenant->subscriptions()->latest()->take(5)->get() : [];
        $data['payments'] = $tenant ? $tenant->payments()->latest()->take(5)->get() : [];

        return view('saas.tenant.subscription', $data);
    }

    public function upgradePlan(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:saas_plans,id',
            'billing_cycle' => 'required|in:monthly,yearly',
            'payment_method' => 'required|string',
            'transaction_id' => 'nullable|string',
        ]);

        $tenant = TenantManager::getTenant();
        $newPlan = SaasPlan::findOrFail($request->plan_id);

        $amount = $request->billing_cycle === 'yearly' ? $newPlan->price_yearly : $newPlan->price_monthly;
        $endsAt = $request->billing_cycle === 'yearly' ? Carbon::now()->addYear() : Carbon::now()->addMonth();

        $sub = SaasSubscription::create([
            'tenant_id' => $tenant->id,
            'plan_id' => $newPlan->id,
            'starts_at' => Carbon::now(),
            'ends_at' => $endsAt,
            'billing_cycle' => $request->billing_cycle,
            'amount' => $amount,
            'payment_status' => 'paid', // In production, webhook handles confirmation
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id ?: ('TRX-' . strtoupper(Str::random(10))),
            'invoice_no' => 'INV-' . strtoupper(Str::random(8)),
            'notes' => 'Plan upgraded by merchant',
        ]);

        SaasPayment::create([
            'tenant_id' => $tenant->id,
            'subscription_id' => $sub->id,
            'amount' => $amount,
            'payment_method' => $request->payment_method,
            'gateway_trx_id' => $sub->transaction_id,
            'status' => 'success',
            'paid_at' => Carbon::now(),
        ]);

        $tenant->update([
            'plan_id' => $newPlan->id,
            'status' => 'active',
            'subscription_ends_at' => $endsAt,
        ]);

        return redirect()->route('saas.tenant.subscription')->with('success', "Congratulations! Your plan has been upgraded to {$newPlan->name}.");
    }
}