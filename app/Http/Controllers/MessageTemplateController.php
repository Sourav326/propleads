<?php

namespace App\Http\Controllers;

use App\Models\MessageTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class MessageTemplateController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $templates = MessageTemplate::where('company_id', $user->company_id)
            ->orderBy('category')
            ->orderBy('name')
            ->paginate(15);
        
        return view('templates.index', compact('templates'));
    }

    public function create()
    {
        return view('templates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'nullable|string|max:255',
            'content' => 'required|string',
            'channel' => 'required|in:email,whatsapp,sms',
            'category' => 'nullable|string|max:50',
            'language' => 'required|string|size:2',
        ]);

        $validated['company_id'] = Auth::user()->company_id;
        $validated['created_by'] = Auth::id();
        $validated['slug'] = Str::slug($validated['name']) . '-' . uniqid();
        
        // Extract variables from content
        preg_match_all('/\{\{([^}]+)\}\}/', $validated['content'], $matches);
        $validated['variables'] = array_unique($matches[1] ?? []);
        
        // Generate plain text version
        $validated['plain_text'] = strip_tags($validated['content']);
        
        MessageTemplate::create($validated);

        return redirect()->route('templates.index')
            ->with('success', 'Template created successfully!');
    }

    public function edit(MessageTemplate $template)
    {
        $this->authorize('update', $template);
        
        return view('templates.edit', compact('template'));
    }

    public function update(Request $request, MessageTemplate $template)
    {
        $this->authorize('update', $template);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'nullable|string|max:255',
            'content' => 'required|string',
            'category' => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ]);

        // Extract variables from content
        preg_match_all('/\{\{([^}]+)\}\}/', $validated['content'], $matches);
        $validated['variables'] = array_unique($matches[1] ?? []);
        
        // Generate plain text version
        $validated['plain_text'] = strip_tags($validated['content']);
        
        $template->update($validated);

        return redirect()->route('templates.index')
            ->with('success', 'Template updated successfully!');
    }

    public function destroy(MessageTemplate $template)
    {
        $this->authorize('delete', $template);
        
        $template->delete();

        return redirect()->route('templates.index')
            ->with('success', 'Template deleted successfully!');
    }

    public function preview(Request $request, MessageTemplate $template)
    {
        $data = $request->input('data', []);
        
        $content = $template->parseContent($data);
        
        return response()->json([
            'subject' => $template->subject,
            'content' => $content,
        ]);
    }

    public function duplicate(MessageTemplate $template)
{
    $this->authorize('view', $template);
    
    $newTemplate = $template->replicate();
    $newTemplate->name = $template->name . ' (Copy)';
    $newTemplate->slug = Str::slug($newTemplate->name) . '-' . uniqid();
    $newTemplate->created_by = Auth::id();
    $newTemplate->save();
    
    return response()->json([
        'success' => true,
        'redirect' => route('templates.show', $newTemplate)
    ]);
}
}