<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class UnsubscribeController extends Controller
{
    public function unsubscribe(Lead $lead)
    {
        // Mark lead as unsubscribed
        $lead->update([
            'email_opted_out' => true,
            'tags' => array_merge($lead->tags ?? [], ['unsubscribed'])
        ]);
        
        return view('emails.unsubscribed', compact('lead'));
    }
    
    public function preferences(Lead $lead)
    {
        return view('emails.preferences', compact('lead'));
    }
    
    public function updatePreferences(Request $request, Lead $lead)
    {
        // Update lead preferences
        $lead->update($request->only(['email_frequency', 'property_types']));
        
        return redirect()->back()->with('success', 'Preferences updated');
    }
}