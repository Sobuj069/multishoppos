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
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (!Schema::hasColumn('products', 'gallery_images')) {
                    $table->text('gallery_images')->nullable()->after('images');
                }
            });
        }

        if (Schema::hasTable('product_variations')) {
            Schema::table('product_variations', function (Blueprint $table) {
                if (!Schema::hasColumn('product_variations', 'image')) {
                    $table->string('image')->nullable()->after('color_id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (Schema::hasColumn('products', 'gallery_images')) {
                    $table->dropColumn('gallery_images');
                }
            });
        }

        if (Schema::hasTable('product_variations')) {
            Schema::table('product_variations', function (Blueprint $table) {
                if (Schema::hasColumn('product_variations', 'image')) {
                    $table->dropColumn('image');
                }
            });
        }
    }
};