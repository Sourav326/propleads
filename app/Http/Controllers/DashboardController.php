<?php

namespace App\Http\Controllers;

use App\Services\LeadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected LeadService $leadService
    ) {}

    public function index(Request $request): View
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user  = Auth::user();
        $stats = $this->leadService->getDashboardStats($user);

        return view('dashboard', compact('stats', 'user'));
    }
}