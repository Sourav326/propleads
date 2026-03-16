<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToCompany;

class CoachingSession extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'agent_id',
        'manager_id',
        'title',
        'description',
        'agenda',
        'scheduled_at',
        'duration',
        'status',
        'meeting_link',
        'location',
        'notes',
        'feedback',
        'rating',
        'topics',
        'action_items',
        'completed_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'completed_at' => 'datetime',
        'topics' => 'array',
        'action_items' => 'array',
        'rating' => 'integer',
    ];

    protected $appends = ['status_color', 'formatted_time', 'is_past'];

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'scheduled' => 'bg-blue-100 text-blue-800',
            'completed' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
            'rescheduled' => 'bg-yellow-100 text-yellow-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getFormattedTimeAttribute()
    {
        return $this->scheduled_at->format('M d, Y - g:i A');
    }

    public function getIsPastAttribute()
    {
        return $this->scheduled_at->isPast();
    }

    public function complete($feedback = null, $rating = null)
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
            'feedback' => $feedback,
            'rating' => $rating,
        ]);
    }

    public function cancel($reason = null)
    {
        $this->update([
            'status' => 'cancelled',
            'notes' => $reason ? ($this->notes . "\nCancelled: " . $reason) : $this->notes,
        ]);
    }

    public function reschedule($newDateTime)
    {
        $this->update([
            'status' => 'rescheduled',
            'scheduled_at' => $newDateTime,
        ]);
    }
}