<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Auto-cleanup any residual legacy Fast IT files on web requests
        if (!app()->runningInConsole()) {
            $legacyFiles = [
                public_path('uploads/logo/20260728162148_142.png'),
                public_path('uploads/logo/20260728162148_559.ico'),
                public_path('backend/images/fastLogo.jpeg'),
                public_path('uploads/products/202606141320fastLogo.jpeg'),
            ];
            foreach ($legacyFiles as $lf) {
                if (file_exists($lf)) {
                    @unlink($lf);
                }
            }

            // Ensure company phone and branding defaults are synchronized in DB
            try {
                $currentPhone = \Illuminate\Support\Facades\DB::table('business_settings')->where('type', 'com_phone')->value('value');
                if (empty($currentPhone) || in_array(trim($currentPhone), ['01901166580', '01901166581', '01784159071', '01888714428', '01234567890', '01575424059'])) {
                    \Illuminate\Support\Facades\DB::table('business_settings')->where('type', 'com_phone')->update(['value' => '01721551970, 01575424059']);
                    \Illuminate\Support\Facades\DB::table('branches')->update(['phone' => '01721551970, 01575424059']);
                    \Illuminate\Support\Facades\Cache::forget('business_settings');
                }
            } catch (\Throwable $e) {
                // Ignore during table migration phase
            }
        }

        Paginator::defaultView('vendor.pagination.custom');

        view()->composer(['landing.*', 'welcome'], function ($view) {
            $sysLogo = get_setting('system_logo');
            $sysIcon = get_setting('system_icon');
            $systemLogo = (!empty($sysLogo) && file_exists(public_path('uploads/logo/' . $sysLogo))) 
                ? url('uploads/logo/' . $sysLogo) 
                : (file_exists(public_path('backend/images/stitch_orange_logo.png')) ? url('backend/images/stitch_orange_logo.png') : url('backend/images/logo.png'));
            $systemIcon = (!empty($sysIcon) && file_exists(public_path('uploads/logo/' . $sysIcon)))
                ? url('uploads/logo/' . $sysIcon)
                : (file_exists(public_path('uploads/logo/' . $sysLogo)) ? url('uploads/logo/' . $sysLogo) : url('backend/images/favicon.png'));
            
            $comName = get_setting('com_name') ?: 'SM Cloud POS';
            $comPhone = get_setting('com_phone') ?: '01721551970, 01575424059';
            $comEmail = get_setting('com_email') ?: 'info@smcloudit.top';
            $comAddress = get_setting('com_address') ?: 'Dhaka, Bangladesh';
            $primaryPhone = explode(',', $comPhone)[0] ?? '01721551970';
            $cleanPhone = preg_replace('/[^0-9]/', '', $primaryPhone);
            if (!str_starts_with($cleanPhone, '880') && str_starts_with($cleanPhone, '0')) {
                $cleanPhone = '88' . $cleanPhone;
            } elseif (!str_starts_with($cleanPhone, '880')) {
                $cleanPhone = '8801721551970';
            }

            $view->with([
                'systemLogo' => $systemLogo,
                'systemIcon' => $systemIcon,
                'favicon' => $systemIcon,
                'comName' => $comName,
                'comPhone' => $comPhone,
                'comEmail' => $comEmail,
                'comAddress' => $comAddress,
                'primaryPhone' => $primaryPhone,
                'cleanPhone' => $cleanPhone,
            ]);
        });

        view()->composer('backend.layouts.includes.sidebar', function ($view) {
            $todayDueCount = 0;
            $todayCollectionCount = 0;
            $overdueCount = 0;
            $totalOverdueSum = 0;
            $totalOverdueCount = 0;
            $completedCount = 0;

            try {
                $today = \Carbon\Carbon::today()->toDateString();
                
                $todayDueCount = \App\Models\InstallmentSchedule::where('due_date', $today)
                    ->where('status', 'pending')
                    ->count();
                    
                $todayCollectionCount = \App\Models\InstallmentSchedule::where('paid_date', $today)
                    ->where('status', 'paid')
                    ->count();
                    
                $overdueCount = \App\Models\InstallmentSchedule::where('due_date', '<', $today)
                    ->where('status', 'pending')
                    ->count();
                    
                $totalOverdueSum = \App\Models\InstallmentSchedule::where('due_date', '<', $today)
                    ->where('status', 'pending')
                    ->sum(\Illuminate\Support\Facades\DB::raw('amount - paid_amount'));
                    
                $totalOverdueCount = \App\Models\InstallmentSchedule::where('due_date', '<', $today)
                    ->where('status', 'pending')
                    ->distinct('installment_id')
                    ->count('installment_id');
                    
                $completedCount = \App\Models\Installment::where('status', 'completed')
                    ->count();
            } catch (\Throwable $e) {
                // Safe fallback if DB is not reachable or tables not yet migrated
            }
                
            $view->with(compact(
                'todayDueCount',
                'todayCollectionCount',
                'overdueCount',
                'totalOverdueSum',
                'totalOverdueCount',
                'completedCount'
            ));
        });
    }
}
