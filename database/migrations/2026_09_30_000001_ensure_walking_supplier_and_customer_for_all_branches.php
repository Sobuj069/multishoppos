<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        try {
            if (Schema::hasTable('branches')) {
                $branches = DB::table('branches')->get();

                foreach ($branches as $branch) {
                    $branchId = $branch->id;

                    // 1. Ensure Walking Supplier for this branch
                    if (Schema::hasTable('suppliers')) {
                        $hasWalkingSupplier = DB::table('suppliers')
                            ->where('branch_id', $branchId)
                            ->where(function ($q) {
                                $q->where('name', 'LIKE', '%walking%')
                                  ->orWhere('name', 'LIKE', '%walk-in%')
                                  ->orWhere('name', 'LIKE', '%walk in%');
                            })
                            ->exists();

                        if (!$hasWalkingSupplier) {
                            DB::table('suppliers')->insert([
                                'branch_id'      => $branchId,
                                'name'           => 'Walking Supplier',
                                'phone'          => '00000000000',
                                'address'        => 'Dhaka, Bangladesh',
                                'email'          => null,
                                'date'           => date('Y-m-d'),
                                'advance_amount' => 0,
                                'due_amount'     => 0,
                                'status'         => '1',
                                'created_at'     => now(),
                                'updated_at'     => now(),
                            ]);
                        }
                    }

                    // 2. Ensure Unknown Customer for this branch
                    if (Schema::hasTable('customers')) {
                        $hasWalkingCustomer = DB::table('customers')
                            ->where('branch_id', $branchId)
                            ->where(function ($q) {
                                $q->where('name', 'LIKE', '%walking%')
                                  ->orWhere('name', 'LIKE', '%walk-in%')
                                  ->orWhere('name', 'LIKE', '%walk in%')
                                  ->orWhere('name', 'LIKE', '%unknown%');
                            })
                            ->exists();

                        if (!$hasWalkingCustomer) {
                            DB::table('customers')->insert([
                                'branch_id'      => $branchId,
                                'name'           => 'Unknown Customer',
                                'phone'          => '00000000000',
                                'address'        => 'Dhaka, Bangladesh',
                                'customer_type'  => 'regular',
                                'member_id'      => rand(100000000, 999999999),
                                'date'           => date('Y-m-d'),
                                'due_amount'     => 0,
                                'status'         => 1,
                                'created_at'     => now(),
                                'updated_at'     => now(),
                            ]);
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            // Log or ignore during migration if database is not reachable
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep defaults intact
    }
};
