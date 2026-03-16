<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\Message;
use App\Services\LeadService;
use App\Services\LeadScoringService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected LeadService $leadService,
        protected LeadScoringService $leadScoringService
    ) {}

    public function index(Request $request): View
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $stats = $this->leadService->getDashboardStats($user);
        
        // Get leads for scoring widget using the service
        $leads = $this->leadService->getDashboardLeads($user);
        
        // Calculate score distribution in controller - FIXED VERSION
        $scoreDistribution = [
            'hot' => $leads->where('lead_score', '>=', 80)->count(),
            'warm' => $leads->whereBetween('lead_score', [60, 79])->count(),
            'cold' => $leads->whereBetween('lead_score', [40, 59])->count(),
            'qualified' => $leads->whereBetween('lead_score', [20, 39])->count(),
            // FIXED: Use filter instead of orWhereNull on Collection
            'new' => $leads->filter(function($lead) {
                return $lead->lead_score < 20 || is_null($lead->lead_score);
            })->count(),
            'total' => $leads->count(),
        ];
        
        // Get recent leads for activity feed
        $recentLeads = $this->leadService->getLeads($user, ['limit' => 5]);
        
        // Get upcoming visits
        $upcomingVisits = Visit::where('company_id', $user->company_id)
            ->with(['lead', 'property'])
            ->where('scheduled_at', '>', now())
            ->whereIn('status', ['scheduled', 'rescheduled'])
            ->orderBy('scheduled_at')
            ->limit(5)
            ->get();
        
        // Get recent messages
        $recentMessages = Message::where('company_id', $user->company_id)
            ->with(['lead'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'stats', 
            'user', 
            'recentLeads', 
            'upcomingVisits', 
            'recentMessages',
            'scoreDistribution'
        ));
    }
}