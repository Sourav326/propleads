@extends('layouts.app')

@section('title', 'Lead Analytics')
@section('page-title', 'Lead Analytics')

@section('content')
<div class="py-4 space-y-6">
    <!-- Date Range Filter -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <form method="GET" action="{{ route('analytics.leads') }}" class="flex flex-wrap items-end gap-4">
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
                <a href="{{ route('analytics.leads') }}" class="px-5 py-2 bg-gray-100 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-200 transition">
                    <i class="fas fa-times mr-2"></i> Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Source Breakdown Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Lead Source Performance</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Source</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Leads</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Conversions</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Conversion Rate</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($source_breakdown as $source)
                    <tr>
                        <td class="px-6 py-4">{{ $source->source ?? 'Other' }}</td>
                        <td class="px-6 py-4">{{ $source->count }}</td>
                        <td class="px-6 py-4">{{ $source->conversions }}</td>
                        <td class="px-6 py-4">
                            @php $rate = $source->count > 0 ? round(($source->conversions / $source->count) * 100, 1) : 0; @endphp
                            <span class="px-2 py-1 text-xs rounded-full {{ $rate > 20 ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $rate }}%
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quality Trends Chart -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Lead Quality Trends</h3>
        <div class="h-80">
            <canvas id="qualityTrendsChart"></canvas>
        </div>
    </div>

    <!-- Response Time Impact -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Response Time Impact on Conversion</h3>
        <div class="h-64">
            <canvas id="responseTimeChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Quality Trends Chart - FIXED for array
    new Chart(document.getElementById('qualityTrendsChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode(array_column($quality_trends, 'week')) !!},
            datasets: [{
                label: 'Average Lead Score',
                data: {!! json_encode(array_column($quality_trends, 'avg_score')) !!},
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100
                }
            }
        }
    });

    // Response Time Chart - FIXED for array
    new Chart(document.getElementById('responseTimeChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_column($response_time_impact, 'time')) !!},
            datasets: [{
                label: 'Conversion Rate (%)',
                data: {!! json_encode(array_column($response_time_impact, 'conversion')) !!},
                backgroundColor: '#10b981',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    title: {
                        display: true,
                        text: 'Conversion Rate %'
                    }
                }
            }
        }
    });
</script>
@endsection