<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class BranchCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (Auth::check()) {
            $user = Auth::user();

            // 1. Strict Real-Time Inactive User Lockout
            if ((int)$user->status !== 1) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson() || $request->isXmlHttpRequest()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Your account has been deactivated.',
                        'redirect' => route('login'),
                    ], 403);
                }

                return redirect()->route('login')->with('error', 'আপনার অ্যাকাউন্টটি নিষ্ক্রিয় (Inactive) করা হয়েছে। আপনি সিস্টেমে প্রবেশ করতে পারবেন না। অ্যাডমিনের সাথে যোগাযোগ করুন।');
            }

            // 2. Strict Real-Time Suspended / Inactive Merchant Tenant Lockout
            if ($user->tenant_id && !$user->isSuperAdmin()) {
                $tenant = \App\Models\SaasTenant::find($user->tenant_id);
                if ($tenant && in_array($tenant->status, ['suspended', 'cancelled', 'inactive'])) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    if ($request->expectsJson() || $request->isXmlHttpRequest()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Your merchant account has been suspended or deactivated.',
                            'redirect' => route('login'),
                        ], 403);
                    }

                    return redirect()->route('login')->with('error', 'আপনার মার্চেন্ট স্টোর সাময়িকভাবে স্থগিত বা নিষ্ক্রিয় (Suspended) করা হয়েছে। অ্যাডমিনের সাথে যোগাযোগ করুন।');
                }
            }

            // Self-Healing Tenant Association: link tenant if user email matches a tenant
            if (!$user->tenant_id) {
                $matchedTenant = \App\Models\SaasTenant::where('email', $user->email)->first();
                if ($matchedTenant && $matchedTenant->id != 1) {
                    $user->tenant_id = $matchedTenant->id;
                    $user->save();
                }
            }

            // Tenant Branch Isolation
            if ($user->tenant_id) {
                $tenantBranch = \App\Models\Branch::where('tenant_id', $user->tenant_id)
                    ->where('id', session('branch_id'))
                    ->first();

                if (!$tenantBranch) {
                    $tenantBranch = \App\Models\Branch::where('tenant_id', $user->tenant_id)->first();
                    if (!$tenantBranch) {
                        $tenant = \App\Models\SaasTenant::find($user->tenant_id);
                        $tenantBranch = \App\Models\Branch::create([
                            'name' => $tenant ? $tenant->company_name : ($user->name . ' Store'),
                            'tenant_id' => $user->tenant_id,
                            'phone' => $user->phone,
                            'email' => $user->email,
                            'address' => 'Head Office',
                            'status' => 1,
                        ]);
                        \App\Models\Customer::firstOrCreate(
                            ['name' => 'Walk-in Customer', 'branch_id' => $tenantBranch->id],
                            [
                                'phone' => $user->phone ?: '0000000000',
                                'address' => 'Dhaka, Bangladesh',
                                'status' => 1,
                            ]
                        );
                    }
                    if ($user->getRawOriginal('branch_id') != $tenantBranch->id) {
                        $user->update(['branch_id' => $tenantBranch->id]);
                    }
                    session([
                        'branch_id'        => $tenantBranch->id,
                        'branch_name'      => $tenantBranch->name,
                        'branch_filter_id' => $tenantBranch->id,
                        'saas_active_tenant_id' => $user->tenant_id,
                    ]);
                }
            } else {
                // Legacy / Root User
                if (!session()->has('branch_id') || !is_branch_switch_enabled()) {
                    $userBranchId = $user->getRawOriginal('branch_id') ?: 1;
                    $branch = \App\Models\Branch::withoutGlobalScopes()->find($userBranchId) ?: \App\Models\Branch::withoutGlobalScopes()->first();
                    if ($branch) {
                        session([
                            'branch_id'        => $branch->id,
                            'branch_name'      => $branch->name,
                            'branch_filter_id' => $branch->id
                        ]);
                    }
                }
            }

            // If user explicitly lands on branch.select, bypass directly to dashboard
            if ($request->routeIs('branch.select')) {
                return redirect()->route('dashboard');
            }
        }

        return $next($request);
    }
}
