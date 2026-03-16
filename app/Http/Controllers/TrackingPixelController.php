<?php

namespace App\Http\Controllers;

use App\Models\CampaignMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TrackingPixelController extends Controller
{
    /**
     * Track email opens via tracking pixel
     */
    public function trackOpen($campaignMessageId)
    {
        try {
            // Find the campaign message
            $campaignMessage = CampaignMessage::find($campaignMessageId);
            
            if ($campaignMessage) {
                // Mark as opened if not already opened
                if (!$campaignMessage->opened_at) {
                    $campaignMessage->markAsOpened();
                    
                    Log::info('Email open tracked', [
                        'campaign_message_id' => $campaignMessageId,
                        'campaign_id' => $campaignMessage->campaign_id,
                        'lead_id' => $campaignMessage->lead_id
                    ]);
                }
            }
            
            // Return a 1x1 transparent GIF
            return $this->generatePixel();
            
        } catch (\Exception $e) {
            Log::error('Error tracking email open', [
                'campaign_message_id' => $campaignMessageId,
                'error' => $e->getMessage()
            ]);
            
            // Still return the pixel even if tracking fails
            return $this->generatePixel();
        }
    }

    /**
     * Generate a 1x1 transparent GIF
     */
    private function generatePixel()
    {
        $pixel = base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7');
        
        return response($pixel, 200)
            ->header('Content-Type', 'image/gif')
            ->header('Content-Length', strlen($pixel))
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate, private')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
}