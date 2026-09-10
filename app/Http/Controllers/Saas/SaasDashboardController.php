<?php

namespace App\Http\Controllers\Saas;

use App\Http\Controllers\Controller;
use App\Models\SaasTenant;
use App\Models\SaasPlan;
use App\Models\SaasSubscription;
use App\Models\SaasPayment;
use App\Services\TenantManager;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SaasDashboardController extends Controller
{
    public function index()
    {
        TenantManager::ensureTablesExist();

        try {
            $data['total_tenants'] = SaasTenant::count();
            $data['active_tenants'] = SaasTenant::where('status', 'active')->count();
            $data['trial_tenants'] = SaasTenant::where('status', 'trial')->count();
            $data['suspended_tenants'] = SaasTenant::where('status', 'suspended')->count();
            $data['expired_tenants'] = SaasTenant::where('status', 'expired')->count();

            // Monthly Recurring Revenue (MRR) Calculation
            $activeSubs = SaasSubscription::where('payment_status', 'paid')
                ->where('ends_at', '>=', Carbon::now())
                ->get();

            $mrr = 0;
            foreach ($activeSubs as $sub) {
                if ($sub->billing_cycle === 'yearly') {
                    $mrr += ($sub->amount / 12);
                } else {
                    $mrr += $sub->amount;
                }
            }
            $data['mrr'] = round($mrr, 2);
            $data['total_revenue'] = SaasPayment::where('status', 'success')->sum('amount');

            $data['recent_tenants'] = SaasTenant::with('plan')->latest()->take(6)->get();
            $data['recent_payments'] = SaasPayment::with('tenant')->latest()->take(6)->get();
            $data['plans'] = SaasPlan::withCount('tenants')->get();
        } catch (\Throwable $e) {
            $data['total_tenants'] = 0;
            $data['active_tenants'] = 0;
            $data['trial_tenants'] = 0;
            $data['suspended_tenants'] = 0;
            $data['expired_tenants'] = 0;
            $data['mrr'] = 0;
            $data['total_revenue'] = 0;
            $data['recent_tenants'] = collect();
            $data['recent_payments'] = collect();
            $data['plans'] = collect();
        }

        return view('saas.admin.dashboard', $data);
    }
}