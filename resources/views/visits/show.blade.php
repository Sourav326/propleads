@extends('layouts.app')

@section('title', 'Visit Details')
@section('page-title', 'Visit Details')

@section('content')
<div class="py-4 max-w-5xl mx-auto">

    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('visits.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition">
            <i class="fas fa-arrow-left mr-2"></i> Back to Visits
        </a>
        <div class="flex gap-2">
            <a href="{{ route('visits.edit', $visit) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm rounded-xl hover:bg-indigo-700 transition">
                <i class="fas fa-edit mr-2"></i> Edit Visit
            </a>
            <button onclick="openActionModal()" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white text-sm rounded-xl hover:bg-purple-700 transition">
                <i class="fas fa-tasks mr-2"></i> Actions
            </button>
        </div>
    </div>

    <!-- Status Banner -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-full flex items-center justify-center mr-4
                    {{ $visit->status == 'scheduled' ? 'bg-blue-100' : '' }}
                    {{ $visit->status == 'completed' ? 'bg-green-100' : '' }}
                    {{ $visit->status == 'cancelled' ? 'bg-red-100' : '' }}
                    {{ $visit->status == 'rescheduled' ? 'bg-yellow-100' : '' }}
                    {{ $visit->status == 'no_show' ? 'bg-orange-100' : '' }}">
                    <i class="fas {{ $visit->status == 'scheduled' ? 'fa-clock text-blue-600' : '' }}
                              {{ $visit->status == 'completed' ? 'fa-check-circle text-green-600' : '' }}
                              {{ $visit->status == 'cancelled' ? 'fa-times-circle text-red-600' : '' }}
                              {{ $visit->status == 'rescheduled' ? 'fa-calendar-alt text-yellow-600' : '' }}
                              {{ $visit->status == 'no_show' ? 'fa-user-slash text-orange-600' : '' }} text-xl"></i>
                    </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Visit #{{ $visit->id }}</h2>
                    <p class="text-gray-500">Scheduled for {{ $visit->formatted_date_time }}</p>
                </div>
            </div>
            <span class="px-4 py-2 rounded-full text-sm font-medium {{ $visit->status_color }}">
                {{ $visit->status_label }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Visit Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Lead Information -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-user mr-2 text-indigo-500"></i> Lead Information
                </h3>
                <div class="flex items-start">
                    <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center mr-4">
                        <span class="text-indigo-600 font-bold text-lg">{{ strtoupper(substr($visit->lead->name, 0, 1)) }}</span>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-xl font-semibold text-gray-800">{{ $visit->lead->name }}</h4>
                        <div class="grid grid-cols-2 gap-4 mt-3">
                            @if($visit->lead->email)
                            <div>
                                <p class="text-xs text-gray-500">Email</p>
                                <p class="text-sm text-gray-700">{{ $visit->lead->email }}</p>
                            </div>
                            @endif
                            @if($visit->lead->phone)
                            <div>
                                <p class="text-xs text-gray-500">Phone</p>
                                <p class="text-sm text-gray-700">{{ $visit->lead->phone }}</p>
                            </div>
                            @endif
                            @if($visit->lead->budget)
                            <div>
                                <p class="text-xs text-gray-500">Budget</p>
                                <p class="text-sm text-gray-700">${{ number_format($visit->lead->budget) }}</p>
                            </div>
                            @endif
                            <div>
                                <p class="text-xs text-gray-500">Lead Status</p>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $visit->lead->status_badge_color }}">
                                    {{ ucfirst($visit->lead->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('leads.show', $visit->lead) }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 text-sm">
                                View Lead Profile <i class="fas fa-external-link-alt ml-1 text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Property Information -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-home mr-2 text-indigo-500"></i> Property Information
                </h3>
                <div class="flex items-start">
                    @if($visit->property->main_image)
                    <img src="{{ asset('storage/' . $visit->property->main_image) }}" 
                         alt="{{ $visit->property->title }}"
                         class="w-24 h-24 object-cover rounded-xl mr-4">
                    @else
                    <div class="w-24 h-24 bg-gray-200 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-home text-gray-400 text-2xl"></i>
                    </div>
                    @endif
                    <div class="flex-1">
                        <h4 class="text-xl font-semibold text-gray-800">{{ $visit->property->title }}</h4>
                        <p class="text-sm text-gray-500 mt-1">{{ $visit->property->location }}</p>
                        <div class="grid grid-cols-3 gap-4 mt-3">
                            <div>
                                <p class="text-xs text-gray-500">Price</p>
                                <p class="text-sm font-medium text-gray-800">{{ $visit->property->formatted_price }}</p>
                            </div>
                            @if($visit->property->bedrooms)
                            <div>
                                <p class="text-xs text-gray-500">Bedrooms</p>
                                <p class="text-sm text-gray-700">{{ $visit->property->bedrooms }}</p>
                            </div>
                            @endif
                            @if($visit->property->area)
                            <div>
                                <p class="text-xs text-gray-500">Area</p>
                                <p class="text-sm text-gray-700">{{ number_format($visit->property->area) }} sq ft</p>
                            </div>
                            @endif
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('properties.show', $visit->property) }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 text-sm">
                                View Property Details <i class="fas fa-external-link-alt ml-1 text-xs"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Agent Information -->
            @if($visit->agent)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-user-tie mr-2 text-indigo-500"></i> Assigned Agent
                </h3>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                        <span class="text-purple-600 font-bold text-lg">{{ strtoupper(substr($visit->agent->name, 0, 1)) }}</span>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold text-gray-800">{{ $visit->agent->name }}</h4>
                        @if($visit->agent->email)
                        <p class="text-sm text-gray-600">{{ $visit->agent->email }}</p>
                        @endif
                        @if($visit->agent->phone)
                        <p class="text-sm text-gray-600">{{ $visit->agent->phone }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Notes -->
            @if($visit->notes)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                    <i class="fas fa-sticky-note mr-2 text-yellow-500"></i> Notes
                </h3>
                <p class="text-gray-700 whitespace-pre-line">{{ $visit->notes }}</p>
            </div>
            @endif

            <!-- Feedback -->
            @if($visit->feedback || $visit->rating)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                    <i class="fas fa-star mr-2 text-yellow-500"></i> Feedback
                </h3>
                @if($visit->rating)
                <div class="flex items-center mb-3">
                    <div class="flex mr-2">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= $visit->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                        @endfor
                    </div>
                    <span class="text-sm text-gray-600">({{ $visit->rating }}/5)</span>
                </div>
                @endif
                @if($visit->feedback)
                <p class="text-gray-700">{{ $visit->feedback }}</p>
                @endif
            </div>
            @endif
        </div>

        <!-- Right Column - Visit Timeline & Actions -->
        <div class="space-y-6">
            <!-- Visit Timeline -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-history mr-2 text-indigo-500"></i> Timeline
                </h3>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-check text-green-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">Visit Scheduled</p>
                            <p class="text-xs text-gray-500">{{ $visit->created_at->format('M d, Y - g:i A') }}</p>
                        </div>
                    </div>
                    
                    @if($visit->reminded_at)
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-bell text-blue-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">Reminder Sent</p>
                            <p class="text-xs text-gray-500">{{ $visit->reminded_at->format('M d, Y - g:i A') }}</p>
                        </div>
                    </div>
                    @endif
                    
                    @if($visit->check_in_time)
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-sign-in-alt text-purple-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">Checked In</p>
                            <p class="text-xs text-gray-500">{{ $visit->check_in_time->format('M d, Y - g:i A') }}</p>
                        </div>
                    </div>
                    @endif
                    
                    @if($visit->check_out_time)
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-sign-out-alt text-indigo-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">Checked Out</p>
                            <p class="text-xs text-gray-500">{{ $visit->check_out_time->format('M d, Y - g:i A') }}</p>
                            @if($visit->duration)
                            <p class="text-xs text-gray-400">Duration: {{ $visit->duration }}</p>
                            @endif
                        </div>
                    </div>
                    @endif
                    
                    @if($visit->rating)
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-star text-yellow-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">Feedback Received</p>
                            <p class="text-xs text-gray-500">{{ $visit->updated_at->format('M d, Y - g:i A') }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-bolt mr-2 text-indigo-500"></i> Quick Actions
                </h3>
                <div class="space-y-2">
                    @if($visit->status == 'scheduled')
                        <button onclick="checkIn()" class="w-full flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700 transition">
                            <i class="fas fa-sign-in-alt mr-2"></i> Check In
                        </button>
                        <button onclick="openRescheduleModal()" class="w-full flex items-center justify-center px-4 py-2 bg-yellow-600 text-white rounded-xl hover:bg-yellow-700 transition">
                            <i class="fas fa-calendar-alt mr-2"></i> Reschedule
                        </button>
                        <button onclick="cancelVisit()" class="w-full flex items-center justify-center px-4 py-2 bg-red-600 text-white rounded-xl hover:bg-red-700 transition">
                            <i class="fas fa-times-circle mr-2"></i> Cancel Visit
                        </button>
                    @endif
                    
                    @if($visit->status == 'in_progress')
                        <button onclick="checkOut()" class="w-full flex items-center justify-center px-4 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition">
                            <i class="fas fa-sign-out-alt mr-2"></i> Check Out
                        </button>
                    @endif
                    
                    <a href="https://maps.google.com/?q={{ urlencode($visit->property->location) }}" 
                       target="_blank"
                       class="w-full flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">
                        <i class="fas fa-map-marker-alt mr-2"></i> Get Directions
                    </a>
                    
                    @if($visit->visit_type == 'virtual' && $visit->meeting_link)
                        <a href="{{ $visit->meeting_link }}" 
                           target="_blank"
                           class="w-full flex items-center justify-center px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition">
                            <i class="fas fa-video mr-2"></i> Join Meeting
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Action Modal -->
<div id="actionModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75" onclick="closeActionModal()"></div>
        <div class="relative bg-white rounded-2xl max-w-md w-full p-6">
            <h3 class="text-lg font-semibold mb-4" id="modalTitle"></h3>
            <div id="modalContent"></div>
            <div class="mt-6 flex justify-end">
                <button onclick="closeActionModal()" class="px-4 py-2 bg-gray-100 rounded-xl hover:bg-gray-200">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>


<script>
    function openActionModal() {
        document.getElementById('actionModal').classList.remove('hidden');
    }
    
    function closeActionModal() {
        document.getElementById('actionModal').classList.add('hidden');
    }
    
    function checkIn() {
        if (!confirm('Check in to this visit?')) return;
        
        fetch('{{ route("visits.check-in", $visit) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            }
        });
    }
    
    function checkOut() {
        if (!confirm('Check out from this visit?')) return;
        
        fetch('{{ route("visits.check-out", $visit) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            }
        });
    }
    
    function cancelVisit() {
        const reason = prompt('Please provide a reason for cancellation (optional):');
        
        fetch('{{ route("visits.cancel", $visit) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ reason: reason })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            }
        });
    }
    
    function openRescheduleModal() {
        const modal = document.getElementById('actionModal');
        const title = document.getElementById('modalTitle');
        const content = document.getElementById('modalContent');
        
        title.textContent = 'Reschedule Visit';
        content.innerHTML = `
            <form id="rescheduleForm" onsubmit="reschedule(event)">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">New Date</label>
                    <input type="date" name="new_date" class="w-full px-3 py-2 border rounded-lg" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">New Time</label>
                    <input type="time" name="new_time" class="w-full px-3 py-2 border rounded-lg" required>
                </div>
                <button type="submit" class="w-full px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    Reschedule
                </button>
            </form>
        `;
        
        modal.classList.remove('hidden');
    }
    
    function reschedule(event) {
        event.preventDefault();
        const formData = new FormData(event.target);
        
        fetch('{{ route("visits.reschedule", $visit) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                new_date: formData.get('new_date'),
                new_time: formData.get('new_time')
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            }
        });
    }
</script>
@endsection