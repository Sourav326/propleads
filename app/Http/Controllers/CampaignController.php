<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\MessageTemplate;
use App\Models\CampaignSegment;
use App\Services\CampaignService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CampaignController extends Controller
{
    protected $campaignService;

    public function __construct(CampaignService $campaignService)
    {
        $this->campaignService = $campaignService;
    }

    /**
     * Display a listing of campaigns
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = Campaign::where('company_id', $user->company_id)
            ->with(['creator'])
            ->orderBy('created_at', 'desc');
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        $campaigns = $query->paginate(15);
        
        // Get stats
        $stats = [
            'total' => Campaign::where('company_id', $user->company_id)->count(),
            'active' => Campaign::where('company_id', $user->company_id)
                ->whereIn('status', ['scheduled', 'sending'])
                ->count(),
            'completed' => Campaign::where('company_id', $user->company_id)
                ->where('status', 'completed')
                ->count(),
            'total_sent' => Campaign::where('company_id', $user->company_id)
                ->sum('sent_count'),
        ];
        
        return view('campaigns.index', compact('campaigns', 'stats'));
    }

    /**
     * Show form to create new campaign
     */
    public function create()
    {
        $user = Auth::user();
        
        $templates = MessageTemplate::where('company_id', $user->company_id)
            ->where('is_active', true)
            ->get();
            
        $segments = CampaignSegment::where('company_id', $user->company_id)->get();
        
        return view('campaigns.create', compact('templates', 'segments'));
    }

    /**
     * Store a newly created campaign
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'nullable|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:broadcast,drip,autoresponder',
            'channel' => 'required|in:email,whatsapp,sms',
            'filters' => 'nullable|array',
            'scheduled_at' => 'nullable|date',
            'template_id' => 'nullable|exists:message_templates,id',
            'segment_id' => 'nullable|exists:campaign_segments,id',
        ]);

        $validated['company_id'] = Auth::user()->company_id;
        $validated['created_by'] = Auth::id();
        $validated['status'] = 'draft';
        
        // If using a template, load its content
        if ($request->filled('template_id')) {
            $template = MessageTemplate::find($request->template_id);
            $validated['content'] = $template->content;
            if (empty($validated['subject']) && $template->subject) {
                $validated['subject'] = $template->subject;
            }
        }
        
        // If using a segment, load its filters
        if ($request->filled('segment_id')) {
            $segment = CampaignSegment::find($request->segment_id);
            $validated['filters'] = $segment->rules;
        }
        
        $campaign = Campaign::create($validated);
        
        // Calculate recipients if filters are set
        if ($campaign->filters) {
            $this->campaignService->prepareCampaign($campaign);
        }
        
        return redirect()->route('campaigns.show', $campaign)
            ->with('success', 'Campaign created successfully!');
    }

    /**
     * Display the specified campaign
     */
    public function show(Campaign $campaign)
    {
        $this->authorize('view', $campaign);
        
        $campaign->load(['messages.lead', 'creator']);
        
        $stats = $this->campaignService->getStats($campaign);
        
        $recentMessages = $campaign->messages()
            ->with(['lead'])
            ->latest()
            ->limit(10)
            ->get();
        
        return view('campaigns.show', compact('campaign', 'stats', 'recentMessages'));
    }

    /**
     * Show form to edit campaign
     */
    public function edit(Campaign $campaign)
    {
        $this->authorize('update', $campaign);
        
        $templates = MessageTemplate::where('company_id', Auth::user()->company_id)
            ->where('is_active', true)
            ->get();
            
        $segments = CampaignSegment::where('company_id', Auth::user()->company_id)->get();
        
        return view('campaigns.edit', compact('campaign', 'templates', 'segments'));
    }

    /**
     * Update the specified campaign
     */
    public function update(Request $request, Campaign $campaign)
    {
        $this->authorize('update', $campaign);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'nullable|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:broadcast,drip,autoresponder',
            'channel' => 'required|in:email,whatsapp,sms',
            'filters' => 'nullable|array',
            'scheduled_at' => 'nullable|date',
        ]);

        $campaign->update($validated);
        
        // Recalculate recipients if filters changed
        if ($campaign->wasChanged('filters')) {
            $this->campaignService->prepareCampaign($campaign);
        }
        
        return redirect()->route('campaigns.show', $campaign)
            ->with('success', 'Campaign updated successfully!');
    }

    /**
     * Delete campaign
     */
    public function destroy(Campaign $campaign)
    {
        $this->authorize('delete', $campaign);
        
        $campaign->delete();
        
        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign deleted successfully!');
    }

    /**
     * Prepare campaign (calculate recipients)
     */
    public function prepare(Campaign $campaign)
    {
        $this->authorize('update', $campaign);
        
        $count = $this->campaignService->prepareCampaign($campaign);
        
        return redirect()->back()
            ->with('success', "Campaign prepared! {$count} recipients found.");
    }

    /**
     * Send campaign
     */
    public function send(Campaign $campaign)
    {
        $this->authorize('update', $campaign);
        
        if ($campaign->total_recipients === 0) {
            return redirect()->back()
                ->with('error', 'Cannot send campaign with 0 recipients.');
        }
        
        // For broadcast campaigns, send immediately
        if ($campaign->type === 'broadcast') {
            $this->campaignService->sendCampaign($campaign);
            return redirect()->back()
                ->with('success', 'Campaign started successfully!');
        }
        
        // For scheduled campaigns, just update status
        $campaign->update(['status' => 'scheduled']);
        
        return redirect()->back()
            ->with('success', 'Campaign scheduled successfully!');
    }

    /**
     * Pause campaign
     */
    public function pause(Campaign $campaign)
    {
        $this->authorize('update', $campaign);
        
        $campaign->pause();
        
        return redirect()->back()
            ->with('success', 'Campaign paused.');
    }

    /**
     * Cancel campaign
     */
    public function cancel(Campaign $campaign)
    {
        $this->authorize('update', $campaign);
        
        $campaign->cancel();
        
        return redirect()->back()
            ->with('success', 'Campaign cancelled.');
    }

    /**
     * Duplicate campaign
     */
    public function duplicate(Campaign $campaign)
    {
        $this->authorize('view', $campaign);
        
        $newCampaign = $campaign->replicate();
        $newCampaign->name = $campaign->name . ' (Copy)';
        $newCampaign->status = 'draft';
        $newCampaign->started_at = null;
        $newCampaign->completed_at = null;
        $newCampaign->sent_count = 0;
        $newCampaign->failed_count = 0;
        $newCampaign->open_count = 0;
        $newCampaign->click_count = 0;
        $newCampaign->save();
        
        return redirect()->route('campaigns.edit', $newCampaign)
            ->with('success', 'Campaign duplicated successfully!');
    }

    /**
     * Export campaign results
     */
    public function export(Campaign $campaign)
    {
        $this->authorize('view', $campaign);
        
        $messages = $campaign->messages()
            ->with(['lead'])
            ->get()
            ->map(function ($message) {
                return [
                    'Lead Name' => $message->lead->name,
                    'Lead Email' => $message->lead->email,
                    'Lead Phone' => $message->lead->phone,
                    'Status' => $message->status,
                    'Sent At' => $message->sent_at?->format('Y-m-d H:i:s'),
                    'Opened At' => $message->opened_at?->format('Y-m-d H:i:s'),
                    'Clicked At' => $message->clicked_at?->format('Y-m-d H:i:s'),
                    'Error' => $message->error,
                ];
            });
        
        // Generate CSV download
        $filename = "campaign_{$campaign->id}_results.csv";
        $handle = fopen('php://temp', 'w+');
        
        // Add headers
        fputcsv($handle, array_keys($messages->first() ?? []));
        
        // Add data
        foreach ($messages as $row) {
            fputcsv($handle, $row);
        }
        
        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);
        
        return response($content)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }
}