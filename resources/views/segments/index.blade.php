@extends('layouts.app')

@section('title', 'Lead Segments')
@section('page-title', 'Lead Segments')

@section('content')
<div class="py-4">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <p class="text-gray-500 text-sm">Create dynamic segments to target specific groups of leads.</p>
        </div>
        <a href="{{ route('segments.create') }}" 
           class="inline-flex items-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl transition shadow-sm">
            <i class="fas fa-plus mr-2"></i> New Segment
        </a>
    </div>

    <!-- Segments Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($segments as $segment)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition group">
            <div class="p-5">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center space-x-2">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                            {{ $segment->is_dynamic ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                            <i class="fas {{ $segment->is_dynamic ? 'fa-sync-alt' : 'fa-lock' }} mr-1"></i>
                            {{ $segment->is_dynamic ? 'Dynamic' : 'Static' }}
                        </span>
                    </div>
                    <div class="flex space-x-1 opacity-0 group-hover:opacity-100 transition">
                        <a href="{{ route('segments.show', $segment) }}" class="p-1.5 text-gray-400 hover:text-indigo-600 rounded-lg hover:bg-indigo-50" title="View">
                            <i class="fas fa-eye text-sm"></i>
                        </a>
                        <a href="{{ route('segments.edit', $segment) }}" class="p-1.5 text-gray-400 hover:text-green-600 rounded-lg hover:bg-green-50" title="Edit">
                            <i class="fas fa-edit text-sm"></i>
                        </a>
                        <form action="{{ route('segments.destroy', $segment) }}" method="POST" class="inline"
                              onsubmit="return confirm('Delete this segment?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 rounded-lg hover:bg-red-50" title="Delete">
                                <i class="fas fa-trash text-sm"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $segment->name }}</h3>
                
                @if($segment->description)
                <p class="text-sm text-gray-600 mb-3">{{ $segment->description }}</p>
                @endif
                
                <div class="flex items-center justify-between mt-4">
                    <div>
                        <p class="text-2xl font-bold text-indigo-600">{{ $segment->lead_count }}</p>
                        <p class="text-xs text-gray-500">Leads in segment</p>
                    </div>
                    <button onclick="recalculateSegment({{ $segment->id }})" class="text-xs text-indigo-600 hover:text-indigo-800">
                        <i class="fas fa-sync-alt mr-1"></i> Recalculate
                    </button>
                </div>
                
                @if($segment->last_calculated_at)
                <p class="text-xs text-gray-400 mt-2">Last calculated: {{ $segment->last_calculated_at->diffForHumans() }}</p>
                @endif
            </div>
            
            <div class="border-t border-gray-100 px-5 py-3 bg-gray-50">
                <div class="flex flex-wrap gap-1">
                    @if($segment->rules && is_array($segment->rules) && count($segment->rules) > 0)
                        @foreach(array_slice($segment->rules, 0, 3) as $rule)
                            @if(is_array($rule) && isset($rule['field']))
                                <span class="text-xs bg-white px-2 py-0.5 rounded border border-gray-200">
                                    {{ $rule['field'] }} 
                                    {{ $rule['operator'] ?? '=' }} 
                                    {{ is_array($rule['value'] ?? null) ? implode(',', $rule['value']) : ($rule['value'] ?? '') }}
                                </span>
                            @endif
                        @endforeach
                        @if(count($segment->rules) > 3)
                            <span class="text-xs text-gray-400">+{{ count($segment->rules) - 3 }} more</span>
                        @endif
                    @else
                        <span class="text-xs text-gray-400">No rules defined</span>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full flex flex-col items-center justify-center py-16">
            <div class="w-20 h-20 bg-indigo-100 rounded-2xl flex items-center justify-center mb-4">
                <i class="fas fa-tags text-indigo-400 text-3xl"></i>
            </div>
            <h3 class="text-gray-700 font-semibold text-lg">No segments yet</h3>
            <p class="text-gray-500 text-sm mt-1">Create your first segment to target specific groups of leads.</p>
            <a href="{{ route('segments.create') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm rounded-xl hover:bg-indigo-700 transition">
                <i class="fas fa-plus mr-2"></i> Create Segment
            </a>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if(method_exists($segments, 'links'))
    <div class="mt-6">
        {{ $segments->links() }}
    </div>
    @endif
</div>


<script>
    function recalculateSegment(id) {
        if (!confirm('Recalculate segment count? This may take a moment.')) return;
        
        fetch(`/segments/${id}/calculate`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error recalculating segment');
            }
        })
        .catch(error => {
            alert('Error recalculating segment');
            console.error(error);
        });
    }
</script>
@endsection