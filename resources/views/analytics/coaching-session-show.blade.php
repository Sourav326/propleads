@extends('layouts.app')

@section('title', 'Coaching Session')
@section('page-title', 'Coaching Session Details')

@section('content')
<div class="py-4 max-w-5xl mx-auto">

    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('analytics.coaching') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition">
            <i class="fas fa-arrow-left mr-2"></i> Back to Coaching
        </a>
        <div class="flex gap-3">
            @if($session->status == 'scheduled')
                <a href="{{ route('analytics.coaching-sessions.edit', $session) }}" class="px-4 py-2 bg-yellow-600 text-white rounded-xl text-sm hover:bg-yellow-700 transition">
                    <i class="fas fa-calendar-alt mr-2"></i> Reschedule
                </a>
                <form action="{{ route('analytics.coaching-sessions.cancel', $session) }}" method="POST" class="inline"
                      onsubmit="return confirm('Cancel this coaching session?')">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-xl text-sm hover:bg-red-700 transition">
                        <i class="fas fa-times-circle mr-2"></i> Cancel
                    </button>
                </form>
            @endif
            @if($session->status == 'scheduled' && !$session->is_past)
                <button onclick="completeSession()" class="px-4 py-2 bg-green-600 text-white rounded-xl text-sm hover:bg-green-700 transition">
                    <i class="fas fa-check-circle mr-2"></i> Mark Complete
                </button>
            @endif
        </div>
    </div>

    <!-- Session Header -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $session->title }}</h2>
                <p class="text-gray-500 mt-1">with {{ $session->agent->name }}</p>
            </div>
            <span class="px-4 py-2 rounded-full text-sm font-medium {{ $session->status_color }}">
                {{ ucfirst($session->status) }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Session Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- When & Where -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">When & Where</h3>
                <div class="space-y-3">
                    <div class="flex items-start">
                        <i class="fas fa-calendar text-indigo-500 mt-0.5 mr-3 w-5"></i>
                        <div>
                            <p class="text-sm font-medium text-gray-700">Date & Time</p>
                            <p class="text-gray-600">{{ $session->formatted_time }} ({{ $session->duration }} minutes)</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-map-marker-alt text-indigo-500 mt-0.5 mr-3 w-5"></i>
                        <div>
                            <p class="text-sm font-medium text-gray-700">Location</p>
                            <p class="text-gray-600 capitalize">{{ $session->location }}</p>
                            @if($session->meeting_link)
                                <a href="{{ $session->meeting_link }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 text-sm mt-1 inline-block">
                                    <i class="fas fa-video mr-1"></i> Join Meeting
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Agenda -->
            @if($session->agenda)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Agenda</h3>
                <p class="text-gray-600 whitespace-pre-line">{{ $session->agenda }}</p>
            </div>
            @endif

            <!-- Topics -->
            @if($session->topics && count($session->topics) > 0)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Topics to Cover</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($session->topics as $topic)
                        <span class="px-3 py-1 bg-indigo-50 text-indigo-700 rounded-full text-sm">
                            {{ str_replace('_', ' ', ucfirst($topic)) }}
                        </span>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Feedback (if completed) -->
            @if($session->status == 'completed' && $session->feedback)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Feedback & Notes</h3>
                <p class="text-gray-600 mb-3">{{ $session->feedback }}</p>
                @if($session->rating)
                    <div class="flex items-center">
                        <span class="text-sm text-gray-500 mr-2">Rating:</span>
                        <div class="flex">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $session->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                            @endfor
                        </div>
                    </div>
                @endif
            </div>
            @endif
        </div>

        <!-- Right Column - Participants & Actions -->
        <div class="space-y-6">
            <!-- Participants -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Participants</h3>
                
                <!-- Agent -->
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center mr-3">
                        <span class="text-indigo-600 font-bold text-sm">{{ substr($session->agent->name, 0, 1) }}</span>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $session->agent->name }}</p>
                        <p class="text-xs text-gray-500">Agent</p>
                    </div>
                </div>
                
                <!-- Manager -->
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                        <span class="text-purple-600 font-bold text-sm">{{ substr($session->manager->name, 0, 1) }}</span>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $session->manager->name }}</p>
                        <p class="text-xs text-gray-500">Manager (You)</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Quick Actions</h3>
                <div class="space-y-2">
                    <button class="w-full flex items-center px-4 py-2 bg-gray-50 text-gray-700 rounded-xl hover:bg-gray-100 transition">
                        <i class="fas fa-sticky-note text-indigo-500 mr-3"></i>
                        <span>Add Notes</span>
                    </button>
                    <button class="w-full flex items-center px-4 py-2 bg-gray-50 text-gray-700 rounded-xl hover:bg-gray-100 transition">
                        <i class="fas fa-envelope text-indigo-500 mr-3"></i>
                        <span>Send Reminder</span>
                    </button>
                    <button class="w-full flex items-center px-4 py-2 bg-gray-50 text-gray-700 rounded-xl hover:bg-gray-100 transition">
                        <i class="fas fa-download text-indigo-500 mr-3"></i>
                        <span>Export Notes</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Complete Session Modal -->
<div id="completeModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75" onclick="closeCompleteModal()"></div>
        <div class="relative bg-white rounded-2xl max-w-lg w-full p-6">
            <h3 class="text-lg font-semibold mb-4">Complete Coaching Session</h3>
            <form action="{{ route('analytics.coaching-sessions.complete', $session) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Feedback / Notes</label>
                    <textarea name="feedback" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg" placeholder="What was discussed? Any action items?"></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                    <div class="flex space-x-2">
                        @for($i = 1; $i <= 5; $i++)
                        <label class="flex items-center">
                            <input type="radio" name="rating" value="{{ $i }}" class="w-4 h-4 text-yellow-400">
                            <span class="ml-1">{{ $i }}</span>
                        </label>
                        @endfor
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Action Items</label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" name="action_items[]" value="response_time" class="w-4 h-4 text-indigo-600">
                            <span class="ml-2 text-sm">Improve response time</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="action_items[]" value="follow_up" class="w-4 h-4 text-indigo-600">
                            <span class="ml-2 text-sm">Better follow-up</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="action_items[]" value="closing" class="w-4 h-4 text-indigo-600">
                            <span class="ml-2 text-sm">Practice closing</span>
                        </label>
                    </div>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeCompleteModal()" class="px-4 py-2 bg-gray-100 rounded-xl hover:bg-gray-200">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700">Complete Session</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function completeSession() {
        document.getElementById('completeModal').classList.remove('hidden');
    }
    
    function closeCompleteModal() {
        document.getElementById('completeModal').classList.add('hidden');
    }
</script>
@endsection