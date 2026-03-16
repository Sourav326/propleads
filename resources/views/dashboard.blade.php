@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="py-4 space-y-6">

    <!-- Welcome Banner with Quick Stats -->
    <div class="bg-gradient-to-r from-indigo-600 via-indigo-700 to-purple-800 rounded-2xl p-6 text-white shadow-xl relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mt-20 -mr-20"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-black/10 rounded-full -mb-16 -ml-16"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <div class="flex items-center space-x-2 mb-2">
                    <span class="px-3 py-1 bg-white/20 rounded-full text-xs font-medium">Real Estate CRM</span>
                    <span class="px-3 py-1 bg-green-400/20 rounded-full text-xs font-medium text-green-200">Live</span>
                </div>
                <h2 class="text-3xl font-bold mb-2">Welcome back, {{ auth()->user()->name }}! 👋</h2>
                <p class="text-indigo-200 text-lg">{{ auth()->user()->company->name ?? 'Your Company' }}</p>
            </div>
            <div class="mt-4 md:mt-0 flex items-center space-x-4">
                <div class="text-right">
                    <p class="text-sm text-indigo-200">{{ now()->format('l, F j, Y') }}</p>
                    <p class="text-2xl font-bold">{{ now()->format('h:i A') }}</p>
                </div>
                <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                    <i class="fas fa-chart-line text-3xl text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI Cards with Icons and Trends -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
        <!-- Total Leads Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-start justify-between mb-3">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/20">
                    <i class="fas fa-users text-white text-xl"></i>
                </div>
                <span class="text-xs font-semibold text-green-600 bg-green-50 px-2 py-1 rounded-full">+12%</span>
            </div>
            <p class="text-3xl font-bold text-gray-800 mb-1">{{ $stats['total'] }}</p>
            <p class="text-sm text-gray-500">Total Leads</p>
            <div class="mt-3 h-1 w-full bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full w-3/4 bg-blue-500 rounded-full"></div>
            </div>
        </div>

        <!-- Hot Leads Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-start justify-between mb-3">
                <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center shadow-lg shadow-red-500/20">
                    <i class="fas fa-fire text-white text-xl"></i>
                </div>
                <span class="text-xs font-semibold text-red-600 bg-red-50 px-2 py-1 rounded-full">Priority</span>
            </div>
            <p class="text-3xl font-bold text-gray-800 mb-1">{{ $scoreDistribution['hot'] }}</p>
            <p class="text-sm text-gray-500">Hot Leads</p>
            <div class="mt-3 flex items-center text-xs text-red-600">
                <i class="fas fa-arrow-up mr-1"></i>
                <span>Needs immediate attention</span>
            </div>
        </div>

        <!-- Warm Leads Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-start justify-between mb-3">
                <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-orange-500/20">
                    <i class="fas fa-sun text-white text-xl"></i>
                </div>
                <span class="text-xs font-semibold text-orange-600 bg-orange-50 px-2 py-1 rounded-full">Follow Up</span>
            </div>
            <p class="text-3xl font-bold text-gray-800 mb-1">{{ $scoreDistribution['warm'] }}</p>
            <p class="text-sm text-gray-500">Warm Leads</p>
            <div class="mt-3 flex items-center text-xs text-orange-600">
                <i class="fas fa-clock mr-1"></i>
                <span>Follow up within 3 days</span>
            </div>
        </div>

        <!-- Won Leads Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-start justify-between mb-3">
                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg shadow-green-500/20">
                    <i class="fas fa-trophy text-white text-xl"></i>
                </div>
                <span class="text-xs font-semibold text-green-600 bg-green-50 px-2 py-1 rounded-full">{{ round(($stats['won']/$stats['total'])*100) }}%</span>
            </div>
            <p class="text-3xl font-bold text-gray-800 mb-1">{{ $stats['won'] }}</p>
            <p class="text-sm text-gray-500">Won Deals</p>
            <p class="text-xs text-gray-400 mt-2">${{ number_format($stats['won_budget'], 0) }} total value</p>
        </div>

        <!-- Conversion Rate Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
            <div class="flex items-start justify-between mb-3">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg shadow-purple-500/20">
                    <i class="fas fa-chart-line text-white text-xl"></i>
                </div>
                <span class="text-xs font-semibold text-purple-600 bg-purple-50 px-2 py-1 rounded-full">Target</span>
            </div>
            @php
                $conversionRate = $stats['total'] > 0 ? round(($stats['won'] / $stats['total']) * 100) : 0;
            @endphp
            <p class="text-3xl font-bold text-gray-800 mb-1">{{ $conversionRate }}%</p>
            <p class="text-sm text-gray-500">Conversion Rate</p>
            <div class="mt-3 h-1 w-full bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full w-{{ min($conversionRate, 100) }} bg-purple-500 rounded-full" style="width: {{ $conversionRate }}%"></div>
            </div>
        </div>
    </div>

    <!-- Main Analytics Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Lead Score Distribution with Donut Chart Style -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-chart-pie mr-2 text-indigo-500"></i> Lead Quality Distribution
                </h3>
                <button class="text-gray-400 hover:text-indigo-600 transition" onclick="refreshScores()">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
            
            <!-- Circular Progress Style -->
            <div class="flex justify-center mb-6">
                <div class="relative w-40 h-40">
                    <svg class="w-full h-full" viewBox="0 0 100 100">
                        <!-- Background circle -->
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#f3f4f6" stroke-width="10"/>
                        <!-- Hot segment -->
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#ef4444" stroke-width="10" 
                                stroke-dasharray="{{ ($scoreDistribution['hot']/$scoreDistribution['total'])*251 }} 251" 
                                stroke-dashoffset="0" stroke-linecap="round" 
                                transform="rotate(-90 50 50)"/>
                        <!-- Warm segment -->
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#f97316" stroke-width="10" 
                                stroke-dasharray="{{ ($scoreDistribution['warm']/$scoreDistribution['total'])*251 }} 251" 
                                stroke-dashoffset="-{{ ($scoreDistribution['hot']/$scoreDistribution['total'])*251 }}" 
                                stroke-linecap="round" transform="rotate(-90 50 50)"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center flex-col">
                        <span class="text-3xl font-bold text-gray-800">{{ $scoreDistribution['total'] }}</span>
                        <span class="text-xs text-gray-500">Total Leads</span>
                    </div>
                </div>
            </div>

            <div class="space-y-3">
                @foreach([
                    ['color' => 'red', 'label' => 'Hot Leads (80-100)', 'count' => $scoreDistribution['hot'], 'percentage' => $scoreDistribution['total'] > 0 ? round(($scoreDistribution['hot']/$scoreDistribution['total'])*100) : 0],
                    ['color' => 'orange', 'label' => 'Warm Leads (60-79)', 'count' => $scoreDistribution['warm'], 'percentage' => $scoreDistribution['total'] > 0 ? round(($scoreDistribution['warm']/$scoreDistribution['total'])*100) : 0],
                    ['color' => 'yellow', 'label' => 'Cold Leads (40-59)', 'count' => $scoreDistribution['cold'], 'percentage' => $scoreDistribution['total'] > 0 ? round(($scoreDistribution['cold']/$scoreDistribution['total'])*100) : 0],
                    ['color' => 'blue', 'label' => 'Qualified (20-39)', 'count' => $scoreDistribution['qualified'], 'percentage' => $scoreDistribution['total'] > 0 ? round(($scoreDistribution['qualified']/$scoreDistribution['total'])*100) : 0],
                    ['color' => 'gray', 'label' => 'New/Unscored', 'count' => $scoreDistribution['new'], 'percentage' => $scoreDistribution['total'] > 0 ? round(($scoreDistribution['new']/$scoreDistribution['total'])*100) : 0]
                ] as $item)
                <div>
                    <div class="flex items-center justify-between text-sm mb-1">
                        <div class="flex items-center">
                            <span class="w-2 h-2 rounded-full bg-{{ $item['color'] }}-500 mr-2"></span>
                            <span class="text-gray-600">{{ $item['label'] }}</span>
                        </div>
                        <span class="font-medium text-gray-800">{{ $item['count'] }} ({{ $item['percentage'] }}%)</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2 overflow-hidden">
                        <div class="bg-{{ $item['color'] }}-500 h-2 rounded-full transition-all duration-500" style="width: {{ $item['percentage'] }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="mt-6 grid grid-cols-2 gap-3">
                <a href="{{ route('leads.index', ['score' => 'hot']) }}" 
                   class="flex items-center justify-center space-x-2 px-3 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-xl text-sm hover:from-red-600 hover:to-red-700 transition shadow-md shadow-red-500/20">
                    <i class="fas fa-fire"></i>
                    <span>Hot Leads</span>
                </a>
                <button onclick="scoreAllLeads()" 
                   class="flex items-center justify-center space-x-2 px-3 py-2 bg-gradient-to-r from-indigo-500 to-indigo-600 text-white rounded-xl text-sm hover:from-indigo-600 hover:to-indigo-700 transition shadow-md shadow-indigo-500/20">
                    <i class="fas fa-sync-alt"></i>
                    <span>Re-score All</span>
                </button>
            </div>
        </div>

        <!-- Pipeline Breakdown with Visual Progress -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-funnel-dollar mr-2 text-indigo-500"></i> Sales Pipeline
                </h3>
                <div class="flex items-center space-x-2">
                    <span class="text-xs text-gray-500">Total Value:</span>
                    <span class="text-sm font-bold text-indigo-600">${{ number_format($stats['total_budget'], 0) }}</span>
                </div>
            </div>

            @php
                $pipelineStages = [
                    ['label' => 'New', 'key' => 'new', 'color' => 'blue', 'icon' => 'fas fa-star', 'value' => $stats['new']],
                    ['label' => 'Contacted', 'key' => 'contacted', 'color' => 'yellow', 'icon' => 'fas fa-phone', 'value' => $stats['contacted']],
                    ['label' => 'Qualified', 'key' => 'qualified', 'color' => 'purple', 'icon' => 'fas fa-check-circle', 'value' => $stats['qualified']],
                    ['label' => 'Won', 'key' => 'won', 'color' => 'green', 'icon' => 'fas fa-trophy', 'value' => $stats['won']],
                    ['label' => 'Lost', 'key' => 'lost', 'color' => 'red', 'icon' => 'fas fa-times-circle', 'value' => $stats['lost']]
                ];
            @endphp

            <div class="grid grid-cols-5 gap-3 mb-6">
                @foreach($pipelineStages as $stage)
                <div class="text-center p-3 rounded-xl {{ $stats['total'] > 0 ? 'bg-' . $stage['color'] . '-50' : 'bg-gray-50' }}">
                    <i class="{{ $stage['icon'] }} text-{{ $stage['color'] }}-500 mb-2"></i>
                    <p class="text-xs text-gray-500">{{ $stage['label'] }}</p>
                    <p class="text-lg font-bold text-{{ $stage['color'] }}-600">{{ $stage['value'] }}</p>
                </div>
                @endforeach
            </div>

            <div class="space-y-4">
                @foreach($pipelineStages as $stage)
                <div class="group hover:bg-gray-50 p-2 rounded-xl transition">
                    <div class="flex items-center">
                        <div class="w-24 text-sm text-gray-600 font-medium">{{ $stage['label'] }}</div>
                        <div class="flex-1 mx-3">
                            <div class="h-3 {{ 'bg-' . $stage['color'] . '-100' }} rounded-full overflow-hidden shadow-inner">
                                @if($stats['total'] > 0)
                                <div class="h-full {{ 'bg-' . $stage['color'] . '-500' }} rounded-full transition-all duration-500 group-hover:scale-y-110" 
                                     style="width: {{ round(($stats[$stage['key']] / $stats['total']) * 100) }}%"></div>
                                @endif
                            </div>
                        </div>
                        <div class="w-16 text-right">
                            <span class="text-sm font-semibold text-gray-700">{{ $stats[$stage['key']] }}</span>
                            <span class="text-xs text-gray-400 ml-1">({{ $stats['total'] > 0 ? round(($stats[$stage['key']] / $stats['total']) * 100) : 0 }}%)</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pipeline Tips -->
            <div class="mt-6 p-4 bg-gradient-to-r from-indigo-50 to-purple-50 rounded-xl border border-indigo-100">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-lightbulb text-indigo-600"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-indigo-900">Pipeline Insight</p>
                        <p class="text-xs text-indigo-700">
                            @if($stats['new'] > 0)
                                You have {{ $stats['new'] }} new leads waiting for contact. Reach out to them today!
                            @elseif($stats['qualified'] > 0)
                                Great job! {{ $stats['qualified'] }} qualified leads are ready for the next step.
                            @else
                                Start adding leads to build your pipeline and track progress.
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Leads Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-user-plus mr-2 text-indigo-500"></i> Recent Leads
                    <span class="ml-3 text-xs bg-indigo-50 text-indigo-600 px-2 py-1 rounded-full">{{ $recentLeads->count() }} new</span>
                </h3>
                <a href="{{ route('leads.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 flex items-center">
                    View All <i class="fas fa-arrow-right ml-1 text-xs"></i>
                </a>
            </div>
            
            <div class="space-y-3">
                @forelse($recentLeads as $lead)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl hover:bg-indigo-50 transition group cursor-pointer" onclick="window.location='{{ route('leads.show', $lead) }}'">
                    <div class="flex items-center flex-1">
                        <div class="relative">
                            <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-md">
                                {{ strtoupper(substr($lead->name, 0, 1)) }}
                            </div>
                            <span class="absolute -bottom-1 -right-1 w-3 h-3 bg-green-400 border-2 border-white rounded-full"></span>
                        </div>
                        <div class="ml-3 flex-1">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-semibold text-gray-800">{{ $lead->name }}</p>
                                <p class="text-xs text-gray-400">{{ $lead->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="flex items-center space-x-2 mt-1">
                                @if($lead->lead_score)
                                <span class="text-xs px-2 py-0.5 rounded-full {{ app(\App\Services\LeadScoringService::class)->getScoreBadgeClass($lead->lead_score) }}">
                                    Score: {{ $lead->lead_score }}
                                </span>
                                @endif
                                <span class="text-xs text-gray-500">{{ $lead->status }}</span>
                            </div>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400 group-hover:text-indigo-600 transition"></i>
                </div>
                @empty
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-users text-gray-400 text-2xl"></i>
                    </div>
                    <p class="text-sm text-gray-500">No recent leads</p>
                    <a href="{{ route('leads.create') }}" class="text-xs text-indigo-600 hover:text-indigo-800 mt-2 inline-block">
                        Add your first lead →
                    </a>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Upcoming Visits Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-calendar-check mr-2 text-indigo-500"></i> Upcoming Visits
                    <span class="ml-3 text-xs bg-green-50 text-green-600 px-2 py-1 rounded-full">{{ $upcomingVisits->count() }} scheduled</span>
                </h3>
                <a href="{{ route('visits.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 flex items-center">
                    View All <i class="fas fa-arrow-right ml-1 text-xs"></i>
                </a>
            </div>

            <div class="space-y-3">
                @forelse($upcomingVisits as $visit)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl hover:bg-green-50 transition group cursor-pointer" onclick="window.location='{{ route('visits.show', $visit) }}'">
                    <div class="flex items-center flex-1">
                        <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-md">
                            <i class="fas fa-home text-white"></i>
                        </div>
                        <div class="ml-3 flex-1">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-semibold text-gray-800">{{ $visit->lead->name }}</p>
                                <p class="text-xs font-medium text-green-600">{{ $visit->scheduled_at->format('g:i A') }}</p>
                            </div>
                            <div class="flex items-center space-x-2 mt-1">
                                <span class="text-xs text-gray-500">{{ $visit->property->title }}</span>
                                <span class="text-xs text-gray-300">•</span>
                                <span class="text-xs text-gray-500">{{ $visit->scheduled_at->format('M d') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-xs px-2 py-1 rounded-full {{ $visit->status_color }}">{{ $visit->status }}</span>
                        <i class="fas fa-chevron-right text-gray-400 group-hover:text-green-600 transition"></i>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-calendar-times text-gray-400 text-2xl"></i>
                    </div>
                    <p class="text-sm text-gray-500">No upcoming visits</p>
                    <a href="{{ route('visits.create') }}" class="text-xs text-indigo-600 hover:text-indigo-800 mt-2 inline-block">
                        Schedule a visit →
                    </a>
                </div>
                @endforelse
            </div>

            <!-- Mini Calendar Preview -->
            @if($upcomingVisits->count() > 0)
            <div class="mt-4 p-3 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-clock text-green-600"></i>
                        <span class="text-xs text-green-700">Next visit in</span>
                    </div>
                    <span class="text-sm font-bold text-green-700">
                        {{ \Carbon\Carbon::parse($upcomingVisits->first()->scheduled_at)->diffForHumans() }}
                    </span>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Quick Actions with Enhanced Design -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4">
        <a href="{{ route('leads.create') }}"
           class="group flex flex-col items-center justify-center p-6 bg-gradient-to-br from-indigo-50 to-blue-50 rounded-2xl border border-indigo-100 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
            <div class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform shadow-lg shadow-indigo-500/30">
                <i class="fas fa-user-plus text-white text-xl"></i>
            </div>
            <span class="text-sm font-semibold text-indigo-700">Add New Lead</span>
            <span class="text-xs text-indigo-500 mt-1">Create lead manually</span>
        </a>

        <a href="{{ route('properties.create') }}"
           class="group flex flex-col items-center justify-center p-6 bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl border border-green-100 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
            <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform shadow-lg shadow-green-500/30">
                <i class="fas fa-home text-white text-xl"></i>
            </div>
            <span class="text-sm font-semibold text-green-700">Add Property</span>
            <span class="text-xs text-green-500 mt-1">List new property</span>
        </a>

        <a href="{{ route('visits.create') }}"
           class="group flex flex-col items-center justify-center p-6 bg-gradient-to-br from-purple-50 to-violet-50 rounded-2xl border border-purple-100 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
            <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform shadow-lg shadow-purple-500/30">
                <i class="fas fa-calendar-plus text-white text-xl"></i>
            </div>
            <span class="text-sm font-semibold text-purple-700">Schedule Visit</span>
            <span class="text-xs text-purple-500 mt-1">Book property viewing</span>
        </a>

        <button onclick="scoreAllLeads()"
           class="group flex flex-col items-center justify-center p-6 bg-gradient-to-br from-yellow-50 to-amber-50 rounded-2xl border border-yellow-100 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
            <div class="w-14 h-14 bg-gradient-to-br from-yellow-500 to-amber-600 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform shadow-lg shadow-yellow-500/30">
                <i class="fas fa-calculator text-white text-xl"></i>
            </div>
            <span class="text-sm font-semibold text-yellow-700">Score Leads</span>
            <span class="text-xs text-yellow-500 mt-1">Recalculate scores</span>
        </button>
    </div>
</div>

<script>
function scoreAllLeads() {
    if (!confirm('This will recalculate scores for all leads. Continue?')) return;
    
    fetch('{{ route("leads.score-all") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message with animation
            showNotification(`Successfully scored ${data.processed} leads!`, 'success');
            setTimeout(() => location.reload(), 1500);
        }
    })
    .catch(error => {
        showNotification('Error scoring leads', 'error');
        console.error(error);
    });
}

function refreshScores() {
    showNotification('Refreshing dashboard data...', 'info');
    setTimeout(() => location.reload(), 1000);
}

function showNotification(message, type) {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 px-6 py-3 rounded-xl shadow-lg z-50 animate-slide-in ${
        type === 'success' ? 'bg-green-500' : 
        type === 'error' ? 'bg-red-500' : 
        'bg-blue-500'
    } text-white`;
    notification.innerHTML = `
        <div class="flex items-center space-x-2">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}
</script>

<style>
@keyframes slideIn {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.animate-slide-in {
    animation: slideIn 0.3s ease-out;
}
</style>

@endsection