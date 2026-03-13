@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="py-4">

    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-indigo-600 to-indigo-800 rounded-2xl p-6 mb-8 text-white shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold">Welcome back, {{ auth()->user()->name }}! 👋</h2>
                <p class="text-indigo-200 mt-1">Here's an overview of your leads pipeline for {{ auth()->user()->company->name ?? '' }}.</p>
            </div>
            <div class="hidden md:block">
                <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-chart-line text-3xl text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
                <span class="text-2xl font-bold text-gray-800">{{ $stats['total'] }}</span>
            </div>
            <p class="text-gray-600 text-sm font-medium">Total Leads</p>
            <p class="text-xs text-gray-400 mt-1">All time leads</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-star text-yellow-600 text-xl"></i>
                </div>
                <span class="text-2xl font-bold text-gray-800">{{ $stats['new'] }}</span>
            </div>
            <p class="text-gray-600 text-sm font-medium">New Leads</p>
            <p class="text-xs text-gray-400 mt-1">Awaiting contact</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-trophy text-green-600 text-xl"></i>
                </div>
                <span class="text-2xl font-bold text-gray-800">{{ $stats['won'] }}</span>
            </div>
            <p class="text-gray-600 text-sm font-medium">Won Leads</p>
            <p class="text-xs text-gray-400 mt-1">Closed successfully</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-dollar-sign text-purple-600 text-xl"></i>
                </div>
                <span class="text-2xl font-bold text-gray-800">${{ number_format($stats['won_budget'], 0) }}</span>
            </div>
            <p class="text-gray-600 text-sm font-medium">Won Budget</p>
            <p class="text-xs text-gray-400 mt-1">Total closed value</p>
        </div>
    </div>

    <!-- Pipeline Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Status Breakdown -->
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-5">
                <i class="fas fa-funnel-dollar mr-2 text-indigo-500"></i>Pipeline Breakdown
            </h3>
            <div class="space-y-4">
                @foreach([['label' => 'New', 'key' => 'new', 'color' => 'bg-blue-500', 'light' => 'bg-blue-100'], ['label' => 'Contacted', 'key' => 'contacted', 'color' => 'bg-yellow-500', 'light' => 'bg-yellow-100'], ['label' => 'Qualified', 'key' => 'qualified', 'color' => 'bg-purple-500', 'light' => 'bg-purple-100'], ['label' => 'Won', 'key' => 'won', 'color' => 'bg-green-500', 'light' => 'bg-green-100'], ['label' => 'Lost', 'key' => 'lost', 'color' => 'bg-red-500', 'light' => 'bg-red-100']] as $item)
                <div class="flex items-center">
                    <div class="w-24 text-sm text-gray-600 font-medium">{{ $item['label'] }}</div>
                    <div class="flex-1 mx-3">
                        <div class="h-2 {{ $item['light'] }} rounded-full overflow-hidden">
                            @if($stats['total'] > 0)
                            <div class="h-full {{ $item['color'] }} rounded-full" style="width: {{ round(($stats[$item['key']] / $stats['total']) * 100) }}%"></div>
                            @endif
                        </div>
                    </div>
                    <div class="w-8 text-right text-sm font-semibold text-gray-700">{{ $stats[$item['key']] }}</div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-5">
                <i class="fas fa-bolt mr-2 text-indigo-500"></i>Quick Actions
            </h3>
            <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('leads.create') }}"
                   class="flex flex-col items-center justify-center p-5 bg-indigo-50 rounded-xl hover:bg-indigo-100 transition group">
                    <div class="w-12 h-12 bg-indigo-600 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                        <i class="fas fa-user-plus text-white text-lg"></i>
                    </div>
                    <span class="text-sm font-medium text-indigo-700">Add Lead</span>
                </a>

                <a href="{{ route('leads.index') }}"
                   class="flex flex-col items-center justify-center p-5 bg-green-50 rounded-xl hover:bg-green-100 transition group">
                    <div class="w-12 h-12 bg-green-600 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                        <i class="fas fa-list text-white text-lg"></i>
                    </div>
                    <span class="text-sm font-medium text-green-700">View All Leads</span>
                </a>

                <a href="{{ route('leads.index') }}?status=won"
                   class="flex flex-col items-center justify-center p-5 bg-yellow-50 rounded-xl hover:bg-yellow-100 transition group">
                    <div class="w-12 h-12 bg-yellow-500 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                        <i class="fas fa-trophy text-white text-lg"></i>
                    </div>
                    <span class="text-sm font-medium text-yellow-700">Won Deals</span>
                </a>

                <a href="{{ route('profile.edit') }}"
                   class="flex flex-col items-center justify-center p-5 bg-purple-50 rounded-xl hover:bg-purple-100 transition group">
                    <div class="w-12 h-12 bg-purple-600 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                        <i class="fas fa-cog text-white text-lg"></i>
                    </div>
                    <span class="text-sm font-medium text-purple-700">Settings</span>
                </a>
            </div>
        </div>
    </div>

</div>
@endsection