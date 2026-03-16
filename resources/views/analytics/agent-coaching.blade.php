@extends('layouts.app')

@section('title', 'Coach ' . $agent->name)
@section('page-title', 'Coaching: ' . $agent->name)

@section('content')
<div class="py-4 space-y-6">

    <!-- Header -->
    <!-- Header -->
<div class="flex items-center justify-between">
    <a href="{{ route('analytics.coaching') }}?start_date={{ $date_range['start'] }}&end_date={{ $date_range['end'] }}" 
       class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition">
        <i class="fas fa-arrow-left mr-2"></i> Back to Coaching Dashboard
    </a>
    <div class="flex gap-3">
        <button onclick="window.print()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-xl text-sm hover:bg-gray-200 transition">
            <i class="fas fa-print mr-2"></i> Print Report
        </button>
        <a href="{{ route('analytics.coaching.schedule', $agent->id) }}?start_date={{ $date_range['start'] }}&end_date={{ $date_range['end'] }}" 
           class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-sm hover:bg-indigo-700 transition">
            <i class="fas fa-calendar-plus mr-2"></i> Schedule 1-on-1
        </a>
    </div>
</div>

    <!-- Agent Profile -->
    <div class="bg-gradient-to-r from-indigo-600 to-indigo-800 rounded-2xl p-6 text-white">
        <div class="flex items-center">
            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mr-4">
                <span class="text-indigo-600 font-bold text-2xl">{{ substr($agent->name, 0, 1) }}</span>
            </div>
            <div>
                <h2 class="text-2xl font-bold">{{ $agent->name }}</h2>
                <p class="text-indigo-200">{{ $agent->email }} • Joined {{ $agent->created_at->format('M Y') }}</p>
            </div>
            <div class="ml-auto text-right">
                <p class="text-indigo-200 text-sm">Coaching Score</p>
                <p class="text-3xl font-bold">{{ $metrics['current']['conversion_rate'] }}/100</p>
            </div>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <p class="text-sm text-gray-500 mb-1">Conversion Rate</p>
            <div class="flex items-end justify-between">
                <h3 class="text-3xl font-bold text-indigo-600">{{ $metrics['current']['conversion_rate'] }}%</h3>
                <span class="text-sm {{ $metrics['trends']['conversion_rate'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    <i class="fas {{ $metrics['trends']['conversion_rate'] >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }}"></i>
                    {{ abs($metrics['trends']['conversion_rate']) }}%
                </span>
            </div>
            <p class="text-xs text-gray-400 mt-2">Team avg: {{ round($comparison['team_average']['conversion_rate']) }}%</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <p class="text-sm text-gray-500 mb-1">Response Time</p>
            <div class="flex items-end justify-between">
                <h3 class="text-3xl font-bold text-orange-600">{{ $metrics['current']['avg_response_time'] }} min</h3>
                <span class="text-sm {{ $metrics['trends']['avg_response_time'] <= 0 ? 'text-green-600' : 'text-red-600' }}">
                    <i class="fas {{ $metrics['trends']['avg_response_time'] <= 0 ? 'fa-arrow-down' : 'fa-arrow-up' }}"></i>
                    {{ abs($metrics['trends']['avg_response_time']) }}%
                </span>
            </div>
            <p class="text-xs text-gray-400 mt-2">Team avg: {{ round($comparison['team_average']['avg_response_time']) }} min</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <p class="text-sm text-gray-500 mb-1">Follow-up Rate</p>
            <div class="flex items-end justify-between">
                <h3 class="text-3xl font-bold text-green-600">{{ $metrics['current']['follow_up_rate'] }}%</h3>
                <span class="text-sm {{ $metrics['trends']['follow_up_rate'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    <i class="fas {{ $metrics['trends']['follow_up_rate'] >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }}"></i>
                    {{ abs($metrics['trends']['follow_up_rate']) }}%
                </span>
            </div>
            <p class="text-xs text-gray-400 mt-2">Team avg: {{ round($comparison['team_average']['follow_up_rate']) }}%</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <p class="text-sm text-gray-500 mb-1">Visit Rate</p>
            <div class="flex items-end justify-between">
                <h3 class="text-3xl font-bold text-purple-600">{{ $metrics['current']['visit_rate'] }}%</h3>
                <span class="text-sm {{ $metrics['trends']['visit_rate'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                    <i class="fas {{ $metrics['trends']['visit_rate'] >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }}"></i>
                    {{ abs($metrics['trends']['visit_rate']) }}%
                </span>
            </div>
            <p class="text-xs text-gray-400 mt-2">Team avg: {{ round($comparison['team_average']['visit_rate']) }}%</p>
        </div>
    </div>

    <!-- Coaching Opportunities -->
    @if(count($opportunities) > 0)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-exclamation-triangle mr-2 text-orange-500"></i> Coaching Opportunities
        </h3>
        <div class="space-y-4">
            @foreach($opportunities as $opportunity)
            <div class="p-4 rounded-xl border-l-4 
                {{ $opportunity['type'] == 'danger' ? 'border-red-500 bg-red-50' : '' }}
                {{ $opportunity['type'] == 'warning' ? 'border-yellow-500 bg-yellow-50' : '' }}
                {{ $opportunity['type'] == 'info' ? 'border-blue-500 bg-blue-50' : '' }}">
                <h4 class="font-semibold text-gray-800 mb-1">{{ $opportunity['title'] }}</h4>
                <p class="text-sm text-gray-600 mb-2">{{ $opportunity['description'] }}</p>
                <div class="flex items-center justify-between">
                    <p class="text-sm text-indigo-600">
                        <i class="fas fa-lightbulb mr-1"></i> {{ $opportunity['action'] }}
                    </p>
                    <button class="text-xs bg-indigo-600 text-white px-3 py-1 rounded-lg hover:bg-indigo-700 transition">
                        Mark as Addressed
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Performance Comparison -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Percentile Rankings -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Performance Percentiles</h3>
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span>Conversion Rate</span>
                        <span class="font-bold">{{ $comparison['percentiles']['conversion_rate'] }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                        <div class="bg-indigo-600 h-2.5 rounded-full" style="width: {{ $comparison['percentiles']['conversion_rate'] }}%"></div>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Better than {{ $comparison['percentiles']['conversion_rate'] }}% of agents</p>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span>Response Time (lower is better)</span>
                        <span class="font-bold">{{ 100 - $comparison['percentiles']['response_time'] }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                        <div class="bg-green-600 h-2.5 rounded-full" style="width: {{ 100 - $comparison['percentiles']['response_time'] }}%"></div>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Faster than {{ 100 - $comparison['percentiles']['response_time'] }}% of agents</p>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span>Visit Rate</span>
                        <span class="font-bold">{{ $comparison['percentiles']['visit_rate'] }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                        <div class="bg-purple-600 h-2.5 rounded-full" style="width: {{ $comparison['percentiles']['visit_rate'] }}%"></div>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Better than {{ $comparison['percentiles']['visit_rate'] }}% of agents</p>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span>Follow-up Rate</span>
                        <span class="font-bold">{{ $comparison['percentiles']['follow_up_rate'] }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                        <div class="bg-yellow-600 h-2.5 rounded-full" style="width: {{ $comparison['percentiles']['follow_up_rate'] }}%"></div>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Better than {{ $comparison['percentiles']['follow_up_rate'] }}% of agents</p>
                </div>
            </div>
        </div>

        <!-- vs Team Average -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">vs Team Average</h3>
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span>Conversion Rate</span>
                        <span class="font-bold {{ $metrics['current']['conversion_rate'] >= $comparison['team_average']['conversion_rate'] ? 'text-green-600' : 'text-red-600' }}">
                            {{ $metrics['current']['conversion_rate'] }}% vs {{ round($comparison['team_average']['conversion_rate']) }}%
                        </span>
                    </div>
                    <div class="relative h-8">
                        <div class="absolute left-0 top-0 h-2 bg-gray-200 rounded-full w-full"></div>
                        <div class="absolute left-0 top-0 h-2 bg-indigo-600 rounded-full" style="width: {{ ($metrics['current']['conversion_rate'] / 100) * 100 }}%"></div>
                        <div class="absolute top-0 w-0.5 h-4 bg-red-500" style="left: {{ ($comparison['team_average']['conversion_rate'] / 100) * 100 }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span>Response Time</span>
                        <span class="font-bold {{ $metrics['current']['avg_response_time'] <= $comparison['team_average']['avg_response_time'] ? 'text-green-600' : 'text-red-600' }}">
                            {{ $metrics['current']['avg_response_time'] }} min vs {{ round($comparison['team_average']['avg_response_time']) }} min
                        </span>
                    </div>
                    <div class="relative h-8">
                        <div class="absolute left-0 top-0 h-2 bg-gray-200 rounded-full w-full"></div>
                        <div class="absolute left-0 top-0 h-2 bg-orange-600 rounded-full" style="width: {{ min(100, ($metrics['current']['avg_response_time'] / 120) * 100) }}%"></div>
                        <div class="absolute top-0 w-0.5 h-4 bg-red-500" style="left: {{ min(100, ($comparison['team_average']['avg_response_time'] / 120) * 100) }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Plan -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Coaching Action Plan</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="p-4 border border-gray-200 rounded-xl">
                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mb-3">
                    <i class="fas fa-clock text-red-600"></i>
                </div>
                <h4 class="font-semibold text-gray-800 mb-2">Immediate Actions</h4>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-0.5 mr-2 text-xs"></i>
                        <span>Set up mobile notifications</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-0.5 mr-2 text-xs"></i>
                        <span>Create response templates</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-0.5 mr-2 text-xs"></i>
                        <span>Schedule daily lead review</span>
                    </li>
                </ul>
            </div>
            <div class="p-4 border border-gray-200 rounded-xl">
                <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center mb-3">
                    <i class="fas fa-calendar-week text-yellow-600"></i>
                </div>
                <h4 class="font-semibold text-gray-800 mb-2">This Week</h4>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-start">
                        <i class="fas fa-circle text-yellow-500 mt-1.5 mr-2 text-xs"></i>
                        <span>Role-play closing scenarios</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-circle text-yellow-500 mt-1.5 mr-2 text-xs"></i>
                        <span>Review top 5 lost deals</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-circle text-yellow-500 mt-1.5 mr-2 text-xs"></i>
                        <span>Practice objection handling</span>
                    </li>
                </ul>
            </div>
            <div class="p-4 border border-gray-200 rounded-xl">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mb-3">
                    <i class="fas fa-chart-line text-green-600"></i>
                </div>
                <h4 class="font-semibold text-gray-800 mb-2">Long-term Goals</h4>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-start">
                        <i class="fas fa-circle text-green-500 mt-1.5 mr-2 text-xs"></i>
                        <span>Achieve 40% conversion rate</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-circle text-green-500 mt-1.5 mr-2 text-xs"></i>
                        <span>Reduce response time to 15 min</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-circle text-green-500 mt-1.5 mr-2 text-xs"></i>
                        <span>Complete certification program</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection