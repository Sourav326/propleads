@extends('layouts.app')

@section('title', 'Coaching Opportunities')
@section('page-title', 'Agent Coaching & Development')

@section('content')
<div class="py-4 space-y-6">

    <!-- Date Range Filter -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <form method="GET" action="{{ route('analytics.coaching') }}" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Start Date</label>
                <input type="date" name="start_date" value="{{ $date_range['start'] }}" 
                       class="px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">End Date</label>
                <input type="date" name="end_date" value="{{ $date_range['end'] }}" 
                       class="px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none text-sm">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-5 py-2 bg-indigo-600 text-white rounded-xl text-sm font-medium hover:bg-indigo-700 transition">
                    <i class="fas fa-filter mr-2"></i> Apply
                </button>
                <a href="{{ route('analytics.coaching') }}" class="px-5 py-2 bg-gray-100 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-200 transition">
                    <i class="fas fa-times mr-2"></i> Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Coaching Summary -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <p class="text-sm text-gray-500 mb-1">Agents Needing Coaching</p>
            <h3 class="text-3xl font-bold text-orange-600">{{ count(array_filter($coaching_opportunities, fn($o) => $o['priority'] == 'high')) }}</h3>
            <p class="text-xs text-gray-400 mt-2">High priority opportunities</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <p class="text-sm text-gray-500 mb-1">Total Opportunities</p>
            <h3 class="text-3xl font-bold text-indigo-600">{{ count($coaching_opportunities) }}</h3>
            <p class="text-xs text-gray-400 mt-2">Across all agents</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <p class="text-sm text-gray-500 mb-1">Response Time Gap</p>
            @php
                $avgResponseGap = collect($performance_gaps)->avg('response_gap');
            @endphp
            <h3 class="text-3xl font-bold text-purple-600">{{ round($avgResponseGap) }} min</h3>
            <p class="text-xs text-gray-400 mt-2">Above top performers</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <p class="text-sm text-gray-500 mb-1">Conversion Gap</p>
            @php
                $avgConversionGap = collect($performance_gaps)->avg('conversion_gap');
            @endphp
            <h3 class="text-3xl font-bold text-red-600">{{ round($avgConversionGap) }}%</h3>
            <p class="text-xs text-gray-400 mt-2">Below top performers</p>
        </div>
    </div>

    <!-- Coaching Opportunities Grid -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-exclamation-circle mr-2 text-orange-500"></i> Coaching Opportunities
        </h3>
        
        @if(count($coaching_opportunities) > 0)
            <div class="space-y-4">
                @foreach($coaching_opportunities as $opportunity)
                <div class="p-4 rounded-xl border-l-4 
                    {{ $opportunity['priority'] == 'high' ? 'border-red-500 bg-red-50' : '' }}
                    {{ $opportunity['priority'] == 'medium' ? 'border-yellow-500 bg-yellow-50' : '' }}
                    {{ $opportunity['priority'] == 'low' ? 'border-blue-500 bg-blue-50' : '' }}">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <span class="text-sm font-medium text-gray-500 mr-3">{{ $opportunity['agent_name'] }}</span>
                                <span class="px-2 py-1 text-xs rounded-full
                                    {{ $opportunity['priority'] == 'high' ? 'bg-red-100 text-red-800' : '' }}
                                    {{ $opportunity['priority'] == 'medium' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $opportunity['priority'] == 'low' ? 'bg-blue-100 text-blue-800' : '' }}">
                                    {{ ucfirst($opportunity['priority']) }} Priority
                                </span>
                            </div>
                            <h4 class="font-semibold text-gray-800 mb-1">{{ $opportunity['title'] }}</h4>
                            <p class="text-sm text-gray-600 mb-2">{{ $opportunity['description'] }}</p>
                            <p class="text-sm text-indigo-600 mb-2">{{ $opportunity['impact'] }}</p>
                            <div class="flex items-center gap-4 text-xs">
                                <span class="text-gray-500">Current: <span class="font-bold">{{ $opportunity['metric'] }}{{ strpos($opportunity['title'], 'Rate') ? '%' : (strpos($opportunity['title'], 'Time') ? ' min' : '') }}</span></span>
                                <span class="text-gray-500">Target: <span class="font-bold">{{ $opportunity['target'] }}{{ strpos($opportunity['title'], 'Rate') ? '%' : (strpos($opportunity['title'], 'Time') ? ' min' : '') }}</span></span>
                                <span class="text-gray-500">Gap: <span class="font-bold text-red-600">{{ $opportunity['target'] - $opportunity['metric'] }}{{ strpos($opportunity['title'], 'Rate') ? '%' : (strpos($opportunity['title'], 'Time') ? ' min' : '') }}</span></span>
                            </div>
                            <div class="mt-3 p-3 bg-white rounded-lg">
                                <p class="text-sm text-gray-700">
                                    <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>
                                    <span class="font-medium">Recommendation:</span> {{ $opportunity['recommendation'] }}
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('analytics.agent-coaching', $opportunity['agent_id']) }}?start_date={{ $date_range['start'] }}&end_date={{ $date_range['end'] }}" 
                           class="ml-4 px-4 py-2 bg-indigo-600 text-white text-sm rounded-xl hover:bg-indigo-700 transition whitespace-nowrap">
                            Coach Agent <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-check-circle text-green-500 text-2xl"></i>
                </div>
                <p class="text-gray-500">No coaching opportunities found! All agents are performing well.</p>
            </div>
        @endif
    </div>

    <!-- Agent Rankings & Gaps -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Agents Needing Coaching -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Agents Needing Coaching</h3>
            <div class="space-y-3">
                @foreach(array_slice($agent_rankings, 0, 5) as $ranking)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center mr-3
                            {{ $loop->index == 0 ? 'bg-red-100 text-red-600' : 'bg-orange-100 text-orange-600' }}">
                            <span class="font-bold text-sm">{{ $loop->index + 1 }}</span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $ranking['agent_name'] }}</p>
                            <p class="text-xs text-gray-500">Score: {{ $ranking['score'] }}/100</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-500">Conv: {{ $ranking['conversion_rate'] }}%</p>
                        <p class="text-xs text-gray-500">Resp: {{ $ranking['response_time'] }} min</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Performance Gaps -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Performance Gaps vs Top Performers</h3>
            <div class="space-y-4">
                @foreach(array_slice($performance_gaps, 0, 5) as $gap)
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="font-medium text-gray-700">{{ $gap['agent_name'] }}</span>
                        <span class="text-xs text-gray-500">Conversion gap: {{ $gap['conversion_gap'] }}%</span>
                    </div>
                    <div class="grid grid-cols-4 gap-2">
                        <div class="text-center">
                            <div class="h-1.5 w-full bg-gray-200 rounded-full overflow-hidden">
                                <div class="h-full bg-red-500 rounded-full" style="width: {{ min(100, abs($gap['conversion_gap'] * 2)) }}%"></div>
                            </div>
                            <span class="text-xs text-gray-500">Conv</span>
                        </div>
                        <div class="text-center">
                            <div class="h-1.5 w-full bg-gray-200 rounded-full overflow-hidden">
                                <div class="h-full bg-orange-500 rounded-full" style="width: {{ min(100, abs($gap['response_gap'] * 2)) }}%"></div>
                            </div>
                            <span class="text-xs text-gray-500">Resp</span>
                        </div>
                        <div class="text-center">
                            <div class="h-1.5 w-full bg-gray-200 rounded-full overflow-hidden">
                                <div class="h-full bg-yellow-500 rounded-full" style="width: {{ min(100, abs($gap['visit_gap'] * 2)) }}%"></div>
                            </div>
                            <span class="text-xs text-gray-500">Visit</span>
                        </div>
                        <div class="text-center">
                            <div class="h-1.5 w-full bg-gray-200 rounded-full overflow-hidden">
                                <div class="h-full bg-blue-500 rounded-full" style="width: {{ min(100, abs($gap['follow_up_gap'] * 2)) }}%"></div>
                            </div>
                            <span class="text-xs text-gray-500">Follow</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Training Recommendations -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Recommended Training</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($training_recommendations as $training)
            <div class="p-4 border border-gray-200 rounded-xl hover:shadow-md transition">
                <div class="flex items-start justify-between mb-2">
                    <span class="px-2 py-1 text-xs rounded-full
                        {{ $training['priority'] == 'high' ? 'bg-red-100 text-red-800' : '' }}
                        {{ $training['priority'] == 'medium' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $training['priority'] == 'low' ? 'bg-blue-100 text-blue-800' : '' }}">
                        {{ ucfirst($training['priority']) }}
                    </span>
                    <span class="text-xs text-gray-400">{{ $training['duration'] }}</span>
                </div>
                <h4 class="font-semibold text-gray-800 mb-1">{{ $training['title'] }}</h4>
                <p class="text-sm text-gray-600 mb-3">{{ $training['description'] }}</p>
                <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-500">{{ $training['format'] }}</span>
                    <button class="text-xs text-indigo-600 hover:text-indigo-800">Assign →</button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection