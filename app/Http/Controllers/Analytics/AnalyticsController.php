<?php

namespace App\Http\Controllers\Analytics;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Property;
use App\Models\Visit;
use App\Models\Campaign;
use App\Models\User;
use App\Services\LeadScoringService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    protected $leadScoringService;

    public function __construct(LeadScoringService $leadScoringService)
    {
        $this->leadScoringService = $leadScoringService;
    }

    /**
     * Main analytics dashboard
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $companyId = $user->company_id;
        
        // Date range filter
        $startDate = $request->get('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        
        $data = [
            'executive_summary' => $this->getExecutiveSummary($companyId, $startDate, $endDate),
            'lead_analytics' => $this->getLeadAnalytics($companyId, $startDate, $endDate),
            'agent_analytics' => $this->getAgentAnalytics($companyId, $startDate, $endDate),
            'property_analytics' => $this->getPropertyAnalytics($companyId, $startDate, $endDate),
            'campaign_analytics' => $this->getCampaignAnalytics($companyId, $startDate, $endDate),
            'funnel_analytics' => $this->getFunnelAnalytics($companyId, $startDate, $endDate),
            'financial_analytics' => $this->getFinancialAnalytics($companyId, $startDate, $endDate),
            'date_range' => [
                'start' => $startDate,
                'end' => $endDate,
                'previous_start' => Carbon::parse($startDate)->subDays(Carbon::parse($endDate)->diffInDays(Carbon::parse($startDate)))->format('Y-m-d'),
                'previous_end' => Carbon::parse($startDate)->subDay()->format('Y-m-d'),
            ]
        ];

        return view('analytics.index', $data);
    }

    /**
     * Lead Analytics detailed view
     */
    public function leads(Request $request)
    {
        $user = Auth::user();
        $companyId = $user->company_id;
        
        $startDate = $request->get('start_date', Carbon::now()->subDays(90)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        
        $data = [
            'source_breakdown' => $this->getLeadSourceBreakdown($companyId, $startDate, $endDate),
            'quality_trends' => $this->getLeadQualityTrends($companyId, $startDate, $endDate),
            'response_time_impact' => $this->getResponseTimeImpact($companyId, $startDate, $endDate),
            'lead_status_distribution' => $this->getLeadStatusDistribution($companyId, $startDate, $endDate),
            'date_range' => ['start' => $startDate, 'end' => $endDate]
        ];

        return view('analytics.leads', $data);
    }

    /**
     * Agent Analytics detailed view
     */
    public function agents(Request $request)
    {
        $user = Auth::user();
        $companyId = $user->company_id;
        
        $startDate = $request->get('start_date', Carbon::now()->subDays(90)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        
        $data = [
            'agent_performance' => $this->getAgentPerformanceDetailed($companyId, $startDate, $endDate),
            'agent_leaderboard' => $this->getAgentLeaderboard($companyId, $startDate, $endDate),
            'date_range' => ['start' => $startDate, 'end' => $endDate]
        ];

        return view('analytics.agents', $data);
    }

    /**
     * Export analytics data
     */
    public function export(Request $request, $type)
    {
        $user = Auth::user();
        $companyId = $user->company_id;
        
        $startDate = $request->get('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        
        switch ($type) {
            case 'leads':
                $data = $this->getLeadExportData($companyId, $startDate, $endDate);
                $filename = "leads_analytics_{$startDate}_to_{$endDate}.csv";
                break;
            case 'agents':
                $data = $this->getAgentExportData($companyId, $startDate, $endDate);
                $filename = "agent_performance_{$startDate}_to_{$endDate}.csv";
                break;
            case 'properties':
                $data = $this->getPropertyExportData($companyId, $startDate, $endDate);
                $filename = "property_analytics_{$startDate}_to_{$endDate}.csv";
                break;
            default:
                return redirect()->back()->with('error', 'Invalid export type');
        }
        
        return $this->exportToCsv($data, $filename);
    }

    // ==================== PRIVATE METHODS ====================

    /**
     * Get executive summary data
     */
    private function getExecutiveSummary($companyId, $startDate, $endDate)
    {
        $currentPeriod = [
            'leads' => Lead::where('company_id', $companyId)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->count(),
            'visits' => Visit::where('company_id', $companyId)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->count(),
            'deals' => Lead::where('company_id', $companyId)
                ->where('status', 'won')
                ->whereBetween('updated_at', [$startDate, $endDate])
                ->count(),
            'revenue' => Lead::where('company_id', $companyId)
                ->where('status', 'won')
                ->whereBetween('updated_at', [$startDate, $endDate])
                ->sum('budget'),
        ];

        $previousStart = Carbon::parse($startDate)->subDays(
            Carbon::parse($endDate)->diffInDays(Carbon::parse($startDate))
        )->format('Y-m-d');
        $previousEnd = Carbon::parse($startDate)->subDay()->format('Y-m-d');

        $previousPeriod = [
            'leads' => Lead::where('company_id', $companyId)
                ->whereBetween('created_at', [$previousStart, $previousEnd])
                ->count(),
            'visits' => Visit::where('company_id', $companyId)
                ->whereBetween('created_at', [$previousStart, $previousEnd])
                ->count(),
            'deals' => Lead::where('company_id', $companyId)
                ->where('status', 'won')
                ->whereBetween('updated_at', [$previousStart, $previousEnd])
                ->count(),
            'revenue' => Lead::where('company_id', $companyId)
                ->where('status', 'won')
                ->whereBetween('updated_at', [$previousStart, $previousEnd])
                ->sum('budget'),
        ];

        // Calculate trends
        $trends = [];
        foreach (['leads', 'visits', 'deals', 'revenue'] as $metric) {
            $current = $currentPeriod[$metric];
            $previous = $previousPeriod[$metric];
            
            if ($previous > 0) {
                $trends[$metric] = round((($current - $previous) / $previous) * 100, 1);
            } else {
                $trends[$metric] = $current > 0 ? 100 : 0;
            }
        }

        return [
            'current' => $currentPeriod,
            'trends' => $trends,
            'conversion_rate' => $currentPeriod['leads'] > 0 
                ? round(($currentPeriod['deals'] / $currentPeriod['leads']) * 100, 1) 
                : 0,
            'avg_deal_size' => $currentPeriod['deals'] > 0 
                ? round($currentPeriod['revenue'] / $currentPeriod['deals']) 
                : 0,
        ];
    }

    /**
     * Get lead analytics data
     */
    private function getLeadAnalytics($companyId, $startDate, $endDate)
    {
        // Source breakdown
        $sources = Lead::where('company_id', $companyId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select('source', DB::raw('count(*) as total'))
            ->groupBy('source')
            ->orderBy('total', 'desc')
            ->get();

        // Quality distribution
        $leads = Lead::where('company_id', $companyId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();
        
        $quality = [
            'hot' => $leads->filter(fn($l) => ($l->lead_score ?? 0) >= 80)->count(),
            'warm' => $leads->filter(fn($l) => ($l->lead_score ?? 0) >= 60 && ($l->lead_score ?? 0) < 80)->count(),
            'cold' => $leads->filter(fn($l) => ($l->lead_score ?? 0) < 60)->count(),
        ];

        // Daily trends
        $dailyTrends = Lead::where('company_id', $companyId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return [
            'sources' => $sources,
            'quality' => $quality,
            'daily_trends' => $dailyTrends,
        ];
    }

    /**
     * Get agent analytics
     */
    private function getAgentAnalytics($companyId, $startDate, $endDate)
    {
        $agents = User::where('company_id', $companyId)
            ->with(['leads' => function($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            }])
            ->get();

        $performance = [];
        foreach ($agents as $agent) {
            $leadsCount = $agent->leads->count();
            $wonLeads = $agent->leads->where('status', 'won')->count();
            $visits = Visit::where('user_id', $agent->id)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->count();
            
            $performance[] = [
                'name' => $agent->name,
                'leads' => $leadsCount,
                'visits' => $visits,
                'deals' => $wonLeads,
                'conversion_rate' => $leadsCount > 0 ? round(($wonLeads / $leadsCount) * 100, 1) : 0,
            ];
        }

        // Sort by conversion rate
        usort($performance, fn($a, $b) => $b['conversion_rate'] <=> $a['conversion_rate']);

        return $performance;
    }

    /**
     * Get property analytics
     */
    private function getPropertyAnalytics($companyId, $startDate, $endDate)
    {
        // Most viewed properties
        $mostViewed = Property::where('company_id', $companyId)
            ->orderBy('views_count', 'desc')
            ->limit(5)
            ->get(['title', 'views_count', 'city']);

        // Average days on market
        $avgDaysOnMarket = Property::where('company_id', $companyId)
            ->where('status', 'sold')
            ->whereNotNull('created_at')
            ->whereNotNull('updated_at')
            ->get()
            ->avg(function($property) {
                return $property->created_at->diffInDays($property->updated_at);
            });

        // Properties by status
        $byStatus = Property::where('company_id', $companyId)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        return [
            'most_viewed' => $mostViewed,
            'avg_days_on_market' => round($avgDaysOnMarket ?? 0),
            'by_status' => $byStatus,
            'total' => Property::where('company_id', $companyId)->count(),
        ];
    }

    /**
     * Get campaign analytics
     */
    private function getCampaignAnalytics($companyId, $startDate, $endDate)
    {
        $campaigns = Campaign::where('company_id', $companyId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $stats = [
            'total' => $campaigns->count(),
            'total_sent' => $campaigns->sum('sent_count'),
            'total_opens' => $campaigns->sum('open_count'),
            'total_clicks' => $campaigns->sum('click_count'),
            'avg_open_rate' => $campaigns->avg('open_rate'),
            'avg_click_rate' => $campaigns->avg('click_rate'),
        ];

        $topCampaigns = $campaigns->sortByDesc('open_rate')->take(5);

        return [
            'stats' => $stats,
            'top_campaigns' => $topCampaigns,
        ];
    }

    /**
     * Get funnel analytics
     */
    private function getFunnelAnalytics($companyId, $startDate, $endDate)
    {
        $totalLeads = Lead::where('company_id', $companyId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        $qualified = Lead::where('company_id', $companyId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereIn('status', ['qualified', 'proposal', 'negotiation'])
            ->count();

        $visits = Visit::where('company_id', $companyId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        $deals = Lead::where('company_id', $companyId)
            ->where('status', 'won')
            ->whereBetween('updated_at', [$startDate, $endDate])
            ->count();

        return [
            'stages' => [
                'leads' => $totalLeads,
                'qualified' => $qualified,
                'visits' => $visits,
                'deals' => $deals,
            ],
            'conversion_rates' => [
                'lead_to_qualified' => $totalLeads > 0 ? round(($qualified / $totalLeads) * 100, 1) : 0,
                'qualified_to_visit' => $qualified > 0 ? round(($visits / $qualified) * 100, 1) : 0,
                'visit_to_deal' => $visits > 0 ? round(($deals / $visits) * 100, 1) : 0,
                'overall' => $totalLeads > 0 ? round(($deals / $totalLeads) * 100, 1) : 0,
            ],
        ];
    }

    /**
     * Get financial analytics
     */
    private function getFinancialAnalytics($companyId, $startDate, $endDate)
    {
        $monthlyRevenue = Lead::where('company_id', $companyId)
            ->where('status', 'won')
            ->whereBetween('updated_at', [$startDate, $endDate])
            ->select(
                DB::raw('YEAR(updated_at) as year'),
                DB::raw('MONTH(updated_at) as month'),
                DB::raw('SUM(budget) as revenue')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $pipelineValue = Lead::where('company_id', $companyId)
            ->whereIn('status', ['qualified', 'proposal', 'negotiation'])
            ->sum('budget');

        $avgCommission = 2.8; // Example - make this configurable

        return [
            'monthly_revenue' => $monthlyRevenue,
            'pipeline_value' => $pipelineValue,
            'avg_commission' => $avgCommission,
            'projected_revenue' => $pipelineValue * ($avgCommission / 100),
            'ytd_revenue' => Lead::where('company_id', $companyId)
                ->where('status', 'won')
                ->whereYear('updated_at', Carbon::now()->year)
                ->sum('budget'),
        ];
    }

    /**
     * Get lead source breakdown
     */
    private function getLeadSourceBreakdown($companyId, $startDate, $endDate)
    {
        return Lead::where('company_id', $companyId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select(
                'source',
                DB::raw('count(*) as count'),
                DB::raw('SUM(CASE WHEN status = "won" THEN 1 ELSE 0 END) as conversions')
            )
            ->groupBy('source')
            ->orderBy('count', 'desc')
            ->get();
    }

    /**
     * Get lead quality trends
     */
    private function getLeadQualityTrends($companyId, $startDate, $endDate)
    {
        $leads = Lead::where('company_id', $companyId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select('lead_score', 'created_at')
            ->get();

        $trends = [];
        $currentDate = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        while ($currentDate <= $end) {
            $weekLeads = $leads->filter(function($lead) use ($currentDate) {
                return $lead->created_at->format('Y-W') === $currentDate->format('Y-W');
            });
            
            $trends[] = [
                'week' => $currentDate->format('M d'),
                'avg_score' => $weekLeads->avg('lead_score') ?? 0,
            ];
            
            $currentDate->addWeek();
        }

        return $trends;
    }

    /**
     * Get response time impact
     */
    private function getResponseTimeImpact($companyId, $startDate, $endDate)
    {
        // This would require storing response time data
        // For now, return sample data
        return [
            ['time' => '< 5 min', 'conversion' => 80],
            ['time' => '5-15 min', 'conversion' => 65],
            ['time' => '15-30 min', 'conversion' => 45],
            ['time' => '30-60 min', 'conversion' => 30],
            ['time' => '> 60 min', 'conversion' => 15],
        ];
    }

    /**
     * Get lead status distribution
     */
    private function getLeadStatusDistribution($companyId, $startDate, $endDate)
    {
        return Lead::where('company_id', $companyId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();
    }

    /**
     * Get detailed agent performance
     */
    private function getAgentPerformanceDetailed($companyId, $startDate, $endDate)
    {
        $agents = User::where('company_id', $companyId)->get();
        $performance = [];

        foreach ($agents as $agent) {
            $leads = Lead::where('assigned_to', $agent->id)
                ->whereBetween('created_at', [$startDate, $endDate]);
            
            $leadsCount = $leads->count();
            $wonCount = (clone $leads)->where('status', 'won')->count();
            
            $performance[] = [
                'id' => $agent->id,
                'name' => $agent->name,
                'leads' => $leadsCount,
                'won' => $wonCount,
                'conversion' => $leadsCount > 0 ? round(($wonCount / $leadsCount) * 100, 1) : 0,
                'visits' => Visit::where('user_id', $agent->id)
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->count(),
                'revenue' => (clone $leads)->where('status', 'won')->sum('budget'),
            ];
        }

        return $performance;
    }

    /**
     * Get agent leaderboard
     */
    private function getAgentLeaderboard($companyId, $startDate, $endDate)
    {
        $performance = $this->getAgentPerformanceDetailed($companyId, $startDate, $endDate);
        
        // Sort by conversion rate
        usort($performance, fn($a, $b) => $b['conversion'] <=> $a['conversion']);
        
        return array_slice($performance, 0, 5);
    }

    /**
     * Export data to CSV
     */
    private function exportToCsv($data, $filename)
    {
        $handle = fopen('php://temp', 'w+');
        
        if (!empty($data)) {
            // Add headers
            fputcsv($handle, array_keys($data[0]));
            
            // Add data
            foreach ($data as $row) {
                fputcsv($handle, $row);
            }
        }
        
        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);
        
        return response($content)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Get lead export data
     */
    private function getLeadExportData($companyId, $startDate, $endDate)
    {
        return Lead::where('company_id', $companyId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get()
            ->map(fn($lead) => [
                'Name' => $lead->name,
                'Email' => $lead->email,
                'Phone' => $lead->phone,
                'Status' => $lead->status,
                'Score' => $lead->lead_score,
                'Source' => $lead->source,
                'Budget' => $lead->budget,
                'Location' => $lead->preferred_location,
                'Created' => $lead->created_at->format('Y-m-d'),
            ])
            ->toArray();
    }

    /**
     * Get agent export data
     */
    private function getAgentExportData($companyId, $startDate, $endDate)
    {
        $agents = User::where('company_id', $companyId)->get();
        $data = [];

        foreach ($agents as $agent) {
            $leads = Lead::where('assigned_to', $agent->id)
                ->whereBetween('created_at', [$startDate, $endDate]);
            
            $leadsCount = $leads->count();
            $wonCount = (clone $leads)->where('status', 'won')->count();
            
            $data[] = [
                'Agent Name' => $agent->name,
                'Leads Assigned' => $leadsCount,
                'Deals Won' => $wonCount,
                'Conversion Rate' => $leadsCount > 0 ? round(($wonCount / $leadsCount) * 100, 1) : 0,
                'Visits Scheduled' => Visit::where('user_id', $agent->id)
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->count(),
                'Revenue Generated' => (clone $leads)->where('status', 'won')->sum('budget'),
            ];
        }

        return $data;
    }

    /**
     * Get property export data
     */
    private function getPropertyExportData($companyId, $startDate, $endDate)
    {
        return Property::where('company_id', $companyId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get()
            ->map(fn($property) => [
                'Title' => $property->title,
                'Type' => $property->property_type,
                'Price' => $property->price,
                'Location' => $property->city,
                'Status' => $property->status,
                'Views' => $property->views_count,
                'Created' => $property->created_at->format('Y-m-d'),
            ])
            ->toArray();
    }
}