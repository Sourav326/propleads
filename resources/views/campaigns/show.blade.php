@extends('layouts.app')

@section('title', $campaign->name)
@section('page-title', 'Campaign Details')

@section('content')
<div class="py-4 max-w-7xl mx-auto">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <a href="{{ route('campaigns.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition mb-2">
                <i class="fas fa-arrow-left mr-2"></i> Back to Campaigns
            </a>
            <h2 class="text-2xl font-bold text-gray-800">{{ $campaign->name }}</h2>
        </div>
        <div class="flex flex-wrap gap-3">
            @if($campaign->status == 'draft' || $campaign->status == 'scheduled')
                <a href="{{ route('campaigns.edit', $campaign) }}" class="inline-flex items-center px-4 py-2.5 bg-indigo-600 text-white text-sm rounded-xl hover:bg-indigo-700 transition">
                    <i class="fas fa-edit mr-2"></i> Edit
                </a>
                @if($campaign->total_recipients > 0)
                    <form action="{{ route('campaigns.send', $campaign) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-4 py-2.5 bg-green-600 text-white text-sm rounded-xl hover:bg-green-700 transition">
                            <i class="fas fa-paper-plane mr-2"></i> Send Now
                        </button>
                    </form>
                @endif
            @endif
            @if($campaign->status == 'sending')
                <form action="{{ route('campaigns.pause', $campaign) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2.5 bg-yellow-600 text-white text-sm rounded-xl hover:bg-yellow-700 transition">
                        <i class="fas fa-pause mr-2"></i> Pause
                    </button>
                </form>
            @endif
            @if(in_array($campaign->status, ['draft', 'scheduled', 'paused']))
                <form action="{{ route('campaigns.cancel', $campaign) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2.5 bg-red-600 text-white text-sm rounded-xl hover:bg-red-700 transition">
                        <i class="fas fa-times-circle mr-2"></i> Cancel
                    </button>
                </form>
            @endif
            <a href="{{ route('campaigns.export', $campaign) }}" class="inline-flex items-center px-4 py-2.5 bg-gray-600 text-white text-sm rounded-xl hover:bg-gray-700 transition">
                <i class="fas fa-download mr-2"></i> Export
            </a>
        </div>
    </div>

    <!-- Status Banner -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 rounded-full flex items-center justify-center
                    {{ $campaign->status == 'completed' ? 'bg-green-100' : '' }}
                    {{ $campaign->status == 'sending' ? 'bg-blue-100' : '' }}
                    {{ $campaign->status == 'draft' ? 'bg-gray-100' : '' }}
                    {{ $campaign->status == 'scheduled' ? 'bg-yellow-100' : '' }}
                    {{ $campaign->status == 'cancelled' ? 'bg-red-100' : '' }}">
                    <i class="fas 
                        {{ $campaign->status == 'completed' ? 'fa-check-circle text-green-600' : '' }}
                        {{ $campaign->status == 'sending' ? 'fa-paper-plane text-blue-600' : '' }}
                        {{ $campaign->status == 'draft' ? 'fa-pen text-gray-600' : '' }}
                        {{ $campaign->status == 'scheduled' ? 'fa-clock text-yellow-600' : '' }}
                        {{ $campaign->status == 'cancelled' ? 'fa-times-circle text-red-600' : '' }} text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Campaign Status</p>
                    <div class="flex items-center space-x-2">
                        <span class="text-xl font-semibold text-gray-800">{{ ucfirst($campaign->status) }}</span>
                        @if($campaign->status == 'scheduled' && $campaign->scheduled_at)
                            <span class="text-sm text-gray-500">for {{ $campaign->scheduled_at->format('M d, Y g:i A') }}</span>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Progress -->
            <div class="min-w-[200px]">
                <div class="flex items-center justify-between text-sm mb-1">
                    <span class="text-gray-600">Progress</span>
                    <span class="font-medium text-indigo-600">{{ $campaign->progress_percentage }}%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2.5">
                    <div class="bg-indigo-600 h-2.5 rounded-full" style="width: {{ $campaign->progress_percentage }}%"></div>
                </div>
                <p class="text-xs text-gray-500 mt-1">{{ $campaign->sent_count }} of {{ $campaign->total_recipients }} sent</p>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-xs text-gray-500 uppercase">Sent</p>
            <p class="text-2xl font-bold text-gray-800">{{ $campaign->sent_count }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-xs text-gray-500 uppercase">Opened</p>
            <p class="text-2xl font-bold text-blue-600">{{ $campaign->open_count }}</p>
            <p class="text-xs text-gray-400">{{ $stats['rates']['open_rate'] }}% rate</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-xs text-gray-500 uppercase">Clicked</p>
            <p class="text-2xl font-bold text-green-600">{{ $campaign->click_count }}</p>
            <p class="text-xs text-gray-400">{{ $stats['rates']['click_rate'] }}% rate</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <p class="text-xs text-gray-500 uppercase">Converted</p>
            <p class="text-2xl font-bold text-purple-600">{{ $campaign->conversion_count }}</p>
            <p class="text-xs text-gray-400">{{ $stats['rates']['conversion_rate'] }}% rate</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Campaign Details -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Info Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Campaign Info</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-gray-500">Type</p>
                        <p class="text-sm font-medium text-gray-800 capitalize">{{ $campaign->type }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Channel</p>
                        <p class="text-sm font-medium text-gray-800 capitalize">{{ $campaign->channel }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Created By</p>
                        <p class="text-sm font-medium text-gray-800">{{ $campaign->creator?->name ?? 'System' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Created At</p>
                        <p class="text-sm font-medium text-gray-800">{{ $campaign->created_at->format('M d, Y g:i A') }}</p>
                    </div>
                    @if($campaign->scheduled_at)
                    <div>
                        <p class="text-xs text-gray-500">Scheduled For</p>
                        <p class="text-sm font-medium text-gray-800">{{ $campaign->scheduled_at->format('M d, Y g:i A') }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Message Preview -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Message Preview</h3>
                @if($campaign->subject)
                <div class="mb-3 p-3 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-500">Subject</p>
                    <p class="text-sm font-medium text-gray-800">{{ $campaign->subject }}</p>
                </div>
                @endif
                <div class="p-4 bg-gray-50 rounded-xl">
                    <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $campaign->content }}</p>
                </div>
            </div>
        </div>

        <!-- Recent Messages -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Messages</h3>
                
                <div class="space-y-3 max-h-96 overflow-y-auto">
                    @forelse($recentMessages as $message)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl hover:bg-gray-100 transition">
                        <div class="flex items-center flex-1">
                            <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center mr-3">
                                <span class="text-indigo-600 font-bold text-sm">{{ strtoupper(substr($message->lead->name, 0, 1)) }}</span>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-gray-800">{{ $message->lead->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $message->sent_at ? $message->sent_at->diffForHumans() : '' }}</p>
                                </div>
                                <div class="flex items-center space-x-3 mt-1">
                                    <span class="text-xs px-2 py-0.5 rounded-full
                                        {{ $message->status == 'sent' ? 'bg-blue-100 text-blue-800' : '' }}
                                        {{ $message->status == 'opened' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ $message->status == 'clicked' ? 'bg-purple-100 text-purple-800' : '' }}
                                        {{ $message->status == 'failed' ? 'bg-red-100 text-red-800' : '' }}">
                                        {{ ucfirst($message->status) }}
                                    </span>
                                    @if($message->opened_at)
                                    <span class="text-xs text-gray-400">Opened: {{ $message->opened_at->format('M d, g:i A') }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-gray-400 text-center py-4">No messages sent yet</p>
                    @endforelse
                </div>

                @if($campaign->messages()->count() > 10)
                <div class="mt-4 text-center">
                    <a href="{{ route('campaigns.export', $campaign) }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                        Export all results <i class="fas fa-download ml-1"></i>
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Timeline Chart -->
    @if($stats['timeline']->count() > 0)
    <div class="mt-6 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Delivery Timeline</h3>
        <div class="h-64">
            <canvas id="timelineChart"></canvas>
        </div>
    </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    @if($stats['timeline']->count() > 0)
    const ctx = document.getElementById('timelineChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($stats['timeline']->pluck('date')->map(fn($date) => \Carbon\Carbon::parse($date)->format('M d'))) !!},
            datasets: [{
                label: 'Opens',
                data: {!! json_encode($stats['timeline']->pluck('opens')) !!},
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                tension: 0.4
            }, {
                label: 'Clicks',
                data: {!! json_encode($stats['timeline']->pluck('clicks')) !!},
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom'
                }
            }
        }
    });
    @endif
</script>
@endsection