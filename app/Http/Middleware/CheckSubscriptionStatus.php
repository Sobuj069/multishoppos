<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\SaasTenant;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscriptionStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Guests are not checked here
        if (!auth()->check()) {
            return $next($request);
        }

        $user = auth()->user();

        // 2. Superadmin & Platform Owner accounts are PERMANENTLY EXEMPT from all subscription/trial checks
        if ($user->isSuperAdmin() || (int)$user->id === 1 || empty($user->tenant_id)) {
            return $next($request);
        }

        // Additional safeguard for system owner emails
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
        if (in_array(strtolower(trim($user->email)), $systemEmails)) {
            return $next($request);
        }

        // 3. Excluded routes (logout, trial expired lock screen, saas-admin)
        if (
            $request->routeIs('logout') || 
            $request->is('logout*') || 
            $request->routeIs('saas.trial.lock') || 
            $request->is('subscription-expired*') ||
            $request->is('saas-admin*') ||
            $request->is('sanctum/*') ||
            $request->is('livewire/*')
        ) {
            return $next($request);
        }

        // 4. ONLY check actual merchants who have a tenant_id
        $tenant = $user->tenant ?: SaasTenant::find($user->tenant_id);

        // 5. If merchant has a tenant, enforce 14-day trial and subscription check
        if ($tenant) {
            if ($tenant->isLocked()) {
                $whatsappNumber = '017121551970';
                $waMessage = "Hello SuperAdmin, amar store '{$tenant->company_name}' ({$user->email}) er 14-days free trial sesh hoyeche. Please amar account approve kore din.";
                $waUrl = "https://wa.me/88{$whatsappNumber}?text=" . urlencode($waMessage);

                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'status' => 'trial_expired',
                        'locked' => true,
                        'message' => 'আপনার ১৪ দিনের ফ্রি ট্রায়ালের মেয়াদ শেষ হয়েছে! সফটওয়্যার ব্যবহারের জন্য সুপারঅ্যাডমিনের হোয়াটসঅ্যাপে (' . $whatsappNumber . ') যোগাযোগ করুন।',
                        'whatsapp' => $whatsappNumber,
                        'whatsapp_url' => $waUrl,
                        'redirect' => route('saas.trial.lock'),
                    ], 403);
                }

                return redirect()->route('saas.trial.lock');
            }
        }

        return $next($request);
    }
}
