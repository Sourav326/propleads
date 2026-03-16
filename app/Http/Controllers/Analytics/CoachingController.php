<?php

namespace App\Http\Controllers\Analytics;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Visit;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CoachingController extends Controller
{
    /**
     * Main coaching dashboard
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $companyId = $user->company_id;
        
        $startDate = $request->get('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        
        $data = [
            'coaching_opportunities' => $this->getCoachingOpportunities($companyId, $startDate, $endDate),
            'agent_rankings' => $this->getAgentRankings($companyId, $startDate, $endDate),
            'performance_gaps' => $this->getPerformanceGaps($companyId, $startDate, $endDate),
            'training_recommendations' => $this->getTrainingRecommendations($companyId),
            'date_range' => ['start' => $startDate, 'end' => $endDate]
        ];

        return view('analytics.coaching', $data);
    }

    /**
     * Get detailed coaching for specific agent
     */
    public function agentCoaching(Request $request, $agentId)
    {
        $user = Auth::user();
        $companyId = $user->company_id;
        
        $agent = User::where('company_id', $companyId)->findOrFail($agentId);
        
        $startDate = $request->get('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        
        $data = [
            'agent' => $agent,
            'metrics' => $this->getAgentDetailedMetrics($agentId, $startDate, $endDate),
            'opportunities' => $this->getAgentOpportunities($agentId, $startDate, $endDate),
            'comparison' => $this->getAgentComparison($companyId, $agentId, $startDate, $endDate),
            'date_range' => ['start' => $startDate, 'end' => $endDate]
        ];

        return view('analytics.agent-coaching', $data);
    }

    /**
     * Identify coaching opportunities across all agents
     */
    private function getCoachingOpportunities($companyId, $startDate, $endDate)
    {
        $agents = User::where('company_id', $companyId)->get();
        $opportunities = [];

        foreach ($agents as $agent) {
            $metrics = $this->getAgentMetrics($agent->id, $startDate, $endDate);
            
            // Response Time Opportunity
            if ($metrics['avg_response_time'] > 30) {
                $opportunities[] = [
                    'agent_id' => $agent->id,
                    'agent_name' => $agent->name,
                    'category' => 'response_time',
                    'title' => 'Slow Lead Response Time',
                    'description' => "Average response time of {$metrics['avg_response_time']} minutes is above target of 30 minutes.",
                    'impact' => 'Improving response time could increase conversion by up to 40%',
                    'metric' => $metrics['avg_response_time'],
                    'target' => 30,
                    'priority' => $metrics['avg_response_time'] > 60 ? 'high' : 'medium',
                    'recommendation' => 'Enable mobile notifications and set up auto-responders for after-hours',
                ];
            }

            // Low Follow-up Rate
            if ($metrics['follow_up_rate'] < 60) {
                $opportunities[] = [
                    'agent_id' => $agent->id,
                    'agent_name' => $agent->name,
                    'category' => 'follow_up',
                    'title' => 'Inconsistent Follow-up',
                    'description' => "Only {$metrics['follow_up_rate']}% of leads receive follow-up within 24 hours.",
                    'impact' => 'Increasing follow-up rate could improve lead qualification by 35%',
                    'metric' => $metrics['follow_up_rate'],
                    'target' => 80,
                    'priority' => $metrics['follow_up_rate'] < 40 ? 'high' : 'medium',
                    'recommendation' => 'Create follow-up tasks and set reminders for all new leads',
                ];
            }

            // Visit Conversion Gap
            if ($metrics['visit_to_deal_rate'] < 30) {
                $opportunities[] = [
                    'agent_id' => $agent->id,
                    'agent_name' => $agent->name,
                    'category' => 'conversion',
                    'title' => 'Low Visit-to-Deal Conversion',
                    'description' => "Only {$metrics['visit_to_deal_rate']}% of site visits convert to deals.",
                    'impact' => 'Improving closing techniques could add ' . round($metrics['visits'] * 0.1) . ' more deals',
                    'metric' => $metrics['visit_to_deal_rate'],
                    'target' => 40,
                    'priority' => $metrics['visit_to_deal_rate'] < 20 ? 'high' : 'medium',
                    'recommendation' => 'Role-play closing scenarios and review successful deal recordings',
                ];
            }

            // Lead Volume Gap
            if ($metrics['leads_assigned'] < 10 && $agent->is_active) {
                $opportunities[] = [
                    'agent_id' => $agent->id,
                    'agent_name' => $agent->name,
                    'category' => 'volume',
                    'title' => 'Low Lead Volume',
                    'description' => "Only {$metrics['leads_assigned']} leads assigned in this period.",
                    'impact' => 'Increasing lead volume could generate more opportunities',
                    'metric' => $metrics['leads_assigned'],
                    'target' => 20,
                    'priority' => 'medium',
                    'recommendation' => 'Check lead distribution settings and agent availability',
                ];
            }

            // Message Quality
            if ($metrics['response_rate'] < 50) {
                $opportunities[] = [
                    'agent_id' => $agent->id,
                    'agent_name' => $agent->name,
                    'category' => 'communication',
                    'title' => 'Low Response Engagement',
                    'description' => "Only {$metrics['response_rate']}% of messages receive replies.",
                    'impact' => 'Improving message quality could increase lead engagement',
                    'metric' => $metrics['response_rate'],
                    'target' => 70,
                    'priority' => 'medium',
                    'recommendation' => 'Review message templates and personalize outreach',
                ];
            }
        }

        // Sort by priority
        usort($opportunities, function($a, $b) {
            $priority = ['high' => 3, 'medium' => 2, 'low' => 1];
            return $priority[$b['priority']] <=> $priority[$a['priority']];
        });

        return $opportunities;
    }

    /**
     * Get agent rankings for coaching
     */
    private function getAgentRankings($companyId, $startDate, $endDate)
    {
        $agents = User::where('company_id', $companyId)->get();
        $rankings = [];

        foreach ($agents as $agent) {
            $metrics = $this->getAgentMetrics($agent->id, $startDate, $endDate);
            
            $rankings[] = [
                'agent_id' => $agent->id,
                'agent_name' => $agent->name,
                'avatar' => $agent->avatar,
                'conversion_rate' => $metrics['conversion_rate'],
                'response_time' => $metrics['avg_response_time'],
                'visit_rate' => $metrics['visit_rate'],
                'score' => $this->calculateCoachingScore($metrics),
            ];
        }

        // Sort by coaching score (lower score = more coaching needed)
        usort($rankings, fn($a, $b) => $a['score'] <=> $b['score']);

        return $rankings;
    }

    /**
     * Calculate coaching score (lower = more coaching needed)
     */
    private function calculateCoachingScore($metrics)
    {
        $score = 0;
        
        // Response time (30 points)
        if ($metrics['avg_response_time'] < 15) $score += 30;
        elseif ($metrics['avg_response_time'] < 30) $score += 20;
        elseif ($metrics['avg_response_time'] < 60) $score += 10;
        
        // Follow-up rate (25 points)
        if ($metrics['follow_up_rate'] > 80) $score += 25;
        elseif ($metrics['follow_up_rate'] > 60) $score += 15;
        elseif ($metrics['follow_up_rate'] > 40) $score += 5;
        
        // Visit conversion (25 points)
        if ($metrics['visit_to_deal_rate'] > 40) $score += 25;
        elseif ($metrics['visit_to_deal_rate'] > 30) $score += 15;
        elseif ($metrics['visit_to_deal_rate'] > 20) $score += 5;
        
        // Response rate (20 points)
        if ($metrics['response_rate'] > 70) $score += 20;
        elseif ($metrics['response_rate'] > 50) $score += 10;
        elseif ($metrics['response_rate'] > 30) $score += 5;
        
        return $score;
    }

    /**
     * Get agent metrics for coaching
     */
    /**
 * Get agent metrics for coaching
 */
private function getAgentMetrics($agentId, $startDate, $endDate)
{
    $leads = Lead::where('assigned_to', $agentId)
        ->whereBetween('created_at', [$startDate, $endDate]);
    
    $leadsCount = (clone $leads)->count();
    $wonCount = (clone $leads)->where('status', 'won')->count();
    
    // Get visits
    $visits = Visit::where('user_id', $agentId)
        ->whereBetween('created_at', [$startDate, $endDate]);
    $visitsCount = (clone $visits)->count();
    $completedVisits = (clone $visits)->where('status', 'completed')->count();
    
    // Get messages
    $messages = Message::where('user_id', $agentId)
        ->where('direction', 'outgoing')
        ->whereBetween('created_at', [$startDate, $endDate]);
    $messagesCount = (clone $messages)->count();
    
    // Calculate metrics using fixed methods
    $avgResponseTime = $this->calculateAvgResponseTime($agentId, $startDate, $endDate);
    $followUpRate = $this->calculateFollowUpRate($agentId, $startDate, $endDate);
    $responseRate = $this->calculateResponseRate($agentId, $startDate, $endDate);
    
    return [
        'leads_assigned' => $leadsCount,
        'conversion_rate' => $leadsCount > 0 ? round(($wonCount / $leadsCount) * 100, 1) : 0,
        'visits' => $visitsCount,
        'visit_rate' => $leadsCount > 0 ? round(($visitsCount / $leadsCount) * 100, 1) : 0,
        'visit_to_deal_rate' => $visitsCount > 0 ? round(($wonCount / $visitsCount) * 100, 1) : 0,
        'avg_response_time' => $avgResponseTime,
        'follow_up_rate' => $followUpRate,
        'response_rate' => $responseRate,
        'messages_sent' => $messagesCount,
        'completed_visits' => $completedVisits,
    ];
}

    /**
     * Calculate average response time in minutes
     */
    /**
 * Calculate average response time in minutes
 */
private function calculateAvgResponseTime($agentId, $startDate, $endDate)
{
    // Get leads assigned to this agent
    $leads = Lead::where('assigned_to', $agentId)
        ->whereBetween('created_at', [$startDate, $endDate])
        ->get();
    
    $totalResponseTime = 0;
    $responseCount = 0;
    
    foreach ($leads as $lead) {
        // Find the first response from this agent for this lead
        $firstResponse = Message::where('lead_id', $lead->id)
            ->where('user_id', $agentId)
            ->where('direction', 'outgoing')
            ->orderBy('created_at', 'asc')
            ->first();
        
        if ($firstResponse) {
            $responseTime = $lead->created_at->diffInMinutes($firstResponse->created_at);
            $totalResponseTime += $responseTime;
            $responseCount++;
        }
    }
    
    return $responseCount > 0 ? round($totalResponseTime / $responseCount) : 999;
}

    /**
     * Calculate follow-up rate (percentage of leads contacted within 24h)
     */
    /**
 * Calculate follow-up rate (percentage of leads contacted within 24h)
 */
private function calculateFollowUpRate($agentId, $startDate, $endDate)
{
    // Get leads assigned to this agent in the date range
    $leads = Lead::where('assigned_to', $agentId)
        ->whereBetween('created_at', [$startDate, $endDate])
        ->get();
    
    $contactedCount = 0;
    
    foreach ($leads as $lead) {
        // Check if agent sent any message within 24 hours of lead creation
        $hasFollowUp = Message::where('lead_id', $lead->id)
            ->where('user_id', $agentId)
            ->where('direction', 'outgoing')
            ->where('created_at', '<=', $lead->created_at->copy()->addHours(24))
            ->exists();
        
        if ($hasFollowUp) {
            $contactedCount++;
        }
    }
    
    return $leads->count() > 0 ? round(($contactedCount / $leads->count()) * 100) : 0;
}

    /**
     * Calculate response rate (percentage of messages that get replies)
     */
    /**
 * Calculate response rate (percentage of messages that get replies)
 */
private function calculateResponseRate($agentId, $startDate, $endDate)
{
    $outgoingMessages = Message::where('user_id', $agentId)
        ->where('direction', 'outgoing')
        ->whereBetween('created_at', [$startDate, $endDate])
        ->get();
    
    $repliedCount = 0;
    
    foreach ($outgoingMessages as $message) {
        // Check if lead replied after this message
        $hasReply = Message::where('lead_id', $message->lead_id)
            ->where('direction', 'incoming')
            ->where('created_at', '>', $message->created_at)
            ->exists();
        
        if ($hasReply) {
            $repliedCount++;
        }
    }
    
    return $outgoingMessages->count() > 0 ? round(($repliedCount / $outgoingMessages->count()) * 100) : 0;
}

    /**
     * Get performance gaps compared to top performers
     */
    private function getPerformanceGaps($companyId, $startDate, $endDate)
    {
        $agents = User::where('company_id', $companyId)->get();
        $allMetrics = [];
        
        foreach ($agents as $agent) {
            $allMetrics[] = $this->getAgentMetrics($agent->id, $startDate, $endDate);
        }
        
        // Calculate benchmarks from top 20% performers
        $benchmarks = [
            'conversion_rate' => $this->getPercentile($allMetrics, 'conversion_rate', 80),
            'response_time' => $this->getPercentile($allMetrics, 'avg_response_time', 20), // Lower is better
            'visit_rate' => $this->getPercentile($allMetrics, 'visit_rate', 80),
            'follow_up_rate' => $this->getPercentile($allMetrics, 'follow_up_rate', 80),
        ];
        
        $gaps = [];
        foreach ($agents as $agent) {
            $metrics = $this->getAgentMetrics($agent->id, $startDate, $endDate);
            
            $gaps[] = [
                'agent_id' => $agent->id,
                'agent_name' => $agent->name,
                'conversion_gap' => round($benchmarks['conversion_rate'] - $metrics['conversion_rate'], 1),
                'response_gap' => round($metrics['avg_response_time'] - $benchmarks['response_time'], 1),
                'visit_gap' => round($benchmarks['visit_rate'] - $metrics['visit_rate'], 1),
                'follow_up_gap' => round($benchmarks['follow_up_rate'] - $metrics['follow_up_rate'], 1),
            ];
        }
        
        return $gaps;
    }

    /**
     * Get percentile value from metrics array
     */
    private function getPercentile($metrics, $key, $percentile)
    {
        $values = array_column($metrics, $key);
        sort($values);
        $index = ceil(($percentile / 100) * count($values)) - 1;
        return $values[$index] ?? 0;
    }

    /**
     * Get training recommendations based on gaps
     */
    private function getTrainingRecommendations($companyId)
    {
        // This would ideally come from a training library
        return [
            [
                'category' => 'response_time',
                'title' => 'Rapid Response Training',
                'description' => 'Learn techniques to respond to leads within 5 minutes',
                'duration' => '30 min',
                'format' => 'Video Course',
                'priority' => 'high',
            ],
            [
                'category' => 'follow_up',
                'title' => 'Mastering Follow-up Sequences',
                'description' => 'Effective follow-up strategies that convert',
                'duration' => '45 min',
                'format' => 'Workshop',
                'priority' => 'high',
            ],
            [
                'category' => 'conversion',
                'title' => 'Closing Techniques That Work',
                'description' => 'Proven methods to convert site visits into deals',
                'duration' => '60 min',
                'format' => 'Role-play Session',
                'priority' => 'medium',
            ],
            [
                'category' => 'communication',
                'title' => 'Effective Communication Skills',
                'description' => 'Improve message quality and lead engagement',
                'duration' => '40 min',
                'format' => 'E-learning',
                'priority' => 'medium',
            ],
            [
                'category' => 'productivity',
                'title' => 'Time Management for Agents',
                'description' => 'Optimize your daily workflow for maximum efficiency',
                'duration' => '35 min',
                'format' => 'Guide',
                'priority' => 'low',
            ],
        ];
    }

    /**
     * Get detailed metrics for specific agent
     */
    private function getAgentDetailedMetrics($agentId, $startDate, $endDate)
    {
        $metrics = $this->getAgentMetrics($agentId, $startDate, $endDate);
        
        // Add trend data
        $previousStart = Carbon::parse($startDate)->subDays(Carbon::parse($endDate)->diffInDays(Carbon::parse($startDate)))->format('Y-m-d');
        $previousEnd = Carbon::parse($startDate)->subDay()->format('Y-m-d');
        
        $previousMetrics = $this->getAgentMetrics($agentId, $previousStart, $previousEnd);
        
        $trends = [];
        foreach ($metrics as $key => $value) {
            if (isset($previousMetrics[$key]) && $previousMetrics[$key] > 0) {
                $trends[$key] = round((($value - $previousMetrics[$key]) / $previousMetrics[$key]) * 100, 1);
            } else {
                $trends[$key] = 0;
            }
        }
        
        return [
            'current' => $metrics,
            'previous' => $previousMetrics,
            'trends' => $trends,
        ];
    }

    /**
     * Get specific opportunities for an agent
     */
    private function getAgentOpportunities($agentId, $startDate, $endDate)
    {
        $metrics = $this->getAgentMetrics($agentId, $startDate, $endDate);
        $opportunities = [];

        if ($metrics['avg_response_time'] > 30) {
            $opportunities[] = [
                'type' => 'warning',
                'title' => 'Slow Response Time',
                'description' => "Your average response time of {$metrics['avg_response_time']} minutes is above target.",
                'action' => 'Set up mobile notifications and template responses',
            ];
        }

        if ($metrics['follow_up_rate'] < 60) {
            $opportunities[] = [
                'type' => 'warning',
                'title' => 'Follow-up Needed',
                'description' => "Only {$metrics['follow_up_rate']}% of leads get follow-up within 24h.",
                'action' => 'Create follow-up tasks for all new leads',
            ];
        }

        if ($metrics['visit_to_deal_rate'] < 30 && $metrics['visits'] > 5) {
            $opportunities[] = [
                'type' => 'danger',
                'title' => 'Closing Skills Gap',
                'description' => "Your visit-to-deal rate of {$metrics['visit_to_deal_rate']}% is below target.",
                'action' => 'Schedule closing techniques training',
            ];
        }

        if ($metrics['response_rate'] < 50 && $metrics['messages_sent'] > 20) {
            $opportunities[] = [
                'type' => 'info',
                'title' => 'Message Quality',
                'description' => "Only {$metrics['response_rate']}% of your messages get replies.",
                'action' => 'Review message templates and personalize more',
            ];
        }

        if ($metrics['visit_rate'] < 30 && $metrics['leads_assigned'] > 10) {
            $opportunities[] = [
                'type' => 'info',
                'title' => 'Site Visit Scheduling',
                'description' => "Only {$metrics['visit_rate']}% of leads schedule visits.",
                'action' => 'Practice scheduling techniques and overcoming objections',
            ];
        }

        return $opportunities;
    }

    /**
     * Compare agent with team averages
     */
    private function getAgentComparison($companyId, $agentId, $startDate, $endDate)
    {
        $agentMetrics = $this->getAgentMetrics($agentId, $startDate, $endDate);
        
        // Get all agents metrics
        $allAgents = User::where('company_id', $companyId)->get();
        $allMetrics = [];
        foreach ($allAgents as $agent) {
            if ($agent->id != $agentId) {
                $allMetrics[] = $this->getAgentMetrics($agent->id, $startDate, $endDate);
            }
        }
        
        // Calculate averages
        $averages = [
            'conversion_rate' => collect($allMetrics)->avg('conversion_rate') ?? 0,
            'avg_response_time' => collect($allMetrics)->avg('avg_response_time') ?? 0,
            'visit_rate' => collect($allMetrics)->avg('visit_rate') ?? 0,
            'follow_up_rate' => collect($allMetrics)->avg('follow_up_rate') ?? 0,
            'response_rate' => collect($allMetrics)->avg('response_rate') ?? 0,
        ];
        
        return [
            'agent' => $agentMetrics,
            'team_average' => $averages,
            'percentiles' => [
                'conversion_rate' => $this->calculatePercentile($allMetrics, 'conversion_rate', $agentMetrics['conversion_rate']),
                'response_time' => $this->calculatePercentile($allMetrics, 'avg_response_time', $agentMetrics['avg_response_time'], true),
                'visit_rate' => $this->calculatePercentile($allMetrics, 'visit_rate', $agentMetrics['visit_rate']),
                'follow_up_rate' => $this->calculatePercentile($allMetrics, 'follow_up_rate', $agentMetrics['follow_up_rate']),
            ],
        ];
    }

    /**
     * Calculate percentile rank
     */
    private function calculatePercentile($metrics, $key, $value, $lowerIsBetter = false)
    {
        $values = array_column($metrics, $key);
        sort($values);
        
        $count = 0;
        foreach ($values as $v) {
            if ($lowerIsBetter) {
                if ($v <= $value) $count++;
            } else {
                if ($v <= $value) $count++;
            }
        }
        
        return count($values) > 0 ? round(($count / count($values)) * 100) : 0;
    }
}