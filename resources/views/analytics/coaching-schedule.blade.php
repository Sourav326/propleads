@extends('layouts.app')

@section('title', 'Schedule Coaching Session')
@section('page-title', 'Schedule 1-on-1 with ' . $agent->name)

@section('content')
<div class="py-4 max-w-4xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('analytics.agent-coaching', $agent->id) }}?start_date={{ request('start_date') }}&end_date={{ request('end_date') }}" 
           class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition">
            <i class="fas fa-arrow-left mr-2"></i> Back to Coaching
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center mr-4">
                <span class="text-indigo-600 font-bold text-xl">{{ substr($agent->name, 0, 1) }}</span>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-800">{{ $agent->name }}</h2>
                <p class="text-sm text-gray-500">{{ $agent->email }}</p>
            </div>
        </div>

        <form action="{{ route('analytics.coaching.store') }}" method="POST" id="scheduleForm">
            @csrf
            <input type="hidden" name="agent_id" value="{{ $agent->id }}">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Session Title -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Session Title <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm"
                           placeholder="e.g., Monthly Performance Review, Closing Techniques Training" required>
                </div>

                <!-- Date Selection -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Date <span class="text-red-500">*</span></label>
                    <input type="date" name="scheduled_date" id="scheduled_date" value="{{ old('scheduled_date') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm"
                           min="{{ now()->addDay()->format('Y-m-d') }}" required>
                </div>

                <!-- Time Selection -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Time <span class="text-red-500">*</span></label>
                    <select name="scheduled_time" id="scheduled_time" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm" required>
                        <option value="">Select available time</option>
                        @foreach($availableSlots as $slot)
                            <option value="{{ $slot['time'] }}" data-date="{{ $slot['date'] }}" class="time-slot">
                                {{ $slot['display'] }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-400 mt-1">Showing available slots for the next 7 days</p>
                </div>

                <!-- Duration -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Duration (minutes)</label>
                    <select name="duration" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm">
                        <option value="15">15 minutes</option>
                        <option value="30" selected>30 minutes</option>
                        <option value="45">45 minutes</option>
                        <option value="60">60 minutes</option>
                        <option value="90">90 minutes</option>
                    </select>
                </div>

                <!-- Location -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                    <select name="location" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm">
                        <option value="online">Online (Video Call)</option>
                        <option value="office">In Office</option>
                        <option value="phone">Phone Call</option>
                    </select>
                </div>

                <!-- Topics/Areas to Cover -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Topics to Cover</label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" name="topics[]" value="response_time" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-700">Response Time Improvement</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="topics[]" value="follow_up" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-700">Follow-up Strategies</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="topics[]" value="closing_techniques" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-700">Closing Techniques</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="topics[]" value="objection_handling" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-700">Objection Handling</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="topics[]" value="pipeline_management" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-700">Pipeline Management</span>
                        </label>
                    </div>
                </div>

                <!-- Agenda/Notes -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Agenda / Notes</label>
                    <textarea name="agenda" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm resize-none"
                              placeholder="What do you want to discuss? Any specific areas to focus on?">{{ old('agenda') }}</textarea>
                </div>
            </div>

            <!-- Recent Sessions -->
            @if($recentSessions->count() > 0)
            <div class="mt-6 p-4 bg-gray-50 rounded-xl">
                <h4 class="text-sm font-medium text-gray-700 mb-3">Recent Sessions with {{ $agent->name }}</h4>
                <div class="space-y-2">
                    @foreach($recentSessions as $session)
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">{{ $session->formatted_time }}</span>
                        <span class="px-2 py-1 rounded-full text-xs {{ $session->status_color }}">{{ ucfirst($session->status) }}</span>
                        <span class="text-gray-500">{{ $session->title }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Form Actions -->
            <div class="flex items-center justify-end space-x-4 mt-8 pt-6 border-t border-gray-100">
                <a href="{{ route('analytics.agent-coaching', $agent->id) }}" class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition shadow-sm">
                    <i class="fas fa-calendar-check mr-2"></i> Schedule Session
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('scheduled_date').addEventListener('change', function() {
        const selectedDate = this.value;
        const timeSelect = document.getElementById('scheduled_time');
        const options = timeSelect.querySelectorAll('.time-slot');
        
        // Show only time slots for selected date
        options.forEach(option => {
            const optionDate = option.dataset.date;
            if (optionDate === selectedDate) {
                option.style.display = 'block';
            } else {
                option.style.display = 'none';
            }
        });
        
        // Reset selection
        timeSelect.value = '';
    });

    // Trigger change on page load if date is selected
    if (document.getElementById('scheduled_date').value) {
        document.getElementById('scheduled_date').dispatchEvent(new Event('change'));
    }
</script>
@endsection