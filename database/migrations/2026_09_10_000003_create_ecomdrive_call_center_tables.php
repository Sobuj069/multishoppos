<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('order_call_logs')) {
            Schema::create('order_call_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('invoice_id')->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('customer_phone', 50)->index();
                $table->string('call_status', 50)->default('pending'); // pending, confirmed, busy, no_answer, callback, fake_order, cancelled
                $table->integer('duration_seconds')->default(0);
                $table->text('notes')->nullable();
                $table->timestamp('followup_date')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('order_followups')) {
            Schema::create('order_followups', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('invoice_id')->index();
                $table->unsignedBigInteger('assigned_to')->nullable()->index();
                $table->timestamp('scheduled_at')->nullable();
                $table->string('priority', 20)->default('normal'); // low, normal, high, urgent
                $table->string('status', 30)->default('pending'); // pending, completed, cancelled
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_followups');
        Schema::dropIfExists('order_call_logs');
    }
};