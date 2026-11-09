<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\BankAccount;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('bank_accounts')) {
            $defaultAccounts = [
                [
                    'bank_name' => 'Cash in Hand (Default)',
                    'account_number' => 'CASH-001',
                    'opening_balance' => 0.00,
                    'status' => 1,
                    'date' => date('Y-m-d'),
                ],
                [
                    'bank_name' => 'SSLCommerz Gateway (bKash/Nagad/Cards)',
                    'account_number' => 'SSLCZ-001',
                    'opening_balance' => 0.00,
                    'status' => 1,
                    'date' => date('Y-m-d'),
                ],
                [
                    'bank_name' => 'bKash Merchant Account',
                    'account_number' => 'BKASH-001',
                    'opening_balance' => 0.00,
                    'status' => 1,
                    'date' => date('Y-m-d'),
                ],
                [
                    'bank_name' => 'Nagad Merchant Account',
                    'account_number' => 'NAGAD-001',
                    'opening_balance' => 0.00,
                    'status' => 1,
                    'date' => date('Y-m-d'),
                ],
            ];

            foreach ($defaultAccounts as $acc) {
                if (!BankAccount::where('account_number', $acc['account_number'])->exists()) {
                    BankAccount::create($acc);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep accounts intact to avoid orphan transaction links
    }
};
