<?php

namespace App\Http\Controllers;

use App\Models\CampaignSegment;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CampaignSegmentController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $segments = CampaignSegment::where('company_id', $user->company_id)
            ->orderBy('name')
            ->paginate(15);
        
        return view('segments.index', compact('segments'));
    }

    public function create()
    {
        return view('segments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'rules' => 'required|array',
            'is_dynamic' => 'boolean',
        ]);

        $validated['company_id'] = Auth::user()->company_id;
        $validated['slug'] = Str::slug($validated['name']) . '-' . uniqid();
        
        $segment = CampaignSegment::create($validated);
        
        // Calculate initial lead count
        $segment->updateLeadCount();

        return redirect()->route('segments.index')
            ->with('success', 'Segment created successfully!');
    }

    public function show(CampaignSegment $segment)
    {
        $this->authorize('view', $segment);
        
        $leads = $segment->getLeads();
        
        return view('segments.show', compact('segment', 'leads'));
    }

    public function edit(CampaignSegment $segment)
    {
        $this->authorize('update', $segment);
        
        return view('segments.edit', compact('segment'));
    }

    public function update(Request $request, CampaignSegment $segment)
    {
        $this->authorize('update', $segment);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'rules' => 'required|array',
            'is_dynamic' => 'boolean',
        ]);

        $segment->update($validated);
        
        // Update lead count
        $segment->updateLeadCount();

        return redirect()->route('segments.index')
            ->with('success', 'Segment updated successfully!');
    }

    public function destroy(CampaignSegment $segment)
    {
        $this->authorize('delete', $segment);
        
        $segment->delete();

        return redirect()->route('segments.index')
            ->with('success', 'Segment deleted successfully!');
    }

    public function calculate(CampaignSegment $segment)
    {
        $this->authorize('update', $segment);
        
        $count = $segment->updateLeadCount();
        
        return redirect()->back()
            ->with('success', "Segment recalculated! {$count} leads found.");
    }

    public function preview(Request $request)
    {
        $rules = $request->input('rules', []);
        $companyId = Auth::user()->company_id;
        
        $query = Lead::where('company_id', $companyId);
        
        // Apply rules temporarily
        foreach ($rules as $rule) {
            $this->applyPreviewRule($query, $rule);
        }
        
        $count = $query->count();
        $leads = $query->limit(10)->get(['name', 'email', 'lead_score']);
        
        return response()->json([
            'count' => $count,
            'sample' => $leads,
        ]);
    }

    protected function applyPreviewRule($query, $rule)
    {
        // Similar to applyRule in CampaignSegment model
        // Copy the same logic here
    }
}