<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\CampaignStat;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class CampaignStatsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $campaigns = Campaign::where('status', 'completed')->get();

        foreach ($campaigns as $campaign) {
            // Generate stats for the last 7 days
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::today()->subDays($i);
                
                // Skip if stats already exist for this date
                if (CampaignStat::where('campaign_id', $campaign->id)->where('date', $date)->exists()) {
                    continue;
                }

                // Generate random stats that make sense
                $totalForDay = rand(5, 20);
                $sent = min($totalForDay, $campaign->sent_count);
                $opened = rand(1, $sent);
                $clicked = rand(0, $opened);
                
                CampaignStat::create([
                    'campaign_id' => $campaign->id,
                    'date' => $date,
                    'sent' => $sent,
                    'delivered' => rand(1, $sent),
                    'opened' => $opened,
                    'clicked' => $clicked,
                    'converted' => rand(0, 2),
                    'bounced' => rand(0, 2),
                    'unsubscribed' => rand(0, 1),
                    'hourly_breakdown' => $this->generateHourlyBreakdown(),
                ]);
            }
        }

        $this->command->info('Campaign stats seeded successfully!');
    }

    /**
     * Generate hourly breakdown data
     */
    private function generateHourlyBreakdown()
    {
        $breakdown = [];
        for ($hour = 0; $hour < 24; $hour++) {
            $breakdown[$hour] = rand(0, 5);
        }
        return $breakdown;
    }
}