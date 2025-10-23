<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Campaign;

class CloseExpiredCampaigns extends Command
{
    protected $signature = 'campaigns:close-expired';
    protected $description = 'Close campaigns whose serve_date has passed';

    public function handle()
    {
        $updated = Campaign::whereDate('serve_date', '<', now()->toDateString())
            ->where('status', '!=', 'closed')
            ->update(['status' => 'closed']);

        $this->info("✅ $updated expired campaigns closed.");
    }
}
