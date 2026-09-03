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

            // Auto-assign branch to session if not present or switching disabled
            if (!session()->has('branch_id') || !is_branch_switch_enabled()) {
                $userBranchId = $user->getRawOriginal('branch_id') ?: 1;
                $branch = \App\Models\Branch::find($userBranchId) ?: \App\Models\Branch::first();
                if ($branch) {
                    session([
                        'branch_id'        => $branch->id,
                        'branch_name'      => $branch->name,
                        'branch_filter_id' => $branch->id
                    ]);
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
