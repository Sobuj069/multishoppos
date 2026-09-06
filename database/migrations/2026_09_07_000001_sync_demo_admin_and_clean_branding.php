<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Ensure demouser@gmail.com exists with role 1 and correct password
        $user1 = DB::table('users')->where('id', 1)->first();
        if ($user1) {
            DB::table('users')->where('id', 1)->update([
                'name' => 'Admin',
                'email' => 'demouser@gmail.com',
                'role_id' => 1,
                'password' => Hash::make('12345678'),
                'status' => 1,
                'updated_at' => now(),
            ]);
        } else {
            DB::table('users')->insert([
                'id' => 1,
                'name' => 'Admin',
                'email' => 'demouser@gmail.com',
                'role_id' => 1,
                'branch_id' => 1,
                'password' => Hash::make('12345678'),
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Also ensure if another user with demouser@gmail.com exists
        DB::table('users')->where('email', 'demouser@gmail.com')->update([
            'password' => Hash::make('12345678'),
            'role_id' => 1,
            'status' => 1,
        ]);

        // 2. Update business settings to SM Cloud POS branding
        $settings = [
            'system_logo' => '20260830222054_523.png',
            'system_icon' => '20260831013203_175.png',
            'com_name' => 'SM Cloud POS',
            'com_email' => 'info@smcloudit.top',
            'com_phone' => '01721551970, 01575424059',
            'com_address' => 'Dhaka, Bangladesh',
        ];

        foreach ($settings as $type => $value) {
            $existing = DB::table('business_settings')->where('type', $type)->first();
            if ($existing) {
                DB::table('business_settings')->where('type', $type)->update(['value' => $value]);
            } else {
                DB::table('business_settings')->insert(['type' => $type, 'value' => $value]);
            }
        }

        // 3. Update branch and user phones
        DB::table('branches')->update([
            'phone' => '01721551970, 01575424059'
        ]);

        DB::table('users')->where('id', 1)->update([
            'phone' => '01721551970'
        ]);

        DB::table('users')->where('id', '!=', 1)->whereNotNull('phone')->where('phone', '!=', '')->update([
            'phone' => '01575424059'
        ]);

        // 4. Clean any remaining FAST IT customer entries
        DB::table('customers')->where('name', 'LIKE', '%fast%')->update([
            'name' => 'Walk-in Customer',
            'email' => null,
            'address' => 'Dhaka, Bangladesh'
        ]);

        // 5. Clear cache
        Cache::forget('business_settings');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op
    }
};
