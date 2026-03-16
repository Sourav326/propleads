<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignStat extends Model
{
    protected $fillable = [
        'campaign_id',
        'date',
        'sent',
        'delivered',
        'opened',
        'clicked',
        'converted',
        'bounced',
        'unsubscribed',
        'hourly_breakdown',
    ];

    protected $casts = [
        'date' => 'date',
        'hourly_breakdown' => 'array',
        'sent' => 'integer',
        'delivered' => 'integer',
        'opened' => 'integer',
        'clicked' => 'integer',
        'converted' => 'integer',
        'bounced' => 'integer',
        'unsubscribed' => 'integer',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    // Helper methods
    public function getOpenRateAttribute()
    {
        return $this->sent > 0 ? round(($this->opened / $this->sent) * 100, 2) : 0;
    }

    public function getClickRateAttribute()
    {
        return $this->opened > 0 ? round(($this->clicked / $this->opened) * 100, 2) : 0;
    }

    public function getConversionRateAttribute()
    {
        return $this->sent > 0 ? round(($this->converted / $this->sent) * 100, 2) : 0;
    }
}