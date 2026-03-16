<?php

namespace App\Services;

use App\Models\Campaign;
use App\Models\Lead;
use App\Models\CampaignMessage;
use App\Models\Message;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Mail\CampaignMail;
use Illuminate\Support\Facades\Mail;

class CampaignService
{
    protected $leadScoringService;
    
    public function __construct(LeadScoringService $leadScoringService)
    {
        $this->leadScoringService = $leadScoringService;
    }

    /**
     * Prepare campaign by calculating recipients
     */
    public function prepareCampaign(Campaign $campaign)
    {
        $query = Lead::where('company_id', $campaign->company_id);
        
        // Apply filters if any
        if ($campaign->filters) {
            $query = $this->applyFilters($query, $campaign->filters);
        }
        
        $count = $query->count();
        
        $campaign->update([
            'total_recipients' => $count,
            'status' => $count > 0 ? 'ready' : 'draft'
        ]);
        
        return $count;
    }

    /**
     * Send campaign
     */
    public function sendCampaign(Campaign $campaign)
    {
        if (!$campaign->canSend()) {
            throw new \Exception('Campaign cannot be sent');
        }
        
        $campaign->start();
        
        // Get leads based on filters
        $query = Lead::where('company_id', $campaign->company_id);
        
        if ($campaign->filters) {
            $query = $this->applyFilters($query, $campaign->filters);
        }
        
        $leads = $query->get();
        
        foreach ($leads as $lead) {
            $this->sendToLead($campaign, $lead);
        }
        
        $campaign->complete();
        
        return true;
    }

    /**
     * Send to individual lead
     */
    protected function sendToLead(Campaign $campaign, Lead $lead)
{
    try {
        // Create campaign message record
        $campaignMessage = CampaignMessage::create([
            'campaign_id' => $campaign->id,
            'lead_id' => $lead->id,
            'status' => 'sending'
        ]);
        
        // Parse content with lead data
        $content = $this->parseContent($campaign->content, $lead);
        
        // Create actual message based on channel
        $message = $this->createMessage($campaign, $lead, $content, $campaignMessage);
        
        // Update campaign message with message_id
        $campaignMessage->update([
            'message_id' => $message->id,
            'status' => 'sent',
            'sent_at' => now()
        ]);
        
        // Update campaign counts
        $campaign->increment('sent_count');
        
    } catch (\Exception $e) {
        Log::error('Campaign send failed', [
            'campaign_id' => $campaign->id,
            'lead_id' => $lead->id,
            'error' => $e->getMessage()
        ]);
        
        CampaignMessage::create([
            'campaign_id' => $campaign->id,
            'lead_id' => $lead->id,
            'status' => 'failed',
            'error' => $e->getMessage()
        ]);
        
        $campaign->increment('failed_count');
    }
}

    /**
     * Create message based on channel
     */
    protected function createMessage(Campaign $campaign, Lead $lead, $content)
    {
        switch ($campaign->channel) {
            case 'email':
                return $this->sendEmail($campaign, $lead, $content);
            case 'whatsapp':
                return $this->sendWhatsApp($campaign, $lead, $content);
            case 'sms':
                return $this->sendSMS($campaign, $lead, $content);
            default:
                throw new \Exception("Unsupported channel: {$campaign->channel}");
        }
    }

