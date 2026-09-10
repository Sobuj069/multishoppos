<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SaasTenant;
use App\Models\SaasActivityLog;
use Carbon\Carbon;

class SaasCheckSubscriptionsCommand extends Command
{
    protected $signature = 'saas:check-subscriptions';
    protected $description = 'Audit all merchant subscription expiration dates, apply grace periods, and suspend overdue accounts.';

    public function handle()
    {
        $this->info('Starting SaaS subscription audit...');

        $now = Carbon::now();
        $tenants = SaasTenant::whereIn('status', ['active', 'trial'])->get();

        $suspendedCount = 0;
        $expiredCount = 0;

        foreach ($tenants as $tenant) {
            $expiryDate = $tenant->status === 'trial' ? $tenant->trial_ends_at : $tenant->subscription_ends_at;

            if (!$expiryDate) continue;

            // If past expiration + 3 days grace period -> Suspend
            if ($now->greaterThan($expiryDate->copy()->addDays(3))) {
                $tenant->update(['status' => 'suspended']);
                $suspendedCount++;

                SaasActivityLog::create([
                    'tenant_id' => $tenant->id,
                    'action' => 'SUBSCRIPTION_SUSPENDED',
                    'description' => "Account suspended due to overdue subscription after 3-day grace period.",
                ]);

                $this->warn("Suspended tenant: {$tenant->company_name} (#{$tenant->id})");
            }
            // If expired but still in 3-day grace period -> Mark expired
            elseif ($now->greaterThan($expiryDate)) {
                $tenant->update(['status' => 'expired']);
                $expiredCount++;

                $this->line("Grace period active for: {$tenant->company_name} (#{$tenant->id})");
            }
        }

        $this->info("Subscription audit completed! Expired in grace: {$expiredCount}, Suspended: {$suspendedCount}");
        return Command::SUCCESS;
    }
}