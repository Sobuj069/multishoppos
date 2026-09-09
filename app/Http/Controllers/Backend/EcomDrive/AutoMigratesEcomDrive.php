<?php

namespace App\Http\Controllers\Backend\EcomDrive;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

trait AutoMigratesEcomDrive
{
    public function ensureEcomDriveMigrated()
    {
        $requiredTables = [
            'courier_settings',
            'courier_bookings',
            'customer_blacklists',
            'fraud_rules',
            'fraud_check_logs',
            'order_call_logs',
            'meta_capi_settings',
            'meta_capi_events',
            'utm_attributions',
            'courier_cod_reconciliations',
            'courier_cod_entries',
            'sms_automation_rules',
            'sms_logs',
            'abandoned_carts',
            'landing_pages',
        ];

        $missing = false;
        foreach ($requiredTables as $tbl) {
            if (!Schema::hasTable($tbl)) {
                $missing = true;
                break;
            }
        }

        if ($missing) {
            try {
                Artisan::call('migrate', ['--force' => true]);
                Log::info("EcomDrive auto-migration executed successfully.");
            } catch (\Exception $e) {
                Log::error("EcomDrive auto-migration error: " . $e->getMessage());
            }
        }
    }
}