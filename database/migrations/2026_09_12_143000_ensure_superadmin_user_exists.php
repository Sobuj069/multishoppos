<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        try {
            // 1. Ensure Super Admin role (id = 2) exists
            if (Schema::hasTable('roles')) {
                if (!DB::table('roles')->where('id', 2)->exists()) {
                    if (class_exists(\Database\Seeders\RolesTableSeeder::class)) {
                        (new \Database\Seeders\RolesTableSeeder())->run();
                    } else {
                        DB::table('roles')->insertOrIgnore([
                            'id' => 2,
                            'name' => 'Super Admin',
                            'slug' => 'superadmin',
                            'status' => 1,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }

                if (!DB::table('roles')->where('id', 1)->exists()) {
                    DB::table('roles')->insertOrIgnore([
                        'id' => 1,
                        'name' => 'Admin',
                        'slug' => 'admin',
                        'status' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                if (!DB::table('roles')->where('id', 3)->exists()) {
                    DB::table('roles')->insertOrIgnore([
                        'id' => 3,
                        'name' => 'Salesman',
                        'slug' => 'salesman',
                        'status' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            // 2. Ensure default branch exists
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

            if (!Schema::hasTable('users')) {
                return;
            }

            // 3. Super Admin Users (Role 2)
            $superAdmins = [
                'johirulsobuj03@gmail.com',
                'superadmin@smcloud.com',
            ];

            foreach ($superAdmins as $saEmail) {
                $user = DB::table('users')->where('email', $saEmail)->first();
                if ($user) {
                    DB::table('users')->where('email', $saEmail)->update([
                        'name' => 'Super Admin',
                        'role_id' => 2,
                        'branch_id' => 1,
                        'phone' => '01721551970',
                        'password' => Hash::make('12345678'),
                        'status' => 1,
                        'updated_at' => now(),
                    ]);
                } else {
                    DB::table('users')->insert([
                        'name' => 'Super Admin',
                        'email' => $saEmail,
                        'role_id' => 2,
                        'branch_id' => 1,
                        'phone' => '01721551970',
                        'password' => Hash::make('12345678'),
                        'status' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            // 4. Salesman (Role 3)
            $salesman = DB::table('users')->where('email', 'johirulsobuj341@gmail.com')->first();
            if ($salesman) {
                DB::table('users')->where('email', 'johirulsobuj341@gmail.com')->update([
                    'name' => 'Salesman',
                    'role_id' => 3,
                    'branch_id' => 1,
                    'phone' => '01575424059',
                    'password' => Hash::make('12345678'),
                    'status' => 1,
                    'updated_at' => now(),
                ]);
            } else {
                DB::table('users')->insert([
                    'name' => 'Salesman',
                    'email' => 'johirulsobuj341@gmail.com',
                    'role_id' => 3,
                    'branch_id' => 1,
                    'phone' => '01575424059',
                    'password' => Hash::make('12345678'),
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // 5. Admin (Role 1)
            $admin = DB::table('users')->where('email', 'demopos@smcloud.com')->first();
            if ($admin) {
                DB::table('users')->where('email', 'demopos@smcloud.com')->update([
                    'name' => 'Admin',
                    'role_id' => 1,
                    'branch_id' => 1,
                    'phone' => '01721551970',
                    'password' => Hash::make('12345678'),
                    'status' => 1,
                    'updated_at' => now(),
                ]);
            } else {
                DB::table('users')->insert([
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
