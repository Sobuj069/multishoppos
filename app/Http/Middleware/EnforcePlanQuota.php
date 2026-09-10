<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\TenantManager;
use Symfony\Component\HttpFoundation\Response;

class EnforcePlanQuota
{
    public function handle(Request $request, Closure $next, string $resourceType): Response
    {
        $tenant = TenantManager::getTenant();
        if (!$tenant || !$tenant->plan) {
            return $next($request);
        }

        if ($resourceType === 'branch' && !TenantManager::canCreateBranch()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Branch limit reached (' . $tenant->plan->max_branches . ' max). Please upgrade your subscription plan.'
                ], 403);
            }
            return redirect()->back()->with('error', 'Branch limit reached for your plan (' . $tenant->plan->max_branches . ' max). Please upgrade your plan.');
        }

        if ($resourceType === 'product' && !TenantManager::canCreateProduct()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product catalog limit reached (' . $tenant->plan->max_products . ' max). Please upgrade your subscription plan.'
                ], 403);
            }
            return redirect()->back()->with('error', 'Product catalog limit reached (' . $tenant->plan->max_products . ' max). Please upgrade your plan.');
        }

        if ($resourceType === 'online_store' && !TenantManager::hasFeature('has_online_store')) {
            return redirect()->route('dashboard')
                ->with('error', 'E-Commerce Online Store is not enabled in your current plan. Please upgrade to the Growth or Enterprise plan.');
        }

        if ($resourceType === 'crm' && !TenantManager::hasFeature('has_crm')) {
            return redirect()->route('dashboard')
                ->with('error', 'WhatsApp CRM & Customer Retention is not enabled in your current plan. Please upgrade to the Enterprise plan.');
        }

        return $next($request);
    }
}