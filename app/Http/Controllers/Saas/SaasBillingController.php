<?php

namespace App\Http\Controllers\Saas;

use App\Http\Controllers\Controller;
use App\Models\SaasPayment;
use App\Models\SaasSubscription;
use App\Models\SaasTenant;
use App\Services\TenantManager;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SaasBillingController extends Controller
{
    public function __construct()
    {
        TenantManager::ensureTablesExist();
    }

    public function index(Request $request)
    {
        $query = SaasPayment::with(['tenant', 'subscription.plan'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $payments = $query->paginate(20);
        $totalCollected = SaasPayment::where('status', 'success')->sum('amount');
        $pendingPayments = SaasPayment::where('status', 'pending')->count();

        return view('saas.admin.billing.index', compact('payments', 'totalCollected', 'pendingPayments'));
    }

    public function approveManualPayment(SaasPayment $payment)
    {
        $payment->update([
            'status' => 'success',
            'paid_at' => Carbon::now(),
        ]);

        if ($payment->subscription) {
            $payment->subscription->update(['payment_status' => 'paid']);
            $tenant = $payment->tenant;
            if ($tenant) {
                $tenant->update([
                    'plan_id' => $payment->subscription->plan_id,
                    'status' => 'active',
                    'subscription_ends_at' => $payment->subscription->ends_at,
                ]);
            }
        }

        return redirect()->back()->with('success', "Payment of ৳{$payment->amount} verified and merchant ({$payment->tenant?->company_name}) plan activated!");
    }

    public function rejectManualPayment(SaasPayment $payment)
    {
        $payment->update([
            'status' => 'failed',
        ]);

        if ($payment->subscription) {
            $payment->subscription->update(['payment_status' => 'failed']);
        }

        return redirect()->back()->with('error', "Payment for {$payment->tenant?->company_name} was marked as rejected/failed.");
    }
}