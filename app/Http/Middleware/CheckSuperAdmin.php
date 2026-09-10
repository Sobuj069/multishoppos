<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSuperAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();
            if ($user->isSuperAdmin() || ($user->role && in_array(strtolower(trim($user->role->slug)), ['superadmin', 'super-admin', 'super_admin']))) {
                return $next($request);
            }
        }

        abort(403, 'Unauthorized. SaaS Control Center is strictly restricted to SuperAdmin.');
    }
}