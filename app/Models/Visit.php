<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToCompany;

class Visit extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'lead_id',
        'property_id',
        'user_id',
        'scheduled_at',
        'reminded_at',
        'status',
        'visit_type',
        'meeting_link',
        'notes',
        'feedback',
        'rating',
        'check_in_time',
        'check_out_time',
        'reminder_sent_24h',
        'reminder_sent_2h',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'reminded_at' => 'datetime',
        'check_in_time' => 'datetime',
        'check_out_time' => 'datetime',
        'rating' => 'integer',
    ];

    protected $appends = ['status_color', 'status_label', 'formatted_date_time', 'duration'];

    // Relationships
    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Scopes
    public function scopeUpcoming($query)
    {
        return $query->where('scheduled_at', '>', now())
            ->whereIn('status', ['scheduled', 'rescheduled']);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('scheduled_at', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('scheduled_at', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByAgent($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Accessors
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'scheduled' => 'bg-blue-100 text-blue-800',
            'completed' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
            'rescheduled' => 'bg-yellow-100 text-yellow-800',
            'no_show' => 'bg-orange-100 text-orange-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'scheduled' => 'Scheduled',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            'rescheduled' => 'Rescheduled',
            'no_show' => 'No Show',
            default => ucfirst($this->status),
        };
    }

    public function getFormattedDateTimeAttribute(): string
    {
        return $this->scheduled_at->format('M d, Y - h:i A');
    }

    public function getDurationAttribute(): ?string
    {
        if ($this->check_in_time && $this->check_out_time) {
            $minutes = $this->check_in_time->diffInMinutes($this->check_out_time);
            if ($minutes < 60) {
                return $minutes . ' min';
            }
            return round($minutes / 60, 1) . ' hours';
        }
        return null;
    }

    // Methods
    public function generateMeetingLink(): void
    {
        if ($this->visit_type === 'virtual' && !$this->meeting_link) {
            // Generate a unique meeting link (you can integrate with Zoom/Google Meet API later)
            $this->meeting_link = 'https://meet.google.com/' . substr(md5(uniqid()), 0, 10);
            $this->save();
        }
    }

    public function checkIn(): void
    {
        $this->update([
            'check_in_time' => now(),
            'status' => 'in_progress'
        ]);
    }

    public function checkOut(): void
    {
        $this->update([
            'check_out_time' => now(),
            'status' => 'completed'
        ]);
    }

    public function cancel(string $reason = null): void
    {
        $this->update([
            'status' => 'cancelled',
            'notes' => $reason ? $this->notes . "\nCancellation reason: " . $reason : $this->notes
        ]);
    }

    public function reschedule($newDateTime): void
    {
        $this->update([
            'scheduled_at' => $newDateTime,
            'status' => 'rescheduled',
            'reminded_at' => null,
            'reminder_sent_24h' => false,
            'reminder_sent_2h' => false,
        ]);
    }
}