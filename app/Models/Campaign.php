<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToCompany;

class Campaign extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'name',
        'subject',
        'content',
        'type',
        'channel',
        'filters',
        'schedule',
        'scheduled_at',
        'started_at',
        'completed_at',
        'total_recipients',
        'sent_count',
        'failed_count',
        'open_count',
        'click_count',
        'conversion_count',
        'status',
        'settings',
        'created_by',
    ];

    protected $casts = [
        'filters' => 'array',
        'schedule' => 'array',
        'settings' => 'array',
        'scheduled_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    protected $appends = ['progress_percentage', 'formatted_stats'];

    // Relationships
    public function messages()
    {
        return $this->hasMany(CampaignMessage::class);
    }

    public function stats()
    {
        return $this->hasMany(CampaignStat::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scopes
    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    public function scopeSending($query)
    {
        return $query->where('status', 'sending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Accessors
    public function getProgressPercentageAttribute()
    {
        if ($this->total_recipients === 0) return 0;
        return round(($this->sent_count / $this->total_recipients) * 100);
    }

    public function getFormattedStatsAttribute()
    {
        return [
            'open_rate' => $this->sent_count > 0 ? round(($this->open_count / $this->sent_count) * 100, 2) : 0,
            'click_rate' => $this->open_count > 0 ? round(($this->click_count / $this->open_count) * 100, 2) : 0,
            'conversion_rate' => $this->sent_count > 0 ? round(($this->conversion_count / $this->sent_count) * 100, 2) : 0,
            'bounce_rate' => $this->sent_count > 0 ? round(($this->failed_count / $this->sent_count) * 100, 2) : 0,
        ];
    }

    // Methods
    public function canSend()
    {
        return in_array($this->status, ['draft', 'scheduled']) && $this->total_recipients > 0;
    }

    public function start()
    {
        $this->update([
            'status' => 'sending',
            'started_at' => now(),
        ]);
    }

    public function pause()
    {
        $this->update(['status' => 'paused']);
    }

    public function complete()
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
    }

    public function cancel()
    {
        $this->update(['status' => 'cancelled']);
    }
}