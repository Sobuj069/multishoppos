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
