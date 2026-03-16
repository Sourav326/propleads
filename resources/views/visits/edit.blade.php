@extends('layouts.app')

@section('title', 'Edit Visit')
@section('page-title', 'Edit Visit')

@section('content')
<div class="py-4 max-w-3xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('visits.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition">
            <i class="fas fa-arrow-left mr-2"></i> Back to Visits
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-semibold text-gray-800">
                <i class="fas fa-edit mr-2 text-indigo-500"></i>Edit Visit #{{ $visit->id }}
            </h3>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $visit->status_color }}">
                {{ $visit->status_label }}
            </span>
        </div>

        <form action="{{ route('visits.update', $visit) }}" method="POST" id="visitForm">
            @csrf
            @method('PUT')

            <!-- Lead Selection -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Select Lead <span class="text-red-500">*</span></label>
                <select name="lead_id" id="lead_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm @error('lead_id') border-red-500 @enderror" required>
                    <option value="">Choose a lead...</option>
                    @foreach($leads as $lead)
                    <option value="{{ $lead->id }}" {{ old('lead_id', $visit->lead_id) == $lead->id ? 'selected' : '' }}>
                        {{ $lead->name }} - {{ $lead->phone ?? 'No phone' }} ({{ ucfirst($lead->status) }})
                    </option>
                    @endforeach
                </select>
                @error('lead_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <!-- Property Selection -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Select Property <span class="text-red-500">*</span></label>
                <select name="property_id" id="property_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm @error('property_id') border-red-500 @enderror" required>
                    <option value="">Choose a property...</option>
                    @foreach($properties as $property)
                    <option value="{{ $property->id }}" data-price="{{ $property->price }}" {{ old('property_id', $visit->property_id) == $property->id ? 'selected' : '' }}>
                        {{ $property->title }} - {{ $property->formatted_price }} ({{ ucfirst($property->city) }})
                    </option>
                    @endforeach
                </select>
                @error('property_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <!-- Agent Assignment -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Assign to Agent</label>
                <select name="user_id" id="agent_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm">
                    <option value="">Select an agent (optional)</option>
                    @foreach($agents as $agent)
                    <option value="{{ $agent->id }}" {{ old('user_id', $visit->user_id) == $agent->id ? 'selected' : '' }}>
                        {{ $agent->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <!-- Date and Time -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Visit Date <span class="text-red-500">*</span></label>
                    <input type="date" name="scheduled_date" id="scheduled_date" 
                           value="{{ old('scheduled_date', $visit->scheduled_at->format('Y-m-d')) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm @error('scheduled_date') border-red-500 @enderror"
                           min="{{ now()->format('Y-m-d') }}" required>
                    @error('scheduled_date')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Visit Time <span class="text-red-500">*</span></label>
                    <select name="scheduled_time" id="scheduled_time" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm @error('scheduled_time') border-red-500 @enderror" required>
                        <option value="{{ $visit->scheduled_at->format('H:i') }}" selected>
                            {{ $visit->scheduled_at->format('g:i A') }}
                        </option>
                    </select>
                    @error('scheduled_time')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <!-- Status -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm">
                    <option value="scheduled" {{ old('status', $visit->status) == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                    <option value="completed" {{ old('status', $visit->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ old('status', $visit->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="rescheduled" {{ old('status', $visit->status) == 'rescheduled' ? 'selected' : '' }}>Rescheduled</option>
                    <option value="no_show" {{ old('status', $visit->status) == 'no_show' ? 'selected' : '' }}>No Show</option>
                </select>
            </div>

            <!-- Visit Type -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Visit Type</label>
                <div class="flex space-x-6">
                    <label class="flex items-center">
                        <input type="radio" name="visit_type" value="in_person" class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500" {{ old('visit_type', $visit->visit_type) == 'in_person' ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-gray-700">In Person</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="visit_type" value="virtual" class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500" {{ old('visit_type', $visit->visit_type) == 'virtual' ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-gray-700">Virtual Tour</span>
                    </label>
                </div>
            </div>

            <!-- Notes -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                <textarea name="notes" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm resize-none">{{ old('notes', $visit->notes) }}</textarea>
            </div>

            <!-- Feedback (only show if visit is completed) -->
            @if($visit->status == 'completed')
            <div class="mb-6 p-4 bg-gray-50 rounded-xl">
                <h4 class="text-md font-semibold text-gray-800 mb-3">Lead Feedback</h4>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                    <div class="flex space-x-2">
                        @for($i = 1; $i <= 5; $i++)
                        <label class="flex items-center">
                            <input type="radio" name="rating" value="{{ $i }}" class="w-4 h-4 text-yellow-400 border-gray-300 focus:ring-yellow-500" {{ old('rating', $visit->rating) == $i ? 'checked' : '' }}>
                            <span class="ml-1 text-sm text-gray-700">{{ $i }}</span>
                        </label>
                        @endfor
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Feedback</label>
                    <textarea name="feedback" rows="2" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm resize-none">{{ old('feedback', $visit->feedback) }}</textarea>
                </div>
            </div>
            @endif

            <!-- Submit -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                <button type="button" 
                        onclick="if(confirm('Are you sure you want to delete this visit?')) document.getElementById('delete-form').submit();"
                        class="px-5 py-2.5 text-sm font-medium text-red-600 border border-red-200 rounded-xl hover:bg-red-50 transition">
                    <i class="fas fa-trash mr-2"></i>Delete Visit
                </button>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('visits.index') }}" class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition">Cancel</a>
                    <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition shadow-sm">
                        <i class="fas fa-save mr-2"></i> Update Visit
                    </button>
                </div>
            </div>
        </form>

        <!-- Delete Form -->
        <form id="delete-form" action="{{ route('visits.destroy', $visit) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dateInput = document.getElementById('scheduled_date');
        const timeSelect = document.getElementById('scheduled_time');
        const propertySelect = document.getElementById('property_id');
        const agentSelect = document.getElementById('agent_id');
        const currentTime = '{{ $visit->scheduled_at->format('H:i') }}';
        
        function loadAvailableSlots() {
            const date = dateInput.value;
            const propertyId = propertySelect.value;
            const agentId = agentSelect.value;
            
            if (!date) return;
            
            // Keep current selected value
            const currentSelected = timeSelect.value;
            
            fetch(`{{ route('visits.available-slots') }}?date=${date}&agent_id=${agentId}&property_id=${propertyId}`)
                .then(response => response.json())
                .then(data => {
                    // Keep the current time option
                    timeSelect.innerHTML = `<option value="${currentTime}" selected>${formatTime(currentTime)} (Current)</option>`;
                    
                    if (data.slots && data.slots.length > 0) {
                        data.slots.forEach(slot => {
                            // Don't add the current time again
                            if (slot.time !== currentTime) {
                                const option = document.createElement('option');
                                option.value = slot.time;
                                option.textContent = slot.display;
                                if (!slot.available) {
                                    option.disabled = true;
                                    option.textContent += ' (Booked)';
                                }
                                timeSelect.appendChild(option);
                            }
                        });
                    }
                })
                .catch(error => console.error('Error loading slots:', error));
        }
        
        function formatTime(time) {
            const [hours, minutes] = time.split(':');
            const hour = parseInt(hours);
            const ampm = hour >= 12 ? 'PM' : 'AM';
            const displayHour = hour % 12 || 12;
            return `${displayHour}:${minutes} ${ampm}`;
        }
        
        dateInput.addEventListener('change', loadAvailableSlots);
        propertySelect.addEventListener('change', loadAvailableSlots);
        agentSelect.addEventListener('change', loadAvailableSlots);
    });
</script>
@endsection