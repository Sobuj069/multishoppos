<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{

    public function run()
    {

// // DB::table('branches')->delete();
        DB::table('branches')->insertOrIgnore(array(
            0 =>
            array(
                'id' => 1,
                'name' => 'Admin Branch',
                'phone' => '01721551970, 01575424059',
                'address' => 'All Address',
                'status' => 1,
                'created_by' => 1,
                'created_at' => '2023-11-15 15:47:05',
                'updated_at' => '2023-11-15 15:47:05',
            ),
            1 =>
            array(
                'id' => 2,
                'name' => 'Default Branch',
                'phone' => '01721551970, 01575424059',
                'address' => 'Default Address',
                'status' => 1,
                'created_by' => 1,
                'created_at' => '2023-11-15 15:47:05',
                'updated_at' => '2023-11-15 15:47:05',
            ),
        ));


// // DB::table('users')->delete();
        DB::table('users')->insertOrIgnore(array(
            0 =>
            array(
                'id' => 1,
                'role_id' => 1,
                'name' => 'Admin',
                'branch_id' => 1,
                'email' => 'demopos@smcloud.com',
                'phone' => '01721551970',
                'address' => 'Dhaka, Bangladesh',
                'email_verified_at' => NULL,
                'password' => Hash::make('12345678'),
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'image' => NULL,
                'remember_token' => NULL,
                'status' => 1,
                'last_login' => NULL,
                'created_at' => '2023-11-15 15:47:05',
                'updated_at' => '2023-11-15 15:47:05',
            ),
            1 =>
            array(
                'id' => 2,
                'role_id' => 2,
                'name' => 'Super Admin',
                'branch_id' => 1,
                'email' => 'johirulsobuj03@gmail.com',
                'phone' => '01721551970',
                'address' => 'Dhaka, Bangladesh',
                'email_verified_at' => NULL,
                'password' => Hash::make('12345678'),
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'image' => NULL,
                'remember_token' => NULL,
                'status' => 1,
                'last_login' => NULL,
                'created_at' => '2023-11-15 15:47:05',
                'updated_at' => '2023-11-15 15:47:05',
            ),
            2 =>
            array(
                'id' => 3,
                'role_id' => 3,
                'name' => 'Salesman',
                'branch_id' => 1,
                'email' => 'johirulsobuj341@gmail.com',
                'phone' => '01575424059',
                'address' => NULL,
                'email_verified_at' => NULL,
                'password' => Hash::make('12345678'),
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'image' => NULL,
                'remember_token' => NULL,
                'status' => 1,
                'last_login' => NULL,
                'created_at' => '2023-11-15 15:47:05',
                'updated_at' => '2023-11-15 15:47:05',
            ),
            3 =>
            array(
                'id' => 4,
                'role_id' => 1,
                'name' => 'Demo User',
                'branch_id' => 1,
                'email' => 'demouser@gmail.com',
                'phone' => '01721551970',
                'address' => 'Dhaka, Bangladesh',
                'email_verified_at' => NULL,
                'password' => Hash::make('12345678'),
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'image' => NULL,
                'remember_token' => NULL,
                'status' => 1,
                'last_login' => NULL,
                'created_at' => '2023-11-15 15:47:05',
                'updated_at' => '2023-11-15 15:47:05',
            ),
            4 =>
            array(
                'id' => 5,
                'role_id' => 2,
                'name' => 'Super Admin',
                'branch_id' => 1,
                'email' => 'superadmin@smcloud.com',
                'phone' => '01721551970',
                'address' => 'Dhaka, Bangladesh',
                'email_verified_at' => NULL,
                'password' => Hash::make('12345678'),
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'image' => NULL,
                'remember_token' => NULL,
                'status' => 1,
                'last_login' => NULL,
                'created_at' => '2023-11-15 15:47:05',
                'updated_at' => '2023-11-15 15:47:05',
            ),
        ));


// // DB::table('owner_ships')->delete();
        DB::table('owner_ships')->insertOrIgnore(array (
            0 =>
            array (
                'id' => 1,
                'name' => 'Default Woner',
                'date' => '2025-05-19',
                'email' => 'default@gmail.com',
                'phone' => '01721551970, 01575424059',
                'address' => 'Dhaka, Bangladesh',
                'deposit' => '0.00',
                'withdraw' => '0.00',
                'status' => '1',
                'created_at' => '2023-11-22 20:29:26',
                'updated_at' => '2023-12-01 16:57:40',
            )
        ));
        
    }
}
