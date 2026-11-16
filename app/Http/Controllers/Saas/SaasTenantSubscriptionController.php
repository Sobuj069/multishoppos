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
            try {
                (new \Database\Seeders\SaasPlatformSeeder())->run();
            } catch (\Throwable $e) {}
            
            if (SaasPlan::count() === 0) {
                SaasPlan::insert([
                    [
                        'name' => 'Starter Plan',
                        'slug' => 'starter',
                        'description' => 'Ideal for single retail counters and startup retail shops.',
                        'price_monthly' => 999.00,
                        'price_yearly' => 9990.00,
                        'max_branches' => 1,
                        'max_products' => 300,
                        'max_invoices_per_month' => 600,
                        'max_users' => 2,
                        'has_online_store' => false,
                        'has_courier_booking' => false,
                        'has_crm' => false,
                        'has_fraud_check' => false,
                        'has_custom_domain' => false,
                        'is_active' => true,
                        'is_featured' => false,
                        'sort_order' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                    [
                        'name' => 'Growth Business',
                        'slug' => 'growth',
                        'description' => 'Perfect for multi-outlet retail chains and growing e-commerce brands.',
                        'price_monthly' => 2499.00,
                        'price_yearly' => 24990.00,
                        'max_branches' => 3,
                        'max_products' => 2000,
                        'max_invoices_per_month' => 0,
                        'max_users' => 10,
                        'has_online_store' => true,
                        'has_courier_booking' => true,
                        'has_crm' => true,
                        'has_fraud_check' => true,
                        'has_custom_domain' => false,
                        'is_active' => true,
                        'is_featured' => true,
                        'sort_order' => 2,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                    [
                        'name' => 'Enterprise Cloud',
                        'slug' => 'enterprise',
                        'description' => 'Full unlimited capabilities, custom domains, AI stock auditor, and priority dedicated infrastructure.',
                        'price_monthly' => 4999.00,
                        'price_yearly' => 49990.00,
                        'max_branches' => 0,
                        'max_products' => 0,
                        'max_invoices_per_month' => 0,
                        'max_users' => 0,
                        'has_online_store' => true,
                        'has_courier_booking' => true,
                        'has_crm' => true,
                        'has_fraud_check' => true,
                        'has_custom_domain' => true,
                        'is_active' => true,
                        'is_featured' => false,
                        'sort_order' => 3,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                ]);
            }
        }

        if (SaasPlan::count() > 0 && SaasPlan::where('is_active', true)->count() === 0) {
            SaasPlan::query()->update(['is_active' => true]);
        }

        $tenant = TenantManager::getTenant();
        $plans = SaasPlan::where('is_active', true)->orderBy('sort_order')->get();
        if ($plans->isEmpty()) {
            $plans = SaasPlan::orderBy('sort_order')->get();
        }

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

    /**
     * Dedicated Fullscreen 14-Day Free Trial Expired Lock Screen
     * Displays owner WhatsApp contact 017121551970 for approval / renewal
     */
    public function trialExpiredLock()
    {
        $user = auth()->user();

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

        // Superadmin & Platform Owners are NEVER locked
        if (!$user || $user->isSuperAdmin() || (int)$user->id === 1 || empty($user->tenant_id) || in_array(strtolower(trim($user->email)), $systemEmails)) {
            return redirect()->route('dashboard');
        }

        $tenant = $user->tenant ?: \App\Models\SaasTenant::find($user->tenant_id);

        // If tenant is actually active and not locked, let them go to dashboard
        if (!$tenant || !$tenant->isLocked()) {
            return redirect()->route('dashboard');
        }

        $whatsappNumber = '017121551970';
        $storeName = $tenant ? ($tenant->company_name ?: $tenant->name) : 'Merchant Store';
        $userEmail = $user ? $user->email : '';
        $waMessage = "Hello SuperAdmin, amar store '{$storeName}' ({$userEmail}) er 14-days free trial sesh hoyeche. Please amar account approve kore din.";
        $waUrl = "https://wa.me/88{$whatsappNumber}?text=" . urlencode($waMessage);

        return view('saas.tenant.trial_expired_lock', [
            'tenant' => $tenant,
            'user' => $user,
            'whatsappNumber' => $whatsappNumber,
            'waUrl' => $waUrl,
            'storeName' => $storeName,
            'userEmail' => $userEmail,
        ]);
    }
}