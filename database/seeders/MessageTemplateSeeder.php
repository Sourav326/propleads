<?php

namespace Database\Seeders;

use App\Models\MessageTemplate;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MessageTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all companies or create a default one
        $companies = Company::all();
        
        if ($companies->isEmpty()) {
            $this->command->info('No companies found. Please run CompanySeeder first.');
            return;
        }

        $templatesByChannel = [
            'email' => [
                [
                    'name' => 'Welcome Email',
                    'subject' => 'Welcome to {{company_name}} - Let\'s Find Your Dream Home!',
                    'content' => '<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; }
        .content { padding: 30px; background: #f9f9f9; }
        .button { display: inline-block; padding: 12px 24px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Welcome to {{company_name}}!</h1>
        </div>
        <div class="content">
            <p>Dear {{lead_name}},</p>
            
            <p>Thank you for choosing {{company_name}} to help you find your dream property. We\'re excited to work with you!</p>
            
            <p>Here\'s what you can expect from us:</p>
            <ul>
                <li>Personalized property recommendations based on your preferences</li>
                <li>Early access to new listings</li>
                <li>Expert advice from our experienced agents</li>
                <li>Virtual and in-person site visits</li>
            </ul>
            
            <p>To get started, please take a moment to complete your profile:</p>
            
            <p style="text-align: center;">
                <a href="https://{{company_url}}/profile/{{lead_id}}" class="button">Complete Your Profile</a>
            </p>
            
            <p>If you have any questions, feel free to reply to this email or call us at {{company_phone}}.</p>
            
            <p>Best regards,<br>
            The {{company_name}} Team</p>
        </div>
        <div class="footer">
            <p>&copy; {{date("Y")}} {{company_name}}. All rights reserved.</p>
            <p>123 Business Ave, Suite 100, City, State 12345</p>
        </div>
    </div>
</body>
</html>',
                    'category' => 'welcome',
                ],
                [
                    'name' => 'Property Alert - New Listings',
                    'subject' => 'New Properties Matching Your Criteria in {{lead_location}}',
                    'content' => '<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #667eea; color: white; padding: 20px; text-align: center; }
        .property-card { background: white; border: 1px solid #ddd; padding: 20px; margin: 15px 0; border-radius: 8px; }
        .property-price { font-size: 24px; color: #667eea; font-weight: bold; }
        .property-details { margin: 10px 0; color: #666; }
        .property-link { color: #667eea; text-decoration: none; font-weight: bold; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>New Properties in {{lead_location}}</h2>
        </div>
        <div class="content">
            <p>Dear {{lead_name}},</p>
            
            <p>Great news! We\'ve found {{property_count}} new properties matching your criteria in {{lead_location}}:</p>
            
            <div class="property-card">
                <h3>Luxury Apartment with Ocean View</h3>
                <div class="property-price">$850,000</div>
                <div class="property-details">
                    3 Beds • 2 Baths • 1,800 sq ft
                </div>
                <p>Beautiful oceanfront apartment with modern finishes, gourmet kitchen, and private balcony.</p>
                <a href="https://{{company_url}}/properties/123" class="property-link">View Details →</a>
            </div>
            
            <div class="property-card">
                <h3>Spacious Family Home</h3>
                <div class="property-price">$650,000</div>
                <div class="property-details">
                    4 Beds • 3 Baths • 2,400 sq ft
                </div>
                <p>Perfect family home with large backyard, updated kitchen, and finished basement.</p>
                <a href="https://{{company_url}}/properties/456" class="property-link">View Details →</a>
            </div>
            
            <p style="text-align: center; margin-top: 30px;">
                <a href="https://{{company_url}}/properties?location={{lead_location}}" class="button">View All Properties</a>
            </p>
            
            <p>Would you like to schedule a viewing? Reply to this email or give us a call!</p>
            
            <p>Best regards,<br>
            Your {{company_name}} Team</p>
        </div>
        <div class="footer">
            <p>You received this because you\'re subscribed to property alerts in {{lead_location}}.</p>
            <p><a href="https://{{company_url}}/unsubscribe/{{lead_id}}">Unsubscribe</a> • <a href="https://{{company_url}}/preferences">Update Preferences</a></p>
        </div>
    </div>
</body>
</html>',
                    'category' => 'promotional',
                ],
                [
                    'name' => 'Site Visit Confirmation',
                    'subject' => 'Your Site Visit Confirmed - {{property_title}}',
                    'content' => '<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #48bb78; color: white; padding: 20px; text-align: center; }
        .details-card { background: #f7fafc; padding: 25px; border-radius: 8px; margin: 20px 0; }
        .detail-row { display: flex; margin: 10px 0; padding: 5px 0; border-bottom: 1px solid #e2e8f0; }
        .detail-label { width: 120px; font-weight: bold; color: #4a5568; }
        .detail-value { flex: 1; color: #2d3748; }
        .button { display: inline-block; padding: 12px 24px; background: #48bb78; color: white; text-decoration: none; border-radius: 5px; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>✅ Site Visit Confirmed!</h2>
        </div>
        <div class="content">
            <p>Dear {{lead_name}},</p>
            
            <p>Your site visit has been confirmed. We look forward to showing you this beautiful property!</p>
            
            <div class="details-card">
                <h3 style="margin-top: 0;">Visit Details</h3>
                
                <div class="detail-row">
                    <span class="detail-label">Property:</span>
                    <span class="detail-value">{{property_title}}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Address:</span>
                    <span class="detail-value">{{property_address}}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Date:</span>
                    <span class="detail-value">{{visit_date}}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Time:</span>
                    <span class="detail-value">{{visit_time}}</span>
                </div>
                
                <div class="detail-row">
                    <span class="detail-label">Agent:</span>
                    <span class="detail-value">{{agent_name}} ({{agent_phone}})</span>
                </div>
                
                @if($visit_type == \'virtual\')
                <div class="detail-row">
                    <span class="detail-label">Meeting Link:</span>
                    <span class="detail-value"><a href="{{meeting_link}}">{{meeting_link}}</a></span>
                </div>
                @endif
            </div>
            
            <p><strong>Need to make changes?</strong></p>
            <p>
                <a href="https://{{company_url}}/visits/{{visit_id}}/reschedule" style="color: #48bb78;">Reschedule</a> • 
                <a href="https://{{company_url}}/visits/{{visit_id}}/cancel" style="color: #f56565;">Cancel</a> • 
                <a href="https://maps.google.com/?q={{property_address}}" style="color: #4299e1;">Get Directions</a>
            </p>
            
            <p>See you soon!</p>
            
            <p>Best regards,<br>
            The {{company_name}} Team</p>
        </div>
        <div class="footer">
            <p>Add this event to your calendar:</p>
            <p>
                <a href="https://{{company_url}}/calendar/{{visit_id}}/ical">iCal</a> • 
                <a href="https://{{company_url}}/calendar/{{visit_id}}/google">Google Calendar</a>
            </p>
        </div>
    </div>
</body>
</html>',
                    'category' => 'transactional',
                ],
                [
                    'name' => 'Follow Up After Visit',
                    'subject' => 'How was your visit to {{property_title}}?',
                    'content' => '<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #9f7aea; color: white; padding: 20px; text-align: center; }
        .rating { text-align: center; margin: 30px 0; }
        .rating-stars { font-size: 40px; color: #fbbf24; cursor: pointer; }
        .feedback-box { background: #f7fafc; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .button { display: inline-block; padding: 12px 24px; background: #9f7aea; color: white; text-decoration: none; border-radius: 5px; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>We\'d Love Your Feedback!</h2>
        </div>
        <div class="content">
            <p>Dear {{lead_name}},</p>
            
            <p>Thank you for visiting {{property_title}} today. We hope you enjoyed seeing the property!</p>
            
            <p>Your feedback helps us serve you better. Could you take a moment to rate your experience?</p>
            
            <div class="rating">
                <div class="rating-stars">
                    <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                </div>
                <p style="margin-top: 10px;">Click to rate</p>
            </div>
            
            <div class="feedback-box">
                <p><strong>What did you think about the property?</strong></p>
                <p style="color: #718096; font-style: italic;">"{{feedback_placeholder}}"</p>
                <p style="text-align: center; margin-top: 15px;">
                    <a href="https://{{company_url}}/visits/{{visit_id}}/feedback" class="button">Share Your Feedback</a>
                </p>
            </div>
            
            <p>Interested in similar properties? We have {{similar_count}} similar listings you might like:</p>
            
            <p style="text-align: center;">
                <a href="https://{{company_url}}/properties/similar/{{property_id}}" style="color: #9f7aea;">View Similar Properties →</a>
            </p>
            
            <p>Thank you for choosing {{company_name}}!</p>
            
            <p>Best regards,<br>
            Your {{company_name}} Team</p>
        </div>
        <div class="footer">
            <p>© {{date("Y")}} {{company_name}}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>',
                    'category' => 'followup',
                ],
            ],
            'whatsapp' => [
                [
                    'name' => 'Quick Property Alert',
                    'content' => "🏠 *New Property Alert!*\n\nHi {{lead_name}}, check out this new listing in {{lead_location}}:\n\n*{{property_title}}*\n💰 Price: {{property_price}}\n🛏️ {{bedrooms}} Beds • {{bathrooms}} Baths\n📍 {{property_location}}\n\nView details: {{property_url}}\n\nReply with 'INFO' for more details or 'VISIT' to schedule a viewing!",
                    'category' => 'promotional',
                ],
                [
                    'name' => 'Visit Reminder - 24h',
                    'content' => "🔔 *Reminder: Your Site Visit Tomorrow*\n\nHi {{lead_name}},\n\nThis is a reminder about your scheduled site visit:\n\n🏠 *Property:* {{property_title}}\n📅 *Date:* {{visit_date}}\n⏰ *Time:* {{visit_time}}\n📍 *Address:* {{property_address}}\n👤 *Agent:* {{agent_name}} ({{agent_phone}})\n\nReply CONFIRM to confirm, or RESCHEDULE if you need to change the time.",
                    'category' => 'transactional',
                ],
                [
                    'name' => 'Quick Follow Up',
                    'content' => "Hi {{lead_name}}! 👋\n\nJust checking in after your visit to {{property_title}} today. What did you think?\n\n👍 Loved it - Let's discuss next steps\n🤔 Still thinking - Send more info\n👎 Not interested - Show me similar properties\n\nReply with your feedback!",
                    'category' => 'followup',
                ],
                [
                    'name' => 'Price Drop Alert',
                    'content' => "💰 *Price Drop Alert!*\n\nGood news {{lead_name}}! The property you're interested in has just been reduced:\n\n*{{property_title}}*\n📍 {{property_location}}\nOld Price: {{old_price}}\n✨ *New Price: {{new_price}}*\n\nThis is a great opportunity! Reply 'DETAILS' to learn more or 'VISIT' to schedule a viewing.",
                    'category' => 'promotional',
                ],
                [
                    'name' => 'Thank You Message',
                    'content' => "Hi {{lead_name}}! 🙏\n\nThank you for your interest in {{company_name}}. We're committed to helping you find the perfect property.\n\nIf you have any questions, just ask! We're here to help 7 days a week.\n\nBest regards,\nThe {{company_name}} Team",
                    'category' => 'welcome',
                ],
            ],
            'sms' => [
                [
                    'name' => 'Quick SMS Alert',
                    'content' => "{{company_name}}: New property in {{lead_location}}! {{property_title}} - {{property_price}}. View at {{short_url}}. Reply STOP to opt out.",
                    'category' => 'promotional',
                ],
                [
                    'name' => 'Visit Reminder SMS',
                    'content' => "Reminder: Your site visit for {{property_title}} is tomorrow at {{visit_time}}. Reply CONFIRM or call {{agent_phone}} to reschedule.",
                    'category' => 'transactional',
                ],
                [
                    'name' => 'Appointment Confirmation',
                    'content' => "Confirmed: Your visit to {{property_title}} on {{visit_date}} at {{visit_time}}. Agent: {{agent_name}} ({{agent_phone}}). See you there!",
                    'category' => 'transactional',
                ],
            ],
        ];

        foreach ($companies as $company) {
            // Get a user from this company to set as creator
            $user = User::where('company_id', $company->id)->first();
            
            if (!$user) {
                $this->command->warn("No user found for company {$company->name}. Skipping templates for this company.");
                continue;
            }

            $templateCount = 0;

            foreach ($templatesByChannel as $channel => $templates) {
                foreach ($templates as $templateData) {
                    MessageTemplate::create([
                        'company_id' => $company->id,
                        'name' => $templateData['name'],
                        'slug' => Str::slug($templateData['name']) . '-' . uniqid(),
                        'subject' => $templateData['subject'] ?? null,
                        'content' => $templateData['content'],
                        'plain_text' => strip_tags($templateData['content']),
                        'variables' => ['lead_name', 'lead_email', 'lead_phone', 'company_name'],
                        'channel' => $channel,
                        'category' => $templateData['category'] ?? 'general',
                        'language' => 'en',
                        'is_active' => true,
                        'created_by' => $user->id,
                        'created_at' => now()->subDays(rand(1, 60)),
                        'updated_at' => now(),
                    ]);
                    
                    $templateCount++;
                }
            }

            $this->command->info("Created {$templateCount} templates for company: {$company->name}");
        }
    }
}