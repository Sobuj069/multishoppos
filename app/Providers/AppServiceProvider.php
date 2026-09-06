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
        }

        Paginator::defaultView('vendor.pagination.custom');

        view()->composer('backend.layouts.includes.sidebar', function ($view) {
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