    /**
     * Send email
     */
    /**
 * Send email with tracking pixel
 */
protected function sendEmail($campaign, $lead, $content, $campaignMessage)
{
    // Generate tracking pixel HTML
    $trackingPixel = '<img src="' . route('tracking.pixel', ['id' => $campaignMessage->id]) . '" width="1" height="1" style="display:none;" alt="">';
    
    // Append tracking pixel to email content
    $contentWithTracking = $content . $trackingPixel;
    
    // Create message record
    $message = Message::create([
        'company_id' => $campaign->company_id,
        'lead_id' => $lead->id,
        'direction' => 'outgoing',
        'message' => $contentWithTracking,
        'message_type' => 'email',
        'user_id' => $campaign->created_by
    ]);

    // Send actual email if lead has email address
    if ($lead->email) {
        try {
            Mail::to($lead->email)->send(new CampaignMail($campaign, $lead, $contentWithTracking));
        } catch (\Exception $e) {
            Log::error('Failed to send email', [
                'lead_id' => $lead->id,
                'email' => $lead->email,
                'error' => $e->getMessage()
            ]);
        }
    }
    
    // TODO: Implement actual email sending with proper HTML email
    // Mail::to($lead->email)->send(new CampaignMail($campaign, $lead, $contentWithTracking));
    
    return $message;
}

    /**
     * Send WhatsApp (placeholder for future integration)
     */
    protected function sendWhatsApp($campaign, $lead, $content)
    {
        // Create message record
        $message = Message::create([
            'company_id' => $campaign->company_id,
            'lead_id' => $lead->id,
            'direction' => 'outgoing',
            'message' => $content,
            'message_type' => 'whatsapp',
            'user_id' => $campaign->created_by
        ]);
        
        // TODO: Implement WhatsApp sending when integrated
        
        return $message;
    }

    /**
     * Send SMS (placeholder)
     */
    protected function sendSMS($campaign, $lead, $content)
    {
        $message = Message::create([
            'company_id' => $campaign->company_id,
            'lead_id' => $lead->id,
            'direction' => 'outgoing',
            'message' => $content,
            'message_type' => 'sms',
            'user_id' => $campaign->created_by
        ]);
        
        // TODO: Implement SMS sending
        
        return $message;
    }

    /**
     * Parse content with lead data
     */
    protected function parseContent($content, Lead $lead)
    {
        $replacements = [
            '{{lead_name}}' => $lead->name,
            '{{lead_email}}' => $lead->email ?? '',
            '{{lead_phone}}' => $lead->phone ?? '',
            '{{lead_budget}}' => $lead->budget ? '$' . number_format($lead->budget) : '',
            '{{lead_location}}' => $lead->preferred_location ?? '',
            '{{lead_score}}' => $lead->lead_score ?? '',
            '{{company_name}}' => $lead->company->name ?? '',
        ];
        
        return str_replace(array_keys($replacements), array_values($replacements), $content);
    }

    /**
     * Apply filters to query - FIXED VERSION
     */
    protected function applyFilters($query, $filters)
    {
        if (!is_array($filters)) {
            return $query;
        }

        foreach ($filters as $key => $value) {
            // Skip empty filters
            if ($value === '' || $value === null) {
                continue;
            }

            switch ($key) {
                case 'status':
                    if (is_array($value) && !empty($value)) {
                        $query->whereIn('status', $value);
                    } elseif (is_string($value) && !empty($value)) {
                        $query->where('status', $value);
                    }
                    break;
                    
                case 'min_score':
                    if (is_numeric($value)) {
                        $query->where('lead_score', '>=', (int) $value);
                    }
                    break;
                    
                case 'max_score':
                    if (is_numeric($value)) {
                        $query->where('lead_score', '<=', (int) $value);
                    }
                    break;
                    
                case 'min_budget':
                    if (is_numeric($value)) {
                        $query->where('budget', '>=', (float) $value);
                    }
                    break;
                    
                case 'max_budget':
                    if (is_numeric($value)) {
                        $query->where('budget', '<=', (float) $value);
                    }
                    break;
                    
                case 'location':
                    if (is_string($value) && !empty($value)) {
                        $query->where(function($q) use ($value) {
                            $q->where('preferred_location', 'like', "%{$value}%")
                              ->orWhere('city', 'like', "%{$value}%");
                        });
                    } elseif (is_array($value) && !empty($value)) {
                        $query->where(function($q) use ($value) {
                            foreach ($value as $location) {
                                $q->orWhere('preferred_location', 'like', "%{$location}%")
                                  ->orWhere('city', 'like', "%{$location}%");
                            }
                        });
                    }
                    break;
                    
                case 'property_type':
                    if (is_array($value) && !empty($value)) {
                        $query->whereIn('property_type', $value);
                    } elseif (is_string($value) && !empty($value)) {
                        $query->where('property_type', $value);
                    }
                    break;
                    
                case 'timeline':
                    if (is_string($value) && !empty($value)) {
                        $query->where('purchase_timeline', $value);
                    }
                    break;
                    
                case 'created_after':
                    if ($this->isValidDate($value)) {
                        $query->where('created_at', '>=', $value);
                    }
                    break;
                    
                case 'created_before':
                    if ($this->isValidDate($value)) {
                        $query->where('created_at', '<=', $value);
                    }
                    break;
                    
                case 'last_contacted':
                    $this->applyLastContactedFilter($query, $value);
                    break;
                    
                case 'tags':
                    if (is_array($value) && !empty($value)) {
                        foreach ($value as $tag) {
                            if (is_string($tag) && !empty($tag)) {
                                $query->whereJsonContains('tags', $tag);
                            }
                        }
                    } elseif (is_string($value) && !empty($value)) {
                        $query->whereJsonContains('tags', $value);
                    }
                    break;
            }
        }
        
        return $query;
    }

