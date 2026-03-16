<?php

namespace App\Http\Controllers\Analytics;

use App\Http\Controllers\Controller;
use App\Models\CoachingSession;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class CoachingSessionController extends Controller
{
    /**
     * Show form to schedule a coaching session
     */
    /**
 * Show form to schedule a coaching session
 */
public function create(Request $request, $agentId)
{
    $user = Auth::user();
    $companyId = $user->company_id;
    
    $agent = User::where('company_id', $companyId)->findOrFail($agentId);
    
    // Get available time slots for the next 7 days
    $availableSlots = $this->getAvailableSlots($agentId);
    
    // Get recent sessions with this agent
    $recentSessions = CoachingSession::where('agent_id', $agentId)
        ->where('manager_id', $user->id)
        ->orderBy('scheduled_at', 'desc')
        ->limit(5)
        ->get();
    
    return view('analytics.coaching-schedule', compact('agent', 'availableSlots', 'recentSessions'));
}
    /**
     * Store a new coaching session
     */
   /**
 * Store a new coaching session
 */
public function store(Request $request)
{
    $validated = $request->validate([
        'agent_id' => 'required|exists:users,id',
        'title' => 'required|string|max:255',
        'agenda' => 'nullable|string', // Changed from 'description' to 'agenda'
        'scheduled_date' => 'required|date',
        'scheduled_time' => 'required',
        'duration' => 'required|integer|min:15|max:120',
        'location' => 'required|in:online,office,phone',
        'topics' => 'nullable|array',
    ]);

    $user = Auth::user();
    
    // Verify agent belongs to same company
    $agent = User::where('company_id', $user->company_id)
        ->findOrFail($validated['agent_id']);
    
    // Combine date and time
    $scheduledAt = Carbon::parse($validated['scheduled_date'] . ' ' . $validated['scheduled_time']);
    
    // Check if slot is still available
    if (!$this->isSlotAvailable($agent->id, $scheduledAt)) {
        return back()->withErrors(['scheduled_time' => 'This time slot is no longer available'])->withInput();
    }
    
    // Generate meeting link for online sessions
    $meetingLink = null;
    if ($validated['location'] === 'online') {
        $meetingLink = $this->generateMeetingLink();
    }
    
    $session = CoachingSession::create([
        'company_id' => $user->company_id,
        'agent_id' => $agent->id,
        'manager_id' => $user->id,
        'title' => $validated['title'],
        'description' => $validated['agenda'] ?? null, // Map agenda to description
        'agenda' => $validated['agenda'] ?? null,
        'scheduled_at' => $scheduledAt,
        'duration' => $validated['duration'],
        'location' => $validated['location'],
        'meeting_link' => $meetingLink,
        'topics' => $validated['topics'] ?? [],
        'status' => 'scheduled',
    ]);

    // Send email notifications
    $this->sendNotifications($session);

    return redirect()->route('analytics.coaching.show', $session)
    ->with('success', 'Coaching session scheduled successfully!');
}

    /**
     * Show coaching session details
     */
    public function show(CoachingSession $session)
    {
        $this->authorize('view', $session);
        
        $session->load(['agent', 'manager']);
        
        return view('analytics.coaching-session-show', compact('session'));
    }

    /**
     * Show form to reschedule
     */
    public function edit(CoachingSession $session)
    {
        $this->authorize('update', $session);
        
        return view('analytics.coaching-session-edit', compact('session'));
    }

    /**
     * Update coaching session
     */
    public function update(Request $request, CoachingSession $session)
    {
        $this->authorize('update', $session);
        
        $validated = $request->validate([
            'scheduled_date' => 'required|date',
            'scheduled_time' => 'required',
            'duration' => 'required|integer|min:15|max:120',
            'location' => 'required|in:online,office,phone',
            'agenda' => 'nullable|string',
        ]);

        $scheduledAt = Carbon::parse($validated['scheduled_date'] . ' ' . $validated['scheduled_time']);
        
        $session->update([
            'scheduled_at' => $scheduledAt,
            'duration' => $validated['duration'],
            'location' => $validated['location'],
            'agenda' => $validated['agenda'],
            'status' => 'rescheduled',
        ]);

        // Send reschedule notifications
        $this->sendRescheduleNotification($session);

        return redirect()->route('analytics.coaching-sessions.show', $session)
            ->with('success', 'Coaching session rescheduled!');
    }

    /**
     * Cancel coaching session
     */
    public function cancel(Request $request, CoachingSession $session)
    {
        $this->authorize('update', $session);
        
        $request->validate(['reason' => 'nullable|string|max:500']);
        
        $session->cancel($request->reason);
        
        // Send cancellation notification
        $this->sendCancellationNotification($session);

        return redirect()->route('analytics.coaching', ['agent' => $session->agent_id])
            ->with('success', 'Coaching session cancelled.');
    }

    /**
     * Complete coaching session with feedback
     */
    public function complete(Request $request, CoachingSession $session)
    {
        $this->authorize('update', $session);
        
        $validated = $request->validate([
            'feedback' => 'nullable|string',
            'rating' => 'nullable|integer|min:1|max:5',
            'action_items' => 'nullable|array',
        ]);

        $session->update([
            'status' => 'completed',
            'completed_at' => now(),
            'feedback' => $validated['feedback'],
            'rating' => $validated['rating'],
            'action_items' => $validated['action_items'],
        ]);

        return redirect()->back()->with('success', 'Session completed! Feedback recorded.');
    }

    /**
     * Get all coaching sessions
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = CoachingSession::where('company_id', $user->company_id)
            ->with(['agent', 'manager'])
            ->orderBy('scheduled_at', 'desc');
        
        if ($request->filled('agent_id')) {
            $query->where('agent_id', $request->agent_id);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('scheduled_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('scheduled_at', '<=', $request->date_to);
        }
        
        $sessions = $query->paginate(15);
        
        return view('analytics.coaching-sessions', compact('sessions'));
    }

    /**
     * Check if a time slot is available
     */
    private function isSlotAvailable($agentId, $datetime)
    {
        $existing = CoachingSession::where('agent_id', $agentId)
            ->where('status', 'scheduled')
            ->where('scheduled_at', '>=', $datetime->copy()->subMinutes(30))
            ->where('scheduled_at', '<=', $datetime->copy()->addMinutes(30))
            ->exists();
        
        return !$existing;
    }

    /**
     * Get available time slots for the next 7 days
     */
    private function getAvailableSlots($agentId)
    {
        $slots = [];
        $startDate = Carbon::tomorrow();
        
        for ($day = 0; $day < 7; $day++) {
            $date = $startDate->copy()->addDays($day);
            
            // Business hours: 9 AM to 5 PM
            for ($hour = 9; $hour <= 17; $hour++) {
                $time = $date->copy()->setTime($hour, 0);
                
                if ($this->isSlotAvailable($agentId, $time)) {
                    $slots[] = [
                        'datetime' => $time->format('Y-m-d H:i:s'),
                        'display' => $time->format('D, M j - g:i A'),
                        'date' => $time->format('Y-m-d'),
                        'time' => $time->format('H:i'),
                    ];
                }
                
                // Add 30-minute slots
                $time30 = $date->copy()->setTime($hour, 30);
                if ($hour < 17 && $this->isSlotAvailable($agentId, $time30)) {
                    $slots[] = [
                        'datetime' => $time30->format('Y-m-d H:i:s'),
                        'display' => $time30->format('D, M j - g:i A'),
                        'date' => $time30->format('Y-m-d'),
                        'time' => $time30->format('H:i'),
                    ];
                }
            }
        }
        
        return $slots;
    }

    /**
     * Generate a meeting link (simplified - integrate with Zoom/Google Meet)
     */
    private function generateMeetingLink()
    {
        // In production, integrate with Zoom/Google Meet API
        // For now, generate a random Google Meet-like link
        $code = substr(md5(uniqid()), 0, 10);
        return 'https://meet.google.com/' . $code;
    }

    /**
     * Send email notifications
     */
    private function sendNotifications($session)
    {
        // In production, implement actual email sending
        \Log::info('Coaching session scheduled', [
            'agent' => $session->agent->email,
            'manager' => $session->manager->email,
            'time' => $session->scheduled_at->format('Y-m-d H:i:s'),
        ]);
    }

    private function sendRescheduleNotification($session)
    {
        \Log::info('Coaching session rescheduled', [
            'agent' => $session->agent->email,
            'new_time' => $session->scheduled_at->format('Y-m-d H:i:s'),
        ]);
    }

    private function sendCancellationNotification($session)
    {
        \Log::info('Coaching session cancelled', [
            'agent' => $session->agent->email,
        ]);
    }
}