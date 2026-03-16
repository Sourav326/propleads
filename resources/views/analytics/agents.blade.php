@extends('layouts.app')

@section('title', 'Agent Performance Analytics')
@section('page-title', 'Agent Performance Analytics')

@section('content')
<div class="py-4 space-y-6">

    <!-- Date Range Filter -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <form method="GET" action="{{ route('analytics.agents') }}" class="flex flex-wrap items-end gap-4">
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
                <a href="{{ route('analytics.agents') }}" class="px-5 py-2 bg-gray-100 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-200 transition">
                    <i class="fas fa-times mr-2"></i> Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <p class="text-sm text-gray-500 mb-1">Total Agents</p>
            <h3 class="text-3xl font-bold text-gray-800">{{ count($agent_performance) }}</h3>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <p class="text-sm text-gray-500 mb-1">Total Leads</p>
            <h3 class="text-3xl font-bold text-indigo-600">{{ array_sum(array_column($agent_performance, 'leads')) }}</h3>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <p class="text-sm text-gray-500 mb-1">Total Deals</p>
            <h3 class="text-3xl font-bold text-green-600">{{ array_sum(array_column($agent_performance, 'won')) }}</h3>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <p class="text-sm text-gray-500 mb-1">Total Revenue</p>
            <h3 class="text-3xl font-bold text-purple-600">${{ number_format(array_sum(array_column($agent_performance, 'revenue'))) }}</h3>
        </div>
    </div>

    <!-- Agent Leaderboard -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-trophy mr-2 text-yellow-500"></i> Agent Leaderboard
        </h3>
        <div class="space-y-4">
            @foreach($agent_leaderboard as $index => $agent)
            <div class="flex items-center p-4 {{ $index == 0 ? 'bg-yellow-50' : ($index == 1 ? 'bg-gray-50' : ($index == 2 ? 'bg-orange-50' : 'bg-white')) }} rounded-xl">
                <div class="flex items-center justify-center w-10 h-10 rounded-full 
                    {{ $index == 0 ? 'bg-yellow-500' : ($index == 1 ? 'bg-gray-400' : ($index == 2 ? 'bg-orange-500' : 'bg-indigo-100')) }} 
                    text-white font-bold mr-4">
                    {{ $index + 1 }}
                </div>
                <div class="flex-1 grid grid-cols-1 md:grid-cols-6 gap-4 items-center">
                    <div class="col-span-2">
                        <p class="font-semibold text-gray-800">{{ $agent['name'] }}</p>
                        <p class="text-xs text-gray-500">ID: {{ $agent['id'] }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-sm text-gray-500">Leads</p>
                        <p class="font-bold text-indigo-600">{{ $agent['leads'] }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-sm text-gray-500">Visits</p>
                        <p class="font-bold text-purple-600">{{ $agent['visits'] }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-sm text-gray-500">Deals</p>
                        <p class="font-bold text-green-600">{{ $agent['won'] }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-sm text-gray-500">Conversion</p>
                        <p class="font-bold text-blue-600">{{ $agent['conversion'] }}%</p>
                    </div>
                </div>
                @if($index == 0)
                <span class="ml-4 px-3 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">🏆 Top Performer</span>
                @endif
            </div>
            @endforeach
        </div>
    </div>

    <!-- Performance Comparison Chart -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Performance Comparison</h3>
        <div class="h-80">
            <canvas id="performanceChart"></canvas>
        </div>
    </div>

    <!-- Detailed Agent Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-800">Detailed Agent Performance</h3>
            <a href="{{ route('analytics.export', ['type' => 'agents']) }}?start_date={{ $date_range['start'] }}&end_date={{ $date_range['end'] }}" 
               class="px-4 py-2 bg-green-600 text-white text-sm rounded-xl hover:bg-green-700 transition">
                <i class="fas fa-download mr-2"></i> Export CSV
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Agent</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Leads</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Visits</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deals Won</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Conversion Rate</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Revenue</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($agent_performance as $agent)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-indigo-600 font-bold text-sm">{{ substr($agent['name'], 0, 1) }}</span>
                                </div>
                                <span class="font-medium text-gray-800">{{ $agent['name'] }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">{{ $agent['leads'] }}</td>
                        <td class="px-6 py-4">{{ $agent['visits'] }}</td>
                        <td class="px-6 py-4">{{ $agent['won'] }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full 
                                {{ $agent['conversion'] >= 30 ? 'bg-green-100 text-green-800' : 
                                   ($agent['conversion'] >= 20 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ $agent['conversion'] }}%
                            </span>
                        </td>
                        <td class="px-6 py-4">${{ number_format($agent['revenue']) }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('leads.index', ['assigned_to' => $agent['id']]) }}" 
                               class="text-indigo-600 hover:text-indigo-800 text-sm">
                                View Leads <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Agent Insights -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h4 class="font-semibold text-gray-800 mb-3 flex items-center">
                <i class="fas fa-rocket mr-2 text-green-500"></i> Top Performer Tips
            </h4>
            @if(isset($agent_leaderboard[0]))
            <p class="text-sm text-gray-600">
                {{ $agent_leaderboard[0]['name'] }} converts at {{ $agent_leaderboard[0]['conversion'] }}% - 
                {{ $agent_leaderboard[0]['conversion'] > 40 ? 'Exceptional!' : 'Good but can improve' }}
            </p>
            <ul class="mt-3 space-y-2 text-sm text-gray-600">
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 mt-0.5 mr-2 text-xs"></i>
                    <span>Average response time: Under 5 minutes</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 mt-0.5 mr-2 text-xs"></i>
                    <span>Follows up within 24 hours after visits</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check-circle text-green-500 mt-0.5 mr-2 text-xs"></i>
                    <span>Sends personalized property recommendations</span>
                </li>
            </ul>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h4 class="font-semibold text-gray-800 mb-3 flex items-center">
                <i class="fas fa-chart-line mr-2 text-blue-500"></i> Coaching Opportunities
            </h4>
            @php
                $lowPerformers = array_filter($agent_performance, fn($a) => $a['conversion'] < 15);
            @endphp
            @if(count($lowPerformers) > 0)
                <p class="text-sm text-gray-600">{{ count($lowPerformers) }} agents need coaching</p>
                <ul class="mt-3 space-y-2">
                    @foreach(array_slice($lowPerformers, 0, 3) as $agent)
                    <li class="text-sm flex items-center">
                        <i class="fas fa-user text-gray-400 mr-2"></i>
                        {{ $agent['name'] }} - {{ $agent['conversion'] }}% conversion
                    </li>
                    @endforeach
                </ul>
                <button class="mt-3 text-sm text-indigo-600 hover:text-indigo-800">
                    Schedule Training <i class="fas fa-arrow-right ml-1"></i>
                </button>
            @else
                <p class="text-sm text-green-600">All agents performing well! 🎉</p>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h4 class="font-semibold text-gray-800 mb-3 flex items-center">
                <i class="fas fa-calendar-check mr-2 text-purple-500"></i> Team Goals
            </h4>
            @php
                $totalLeads = array_sum(array_column($agent_performance, 'leads'));
                $totalDeals = array_sum(array_column($agent_performance, 'won'));
                $goalProgress = $totalLeads > 0 ? min(100, round(($totalDeals / ($totalLeads * 0.3)) * 100)) : 0;
            @endphp
            <div class="mb-3">
                <div class="flex justify-between text-sm mb-1">
                    <span>Monthly Goal Progress</span>
                    <span class="font-bold">{{ $goalProgress }}%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2.5">
                    <div class="bg-purple-600 h-2.5 rounded-full" style="width: {{ $goalProgress }}%"></div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3 mt-4">
                <div class="text-center">
                    <p class="text-xs text-gray-500">Target Deals</p>
                    <p class="text-lg font-bold text-gray-800">{{ round($totalLeads * 0.3) }}</p>
                </div>
                <div class="text-center">
                    <p class="text-xs text-gray-500">Current Deals</p>
                    <p class="text-lg font-bold text-green-600">{{ $totalDeals }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Performance Comparison Chart
    new Chart(document.getElementById('performanceChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_column($agent_performance, 'name')) !!},
            datasets: [
                {
                    label: 'Leads',
                    data: {!! json_encode(array_column($agent_performance, 'leads')) !!},
                    backgroundColor: '#4f46e5',
                    borderRadius: 8
                },
                {
                    label: 'Deals',
                    data: {!! json_encode(array_column($agent_performance, 'won')) !!},
                    backgroundColor: '#10b981',
                    borderRadius: 8
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Count'
                    }
                }
            }
        }
    });

    // Optional: Add conversion rate chart as a line overlay
    // This would require a second y-axis
</script>
@endsection