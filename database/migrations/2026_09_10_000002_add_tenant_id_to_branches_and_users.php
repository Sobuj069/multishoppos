<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add tenant_id to branches
        if (Schema::hasTable('branches') && !Schema::hasColumn('branches', 'tenant_id')) {
            Schema::table('branches', function (Blueprint $table) {
                $table->unsignedBigInteger('tenant_id')->nullable()->after('id');
                $table->index('tenant_id');
            });
        }

        // 2. Add tenant_id to users
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'tenant_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger('tenant_id')->nullable()->after('id');
                $table->index('tenant_id');
            });
        }

        // 3. Backfill default tenant (tenant 1) to existing branch 1 and 2
        try {
            $firstTenant = DB::table('saas_tenants')->first();
            $defaultTenantId = $firstTenant ? $firstTenant->id : null;

            if ($defaultTenantId) {
                DB::table('branches')->whereNull('tenant_id')->whereIn('id', [1, 2])->update([
                    'tenant_id' => $defaultTenantId
                ]);
            }

            // Ensure any unassigned customers belong to branch 1
            if (Schema::hasTable('customers') && Schema::hasColumn('customers', 'branch_id')) {
                DB::table('customers')->whereNull('branch_id')->update(['branch_id' => 1]);
            }

            // 4. For any saas_tenants that don't have their own branch, create one and assign their users
            $allTenants = DB::table('saas_tenants')->get();
            foreach ($allTenants as $t) {
                if ($t->id == 1) {
                    DB::table('branches')->where('id', 1)->update(['tenant_id' => 1]);
                    continue;
                }

                // Check if this tenant already has a branch
                $branch = DB::table('branches')->where('tenant_id', $t->id)->first();
                if (!$branch) {
                    $branchId = DB::table('branches')->insertGetId([
                        'tenant_id' => $t->id,
                        'name' => $t->company_name ?: ($t->name . ' Store'),
                        'phone' => $t->phone,
                        'email' => $t->email,
                        'address' => 'Head Office',
                        'status' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    $branchId = $branch->id;
                }

                // Link users with matching email or created for this tenant
                DB::table('users')->where('email', $t->email)->update([
                    'tenant_id' => $t->id,
                    'branch_id' => $branchId,
                ]);
            }
        } catch (\Throwable $e) {
            // Silently handle if tables are empty
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('branches') && Schema::hasColumn('branches', 'tenant_id')) {
            Schema::table('branches', function (Blueprint $table) {
                $table->dropColumn('tenant_id');
            });
        }

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'tenant_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('tenant_id');
            });
        }
    }
};