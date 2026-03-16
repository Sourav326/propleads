<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebhookController extends Controller
{
    /**
     * Handle incoming webhook
     */
    public function handle(Request $request)
    {
        // Handle the webhook
        return response()->json(['status' => 'ok']);
    }

    /**
     * Verify webhook (for GET requests)
     */
    public function verify(Request $request)
    {
        // Handle verification
        return response()->json(['status' => 'verified']);
    }
}