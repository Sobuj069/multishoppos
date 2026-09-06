<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BusinessSettingsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('business_settings')->insertOrIgnore(array(
            0 =>
            array(
                'id' => 1,
                'type' => 'system_icon',
                'value' => '20260831013203_175.png',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            1 =>
            array(
                'id' => 2,
                'type' => 'system_logo',
                'value' => '20260830222054_523.png',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            2 =>
            array(
                'id' => 3,
                'type' => 'pro_barcode',
                'value' => 'single',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            3 =>
            array(
                'id' => 4,
                'type' => 'inv_logo',
                'value' => 'logo',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            4 =>
            array(
                'id' => 5,
                'type' => 'inv_design',
                'value' => 'a4',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            5 =>
            array(
                'id' => 6,
                'type' => 'com_name',
                'value' => 'SM Cloud POS',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            6 =>
            array(
                'id' => 7,
                'type' => 'com_email',
                'value' => 'info@smcloudit.top',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            7 =>
            array(
                'id' => 8,
                'type' => 'com_phone',
                'value' => '01721551970, 01575424059',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            8 =>
            array(
                'id' => 9,
                'type' => 'com_address',
                'value' => 'Dhaka, Bangladesh',
                'created_at' => now(),
                'updated_at' => now(),
            ),
            9 =>
            array(
                'id' => 10,
                'type' => 'com_currency',
                'value' => 'BDT',
                'created_at' => now(),
                'updated_at' => now(),
            ),
        ));
    }
}
