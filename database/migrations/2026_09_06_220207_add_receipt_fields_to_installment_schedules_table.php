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
        Schema::table('installment_schedules', function (Blueprint $table) {
            $table->string('receipt_no')->nullable()->after('status');
            $table->foreignId('bank_id')->nullable()->after('receipt_no')->constrained('bank_accounts')->onDelete('set null');
            $table->foreignId('received_by')->nullable()->after('bank_id')->constrained('users')->onDelete('set null');
            $table->text('note')->nullable()->after('received_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('installment_schedules', function (Blueprint $table) {
            $table->dropForeign(['bank_id']);
            $table->dropForeign(['received_by']);
            $table->dropColumn(['receipt_no', 'bank_id', 'received_by', 'note']);
        });
    }
};
