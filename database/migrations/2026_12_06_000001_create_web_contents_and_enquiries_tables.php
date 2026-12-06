<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('web_contents')) {
            Schema::create('web_contents', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tenant_id')->nullable()->index();
                $table->boolean('is_website_enabled')->default(true);
                $table->string('site_slug')->nullable()->index();
                $table->json('brand_settings')->nullable();
                $table->json('hero_section')->nullable();
                $table->json('partners_section')->nullable();
                $table->json('products_section')->nullable();
                $table->json('solutions_section')->nullable();
                $table->json('three_d_section')->nullable();
                $table->json('leadership_section')->nullable();
                $table->json('contact_section')->nullable();
                $table->json('footer_section')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('web_enquiries')) {
            Schema::create('web_enquiries', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tenant_id')->nullable()->index();
                $table->string('interest')->nullable();
                $table->string('estimated_capacity')->nullable();
                $table->string('name');
                $table->string('email');
                $table->string('company')->nullable();
                $table->string('phone')->nullable();
                $table->text('message');
                $table->string('status')->default('new');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('web_enquiries');
        Schema::dropIfExists('web_contents');
    }
};
