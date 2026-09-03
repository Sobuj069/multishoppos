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
        // 1. Leads Table
        if (!Schema::hasTable('crm_leads')) {
            Schema::create('crm_leads', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('branch_id')->nullable();
                $table->unsignedBigInteger('assigned_to')->nullable(); // User ID
                $table->string('name');
                $table->string('phone')->nullable();
                $table->string('email')->nullable();
                $table->string('company')->nullable();
                $table->string('source')->default('Walk-in'); // Social, Walk-in, Website, Call, Referral, Campaign
                $table->string('status')->default('New'); // New, Contacted, Qualified, Proposal, Won, Lost
                $table->decimal('estimated_value', 15, 2)->default(0);
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('converted_customer_id')->nullable();
                $table->timestamp('converted_at')->nullable();
                $table->timestamps();
            });
        }

        // 2. Deals Table
        if (!Schema::hasTable('crm_deals')) {
            Schema::create('crm_deals', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('branch_id')->nullable();
                $table->unsignedBigInteger('customer_id')->nullable();
                $table->unsignedBigInteger('lead_id')->nullable();
                $table->unsignedBigInteger('assigned_to')->nullable();
                $table->string('title');
                $table->string('stage')->default('Discovery'); // Discovery, Proposal, Negotiation, Won, Lost
                $table->decimal('amount', 15, 2)->default(0);
                $table->integer('probability')->default(50); // % probability
                $table->date('expected_close_date')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        // 3. Activities & Follow-ups Table
        if (!Schema::hasTable('crm_activities')) {
            Schema::create('crm_activities', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('branch_id')->nullable();
                $table->unsignedBigInteger('customer_id')->nullable();
                $table->unsignedBigInteger('lead_id')->nullable();
                $table->unsignedBigInteger('user_id')->nullable(); // Created by
                $table->string('type')->default('Call'); // Call, Meeting, WhatsApp, Email, Note, Visit
                $table->string('subject');
                $table->text('description')->nullable();
                $table->dateTime('due_date')->nullable();
                $table->string('priority')->default('Medium'); // Low, Medium, High, Urgent
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
            });
        }

        // 4. Customer Support Tickets Table
        if (!Schema::hasTable('crm_tickets')) {
            Schema::create('crm_tickets', function (Blueprint $table) {
                $table->id();
                $table->string('ticket_no')->unique();
                $table->unsignedBigInteger('branch_id')->nullable();
                $table->unsignedBigInteger('customer_id')->nullable();
                $table->unsignedBigInteger('assigned_to')->nullable();
                $table->string('subject');
                $table->text('description')->nullable();
                $table->string('priority')->default('Medium'); // Low, Medium, High, Critical
                $table->string('status')->default('Open'); // Open, In Progress, Waiting on Customer, Resolved, Closed
                $table->text('resolution_notes')->nullable();
                $table->timestamp('resolved_at')->nullable();
                $table->timestamps();
            });
        }

        // 5. Campaigns Table
        if (!Schema::hasTable('crm_campaigns')) {
            Schema::create('crm_campaigns', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('branch_id')->nullable();
                $table->string('title');
                $table->string('target_segment')->default('All'); // All, VIP, Wholesale, Regular, Inactive
                $table->string('channel')->default('SMS'); // SMS, Email, Social
                $table->text('message')->nullable();
                $table->integer('recipient_count')->default(0);
                $table->decimal('cost', 10, 2)->default(0);
                $table->string('status')->default('Draft'); // Draft, Sent, Scheduled
                $table->timestamp('sent_at')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crm_campaigns');
        Schema::dropIfExists('crm_tickets');
        Schema::dropIfExists('crm_activities');
        Schema::dropIfExists('crm_deals');
        Schema::dropIfExists('crm_leads');
    }
};
