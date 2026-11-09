<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('branches')) {
            Schema::table('branches', function (Blueprint $table) {
                if (!Schema::hasColumn('branches', 'ssl_permission')) {
                    $table->boolean('ssl_permission')->default(0)->index()->after('status');
                }
                if (!Schema::hasColumn('branches', 'ssl_store_id')) {
                    $table->string('ssl_store_id', 100)->nullable()->after('ssl_permission');
                }
                if (!Schema::hasColumn('branches', 'ssl_store_password')) {
                    $table->string('ssl_store_password', 100)->nullable()->after('ssl_store_id');
                }
                if (!Schema::hasColumn('branches', 'ssl_mode')) {
                    $table->string('ssl_mode', 20)->default('sandbox')->after('ssl_store_password');
                }
            });
        }

        if (Schema::hasTable('saas_tenants')) {
            Schema::table('saas_tenants', function (Blueprint $table) {
                if (!Schema::hasColumn('saas_tenants', 'ssl_permission')) {
                    $table->boolean('ssl_permission')->default(0)->index()->after('status');
                }
                if (!Schema::hasColumn('saas_tenants', 'ssl_store_id')) {
                    $table->string('ssl_store_id', 100)->nullable()->after('ssl_permission');
                }
                if (!Schema::hasColumn('saas_tenants', 'ssl_store_password')) {
                    $table->string('ssl_store_password', 100)->nullable()->after('ssl_store_id');
                }
                if (!Schema::hasColumn('saas_tenants', 'ssl_mode')) {
                    $table->string('ssl_mode', 20)->default('sandbox')->after('ssl_store_password');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('branches')) {
            Schema::table('branches', function (Blueprint $table) {
                $table->dropColumn(['ssl_permission', 'ssl_store_id', 'ssl_store_password', 'ssl_mode']);
            });
        }

        if (Schema::hasTable('saas_tenants')) {
            Schema::table('saas_tenants', function (Blueprint $table) {
                $table->dropColumn(['ssl_permission', 'ssl_store_id', 'ssl_store_password', 'ssl_mode']);
            });
        }
    }
};