    /**
     * Apply last contacted filter
     */
    protected function applyLastContactedFilter($query, $value)
    {
        if (is_string($value)) {
            switch ($value) {
                case 'today':
                    $query->whereDate('last_contacted_at', today());
                    break;
                case 'week':
                    $query->where('last_contacted_at', '>=', now()->subWeek());
                    break;
                case 'month':
                    $query->where('last_contacted_at', '>=', now()->subMonth());
                    break;
                case 'over_month':
                    $query->where('last_contacted_at', '<', now()->subMonth());
                    break;
                case 'never':
                    $query->whereNull('last_contacted_at');
                    break;
                default:
                    if (is_numeric($value)) {
                        $query->where('last_contacted_at', '>=', now()->subDays((int) $value));
                    }
                    break;
            }
        } elseif (is_numeric($value)) {
            $query->where('last_contacted_at', '>=', now()->subDays((int) $value));
        }
    }

    /**
     * Check if string is a valid date
     */
    protected function isValidDate($value)
    {
        if (!is_string($value)) {
            return false;
        }
        
        try {
            $date = \Carbon\Carbon::parse($value);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Track campaign open
     */
    public function trackOpen($campaignMessageId)
    {
        $campaignMessage = CampaignMessage::find($campaignMessageId);
        
        if ($campaignMessage) {
            $campaignMessage->markAsOpened();
        }
    }

    /**
     * Track campaign click
     */
    public function trackClick($campaignMessageId)
    {
        $campaignMessage = CampaignMessage::find($campaignMessageId);
        
        if ($campaignMessage) {
            $campaignMessage->markAsClicked();
        }
    }

    /**
     * Get campaign statistics
     */
    public function getStats(Campaign $campaign)
    {
        return [
            'summary' => [
                'total' => $campaign->total_recipients,
                'sent' => $campaign->sent_count,
                'failed' => $campaign->failed_count,
                'opened' => $campaign->open_count,
                'clicked' => $campaign->click_count,
                'converted' => $campaign->conversion_count,
            ],
            'rates' => $campaign->formatted_stats,
            'timeline' => $this->getTimelineStats($campaign),
        ];
    }

    protected function getTimelineStats($campaign)
    {
        return CampaignMessage::where('campaign_id', $campaign->id)
            ->select(
                DB::raw('DATE(sent_at) as date'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN opened_at IS NOT NULL THEN 1 ELSE 0 END) as opens'),
                DB::raw('SUM(CASE WHEN clicked_at IS NOT NULL THEN 1 ELSE 0 END) as clicks')
            )
            ->whereNotNull('sent_at')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }
}