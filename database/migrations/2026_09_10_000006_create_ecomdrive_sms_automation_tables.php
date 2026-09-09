<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('sms_automation_rules')) {
            Schema::create('sms_automation_rules', function (Blueprint $table) {
                $table->id();
                $table->string('event_trigger', 50)->index(); // order_created, order_confirmed, order_shipped, out_for_delivery, delivered, cancelled, abandoned_cart
                $table->string('channel', 20)->default('sms'); // sms, whatsapp, both
                $table->string('title', 150);
                $table->text('template_text');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('sms_logs')) {
            Schema::create('sms_logs', function (Blueprint $table) {
                $table->id();
                $table->string('recipient_phone', 50)->index();
                $table->text('message_text');
                $table->string('gateway', 50)->default('default');
                $table->string('status', 30)->default('sent'); // sent, failed, delivered
                $table->text('response_body')->nullable();
                $table->decimal('cost', 8, 4)->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sms_logs');
        Schema::dropIfExists('sms_automation_rules');
    }
};