<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Lead extends Model
{
    protected $fillable = [
        'company_id',
        'assigned_to',
        'name',
        'email',
        'phone',
        'status',
        'budget',
        'preferred_location',
        'source',
        'notes',
    ];

    protected $casts = [
        'budget' => 'decimal:2',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function visits()
    {
        return $this->hasMany(Visit::class);
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function scopeForCompany(Builder $query, int $companyId): Builder
    {
        return $query->where('company_id', $companyId);
    }

    public static function getStatuses(): array
    {
        return [
            'new'         => 'New',
            'contacted'   => 'Contacted',
            'qualified'   => 'Qualified',
            'proposal'    => 'Proposal',
            'negotiation' => 'Negotiation',
            'won'         => 'Won',
            'lost'        => 'Lost',
        ];
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            'new'         => 'bg-blue-100 text-blue-800',
            'contacted'   => 'bg-yellow-100 text-yellow-800',
            'qualified'   => 'bg-purple-100 text-purple-800',
            'proposal'    => 'bg-orange-100 text-orange-800',
            'negotiation' => 'bg-pink-100 text-pink-800',
            'won'         => 'bg-green-100 text-green-800',
            'lost'        => 'bg-red-100 text-red-800',
            default       => 'bg-gray-100 text-gray-800',
        };
    }

    public function messages()
    {
        return $this->hasMany(Message::class)->latest();
    }

    // app/Models/Lead.php (add these methods)

public function calculateLeadScore(): int
{
    $score = 0;
    
    // Budget-based scoring
    if ($this->budget > 0) {
        if ($this->budget >= 1000000) $score += 30; // $1M+ 
        elseif ($this->budget >= 500000) $score += 20;
        elseif ($this->budget >= 250000) $score += 10;
    }
    
    // Timeline-based scoring
    if ($this->purchase_timeline) {
        switch ($this->purchase_timeline) {
            case 'immediate': $score += 25; break;
            case '1-3months': $score += 20; break;
            case '3-6months': $score += 15; break;
            case '6-12months': $score += 10; break;
        }
    }
    
    // Complete profile scoring
    if ($this->email) $score += 5;
    if ($this->phone) $score += 5;
    if ($this->preferred_location) $score += 10;
    if ($this->property_type) $score += 10;
    
    // Engagement scoring
    if ($this->last_contacted_at) {
        $daysSinceContact = now()->diffInDays($this->last_contacted_at);
        if ($daysSinceContact < 2) $score += 15;
        elseif ($daysSinceContact < 7) $score += 10;
    }
    
    return min($score, 100); // Max score 100
}

public function getScoreBadgeAttribute(): string
{
    $score = $this->lead_score ?? $this->calculateLeadScore();
    
    if ($score >= 80) return 'bg-green-100 text-green-800';
    if ($score >= 60) return 'bg-blue-100 text-blue-800';
    if ($score >= 40) return 'bg-yellow-100 text-yellow-800';
    if ($score >= 20) return 'bg-orange-100 text-orange-800';
    return 'bg-gray-100 text-gray-800';
}

public function getScoreLabelAttribute(): string
{
    $score = $this->lead_score ?? $this->calculateLeadScore();
    
    if ($score >= 80) return 'Hot Lead';
    if ($score >= 60) return 'Warm Lead';
    if ($score >= 40) return 'Cold Lead';
    if ($score >= 20) return 'Qualifying';
    return 'New Lead';
}

public function tags(): Attribute
{
    return Attribute::make(
        get: fn ($value) => json_decode($value, true) ?? [],
        set: fn ($value) => json_encode($value)
    );
}

// app/Models/Lead.php

/**
 * The properties that this lead is interested in.
 */
public function interestedProperties()
{
    return $this->belongsToMany(Property::class, 'lead_property_interests')
                ->withPivot('interest_level', 'notes', 'viewed_at')
                ->withTimestamps();
}

/**
 * Get high-interest properties for this lead.
 */
public function getHighInterestPropertiesAttribute()
{
    return $this->interestedProperties()
                ->wherePivot('interest_level', 'high')
                ->get();
}

/**
 * Check if lead is interested in a specific property.
 */
public function isInterestedIn(Property $property)
{
    return $this->interestedProperties()
                ->where('property_id', $property->id)
                ->exists();
}

public function getInterestedPropertiesCountAttribute()
{
    return $this->interestedProperties()->count();
}

// Add these methods to your existing Lead model

/**
 * Get the score breakdown
 */
public function getScoreBreakdownAttribute()
{
    return app(LeadScoringService::class)->getScoreBreakdown($this);
}

/**
 * Scope to get hot leads
 */
public function scopeHot($query)
{
    return $query->where('lead_score', '>=', 80);
}

/**
 * Scope to get warm leads
 */
public function scopeWarm($query)
{
    return $query->whereBetween('lead_score', [60, 79]);
}

/**
 * Scope to get cold leads
 */
public function scopeCold($query)
{
    return $query->whereBetween('lead_score', [40, 59]);
}

/**
 * Scope to get leads by qualification status
 */
public function scopeQualified($query, $status = null)
{
    if ($status) {
        return $query->where('qualification_status', $status);
    }
    return $query->whereNotNull('qualification_status');
}
}