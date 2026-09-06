<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Force update com_phone in business_settings
        DB::table('business_settings')->updateOrInsert(
            ['type' => 'com_phone'],
            ['value' => '01721551970, 01575424059', 'updated_at' => now()]
        );

        // Force update all branches phone
        DB::table('branches')->update([
            'phone' => '01721551970, 01575424059'
        ]);

        // Force update owner_ships phone
        DB::table('owner_ships')->update([
            'phone' => '01721551970, 01575424059'
        ]);

        // Clear all cached settings
        Cache::forget('business_settings');
        Cache::flush();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op
    }
};
