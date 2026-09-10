<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SaasPlan;
use App\Models\SaasTenant;
use App\Models\SaasSubscription;
use Carbon\Carbon;

class SaasPlatformSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Default SaaS Plans
        $starter = SaasPlan::updateOrCreate(
            ['slug' => 'starter'],
            [
                'name' => 'Starter Plan',
                'description' => 'Ideal for single retail counters and startup retail shops.',
                'price_monthly' => 999.00,
                'price_yearly' => 9990.00,
                'max_branches' => 1,
                'max_products' => 300,
                'max_invoices_per_month' => 600,
                'max_users' => 2,
                'has_online_store' => false,
                'has_courier_booking' => false,
                'has_crm' => false,
                'has_fraud_check' => false,
                'has_custom_domain' => false,
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => 1,
            ]
        );

        $growth = SaasPlan::updateOrCreate(
            ['slug' => 'growth'],
            [
                'name' => 'Growth Business',
                'description' => 'Perfect for multi-outlet retail chains and growing e-commerce brands.',
                'price_monthly' => 2499.00,
                'price_yearly' => 24990.00,
                'max_branches' => 3,
                'max_products' => 2000,
                'max_invoices_per_month' => 0, // unlimited
                'max_users' => 10,
                'has_online_store' => true,
                'has_courier_booking' => true,
                'has_crm' => true,
                'has_fraud_check' => true,
                'has_custom_domain' => false,
                'is_active' => true,
                'is_featured' => true,
                'sort_order' => 2,
            ]
        );

        $enterprise = SaasPlan::updateOrCreate(
            ['slug' => 'enterprise'],
            [
                'name' => 'Enterprise Cloud',
                'description' => 'Full unlimited capabilities, custom domains, AI stock auditor, and priority dedicated infrastructure.',
                'price_monthly' => 4999.00,
                'price_yearly' => 49990.00,
                'max_branches' => 0, // unlimited
                'max_products' => 0, // unlimited
                'max_invoices_per_month' => 0, // unlimited
                'max_users' => 0, // unlimited
                'has_online_store' => true,
                'has_courier_booking' => true,
                'has_crm' => true,
                'has_fraud_check' => true,
                'has_custom_domain' => true,
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => 3,
            ]
        );

        // 2. Create Default/Demo Tenant
        $demoTenant = SaasTenant::updateOrCreate(
            ['domain_slug' => 'demo'],
            [
                'name' => 'Demo Merchant',
                'company_name' => 'Demo SuperShop',
                'email' => 'merchant@demopos.com',
                'phone' => '01700000000',
                'plan_id' => $growth->id,
                'status' => 'active',
                'trial_ends_at' => Carbon::now()->addDays(14),
                'subscription_ends_at' => Carbon::now()->addMonths(1),
            ]
        );

        SaasSubscription::updateOrCreate(
            ['tenant_id' => $demoTenant->id, 'invoice_no' => 'SAAS-INV-1001'],
            [
                'plan_id' => $growth->id,
                'starts_at' => Carbon::now(),
                'ends_at' => Carbon::now()->addMonths(1),
                'billing_cycle' => 'monthly',
                'amount' => 2499.00,
                'payment_status' => 'paid',
                'payment_method' => 'bkash',
                'transaction_id' => 'BKS987654321',
                'notes' => 'Initial subscription activation',
            ]
        );
    }
}