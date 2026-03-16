@extends('layouts.app')

@section('title', 'Schedule Visit')
@section('page-title', 'Schedule New Visit')

@section('content')
<div class="py-4 max-w-3xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('visits.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition">
            <i class="fas fa-arrow-left mr-2"></i> Back to Visits
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <h3 class="text-xl font-semibold text-gray-800 mb-6">
            <i class="fas fa-calendar-plus mr-2 text-indigo-500"></i> Schedule a Site Visit
        </h3>

        <form action="{{ route('visits.store') }}" method="POST" id="visitForm">
            @csrf

            <!-- Lead Selection -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Select Lead <span class="text-red-500">*</span></label>
                <select name="lead_id" id="lead_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm @error('lead_id') border-red-500 @enderror" required>
                    <option value="">Choose a lead...</option>
                    @foreach($leads as $lead)
                    <option value="{{ $lead->id }}" {{ $selectedLead && $selectedLead->id == $lead->id ? 'selected' : '' }}>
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
                    <option value="{{ $property->id }}" data-price="{{ $property->price }}" {{ $selectedProperty && $selectedProperty->id == $property->id ? 'selected' : '' }}>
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
                    <option value="{{ $agent->id }}" {{ old('user_id') == $agent->id ? 'selected' : '' }}>
                        {{ $agent->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <!-- Date and Time -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Visit Date <span class="text-red-500">*</span></label>
                    <input type="date" name="scheduled_date" id="scheduled_date" value="{{ old('scheduled_date') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm @error('scheduled_date') border-red-500 @enderror"
                           min="{{ now()->format('Y-m-d') }}" required>
                    @error('scheduled_date')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Visit Time <span class="text-red-500">*</span></label>
                    <select name="scheduled_time" id="scheduled_time" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm @error('scheduled_time') border-red-500 @enderror" required>
                        <option value="">Select time</option>
                    </select>
                    @error('scheduled_time')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <!-- Visit Type -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Visit Type <span class="text-red-500">*</span></label>
                <div class="flex space-x-6">
                    <label class="flex items-center">
                        <input type="radio" name="visit_type" value="in_person" class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500" {{ old('visit_type', 'in_person') == 'in_person' ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-gray-700">In Person</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="visit_type" value="virtual" class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500" {{ old('visit_type') == 'virtual' ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-gray-700">Virtual Tour</span>
                    </label>
                </div>
            </div>

            <!-- Notes -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional)</label>
                <textarea name="notes" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm resize-none">{{ old('notes') }}</textarea>
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-100">
                <a href="{{ route('visits.index') }}" class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition">Cancel</a>
                <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition shadow-sm">
                    <i class="fas fa-calendar-check mr-2"></i> Schedule Visit
                </button>
            </div>
        </form>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dateInput = document.getElementById('scheduled_date');
        const timeSelect = document.getElementById('scheduled_time');
        const propertySelect = document.getElementById('property_id');
        const agentSelect = document.getElementById('agent_id');
        
        function loadAvailableSlots() {
            const date = dateInput.value;
            const propertyId = propertySelect.value;
            const agentId = agentSelect.value;
            
            if (!date) {
                timeSelect.innerHTML = '<option value="">Select date first</option>';
                return;
            }
            
            // Show loading state
            timeSelect.innerHTML = '<option value="">Loading available times...</option>';
            timeSelect.disabled = true;
            
            // Build URL with route name
            let url = `{{ route('visits.available-slots') }}?date=${date}`;
            if (agentId) url += `&agent_id=${agentId}`;
            if (propertyId) url += `&property_id=${propertyId}`;
            
            fetch(url)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    timeSelect.innerHTML = '<option value="">Select time</option>';
                    
                    if (data.slots && data.slots.length > 0) {
                        data.slots.forEach(slot => {
                            const option = document.createElement('option');
                            option.value = slot.time;
                            option.textContent = slot.display;
                            if (slot.available === false) {
                                option.disabled = true;
                                option.textContent += ' (Booked)';
                            }
                            timeSelect.appendChild(option);
                        });
                        timeSelect.disabled = false;
                    } else {
                        timeSelect.innerHTML = '<option value="">No available slots for this date</option>';
                        timeSelect.disabled = true;
                    }
                })
                .catch(error => {
                    console.error('Error loading slots:', error);
                    timeSelect.innerHTML = '<option value="">Error loading times</option>';
                    timeSelect.disabled = true;
                });
        }
        
        // Add event listeners
        dateInput.addEventListener('change', loadAvailableSlots);
        propertySelect.addEventListener('change', loadAvailableSlots);
        agentSelect.addEventListener('change', loadAvailableSlots);
        
        // Pre-load time slots if date is already selected
        if (dateInput.value) {
            loadAvailableSlots();
        }
    });
</script>
@endsection