<?php

namespace App\Http\Controllers\Backend\EcomDrive;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

trait AutoMigratesEcomDrive
{
    protected static bool $ecomDriveIsolationChecked = false;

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

        // Self-healing: ensure branch_id/tenant_id isolation columns exist on EcomDrive tables
        if (!self::$ecomDriveIsolationChecked) {
            $scopedTables = [
                'courier_settings',
                'meta_capi_settings',
                'meta_capi_events',
                'utm_attributions',
                'abandoned_carts',
                'customer_blacklists',
                'fraud_check_logs',
                'fraud_rules',
                'order_call_logs',
                'order_follow_ups',
                'sms_automation_rules',
                'sms_logs',
                'landing_pages',
                'courier_cod_reconciliations',
            ];

            foreach ($scopedTables as $tbl) {
                try {
                    if (Schema::hasTable($tbl) && !Schema::hasColumn($tbl, 'branch_id')) {
                        Schema::table($tbl, function (Blueprint $table) use ($tbl) {
                            $table->unsignedBigInteger('branch_id')->nullable()->index()->after('id');
                            if (!Schema::hasColumn($tbl, 'tenant_id')) {
                                $table->unsignedBigInteger('tenant_id')->nullable()->index()->after('branch_id');
                            }
                        });
                    }
                } catch (\Throwable $e) {}
            }

            self::$ecomDriveIsolationChecked = true;
        }
    }
}
