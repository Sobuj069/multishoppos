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
        Schema::disableForeignKeyConstraints();

        try {
            // Ensure default role exists so foreign key constraints are satisfied
            if (Schema::hasTable('roles') && !DB::table('roles')->where('id', 1)->exists()) {
                if (class_exists(\Database\Seeders\RolesTableSeeder::class)) {
                    (new \Database\Seeders\RolesTableSeeder())->run();
                } else {
                    DB::table('roles')->insertOrIgnore([
                        'id' => 1,
                        'name' => 'Admin',
                        'slug' => 'admin',
                        'status' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            // Ensure default branch exists
            if (Schema::hasTable('branches') && !DB::table('branches')->where('id', 1)->exists()) {
                DB::table('branches')->insertOrIgnore([
                    'id' => 1,
                    'name' => 'Admin Branch',
                    'phone' => '01721551970, 01575424059',
                    'address' => 'Dhaka, Bangladesh',
                    'status' => 1,
                    'created_by' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // 1. Ensure demopos@smcloud.com, demouser@gmail.com, and aliases exist with role 1 and correct password
            $demoEmails = [
                'demopos@smcloud.com',
                'demouser@gmail.com',
                'dreampos@smcloud.com',
                'admin@smcloud.com',
                'demopos@smcloudit.top',
            ];

            // Ensure user ID 1 is demopos@smcloud.com
            $user1 = DB::table('users')->where('id', 1)->first();
        if ($user1) {
            DB::table('users')->where('id', 1)->update([
                'name' => 'Admin',
                'email' => 'demopos@smcloud.com',
                'role_id' => 1,
                'phone' => '01721551970',
                'password' => Hash::make('12345678'),
                'status' => 1,
                'updated_at' => now(),
            ]);
        } else {
            DB::table('users')->insert([
                'id' => 1,
                'name' => 'Admin',
                'email' => 'demopos@smcloud.com',
                'role_id' => 1,
                'branch_id' => 1,
                'phone' => '01721551970',
                'password' => Hash::make('12345678'),
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Ensure all demo alias emails exist and can log in with 12345678
        foreach ($demoEmails as $email) {
            $existingUser = DB::table('users')->where('email', $email)->first();
            if ($existingUser) {
                DB::table('users')->where('email', $email)->update([
                    'password' => Hash::make('12345678'),
                    'role_id' => 1,
                    'status' => 1,
                    'phone' => '01721551970',
                ]);
            } else {
                DB::table('users')->insert([
                    'name' => 'Admin',
                    'email' => $email,
                    'role_id' => 1,
                    'branch_id' => 1,
                    'phone' => '01721551970',
                    'password' => Hash::make('12345678'),
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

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
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op
    }
};
