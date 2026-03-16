@extends('layouts.app')

@section('title', $lead->name)
@section('page-title', 'Lead Details')

@section('content')
<div class="py-4 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('leads.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition">
            <i class="fas fa-arrow-left mr-2"></i> Back to Leads
        </a>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('leads.edit', $lead) }}" class="inline-flex items-center px-4 py-2.5 bg-indigo-600 text-white text-sm rounded-xl hover:bg-indigo-700 transition">
                <i class="fas fa-edit mr-2"></i> Edit Lead
            </a>
            <button onclick="scoreLead({{ $lead->id }})" 
            class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition">
            <i class="fas fa-calculator mr-2"></i> Calculate Score
            </button>
            <form action="{{ route('leads.destroy', $lead) }}" method="POST" onsubmit="return confirm('Delete this lead permanently?')" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center px-4 py-2.5 border border-red-200 text-red-600 text-sm rounded-xl hover:bg-red-50 transition">
                    <i class="fas fa-trash mr-2"></i> Delete Lead
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Left Column - Lead Info and Actions -->
        <div class="lg:col-span-7 space-y-6">
            <!-- Lead Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-start justify-between">
                    <div class="flex items-center">
                        <div class="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center mr-4">
                            <span class="text-indigo-600 font-bold text-2xl">{{ strtoupper(substr($lead->name, 0, 1)) }}</span>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">{{ $lead->name }}</h2>
                            <div class="flex items-center space-x-3 mt-1">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $lead->status_badge_color }}">
                                    {{ ucfirst($lead->status) }}
                                </span>
                                @if($lead->source)
                                <span class="text-xs text-gray-500">via {{ $lead->source }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                    @if($lead->email)
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-envelope text-blue-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Email</p>
                            <p class="text-sm font-medium text-gray-800">{{ $lead->email }}</p>
                        </div>
                    </div>
                    @endif

                    @if($lead->phone)
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-phone text-green-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Phone</p>
                            <p class="text-sm font-medium text-gray-800">{{ $lead->phone }}</p>
                        </div>
                    </div>
                    @endif

                    @if($lead->budget)
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-dollar-sign text-purple-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Budget</p>
                            <p class="text-sm font-medium text-gray-800">${{ number_format($lead->budget, 0) }}</p>
                        </div>
                    </div>
                    @endif

                    @if($lead->preferred_location)
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-map-marker-alt text-orange-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Preferred Location</p>
                            <p class="text-sm font-medium text-gray-800">{{ $lead->preferred_location }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Other Options Below Lead Card -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Assignment Card -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wider mb-4">Assignment</h3>
                    @if($lead->assignedTo)
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center mr-3">
                                <span class="text-indigo-700 font-bold text-sm">{{ strtoupper(substr($lead->assignedTo->name, 0, 1)) }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-800">{{ $lead->assignedTo->name }}</p>
                                <p class="text-xs text-gray-500">{{ $lead->assignedTo->email }}</p>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center text-gray-400">
                            <i class="fas fa-user-slash mr-2"></i>
                            <span class="text-sm">Unassigned</span>
                        </div>
                    @endif
                </div>

                <!-- Timeline Card -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wider mb-4">Timeline</h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs text-gray-500">Created</p>
                            <p class="text-sm font-medium text-gray-800">{{ $lead->created_at->format('M d, Y') }}</p>
                            <p class="text-xs text-gray-400">{{ $lead->created_at->diffForHumans() }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Last Updated</p>
                            <p class="text-sm font-medium text-gray-800">{{ $lead->updated_at->format('M d, Y') }}</p>
                            <p class="text-xs text-gray-400">{{ $lead->updated_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Notes Card (if exists) -->
                @if($lead->notes)
                <div class="md:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3">
                        <i class="fas fa-sticky-note mr-2 text-yellow-500"></i>Notes
                    </h3>
                    <p class="text-gray-700 leading-relaxed text-sm">{{ $lead->notes }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Right Column - Conversations -->
        <div class="lg:col-span-5">
            @include('leads.partials.conversation')
        </div>

    </div>
</div>

<script>
    // Auto-scroll to bottom of conversation
    const container = document.getElementById('conversationContainer');
    if (container) {
        container.scrollTop = container.scrollHeight;
    }

function scoreLead(leadId) {
    fetch(`/leads/${leadId}/score`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(`Lead scored! New score: ${data.new_score} (${data.breakdown.label})`);
            location.reload();
        }
    });
}
</script>

@endsection