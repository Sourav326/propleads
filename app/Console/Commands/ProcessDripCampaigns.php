<?php

namespace App\Console\Commands;

use App\Models\Campaign;
use App\Jobs\SendCampaignJob;
use Illuminate\Console\Command;

class ProcessDripCampaigns extends Command
{
    protected $signature = 'campaigns:process-drips';
    protected $description = 'Process drip campaigns based on schedule';

    public function handle()
    {
        $campaigns = Campaign::where('type', 'drip')
            ->where('status', 'active')
            ->where('scheduled_at', '<=', now())
            ->get();
        
        foreach ($campaigns as $campaign) {
            SendCampaignJob::dispatch($campaign);
            $this->info("Dispatched campaign: {$campaign->name}");
        }
        
        $this->info('Drip campaigns processed successfully!');
    }
}