<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\CustomerSubscription;

class ExpireCustomerSubscriptions extends Command
{
    protected $signature = 'app:expire-customer-subscriptions';

    protected $description = 'Automatically expire customer subscriptions';

    public function handle()
    {
        $expiredCount = CustomerSubscription::where('status', 'active')
            ->whereDate('end_date', '<', today())
            ->update([
                'status' => 'expired',
            ]);

        $this->info("Expired subscriptions updated: {$expiredCount}");

        return Command::SUCCESS;
    }
}
