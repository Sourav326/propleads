<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Company;
use App\Models\User;
use App\Models\MessageTemplate;
use App\Models\CampaignSegment;
use App\Models\Lead;
use App\Models\CampaignMessage;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class CampaignSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = Company::all();

        if ($companies->isEmpty()) {
            $this->command->info('No companies found. Please run CompanySeeder first.');
            return;
        }

        $campaignTypes = ['broadcast', 'drip', 'autoresponder'];
        $channels = ['email', 'whatsapp', 'sms'];
        $statuses = ['draft', 'scheduled', 'completed', 'cancelled'];

        foreach ($companies as $company) {
            // Get a user from this company
            $user = User::where('company_id', $company->id)->first();
            
            if (!$user) {
                $this->command->warn("No user found for company {$company->name}. Skipping campaigns for this company.");
                continue;
            }

            // Get templates for this company
            $templates = MessageTemplate::where('company_id', $company->id)->get();
            
            // Get segments for this company
            $segments = CampaignSegment::where('company_id', $company->id)->get();

            $campaignDefinitions = [
                [
                    'name' => 'Welcome Series - New Leads',
                    'type' => 'autoresponder',
                    'channel' => 'email',
                    'status' => 'completed',
                    'description' => 'Automated welcome emails for new leads',
                    'content' => $templates->where('category', 'welcome')->first()?->content ?? 'Welcome to our platform!',
                    'filters' => [
                        'status' => ['new'],
                        'created_after' => now()->subDays(30)->format('Y-m-d'),
                    ],
                    'scheduled_at' => now()->subDays(15), // Add this key
                    'completed_at' => now()->subDays(10),
                ],
                [
                    'name' => 'Spring Property Alert Campaign',
                    'type' => 'broadcast',
                    'channel' => 'email',
                    'status' => 'completed',
                    'description' => 'Spring specials and new listings',
                    'content' => $templates->where('category', 'promotional')->first()?->content ?? 'Check out our spring specials!',
                    'filters' => [
                        'status' => ['qualified', 'proposal'],
                        'min_score' => 60,
                    ],
                    'scheduled_at' => now()->subDays(20), // Add this key
                    'completed_at' => now()->subDays(18),
                ],
                [
                    'name' => 'WhatsApp Quick Alerts',
                    'type' => 'broadcast',
                    'channel' => 'whatsapp',
                    'status' => 'draft',
                    'description' => 'Quick property alerts via WhatsApp',
                    'content' => $templates->where('channel', 'whatsapp')->first()?->content ?? 'New property alert!',
                    'filters' => [
                        'status' => ['qualified', 'proposal', 'negotiation'],
                        'locations' => ['Miami', 'Orlando'],
                    ],
                    // No scheduled_at for draft campaigns
                ],
                [
                    'name' => 'Luxury Property Campaign',
                    'type' => 'drip',
                    'channel' => 'email',
                    'status' => 'scheduled',
                    'description' => '5-part email series for luxury property seekers',
                    'content' => $templates->where('category', 'promotional')->skip(1)->first()?->content ?? 'Luxury properties await...',
                    'filters' => [
                        'min_budget' => 800000,
                        'property_types' => ['villa', 'commercial'],
                    ],
                    'scheduled_at' => now()->addDays(7), // Add this key
                ],
                [
                    'name' => 'Site Visit Follow-up',
                    'type' => 'autoresponder',
                    'channel' => 'email',
                    'status' => 'completed',
                    'description' => 'Follow-up after site visits',
                    'content' => $templates->where('category', 'followup')->first()?->content ?? 'Thanks for visiting!',
                    'filters' => [
                        'status' => ['qualified', 'proposal'],
                        'last_contacted' => 'week',
                    ],
                    'scheduled_at' => now()->subDays(5), // Add this key
                    'completed_at' => now()->subDays(3),
                ],
                [
                    'name' => 'SMS Flash Sale',
                    'type' => 'broadcast',
                    'channel' => 'sms',
                    'status' => 'cancelled',
                    'description' => 'Flash sale announcement via SMS',
                    'content' => $templates->where('channel', 'sms')->first()?->content ?? 'Flash sale! 24 hours only.',
                    'filters' => [
                        'status' => ['qualified', 'proposal', 'negotiation'],
                        'max_score' => 80,
                    ],
                    'scheduled_at' => now()->subDays(2), // Add this key
                ],
                [
                    'name' => 'Re-engagement Campaign',
                    'type' => 'drip',
                    'channel' => 'email',
                    'status' => 'scheduled',
                    'description' => 'Win back cold leads',
                    'content' => "Hi {{lead_name}},\n\nWe haven't heard from you in a while...",
                    'filters' => [
                        'last_contacted' => 'over_month',
                        'status' => ['new', 'contacted'],
                    ],
                    'scheduled_at' => now()->addDays(3), // Add this key
                ],
                [
                    'name' => 'Holiday Greetings',
                    'type' => 'broadcast',
                    'channel' => 'whatsapp',
                    'status' => 'draft',
                    'description' => 'Season\'s greetings to all leads',
                    'content' => "🎄 Happy Holidays from {{company_name}}! Wishing you joy and peace this season.",
                    'filters' => [
                        'status' => ['new', 'contacted', 'qualified', 'proposal', 'negotiation', 'won'],
                    ],
                    // No scheduled_at for draft campaigns
                ],
            ];

            $campaignCount = 0;

            foreach ($campaignDefinitions as $index => $campaignData) {
                // Randomly select a template if not specified
                if (!isset($campaignData['content']) && $templates->isNotEmpty()) {
                    $randomTemplate = $templates->random();
                    $campaignData['content'] = $randomTemplate->content;
                    if (!isset($campaignData['subject']) && $randomTemplate->subject) {
                        $campaignData['subject'] = $randomTemplate->subject;
                    }
                }

                // Calculate total recipients based on filters
                $recipientCount = $this->calculateRecipientCount($company->id, $campaignData['filters'] ?? []);

                // Calculate sent count based on status
                $sentCount = 0;
                $openCount = 0;
                $clickCount = 0;
                
                if (isset($campaignData['status']) && $campaignData['status'] === 'completed') {
                    $sentCount = min($recipientCount, rand(50, max(50, $recipientCount)));
                    $openCount = rand(10, max(10, $sentCount));
                    $clickCount = rand(5, max(5, $openCount));
                }

                // Safely handle scheduled_at
                $scheduledAt = isset($campaignData['scheduled_at']) ? $campaignData['scheduled_at'] : null;
                $completedAt = isset($campaignData['completed_at']) ? $campaignData['completed_at'] : null;
                
                // Determine started_at
                $startedAt = null;
                if (isset($campaignData['status']) && in_array($campaignData['status'], ['completed', 'sending'])) {
                    $startedAt = $scheduledAt ?? now();
                }

                $campaign = Campaign::create([
                    'company_id' => $company->id,
                    'name' => $campaignData['name'],
                    'subject' => $campaignData['subject'] ?? null,
                    'content' => $campaignData['content'],
                    'type' => $campaignData['type'] ?? 'broadcast',
                    'channel' => $campaignData['channel'] ?? 'email',
                    'filters' => $campaignData['filters'] ?? null,
                    'schedule' => isset($campaignData['type']) && $campaignData['type'] === 'drip' ? [
                        'frequency' => 'every_3_days',
                        'total_parts' => 5,
                        'current_part' => 1,
                    ] : null,
                    'scheduled_at' => $scheduledAt,
                    'started_at' => $startedAt,
                    'completed_at' => $completedAt,
                    'total_recipients' => $recipientCount,
                    'sent_count' => $sentCount,
                    'open_count' => $openCount,
                    'click_count' => $clickCount,
                    'conversion_count' => rand(0, 5),
                    'status' => $campaignData['status'] ?? 'draft',
                    'created_by' => $user->id,
                    'created_at' => $scheduledAt ? Carbon::parse($scheduledAt)->subDays(rand(5, 15)) : now()->subDays(rand(1, 30)),
                    'updated_at' => now(),
                ]);

                // Create campaign messages for completed campaigns
                if (isset($campaignData['status']) && $campaignData['status'] === 'completed' && $sentCount > 0) {
                    $this->createCampaignMessages($campaign, $company->id, $sentCount, $openCount, $clickCount);
                }

                $campaignCount++;
            }

            $this->command->info("Created {$campaignCount} campaigns for company: {$company->name}");
        }
    }

    /**
     * Calculate recipient count based on filters
     */
    private function calculateRecipientCount($companyId, $filters)
    {
        $query = Lead::where('company_id', $companyId);

        if (isset($filters['status']) && is_array($filters['status'])) {
            $query->whereIn('status', $filters['status']);
        }

        if (isset($filters['min_score'])) {
            $query->where('lead_score', '>=', $filters['min_score']);
        }

        if (isset($filters['max_score'])) {
            $query->where('lead_score', '<=', $filters['max_score']);
        }

        if (isset($filters['min_budget'])) {
            $query->where('budget', '>=', $filters['min_budget']);
        }

        if (isset($filters['property_types']) && is_array($filters['property_types'])) {
            $query->whereIn('property_type', $filters['property_types']);
        }

        if (isset($filters['locations']) && is_array($filters['locations'])) {
            $query->where(function($q) use ($filters) {
                foreach ($filters['locations'] as $location) {
                    $q->orWhere('preferred_location', 'like', "%{$location}%");
                }
            });
        }

        if (isset($filters['last_contacted'])) {
            if ($filters['last_contacted'] === 'week') {
                $query->where('last_contacted_at', '>=', now()->subWeek());
            } elseif ($filters['last_contacted'] === 'over_month') {
                $query->where('last_contacted_at', '<=', now()->subMonth());
            }
        }

        if (isset($filters['created_after'])) {
            $query->where('created_at', '>=', $filters['created_after']);
        }

        return $query->count();
    }

    /**
     * Create campaign messages for testing
     */
    private function createCampaignMessages($campaign, $companyId, $sentCount, $openCount, $clickCount)
    {
        // Get some leads to assign messages to
        $leads = Lead::where('company_id', $companyId)
            ->inRandomOrder()
            ->limit(min($sentCount, 50)) // Limit to 50 for performance
            ->get();

        $statuses = ['sent', 'opened', 'clicked', 'failed'];
        $now = now();

        foreach ($leads as $index => $lead) {
            $status = $statuses[array_rand($statuses)];
            $sentAt = $campaign->started_at ?? $now->subDays(rand(1, 5));
            
            $messageData = [
                'campaign_id' => $campaign->id,
                'lead_id' => $lead->id,
                'status' => $status,
                'sent_at' => $sentAt,
            ];

            if ($status === 'opened' || $status === 'clicked') {
                $messageData['opened_at'] = (clone $sentAt)->addMinutes(rand(30, 120));
            }

            if ($status === 'clicked') {
                $messageData['clicked_at'] = (clone $sentAt)->addMinutes(rand(5, 60));
            }

            CampaignMessage::create($messageData);
        }
    }
}