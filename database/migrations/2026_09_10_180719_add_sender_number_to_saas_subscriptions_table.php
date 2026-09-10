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
        if (Schema::hasTable('saas_subscriptions') && !Schema::hasColumn('saas_subscriptions', 'sender_number')) {
            Schema::table('saas_subscriptions', function (Blueprint $table) {
                $table->string('sender_number')->nullable()->after('payment_method');
            });
        }

        if (Schema::hasTable('saas_payments') && !Schema::hasColumn('saas_payments', 'sender_number')) {
            Schema::table('saas_payments', function (Blueprint $table) {
                $table->string('sender_number')->nullable()->after('payment_method');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('saas_subscriptions') && Schema::hasColumn('saas_subscriptions', 'sender_number')) {
            Schema::table('saas_subscriptions', function (Blueprint $table) {
                $table->dropColumn('sender_number');
            });
        }

        if (Schema::hasTable('saas_payments') && Schema::hasColumn('saas_payments', 'sender_number')) {
            Schema::table('saas_payments', function (Blueprint $table) {
                $table->dropColumn('sender_number');
            });
        }
    }
};
