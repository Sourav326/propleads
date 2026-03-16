<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\Message;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class LeadScoringService
{
    /**
     * Score weights - these determine how much each factor contributes
     */
    const WEIGHTS = [
        'budget' => 30,
        'timeline' => 25,
        'engagement' => 20,
        'profile_completeness' => 15,
        'property_preferences' => 10,
    ];

    /**
     * Timeline scores
     */
    const TIMELINE_SCORES = [
        'immediate' => 100,
        '1-3months' => 80,
        '3-6months' => 60,
        '6-12months' => 40,
        'just_browsing' => 20,
        null => 0,
    ];

    /**
     * Calculate score for a single lead
     */
    public function calculateLeadScore(Lead $lead): int
    {
        $scores = [];
        
        // Calculate each component score
        $scores['budget'] = $this->calculateBudgetScore($lead) * (self::WEIGHTS['budget'] / 100);
        $scores['timeline'] = $this->calculateTimelineScore($lead) * (self::WEIGHTS['timeline'] / 100);
        $scores['engagement'] = $this->calculateEngagementScore($lead) * (self::WEIGHTS['engagement'] / 100);
        $scores['profile'] = $this->calculateProfileScore($lead) * (self::WEIGHTS['profile_completeness'] / 100);
        $scores['preferences'] = $this->calculatePreferencesScore($lead) * (self::WEIGHTS['property_preferences'] / 100);
        
        // Calculate total score (max 100)
        $totalScore = min(100, (int) array_sum($scores));
        
        // Update lead with new score
        $lead->lead_score = $totalScore;
        $lead->last_scored_at = now();
        $lead->qualification_status = $this->getQualificationStatus($totalScore);
        $lead->save();
        
        // Log scoring for debugging (optional)
        $this->logScoring($lead, $scores, $totalScore);
        
        return $totalScore;
    }

    /**
     * Calculate score for all leads in a company
     */
    public function calculateAllScoresForCompany(int $companyId): array
    {
        $leads = Lead::where('company_id', $companyId)->get();
        $results = [];
        
        foreach ($leads as $lead) {
            $oldScore = $lead->lead_score;
            $newScore = $this->calculateLeadScore($lead);
            
            $results[] = [
                'lead_id' => $lead->id,
                'name' => $lead->name,
                'old_score' => $oldScore,
                'new_score' => $newScore,
                'changed' => $oldScore != $newScore,
            ];
        }
        
        return $results;
    }

    /**
     * Calculate budget score (max 100)
     */
    protected function calculateBudgetScore(Lead $lead): int
    {
        // If no budget specified, return 0
        if (!$lead->budget && !$lead->min_budget) {
            return 0;
        }
        
        $score = 0;
        
        // Check if budget is specified (even without amount)
        if ($lead->budget || $lead->min_budget) {
            $score += 30; // Base points for having budget info
        }
        
        // Higher budget typically means more serious buyer
        if ($lead->budget) {
            if ($lead->budget >= 1000000) {
                $score += 70; // $1M+ budget - very serious
            } elseif ($lead->budget >= 500000) {
                $score += 60; // $500k+ budget
            } elseif ($lead->budget >= 300000) {
                $score += 50;
            } elseif ($lead->budget >= 200000) {
                $score += 40;
            } elseif ($lead->budget >= 100000) {
                $score += 30;
            } else {
                $score += 20;
            }
        }
        
        // If they have a budget range, they're more specific
        if ($lead->min_budget && $lead->max_budget) {
            $score += 10;
        }
        
        return min(100, $score);
    }

    /**
     * Calculate timeline score (max 100)
     */
    protected function calculateTimelineScore(Lead $lead): int
    {
        return self::TIMELINE_SCORES[$lead->purchase_timeline] ?? 0;
    }

    /**
     * Calculate engagement score based on interactions (max 100)
     */
    protected function calculateEngagementScore(Lead $lead): int
    {
        $score = 0;
        
        // Message count (incoming + outgoing)
        $messageCount = Message::where('lead_id', $lead->id)->count();
        $score += min(30, $messageCount * 3); // Max 30 points for messages
        
        // Recent activity
        $lastMessage = Message::where('lead_id', $lead->id)
            ->latest()
            ->first();
            
        if ($lastMessage) {
            $daysSinceLastMessage = $lastMessage->created_at->diffInDays(now());
            
            if ($daysSinceLastMessage <= 1) {
                $score += 25; // Active today
            } elseif ($daysSinceLastMessage <= 3) {
                $score += 20; // Active in last 3 days
            } elseif ($daysSinceLastMessage <= 7) {
                $score += 15; // Active in last week
            } elseif ($daysSinceLastMessage <= 14) {
                $score += 10; // Active in last 2 weeks
            } elseif ($daysSinceLastMessage <= 30) {
                $score += 5; // Active in last month
            }
        }
        
        // Visit scheduled or completed
        $visitCount = Visit::where('lead_id', $lead->id)->count();
        $score += min(20, $visitCount * 10); // 10 points per visit, max 20
        
        // Upcoming visit bonus
        $hasUpcomingVisit = Visit::where('lead_id', $lead->id)
            ->where('scheduled_at', '>', now())
            ->whereIn('status', ['scheduled', 'rescheduled'])
            ->exists();
            
        if ($hasUpcomingVisit) {
            $score += 15; // Bonus for having scheduled visit
        }
        
        // Email engagement (if tracked)
        if ($lead->email_opens > 0) {
            $score += min(10, $lead->email_opens * 2);
        }
        
        if ($lead->link_clicks > 0) {
            $score += min(10, $lead->link_clicks * 3);
        }
        
        // Contact attempts by agent
        if ($lead->contact_attempts > 0) {
            $score += min(10, $lead->contact_attempts * 2);
        }
        
        return min(100, $score);
    }

    /**
     * Calculate profile completeness score (max 100)
     */
    protected function calculateProfileScore(Lead $lead): int
    {
        $score = 0;
        $fields = [
            'email' => 20,
            'phone' => 20,
            'preferred_location' => 15,
            'property_type' => 15,
            'source' => 10,
            'notes' => 10,
            'tags' => 10,
        ];
        
        foreach ($fields as $field => $points) {
            if (!empty($lead->$field)) {
                $score += $points;
            }
        }
        
        return min(100, $score);
    }

    /**
     * Calculate property preferences score (max 100)
     */
    protected function calculatePreferencesScore(Lead $lead): int
    {
        $score = 0;
        
        // Location preference
        if ($lead->preferred_location) {
            $score += 40;
        }
        
        // Property type preference
        if ($lead->property_type) {
            $score += 30;
        }
        
        // Bedroom preferences
        if ($lead->min_bedrooms || $lead->max_bedrooms) {
            $score += 30;
            
            // More specific if both min and max
            if ($lead->min_bedrooms && $lead->max_bedrooms) {
                $score += 10;
            }
        }
        
        return min(100, $score);
    }

    /**
     * Get qualification status based on score
     */
    protected function getQualificationStatus(int $score): string
    {
        if ($score >= 80) {
            return 'hot';
        } elseif ($score >= 60) {
            return 'warm';
        } elseif ($score >= 40) {
            return 'cold';
        } elseif ($score >= 20) {
            return 'qualified';
        } else {
            return 'unqualified';
        }
    }

    /**
     * Get color class for badge display
     */
    public function getScoreBadgeClass(int $score): string
    {
        if ($score >= 80) {
            return 'bg-red-100 text-red-800'; // Hot - Red
        } elseif ($score >= 60) {
            return 'bg-orange-100 text-orange-800'; // Warm - Orange
        } elseif ($score >= 40) {
            return 'bg-yellow-100 text-yellow-800'; // Cold - Yellow
        } elseif ($score >= 20) {
            return 'bg-blue-100 text-blue-800'; // Qualified - Blue
        } else {
            return 'bg-gray-100 text-gray-800'; // Unqualified - Gray
        }
    }

    /**
     * Get score label
     */
    public function getScoreLabel(int $score): string
    {
        if ($score >= 80) {
            return 'Hot Lead';
        } elseif ($score >= 60) {
            return 'Warm Lead';
        } elseif ($score >= 40) {
            return 'Cold Lead';
        } elseif ($score >= 20) {
            return 'Qualified';
        } else {
            return 'New Lead';
        }
    }

    /**
     * Get detailed score breakdown
     */
    public function getScoreBreakdown(Lead $lead): array
    {
        return [
            'budget' => $this->calculateBudgetScore($lead),
            'timeline' => $this->calculateTimelineScore($lead),
            'engagement' => $this->calculateEngagementScore($lead),
            'profile' => $this->calculateProfileScore($lead),
            'preferences' => $this->calculatePreferencesScore($lead),
            'total' => $lead->lead_score,
            'status' => $this->getQualificationStatus($lead->lead_score),
            'label' => $this->getScoreLabel($lead->lead_score),
        ];
    }

    /**
     * Log scoring for debugging
     */
    protected function logScoring(Lead $lead, array $scores, int $total): void
    {
        Log::info('Lead scored', [
            'lead_id' => $lead->id,
            'name' => $lead->name,
            'scores' => $scores,
            'total' => $total,
            'status' => $this->getQualificationStatus($total),
        ]);
    }
}