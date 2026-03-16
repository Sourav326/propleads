@extends('layouts.app')

@section('title', $segment->name)
@section('page-title', 'Segment Details')

@section('content')
<div class="py-4 max-w-7xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('segments.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition">
            <i class="fas fa-arrow-left mr-2"></i> Back to Segments
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $segment->name }}</h2>
                @if($segment->description)
                <p class="text-gray-500 mt-1">{{ $segment->description }}</p>
                @endif
            </div>
            <div class="flex gap-3">
                <a href="{{ route('segments.edit', $segment) }}" class="inline-flex items-center px-4 py-2.5 bg-indigo-600 text-white text-sm rounded-xl hover:bg-indigo-700 transition">
                    <i class="fas fa-edit mr-2"></i> Edit Segment
                </a>
                <button onclick="recalculateSegment()" class="inline-flex items-center px-4 py-2.5 bg-green-600 text-white text-sm rounded-xl hover:bg-green-700 transition">
                    <i class="fas fa-sync-alt mr-2"></i> Recalculate
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-6">
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-xs text-gray-500">Total Leads</p>
                <p class="text-2xl font-bold text-gray-800">{{ $segment->lead_count }}</p>
            </div>
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-xs text-gray-500">Segment Type</p>
                <p class="text-sm font-medium text-gray-800">{{ $segment->is_dynamic ? 'Dynamic' : 'Static' }}</p>
            </div>
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-xs text-gray-500">Last Calculated</p>
                <p class="text-sm font-medium text-gray-800">{{ $segment->last_calculated_at ? $segment->last_calculated_at->diffForHumans() : 'Never' }}</p>
            </div>
        </div>
    </div>

    <!-- Rules -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Segment Rules</h3>
        <div class="space-y-2">
            @foreach($segment->rules as $rule)
            <div class="flex items-center gap-2 p-3 bg-gray-50 rounded-lg">
                <span class="text-sm font-medium text-gray-700">{{ $rule['field'] }}</span>
                <span class="text-sm text-gray-500">{{ $rule['operator'] }}</span>
                <span class="text-sm text-gray-900">{{ $rule['value'] }}</span>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Leads in this segment -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Leads in this Segment</h3>
        
        <div class="space-y-3 max-h-96 overflow-y-auto">
            @forelse($leads as $lead)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl hover:bg-gray-100 transition">
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center mr-3">
                        <span class="text-indigo-600 font-bold text-sm">{{ strtoupper(substr($lead->name, 0, 1)) }}</span>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $lead->name }}</p>
                        <p class="text-xs text-gray-500">{{ $lead->email ?? 'No email' }}</p>
                    </div>
                </div>
                <a href="{{ route('leads.show', $lead) }}" class="text-indigo-600 hover:text-indigo-800">
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            @empty
            <p class="text-sm text-gray-400 text-center py-4">No leads match this segment yet</p>
            @endforelse
        </div>
    </div>
</div>

<script>
    function recalculateSegment() {
        if (!confirm('Recalculate segment count? This may take a moment.')) return;
        
        fetch('{{ route("segments.calculate", $segment) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            location.reload();
        });
    }
</script>
@endsection