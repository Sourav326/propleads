<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MessageController extends Controller
{
    public function send(Request $request, Lead $lead)
    {
        $request->validate([
            'message' => 'nullable|string|max:1000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,gif,pdf,doc,docx,txt,xls,xlsx|max:10240',
            'message_type' => 'required|in:text,image,document',
            'caption' => 'nullable|string|max:255'
        ]);

        $messageData = [
            'company_id' => auth()->user()->company_id,
            'lead_id' => $lead->id,
            'direction' => 'outgoing',
            'message_type' => $request->message_type,
            'user_id' => auth()->id(), // Add user_id to track who sent the message
        ];

        // Handle message text
        if ($request->filled('message')) {
            $messageData['message'] = $request->message;
        } elseif ($request->hasFile('attachment')) {
            $messageData['message'] = $request->caption ?? 'Sent an attachment';
        } else {
            return redirect()->back()->withErrors(['message' => 'Either message or attachment is required.']);
        }

        // Handle file upload
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('messages/' . $lead->id, 'public');
            $messageData['media_url'] = $path;
            
            if (str_starts_with($file->getMimeType(), 'image/')) {
                $messageData['message_type'] = 'image';
            }
        }

        Message::create($messageData);

        return redirect()->back()->with('success', 'Message sent successfully!');
    }

    public function update(Request $request, Message $message)
    {
        // Check if user owns this message
        if ($message->user_id !== auth()->id()) {
            return redirect()->back()->with('error', 'You can only edit your own messages.');
        }

        // Check if message is outgoing
        if ($message->direction !== 'outgoing') {
            return redirect()->back()->with('error', 'You can only edit outgoing messages.');
        }

        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $message->update([
            'message' => $request->message,
            'is_edited' => true, // Add this column to migration
        ]);

        return redirect()->back()->with('success', 'Message updated successfully!');
    }

    public function destroy(Message $message)
    {
        // Check if user owns this message
        if ($message->user_id !== auth()->id()) {
            return redirect()->back()->with('error', 'You can only delete your own messages.');
        }

        // Check if message is outgoing
        if ($message->direction !== 'outgoing') {
            return redirect()->back()->with('error', 'You can only delete outgoing messages.');
        }

        // Delete file if exists
        if ($message->media_url && Storage::disk('public')->exists($message->media_url)) {
            Storage::disk('public')->delete($message->media_url);
        }

        $message->delete();

        return redirect()->back()->with('success', 'Message deleted successfully!');
    }
}