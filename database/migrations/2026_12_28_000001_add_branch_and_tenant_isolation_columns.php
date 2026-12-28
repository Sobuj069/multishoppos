<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tables requiring branch_id + tenant_id columns for strict SaaS multi-tenant & branch isolation.
     */
    private array $branchScopedTables = [
        'bank_accounts',
        // EcomDrive suite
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
        // HR, Marketing & Misc
        'departments',
        'designations',
        'leave_types',
        'leave_applications',
        'expense_categories',
        'service_centers',
        'discount_groups',
        'owner_ships',
        'ad_costs',
        'used_products',
        'used_purchases',
        'useds',
    ];

    public function up(): void
    {
        foreach ($this->branchScopedTables as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (!Schema::hasColumn($tableName, 'branch_id')) {
                    $table->unsignedBigInteger('branch_id')->nullable()->index()->after('id');
                }
                if (!Schema::hasColumn($tableName, 'tenant_id')) {
                    $table->unsignedBigInteger('tenant_id')->nullable()->index()->after('branch_id');
                }
            });
        }

        // Add tenant_id to roles table for per-tenant custom role isolation
        if (Schema::hasTable('roles') && !Schema::hasColumn('roles', 'tenant_id')) {
            Schema::table('roles', function (Blueprint $table) {
                $table->unsignedBigInteger('tenant_id')->nullable()->index()->after('id');
            });
        }

        // Convert global unique constraints on courier_settings.courier_name and customer_blacklists.phone
        // into per-branch unique constraints so each tenant/branch can configure their own keys & blacklists.
        if (Schema::hasTable('courier_settings')) {
            try {
                Schema::table('courier_settings', function (Blueprint $table) {
                    $table->dropUnique('courier_settings_courier_name_unique');
                });
            } catch (\Throwable $e) {}
            try {
                Schema::table('courier_settings', function (Blueprint $table) {
                    $table->unique(['branch_id', 'courier_name'], 'courier_settings_branch_courier_unique');
                });
            } catch (\Throwable $e) {}
        }

        if (Schema::hasTable('customer_blacklists')) {
            try {
                Schema::table('customer_blacklists', function (Blueprint $table) {
                    $table->dropUnique('customer_blacklists_phone_unique');
                });
            } catch (\Throwable $e) {}
            try {
                Schema::table('customer_blacklists', function (Blueprint $table) {
                    $table->unique(['branch_id', 'phone'], 'customer_blacklists_branch_phone_unique');
                });
            } catch (\Throwable $e) {}
        }
    }

    public function down(): void
    {
        foreach ($this->branchScopedTables as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                $drop = [];
                if (Schema::hasColumn($tableName, 'branch_id')) {
                    $drop[] = 'branch_id';
                }
                if (Schema::hasColumn($tableName, 'tenant_id')) {
                    $drop[] = 'tenant_id';
                }
                if (!empty($drop)) {
                    $table->dropColumn($drop);
                }
            });
        }

        if (Schema::hasTable('roles') && Schema::hasColumn('roles', 'tenant_id')) {
            Schema::table('roles', function (Blueprint $table) {
                $table->dropColumn('tenant_id');
            });
        }
    }
};
