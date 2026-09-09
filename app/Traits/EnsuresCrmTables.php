<?php

namespace App\Traits;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

trait EnsuresCrmTables
{
    /**
     * Automatically ensure CRM tables exist before running queries
     */
    protected function ensureCrmTablesExist(): void
    {
        if (!Schema::hasTable('crm_leads') || !Schema::hasTable('crm_deals') || !Schema::hasTable('crm_activities') || !Schema::hasTable('crm_tickets')) {
            try {
                Artisan::call('migrate', ['--force' => true]);
            } catch (\Throwable $e) {
                Log::warning('CRM auto-migration warning: ' . $e->getMessage());
            }
        }
    }
}