<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Message;
use App\Services\LeadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Services\LeadScoringService;

class LeadController extends Controller
{
    public function __construct(
        protected LeadService $leadService
    ) {}

    public function index(Request $request): View
    {
        if (!Auth::check()) return redirect()->route('login');

        $user    = Auth::user();
        $filters = $request->only(['search', 'status', 'assigned_to']);
        $leads   = $this->leadService->getLeads($user, $filters);
        $agents  = $this->leadService->getAgents($user);
        $statuses = Lead::getStatuses();

        return view('leads.index', compact('leads', 'agents', 'statuses', 'filters'));
    }

    public function create(): View
    {
        if (!Auth::check()) return redirect()->route('login');

        $user     = Auth::user();
        $agents   = $this->leadService->getAgents($user);
        $statuses = Lead::getStatuses();

        return view('leads.create', compact('agents', 'statuses'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (!Auth::check()) return redirect()->route('login');

        $validated = $request->validate([
            'name'               => ['required', 'string', 'max:255'],
            'email'              => ['nullable', 'email', 'max:255'],
            'phone'              => ['nullable', 'string', 'max:50'],
            'status'             => ['required', 'in:' . implode(',', array_keys(Lead::getStatuses()))],
            'budget'             => ['nullable', 'numeric', 'min:0'],
            'preferred_location' => ['nullable', 'string', 'max:255'],
            'source'             => ['nullable', 'string', 'max:100'],
            'notes'              => ['nullable', 'string'],
            'assigned_to'        => ['nullable', 'exists:users,id'],
        ]);

        $this->leadService->createLead(Auth::user(), $validated);

        return redirect()->route('leads.index')->with('success', 'Lead created successfully!');
    }

    public function show(Lead $lead): View
    {
        if (!Auth::check()) return redirect()->route('login');

        $lead = $this->leadService->getLead($lead->id, Auth::user());
        abort_if(!$lead, 404);

        return view('leads.show', compact('lead'));
    }

    public function edit(Lead $lead): View
    {
        if (!Auth::check()) return redirect()->route('login');

        $user       = Auth::user();
        $leadRecord = $this->leadService->getLead($lead->id, $user);
        abort_if(!$leadRecord, 404);

        $agents   = $this->leadService->getAgents($user);
        $statuses = Lead::getStatuses();

        return view('leads.edit', ['lead' => $leadRecord, 'agents' => $agents, 'statuses' => $statuses]);
    }

    public function update(Request $request, Lead $lead): RedirectResponse
    {
        if (!Auth::check()) return redirect()->route('login');

        $validated = $request->validate([
            'name'               => ['required', 'string', 'max:255'],
            'email'              => ['nullable', 'email', 'max:255'],
            'phone'              => ['nullable', 'string', 'max:50'],
            'status'             => ['required', 'in:' . implode(',', array_keys(Lead::getStatuses()))],
            'budget'             => ['nullable', 'numeric', 'min:0'],
            'preferred_location' => ['nullable', 'string', 'max:255'],
            'source'             => ['nullable', 'string', 'max:100'],
            'notes'              => ['nullable', 'string'],
            'assigned_to'        => ['nullable', 'exists:users,id'],
        ]);

        $this->leadService->updateLead($lead, Auth::user(), $validated);

        return redirect()->route('leads.index')->with('success', 'Lead updated successfully!');
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        if (!Auth::check()) return redirect()->route('login');

        $this->leadService->deleteLead($lead, Auth::user());

        return redirect()->route('leads.index')->with('success', 'Lead deleted successfully!');
    }

    public function conversation($id)
    {
        $lead = Lead::findOrFail($id);

        $messages = Message::where('lead_id', $id)->latest()->get();

        return view('leads.conversation', compact('lead','messages'));
    }

    public function score(Lead $lead, LeadScoringService $scoringService)
    {
        $oldScore = $lead->lead_score;
        $newScore = $scoringService->calculateLeadScore($lead);
        
        return response()->json([
            'success' => true,
            'old_score' => $oldScore,
            'new_score' => $newScore,
            'breakdown' => $scoringService->getScoreBreakdown($lead),
        ]);
    }

    public function scoreAll(LeadScoringService $scoringService)
    {
        $user = Auth::user();
        $results = $scoringService->calculateAllScoresForCompany($user->company_id);
        
        return response()->json([
            'success' => true,
            'processed' => count($results),
            'results' => $results,
        ]);
    }
}