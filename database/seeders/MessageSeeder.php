<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Message;
use App\Models\Lead;
use App\Models\Company;
use Carbon\Carbon;

class MessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first company (or create one if needed)
        $company = Company::first();
        if (!$company) {
            $company = Company::factory()->create([
                'name' => 'Demo Company',
                'email' => 'demo@company.com'
            ]);
        }

        // Get all leads or create some if none exist
        $leads = Lead::all();
        if ($leads->isEmpty()) {
            $leads = Lead::factory(5)->create([
                'company_id' => $company->id
            ]);
        }

        // Sample conversation templates
        $conversations = [
            'property_inquiry' => [
                'outgoing' => [
                    "Hi! I'm interested in your property listings",
                    "What's the price range for 2BHK apartments?",
                    "Are there any properties near the city center?",
                    "What's the maintenance cost like?",
                    "Can I schedule a visit this weekend?"
                ],
                'incoming' => [
                    "Hello! Thank you for reaching out. We have several 2BHK options available.",
                    "Our 2BHK apartments range from $250,000 to $400,000 depending on location.",
                    "Yes, we have properties in downtown and suburban areas both.",
                    "Maintenance typically ranges from $200-400 per month.",
                    "Of course! I can schedule a visit for Saturday at 11 AM. Would that work?"
                ]
            ],
            'commercial_space' => [
                'outgoing' => [
                    "Looking for commercial office space",
                    "Need approximately 1500 sq ft",
                    "What's the monthly rent?",
                    "Is parking available?",
                    "When can I view the space?"
                ],
                'incoming' => [
                    "We have several commercial spaces available in prime locations.",
                    "We have a 1600 sq ft space that might be perfect for you.",
                    "Monthly rent starts at $3,500 for that size.",
                    "Yes, dedicated parking spaces are included.",
                    "The space is available for viewing tomorrow at 2 PM."
                ]
            ],
            'investment_property' => [
                'outgoing' => [
                    "Interested in investment properties",
                    "Looking for rental income opportunities",
                    "What's the expected ROI?",
                    "Are there any properties under $500k?",
                    "What's the rental demand like in that area?"
                ],
                'incoming' => [
                    "Great! We have some excellent investment opportunities.",
                    "We have several properties with strong rental potential.",
                    "Expected ROI ranges from 8-12% annually.",
                    "Yes, we have properties from $350k to $450k.",
                    "The area has high rental demand due to new tech companies moving in."
                ]
            ]
        ];

        // Create messages for each lead
        foreach ($leads as $lead) {
            // Randomly select a conversation type
            $conversationType = array_rand($conversations);
            $template = $conversations[$conversationType];
            
            // Determine how many messages to create (between 4 and 12)
            $messageCount = rand(4, 12);
            
            // Create messages with realistic timestamps
            $startDate = Carbon::now()->subDays(rand(1, 30));
            
            for ($i = 0; $i < $messageCount; $i++) {
                // Alternate between incoming and outgoing
                $direction = ($i % 2 == 0) ? 'incoming' : 'outgoing';
                
                // Get message from template or create dynamic one
                if (isset($template[$direction]) && isset($template[$direction][floor($i/2)])) {
                    $messageText = $template[$direction][floor($i/2)];
                } else {
                    // Fallback dynamic messages
                    $messageText = $this->generateDynamicMessage($direction, $i);
                }
                
                // Random message type (mostly text)
                $messageType = rand(1, 10) > 8 ? 'image' : 'text';
                $mediaUrl = null;
                
                if ($messageType == 'image') {
                    $mediaUrl = 'https://picsum.photos/400/300?random=' . $i;
                }
                
                // Calculate timestamp with increasing time
                $timestamp = (clone $startDate)->addMinutes($i * rand(15, 120));
                
                Message::create([
                    'company_id' => $company->id,
                    'lead_id' => $lead->id,
                    'direction' => $direction,
                    'message' => $messageText,
                    'message_type' => $messageType,
                    'media_url' => $mediaUrl,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]);
            }
            
            // Create a few media messages for variety
            if (rand(1, 3) == 1) {
                $this->createMediaMessages($lead, $company);
            }
        }
        
        // Create a lead with very active conversation
        $activeLead = $leads->first();
        if ($activeLead) {
            $this->createActiveConversation($activeLead, $company);
        }
        
        // Create a lead with no messages (to test empty state)
        if ($leads->count() >= 3) {
            $quietLead = $leads->get(2);
            // Don't create any messages for this lead
        }
    }
    
    /**
     * Generate dynamic message content
     */
    private function generateDynamicMessage($direction, $index): string
    {
        $incomingMessages = [
            "Thank you for the information",
            "When can we schedule a viewing?",
            "What are the payment terms?",
            "Is negotiation possible on price?",
            "Are there any additional costs?",
            "How old is the property?",
            "What renovations have been done?",
            "Is the neighborhood family-friendly?",
            "What schools are nearby?",
            "How's the public transport access?",
            "What's the property tax?",
            "Are utilities included?",
            "What's the minimum down payment?",
            "Do you have financing options?",
            "Can you send more photos?"
        ];
        
        $outgoingMessages = [
            "Thanks for reaching out!",
            "I'll check availability and get back to you",
            "Let me confirm that with the owner",
            "We have similar properties you might like",
            "Would you like to see similar options?",
            "I can schedule a virtual tour",
            "The property is still available",
            "We just got a new listing you might like",
            "The price is firm for this property",
            "I'll send you the brochure",
            "Let me know your preferred time",
            "We offer flexible payment plans",
            "The location is prime for investment",
            "This is a hot property, act fast!",
            "I can arrange a site visit tomorrow"
        ];
        
        $messages = $direction == 'incoming' ? $incomingMessages : $outgoingMessages;
        return $messages[$index % count($messages)];
    }
    
    /**
     * Create media messages for variety
     */
    private function createMediaMessages($lead, $company): void
    {
        $mediaMessages = [
            [
                'message' => 'Here\'s the property photo',
                'type' => 'image',
                'url' => 'https://picsum.photos/800/600?random=101'
            ],
            [
                'message' => 'Floor plan for your review',
                'type' => 'image',
                'url' => 'https://picsum.photos/800/600?random=102'
            ],
            [
                'message' => 'Check out this virtual tour',
                'type' => 'image',
                'url' => 'https://picsum.photos/800/600?random=103'
            ],
        ];
        
        foreach ($mediaMessages as $index => $media) {
            Message::create([
                'company_id' => $company->id,
                'lead_id' => $lead->id,
                'direction' => 'outgoing',
                'message' => $media['message'],
                'message_type' => $media['type'],
                'media_url' => $media['url'],
                'created_at' => Carbon::now()->subHours(rand(1, 48)),
                'updated_at' => Carbon::now()->subHours(rand(1, 48)),
            ]);
        }
    }
    
    /**
     * Create an active conversation with many messages
     */
    private function createActiveConversation($lead, $company): void
    {
        $activeMessages = [
            ['direction' => 'incoming', 'message' => "Hi, I'm very interested in the downtown property"],
            ['direction' => 'outgoing', 'message' => "Great choice! It's one of our most popular listings"],
            ['direction' => 'incoming', 'message' => "What's the exact square footage?"],
            ['direction' => 'outgoing', 'message' => "It's 2,450 sq ft including the balcony"],
            ['direction' => 'incoming', 'message' => "And the price is still $425,000?"],
            ['direction' => 'outgoing', 'message' => "Yes, and that includes all appliances"],
            ['direction' => 'incoming', 'message' => "When was it built?"],
            ['direction' => 'outgoing', 'message' => "Built in 2019, completely renovated in 2023"],
            ['direction' => 'incoming', 'message' => "Any HOA fees?"],
            ['direction' => 'outgoing', 'message' => "$350/month covering maintenance and amenities"],
            ['direction' => 'incoming', 'message' => "What amenities are included?"],
            ['direction' => 'outgoing', 'message' => "Pool, gym, rooftop terrace, and 24/7 security"],
            ['direction' => 'incoming', 'message' => "Can I see it tomorrow?"],
            ['direction' => 'outgoing', 'message' => "Absolutely! 10 AM works?"],
            ['direction' => 'incoming', 'message' => "Perfect, see you then"],
            ['direction' => 'outgoing', 'message' => "Great! I'll send you the address and parking info"],
        ];
        
        $startDate = Carbon::now()->subDays(2);
        
        foreach ($activeMessages as $index => $msg) {
            Message::create([
                'company_id' => $company->id,
                'lead_id' => $lead->id,
                'direction' => $msg['direction'],
                'message' => $msg['message'],
                'message_type' => 'text',
                'media_url' => null,
                'created_at' => (clone $startDate)->addMinutes($index * 45),
                'updated_at' => (clone $startDate)->addMinutes($index * 45),
            ]);
        }
    }
}