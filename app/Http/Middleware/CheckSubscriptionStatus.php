<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\TenantManager;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscriptionStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = TenantManager::getTenant();

        if ($tenant) {
            if ($tenant->isExpired() && !$request->is('my-subscription*') && !$request->is('logout*') && !$request->is('saas*')) {
                return redirect()->route('saas.tenant.subscription')
                    ->with('error', 'Your subscription has expired. Please renew your plan to continue uninterrupted access.');
            }

            if ($tenant->status === 'suspended' && !$request->is('my-subscription*') && !$request->is('logout*') && !$request->is('saas*')) {
                return redirect()->route('saas.tenant.subscription')
                    ->with('error', 'Your store account is currently suspended. Please contact platform support or renew your billing.');
            }
        }

        return $next($request);
    }
}