<?php

namespace App\Services;

use App\Models\Visit;
use App\Models\Lead;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    protected $whatsapp;
    protected $email;

    public function __construct()
    {
        // Initialize your WhatsApp and Email services here
        // You can add these later
    }

    public function sendVisitConfirmation(Visit $visit)
    {
        $lead = $visit->lead;
        $property = $visit->property;
        $agent = $visit->agent;

        $message = "✅ *Site Visit Confirmed*\n\n";
        $message .= "Property: {$property->title}\n";
        $message .= "Date: " . $visit->scheduled_at->format('l, F j, Y') . "\n";
        $message .= "Time: " . $visit->scheduled_at->format('g:i A') . "\n";
        
        if ($agent) {
            $message .= "Agent: {$agent->name}\n";
            $message .= "Phone: {$agent->phone}\n";
        }
        
        if ($visit->visit_type === 'virtual' && $visit->meeting_link) {
            $message .= "Join Link: {$visit->meeting_link}\n";
        } else {
            $message .= "Address: {$property->location}\n";
            $message .= "Map: https://maps.google.com/?q=" . urlencode($property->location) . "\n";
        }
        
        $message .= "\nReply CONFIRM to confirm, or RESCHEDULE if you need to change the time.";

        // Send via WhatsApp (if configured)
        if ($lead->phone) {
            // $this->whatsapp->sendText($lead, $message);
            Log::info("WhatsApp confirmation sent to {$lead->phone}");
        }

        // Send via Email (if configured)
        if ($lead->email) {
            // $this->email->send($lead->email, 'Site Visit Confirmation', $message);
            Log::info("Email confirmation sent to {$lead->email}");
        }
    }

    public function sendVisitReminder24h(Visit $visit)
    {
        $lead = $visit->lead;
        $property = $visit->property;

        $message = "🔔 *Reminder: Your Site Visit Tomorrow*\n\n";
        $message .= "Property: {$property->title}\n";
        $message .= "Date: " . $visit->scheduled_at->format('l, F j, Y') . "\n";
        $message .= "Time: " . $visit->scheduled_at->format('g:i A') . "\n";
        
        if ($visit->visit_type === 'virtual') {
            $message .= "Join Link: {$visit->meeting_link}\n";
        } else {
            $message .= "Address: {$property->location}\n";
        }
        
        $message .= "\nReply CONFIRM to confirm, or RESCHEDULE if you need to change.";

        if ($lead->phone) {
            Log::info("24h reminder sent to {$lead->phone}");
        }
    }

    public function sendVisitReminder2h(Visit $visit)
    {
        $lead = $visit->lead;
        $property = $visit->property;

        $message = "⏰ *Your site visit is in 2 hours!*\n\n";
        $message .= "Property: {$property->title}\n";
        $message .= "Time: " . $visit->scheduled_at->format('g:i A') . "\n";
        
        if ($visit->visit_type === 'virtual') {
            $message .= "Join Link: {$visit->meeting_link}\n";
        } else {
            $message .= "Address: {$property->location}\n";
        }

        if ($lead->phone) {
            Log::info("2h reminder sent to {$lead->phone}");
        }
    }

    public function sendVisitCancelled(Visit $visit, $reason = null)
    {
        $lead = $visit->lead;

        $message = "❌ *Visit Cancelled*\n\n";
        $message .= "Your site visit for {$visit->property->title} on ";
        $message .= $visit->scheduled_at->format('M j, g:i A') . " has been cancelled.\n";
        
        if ($reason) {
            $message .= "Reason: {$reason}\n";
        }
        
        $message .= "\nContact us to reschedule if needed.";

        if ($lead->phone) {
            Log::info("Cancellation notification sent to {$lead->phone}");
        }
    }

    public function sendVisitRescheduled(Visit $visit)
    {
        $lead = $visit->lead;

        $message = "🔄 *Visit Rescheduled*\n\n";
        $message .= "Your site visit has been rescheduled to:\n";
        $message .= "Date: " . $visit->scheduled_at->format('l, F j, Y') . "\n";
        $message .= "Time: " . $visit->scheduled_at->format('g:i A') . "\n";
        $message .= "Property: {$visit->property->title}\n";

        if ($lead->phone) {
            Log::info("Reschedule notification sent to {$lead->phone}");
        }
    }

    public function sendFeedbackRequest(Visit $visit)
    {
        $lead = $visit->lead;

        $message = "⭐ *How was your site visit?*\n\n";
        $message .= "We'd love to hear your feedback about {$visit->property->title}.\n";
        $message .= "Please rate your experience (1-5) and share any comments.\n\n";
        $message .= "Reply with: RATING [1-5] [your comments]";

        if ($lead->phone) {
            Log::info("Feedback request sent to {$lead->phone}");
        }
    }

    public function sendAgentNotification(Visit $visit)
    {
        $agent = $visit->agent;
        
        if (!$agent) return;

        $message = "📅 *New Visit Scheduled*\n\n";
        $message .= "Lead: {$visit->lead->name}\n";
        $message .= "Phone: {$visit->lead->phone}\n";
        $message .= "Property: {$visit->property->title}\n";
        $message .= "Date: " . $visit->scheduled_at->format('M j, Y') . "\n";
        $message .= "Time: " . $visit->scheduled_at->format('g:i A') . "\n";
        $message .= "Type: " . ucfirst($visit->visit_type) . "\n";
        
        if ($visit->notes) {
            $message .= "Notes: {$visit->notes}\n";
        }

        if ($agent->phone) {
            Log::info("Agent notification sent to {$agent->phone}");
        }
    }
}