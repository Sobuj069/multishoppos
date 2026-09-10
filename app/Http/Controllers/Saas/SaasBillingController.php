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
                    'status' => 'active',
                    'subscription_ends_at' => $payment->subscription->ends_at,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Payment verified and tenant subscription activated!');
    }
}