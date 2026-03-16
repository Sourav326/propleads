<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignMessage extends Model
{
    protected $fillable = [
        'campaign_id',
        'lead_id',
        'message_id',
        'status',
        'sent_at',
        'delivered_at',
        'opened_at',
        'clicked_at',
        'error',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'sent_at' => 'datetime',
        'delivered_at' => 'datetime',
        'opened_at' => 'datetime',
        'clicked_at' => 'datetime',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function message()
    {
        return $this->belongsTo(Message::class);
    }

    public function markAsSent()
    {
        $this->update([
            'status' => 'sent',
            'sent_at' => now(),
        ]);
        
        $this->campaign()->increment('sent_count');
    }

    public function markAsOpened()
    {
        if (!$this->opened_at) {
            $this->update([
                'status' => 'opened',
                'opened_at' => now(),
            ]);
            
            $this->campaign()->increment('open_count');
        }
        
        return $this;
    }

    public function markAsClicked()
    {
        if (!$this->clicked_at) {
            $this->update([
                'status' => 'clicked',
                'clicked_at' => now(),
            ]);
            
            $this->campaign()->increment('click_count');
        }
        
        return $this;
    }

    /**
     * Generate tracking pixel URL for this message
     */
    public function getTrackingPixelUrlAttribute()
    {
        return route('tracking.pixel', ['id' => $this->id]);
    }

    /**
     * Generate tracking pixel HTML
     */
    public function getTrackingPixelHtmlAttribute()
    {
        return '<img src="' . $this->tracking_pixel_url . '" width="1" height="1" style="display:none;" alt="">';
    }
}