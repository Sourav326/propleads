@extends('layouts.app')

@section('title', 'Analytics Dashboard')
@section('page-title', 'Analytics & Insights')

@section('content')
<div class="py-4 space-y-6">

    <!-- Date Range Filter -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <form method="GET" action="{{ route('analytics.index') }}" class="flex flex-wrap items-end gap-4">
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
                <a href="{{ route('analytics.index') }}" class="px-5 py-2 bg-gray-100 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-200 transition">
                    <i class="fas fa-times mr-2"></i> Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Executive Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Leads Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Total Leads</p>
                    <h3 class="text-3xl font-bold text-gray-800">{{ number_format($executive_summary['current']['leads']) }}</h3>
                    <div class="flex items-center mt-2">
                        @php $trend = $executive_summary['trends']['leads']; @endphp
                        <span class="text-xs {{ $trend >= 0 ? 'text-green-600' : 'text-red-600' }} font-medium">
                            <i class="fas {{ $trend >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }} mr-1"></i>
                            {{ abs($trend) }}%
                        </span>
                        <span class="text-xs text-gray-400 ml-2">vs previous period</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Visits Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Site Visits</p>
                    <h3 class="text-3xl font-bold text-gray-800">{{ number_format($executive_summary['current']['visits']) }}</h3>
                    <div class="flex items-center mt-2">
                        @php $trend = $executive_summary['trends']['visits']; @endphp
                        <span class="text-xs {{ $trend >= 0 ? 'text-green-600' : 'text-red-600' }} font-medium">
                            <i class="fas {{ $trend >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }} mr-1"></i>
                            {{ abs($trend) }}%
                        </span>
                        <span class="text-xs text-gray-400 ml-2">vs previous</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar-check text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Deals Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Deals Won</p>
                    <h3 class="text-3xl font-bold text-gray-800">{{ number_format($executive_summary['current']['deals']) }}</h3>
                    <div class="flex items-center mt-2">
                        @php $trend = $executive_summary['trends']['deals']; @endphp
                        <span class="text-xs {{ $trend >= 0 ? 'text-green-600' : 'text-red-600' }} font-medium">
                            <i class="fas {{ $trend >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }} mr-1"></i>
                            {{ abs($trend) }}%
                        </span>
                        <span class="text-xs text-gray-400 ml-2">vs previous</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-trophy text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Revenue Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Revenue</p>
                    <h3 class="text-3xl font-bold text-gray-800">${{ number_format($executive_summary['current']['revenue']) }}</h3>
                    <div class="flex items-center mt-2">
                        @php $trend = $executive_summary['trends']['revenue']; @endphp
                        <span class="text-xs {{ $trend >= 0 ? 'text-green-600' : 'text-red-600' }} font-medium">
                            <i class="fas {{ $trend >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }} mr-1"></i>
                            {{ abs($trend) }}%
                        </span>
                        <span class="text-xs text-gray-400 ml-2">vs previous</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-dollar-sign text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Metrics Row -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <p class="text-sm text-gray-500 mb-1">Conversion Rate</p>
            <h3 class="text-3xl font-bold text-indigo-600">{{ $executive_summary['conversion_rate'] }}%</h3>
            <p class="text-xs text-gray-400 mt-2">Lead to deal conversion</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <p class="text-sm text-gray-500 mb-1">Avg. Deal Size</p>
            <h3 class="text-3xl font-bold text-indigo-600">${{ number_format($executive_summary['avg_deal_size']) }}</h3>
            <p class="text-xs text-gray-400 mt-2">Per closed deal</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <p class="text-sm text-gray-500 mb-1">Pipeline Value</p>
            <h3 class="text-3xl font-bold text-indigo-600">${{ number_format($financial_analytics['pipeline_value']) }}</h3>
            <p class="text-xs text-gray-400 mt-2">In qualified/proposal stage</p>
        </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Lead Source Breakdown -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Lead Sources</h3>
                <a href="{{ route('analytics.leads') }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                    View Details <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="h-64">
                <canvas id="leadSourcesChart"></canvas>
            </div>
        </div>

        <!-- Lead Quality Distribution -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Lead Quality</h3>
                <span class="text-xs text-gray-500">By lead score</span>
            </div>
            <div class="h-64">
                <canvas id="leadQualityChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Charts Row 2 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Daily Lead Trends -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Daily Lead Trends</h3>
            <div class="h-64">
                <canvas id="dailyTrendsChart"></canvas>
            </div>
        </div>

        <!-- Agent Performance -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Top Agents</h3>
                <a href="{{ route('analytics.agents') }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            <div class="space-y-3">
                @foreach(array_slice($agent_analytics, 0, 5) as $agent)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center mr-3">
                            <span class="text-indigo-600 font-bold text-sm">{{ substr($agent['name'], 0, 1) }}</span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">{{ $agent['name'] }}</p>
                            <p class="text-xs text-gray-500">{{ $agent['deals'] }} deals | {{ $agent['conversion_rate'] }}% conv</p>
                        </div>
                    </div>
                    <span class="text-sm font-semibold text-green-600">{{ $agent['conversion_rate'] }}%</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Funnel Analytics -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Conversion Funnel</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            @php
                $funnel = $funnel_analytics['stages'];
                $rates = $funnel_analytics['conversion_rates'];
            @endphp
            <div class="text-center p-4 bg-blue-50 rounded-xl">
                <p class="text-xs text-gray-500">Leads</p>
                <p class="text-2xl font-bold text-blue-600">{{ number_format($funnel['leads']) }}</p>
            </div>
            <div class="text-center p-4 bg-indigo-50 rounded-xl">
                <p class="text-xs text-gray-500">Qualified</p>
                <p class="text-2xl font-bold text-indigo-600">{{ number_format($funnel['qualified']) }}</p>
                <p class="text-xs text-green-600">{{ $rates['lead_to_qualified'] }}%</p>
            </div>
            <div class="text-center p-4 bg-purple-50 rounded-xl">
                <p class="text-xs text-gray-500">Visits</p>
                <p class="text-2xl font-bold text-purple-600">{{ number_format($funnel['visits']) }}</p>
                <p class="text-xs text-green-600">{{ $rates['qualified_to_visit'] }}%</p>
            </div>
            <div class="text-center p-4 bg-green-50 rounded-xl">
                <p class="text-xs text-gray-500">Deals</p>
                <p class="text-2xl font-bold text-green-600">{{ number_format($funnel['deals']) }}</p>
                <p class="text-xs text-green-600">{{ $rates['visit_to_deal'] }}%</p>
            </div>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
            <div class="bg-blue-600 h-4" style="width: 100%"></div>
            <div class="bg-indigo-600 h-4" style="width: {{ $rates['lead_to_qualified'] }}%"></div>
            <div class="bg-purple-600 h-4" style="width: {{ $rates['qualified_to_visit'] }}%"></div>
            <div class="bg-green-600 h-4" style="width: {{ $rates['visit_to_deal'] }}%"></div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="{{ route('analytics.leads') }}" class="flex flex-col items-center justify-center p-5 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl border border-blue-100 hover:shadow-md transition">
            <i class="fas fa-users text-blue-600 text-2xl mb-2"></i>
            <span class="text-sm font-medium text-blue-700">Lead Analytics</span>
        </a>
        <a href="{{ route('analytics.agents') }}" class="flex flex-col items-center justify-center p-5 bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl border border-green-100 hover:shadow-md transition">
            <i class="fas fa-user-tie text-green-600 text-2xl mb-2"></i>
            <span class="text-sm font-medium text-green-700">Agent Performance</span>
        </a>
        <a href="{{ route('analytics.export', ['type' => 'leads']) }}?start_date={{ $date_range['start'] }}&end_date={{ $date_range['end'] }}" 
           class="flex flex-col items-center justify-center p-5 bg-gradient-to-br from-purple-50 to-violet-50 rounded-2xl border border-purple-100 hover:shadow-md transition">
            <i class="fas fa-download text-purple-600 text-2xl mb-2"></i>
            <span class="text-sm font-medium text-purple-700">Export Data</span>
        </a>
        <a href="#" class="flex flex-col items-center justify-center p-5 bg-gradient-to-br from-yellow-50 to-amber-50 rounded-2xl border border-yellow-100 hover:shadow-md transition">
            <i class="fas fa-file-pdf text-yellow-600 text-2xl mb-2"></i>
            <span class="text-sm font-medium text-yellow-700">Generate Report</span>
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Lead Sources Chart
    new Chart(document.getElementById('leadSourcesChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($lead_analytics['sources']->pluck('source')->map(fn($s) => $s ?? 'Other')) !!},
            datasets: [{
                data: {!! json_encode($lead_analytics['sources']->pluck('total')) !!},
                backgroundColor: ['#4f46e5', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    // Lead Quality Chart
    new Chart(document.getElementById('leadQualityChart'), {
        type: 'bar',
        data: {
            labels: ['Hot (80+)', 'Warm (60-79)', 'Cold (<60)'],
            datasets: [{
                data: [
                    {{ $lead_analytics['quality']['hot'] }},
                    {{ $lead_analytics['quality']['warm'] }},
                    {{ $lead_analytics['quality']['cold'] }}
                ],
                backgroundColor: ['#ef4444', '#f59e0b', '#6b7280'],
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // Daily Trends Chart
    new Chart(document.getElementById('dailyTrendsChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode($lead_analytics['daily_trends']->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('M d'))) !!},
            datasets: [{
                label: 'Leads',
                data: {!! json_encode($lead_analytics['daily_trends']->pluck('count')) !!},
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
@endsection