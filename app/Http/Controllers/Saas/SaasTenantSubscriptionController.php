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
        if (SaasPlan::count() === 0) {
            (new \Database\Seeders\SaasPlatformSeeder())->run();
        }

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

        $data['subscriptions'] = $tenant ? $tenant->subscriptions()->with('plan')->latest()->take(5)->get() : [];
        $data['payments'] = $tenant ? $tenant->payments()->latest()->take(5)->get() : [];

        return view('saas.tenant.subscription', $data);
    }

    public function upgradePlan(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:saas_plans,id',
            'billing_cycle' => 'required|in:monthly,yearly',
            'payment_method' => 'required|string',
            'sender_number' => 'required|string|max:50',
            'transaction_id' => 'required|string|max:100',
            'customer_notes' => 'nullable|string|max:500',
        ]);

        $tenant = TenantManager::getTenant();
        $newPlan = SaasPlan::findOrFail($request->plan_id);

        $amount = $request->billing_cycle === 'yearly' ? (float)$newPlan->price_yearly : (float)$newPlan->price_monthly;
        $endsAt = $request->billing_cycle === 'yearly' ? Carbon::now()->addYear() : Carbon::now()->addMonth();

        $sub = SaasSubscription::create([
            'tenant_id' => $tenant->id,
            'plan_id' => $newPlan->id,
            'starts_at' => Carbon::now(),
            'ends_at' => $endsAt,
            'billing_cycle' => $request->billing_cycle,
            'amount' => $amount,
            'payment_status' => 'pending',
            'payment_method' => $request->payment_method,
            'sender_number' => $request->sender_number,
            'transaction_id' => $request->transaction_id,
            'invoice_no' => 'INV-' . strtoupper(Str::random(8)),
            'notes' => "Sender: {$request->sender_number} | TrxID: {$request->transaction_id} | Plan: {$newPlan->name} (" . ucfirst($request->billing_cycle) . ")" . ($request->customer_notes ? " | Note: {$request->customer_notes}" : ''),
        ]);

        SaasPayment::create([
            'tenant_id' => $tenant->id,
            'subscription_id' => $sub->id,
            'amount' => $amount,
            'payment_method' => $request->payment_method,
            'sender_number' => $request->sender_number,
            'gateway_trx_id' => $request->transaction_id,
            'status' => 'pending',
            'paid_at' => null,
            'response_data' => [
                'sender_number' => $request->sender_number,
                'transaction_id' => $request->transaction_id,
                'plan_id' => $newPlan->id,
                'plan_name' => $newPlan->name,
                'billing_cycle' => $request->billing_cycle,
                'amount' => $amount,
                'customer_notes' => $request->customer_notes,
            ],
        ]);

        return redirect()->route('saas.tenant.subscription')->with('success', "Payment request for {$newPlan->name} (৳" . number_format($amount) . ") submitted successfully! Sender: {$request->sender_number}, TrxID: {$request->transaction_id}. SuperAdmin will verify and activate your subscription shortly.");
    }
}