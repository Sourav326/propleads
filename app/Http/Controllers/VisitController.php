<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\Lead;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class VisitController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = Visit::with(['lead', 'property', 'agent'])
            ->where('company_id', $user->company_id);
        
        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('date')) {
            $query->whereDate('scheduled_at', $request->date);
        }
        
        if ($request->filled('agent_id')) {
            $query->where('user_id', $request->agent_id);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('scheduled_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('scheduled_at', '<=', $request->date_to);
        }
        
        $visits = $query->orderBy('scheduled_at', 'desc')
            ->paginate(15);
        
        // Get stats for dashboard
        $stats = $this->getStats($user->company_id);
        
        // Get agents for filter dropdown
        $agents = User::where('company_id', $user->company_id)
            ->role(['agent', 'owner'])
            ->get();
        
        // Get upcoming visits for calendar
        $upcomingVisits = Visit::with(['lead', 'property'])
            ->where('company_id', $user->company_id)
            ->where('scheduled_at', '>', now())
            ->whereIn('status', ['scheduled', 'rescheduled'])
            ->orderBy('scheduled_at')
            ->limit(10)
            ->get();
        
        // Get today's visits
        $todayVisits = Visit::with(['lead', 'property', 'agent'])
            ->where('company_id', $user->company_id)
            ->whereDate('scheduled_at', today())
            ->orderBy('scheduled_at')
            ->get();
        
        return view('visits.index', compact('visits', 'stats', 'agents', 'upcomingVisits', 'todayVisits'));
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        
        // Get leads that are qualified or in progress
        $leads = Lead::where('company_id', $user->company_id)
            ->whereIn('status', ['qualified', 'proposal', 'negotiation', 'new', 'contacted'])
            ->orderBy('name')
            ->get();
        
        // Get available properties
        $properties = Property::where('company_id', $user->company_id)
            ->where('status', 'available')
            ->orderBy('title')
            ->get();
        
        // Get agents
        $agents = User::where('company_id', $user->company_id)
            ->role(['agent', 'owner'])
            ->orderBy('name')
            ->get();
        
        // Pre-select lead if provided
        $selectedLead = null;
        if ($request->filled('lead_id')) {
            $selectedLead = Lead::find($request->lead_id);
        }
        
        // Pre-select property if provided
        $selectedProperty = null;
        if ($request->filled('property_id')) {
            $selectedProperty = Property::find($request->property_id);
        }
        
        return view('visits.create', compact('leads', 'properties', 'agents', 'selectedLead', 'selectedProperty'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'property_id' => 'nullable|exists:properties,id',
            'user_id' => 'nullable|exists:users,id',
            'scheduled_date' => 'required|date',
            'scheduled_time' => 'required',
            'visit_type' => 'required|in:in_person,virtual',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Combine date and time
        $scheduledAt = Carbon::parse($validated['scheduled_date'] . ' ' . $validated['scheduled_time']);
        
        // Validate it's not in the past
        if ($scheduledAt->isPast()) {
            return back()->withErrors(['scheduled_time' => 'Scheduled time must be in the future'])->withInput();
        }

        $visit = Visit::create([
            'company_id' => Auth::user()->company_id,
            'lead_id' => $validated['lead_id'],
            'property_id' => $validated['property_id'],
            'user_id' => $validated['user_id'] ?? Auth::id(),
            'scheduled_at' => $scheduledAt,
            'visit_type' => $validated['visit_type'],
            'notes' => $validated['notes'],
            'status' => 'scheduled',
        ]);

        // Generate meeting link for virtual visits
        if ($validated['visit_type'] === 'virtual') {
            $visit->generateMeetingLink();
        }

        // Update lead status
        $lead = Lead::find($validated['lead_id']);
        if ($lead->status === 'new' || $lead->status === 'contacted') {
            $lead->update(['status' => 'qualified']);
        }

        return redirect()->route('visits.show', $visit)
            ->with('success', 'Visit scheduled successfully!');
    }

    public function show(Visit $visit)
    {
        // Check if visit belongs to user's company
        if ($visit->company_id !== Auth::user()->company_id) {
            abort(403);
        }
        
        $visit->load(['lead', 'property', 'agent']);
        
        return view('visits.show', compact('visit'));
    }

    public function edit(Visit $visit)
    {
        // Check if visit belongs to user's company
        if ($visit->company_id !== Auth::user()->company_id) {
            abort(403);
        }
        
        $user = Auth::user();
        
        $leads = Lead::where('company_id', $user->company_id)->orderBy('name')->get();
        $properties = Property::where('company_id', $user->company_id)->orderBy('title')->get();
        $agents = User::where('company_id', $user->company_id)->role(['agent', 'owner'])->orderBy('name')->get();
        
        return view('visits.edit', compact('visit', 'leads', 'properties', 'agents'));
    }

    public function update(Request $request, Visit $visit)
    {
        // Check if visit belongs to user's company
        if ($visit->company_id !== Auth::user()->company_id) {
            abort(403);
        }
        
        $validated = $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'property_id' => 'nullable|exists:properties,id',
            'user_id' => 'nullable|exists:users,id',
            'scheduled_date' => 'required|date',
            'scheduled_time' => 'required',
            'visit_type' => 'required|in:in_person,virtual',
            'status' => 'required|in:scheduled,completed,cancelled,rescheduled',
            'notes' => 'nullable|string|max:1000',
            'feedback' => 'nullable|string|max:1000',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);

        $scheduledAt = Carbon::parse($validated['scheduled_date'] . ' ' . $validated['scheduled_time']);
        
        $visit->update([
            'lead_id' => $validated['lead_id'],
            'property_id' => $validated['property_id'],
            'user_id' => $validated['user_id'],
            'scheduled_at' => $scheduledAt,
            'visit_type' => $validated['visit_type'],
            'status' => $validated['status'],
            'notes' => $validated['notes'],
            'feedback' => $validated['feedback'],
            'rating' => $validated['rating'],
        ]);

        // Reset reminders if rescheduled
        if ($validated['status'] === 'rescheduled') {
            $visit->update([
                'reminded_at' => null,
                'reminder_sent_24h' => false,
                'reminder_sent_2h' => false,
            ]);
        }

        return redirect()->route('visits.show', $visit)
            ->with('success', 'Visit updated successfully!');
    }

    public function destroy(Visit $visit)
    {
        // Check if visit belongs to user's company
        if ($visit->company_id !== Auth::user()->company_id) {
            abort(403);
        }
        
        $visit->delete();

        return redirect()->route('visits.index')
            ->with('success', 'Visit deleted successfully!');
    }

    // API Methods for AJAX calls
    public function checkIn(Visit $visit)
    {
        if ($visit->company_id !== Auth::user()->company_id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $visit->checkIn();
        
        return response()->json(['success' => true, 'message' => 'Checked in successfully']);
    }

    public function checkOut(Request $request, Visit $visit)
    {
        if ($visit->company_id !== Auth::user()->company_id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $visit->checkOut();
        
        return response()->json(['success' => true, 'message' => 'Checked out successfully']);
    }

    public function cancel(Request $request, Visit $visit)
    {
        if ($visit->company_id !== Auth::user()->company_id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $request->validate(['reason' => 'nullable|string|max:500']);
        
        $visit->cancel($request->reason);
        
        return response()->json(['success' => true, 'message' => 'Visit cancelled successfully']);
    }

    public function reschedule(Request $request, Visit $visit)
    {
        if ($visit->company_id !== Auth::user()->company_id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $request->validate([
            'new_date' => 'required|date',
            'new_time' => 'required',
        ]);
        
        $newDateTime = Carbon::parse($request->new_date . ' ' . $request->new_time);
        
        $visit->reschedule($newDateTime);
        
        return response()->json(['success' => true, 'message' => 'Visit rescheduled successfully']);
    }

    public function submitFeedback(Request $request, Visit $visit)
    {
        if ($visit->company_id !== Auth::user()->company_id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:1000',
        ]);
        
        $visit->update([
            'rating' => $request->rating,
            'feedback' => $request->feedback,
        ]);
        
        // Update lead score based on feedback
        $visit->lead->increment('lead_score', 10);
        
        return response()->json(['success' => true, 'message' => 'Feedback submitted successfully']);
    }

    public function getAvailableSlots(Request $request)
{
    $request->validate([
        'date' => 'required|date',
        'agent_id' => 'nullable|exists:users,id',
        'property_id' => 'nullable|exists:properties,id', // Added property validation
    ]);
    
    $date = Carbon::parse($request->date);
    $agentId = $request->agent_id;
    $propertyId = $request->property_id;
    
    // Get existing visits for this date
    $query = Visit::whereDate('scheduled_at', $date)
        ->whereIn('status', ['scheduled', 'rescheduled']);
    
    if ($agentId) {
        $query->where('user_id', $agentId);
    }
    
    // If property is selected, also check property availability
    if ($propertyId) {
        $query->where('property_id', $propertyId);
    }
    
    $bookedVisits = $query->get(['scheduled_at', 'id', 'lead_id', 'property_id']);
    
    // Generate available time slots (9 AM to 6 PM, every 30 minutes)
    $slots = [];
    $start = Carbon::parse($date->format('Y-m-d') . ' 09:00:00');
    $end = Carbon::parse($date->format('Y-m-d') . ' 18:00:00');
    
    while ($start <= $end) {
        // Check if this time is in the past
        if ($start->isPast()) {
            $start->addMinutes(30);
            continue;
        }
        
        // Check if this time slot is booked
        $isBooked = $bookedVisits->contains(function ($visit) use ($start) {
            return $visit->scheduled_at->format('H:i') === $start->format('H:i');
        });
        
        $slots[] = [
            'time' => $start->format('H:i'),
            'display' => $start->format('g:i A'),
            'available' => !$isBooked,
            'booked' => $isBooked,
        ];
        
        $start->addMinutes(30);
    }
    
    return response()->json([
        'success' => true,
        'slots' => $slots,
        'date' => $date->format('Y-m-d'),
        'total_slots' => count($slots),
        'available_slots' => collect($slots)->where('available', true)->count()
    ]);
}

    private function getStats($companyId)
    {
        $today = now()->startOfDay();
        $weekStart = now()->startOfWeek();
        $monthStart = now()->startOfMonth();
        
        return [
            'today' => Visit::where('company_id', $companyId)
                ->whereDate('scheduled_at', today())
                ->count(),
            
            'upcoming' => Visit::where('company_id', $companyId)
                ->where('scheduled_at', '>', now())
                ->whereIn('status', ['scheduled', 'rescheduled'])
                ->count(),
            
            'completed' => Visit::where('company_id', $companyId)
                ->where('status', 'completed')
                ->whereMonth('scheduled_at', now()->month)
                ->count(),
            
            'cancelled' => Visit::where('company_id', $companyId)
                ->where('status', 'cancelled')
                ->whereMonth('scheduled_at', now()->month)
                ->count(),
            
            'no_shows' => Visit::where('company_id', $companyId)
                ->where('status', 'no_show')
                ->whereMonth('scheduled_at', now()->month)
                ->count(),
            
            'conversion_rate' => $this->calculateConversionRate($companyId),
            
            'average_rating' => Visit::where('company_id', $companyId)
                ->whereNotNull('rating')
                ->avg('rating'),
        ];
    }

    private function calculateConversionRate($companyId)
    {
        $completedVisits = Visit::where('company_id', $companyId)
            ->where('status', 'completed')
            ->count();
        
        $convertedLeads = Lead::where('company_id', $companyId)
            ->where('status', 'won')
            ->whereHas('visits', function($q) {
                $q->where('status', 'completed');
            })
            ->count();
        
        if ($completedVisits === 0) {
            return 0;
        }
        
        return round(($convertedLeads / $completedVisits) * 100);
    }
}