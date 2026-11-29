<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        try {
            if (Schema::hasTable('customers')) {
                DB::table('customers')
                    ->where(function ($q) {
                        $q->where('name', 'LIKE', '%walking%')
                          ->orWhere('name', 'LIKE', '%walk-in%')
                          ->orWhere('name', 'LIKE', '%walk in%');
                    })
                    ->update(['name' => 'Unknown Customer']);

                // Ensure customer ID 1 is Unknown Customer
                DB::table('customers')
                    ->where('id', 1)
                    ->where('name', 'NOT LIKE', '%unknown%')
                    ->update(['name' => 'Unknown Customer']);
            }
        } catch (\Throwable $e) {
            // Safe fallback
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep intact
    }
};
