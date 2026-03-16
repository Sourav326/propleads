@extends('layouts.app')

@section('title', 'Campaigns')
@section('page-title', 'Marketing Campaigns')

@section('content')
<div class="py-4">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <p class="text-gray-500 text-sm">Create and manage marketing campaigns to nurture your leads.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('templates.index') }}" 
               class="inline-flex items-center px-4 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-200 transition">
                <i class="fas fa-file-alt mr-2"></i> Templates
            </a>
            <a href="{{ route('segments.index') }}" 
               class="inline-flex items-center px-4 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-200 transition">
                <i class="fas fa-users mr-2"></i> Segments
            </a>
            <a href="{{ route('campaigns.create') }}" 
               class="inline-flex items-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl transition shadow-sm">
                <i class="fas fa-plus mr-2"></i> New Campaign
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase">Total Campaigns</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['total'] }}</p>
                </div>
                <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-bullhorn text-indigo-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase">Active</p>
                    <p class="text-2xl font-bold text-green-600">{{ $stats['active'] }}</p>
                </div>
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-play-circle text-green-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase">Completed</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $stats['completed'] }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-circle text-blue-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase">Total Sent</p>
                    <p class="text-2xl font-bold text-purple-600">{{ number_format($stats['total_sent']) }}</p>
                </div>
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-paper-plane text-purple-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6">
        <form method="GET" action="{{ route('campaigns.index') }}" class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-[200px]">
                <select name="status" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none text-sm">
                    <option value="">All Statuses</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                    <option value="sending" {{ request('status') == 'sending' ? 'selected' : '' }}>Sending</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="flex-1 min-w-[200px]">
                <select name="type" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none text-sm">
                    <option value="">All Types</option>
                    <option value="broadcast" {{ request('type') == 'broadcast' ? 'selected' : '' }}>Broadcast</option>
                    <option value="drip" {{ request('type') == 'drip' ? 'selected' : '' }}>Drip Campaign</option>
                    <option value="autoresponder" {{ request('type') == 'autoresponder' ? 'selected' : '' }}>Autoresponder</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-medium hover:bg-indigo-700 transition">
                    <i class="fas fa-filter mr-1"></i> Filter
                </button>
                @if(request()->anyFilled(['status', 'type']))
                <a href="{{ route('campaigns.index') }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-200 transition">
                    <i class="fas fa-times mr-1"></i> Clear
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Campaigns List -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @if($campaigns->isEmpty())
            <div class="flex flex-col items-center justify-center py-16">
                <div class="w-20 h-20 bg-indigo-100 rounded-2xl flex items-center justify-center mb-4">
                    <i class="fas fa-bullhorn text-indigo-400 text-3xl"></i>
                </div>
                <h3 class="text-gray-700 font-semibold text-lg">No campaigns yet</h3>
                <p class="text-gray-500 text-sm mt-1">Create your first marketing campaign to nurture your leads.</p>
                <a href="{{ route('campaigns.create') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm rounded-xl hover:bg-indigo-700 transition">
                    <i class="fas fa-plus mr-2"></i> Create Campaign
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Campaign</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Channel</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Recipients</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Progress</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Scheduled</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($campaigns as $campaign)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div>
                                    <p class="text-sm font-semibold text-gray-800">{{ $campaign->name }}</p>
                                    <p class="text-xs text-gray-500">Created by {{ $campaign->creator?->name ?? 'System' }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                    {{ $campaign->type == 'broadcast' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $campaign->type == 'drip' ? 'bg-purple-100 text-purple-800' : '' }}
                                    {{ $campaign->type == 'autoresponder' ? 'bg-green-100 text-green-800' : '' }}">
                                    {{ ucfirst($campaign->type) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                    {{ $campaign->channel == 'email' ? 'bg-indigo-100 text-indigo-800' : '' }}
                                    {{ $campaign->channel == 'whatsapp' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $campaign->channel == 'sms' ? 'bg-yellow-100 text-yellow-800' : '' }}">
                                    <i class="fas 
                                        {{ $campaign->channel == 'email' ? 'fa-envelope' : '' }}
                                        {{ $campaign->channel == 'whatsapp' ? 'fa-brands fa-whatsapp' : '' }}
                                        {{ $campaign->channel == 'sms' ? 'fa-message' : '' }} mr-1"></i>
                                    {{ ucfirst($campaign->channel) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-gray-800">{{ $campaign->total_recipients }}</p>
                                <p class="text-xs text-gray-500">{{ $campaign->sent_count }} sent</p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-24 bg-gray-200 rounded-full h-2">
                                        <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $campaign->progress_percentage }}%"></div>
                                    </div>
                                    <span class="text-xs text-gray-600">{{ $campaign->progress_percentage }}%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                    {{ $campaign->status == 'draft' ? 'bg-gray-100 text-gray-800' : '' }}
                                    {{ $campaign->status == 'scheduled' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $campaign->status == 'sending' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $campaign->status == 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $campaign->status == 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                    {{ ucfirst($campaign->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-700">{{ $campaign->scheduled_at ? $campaign->scheduled_at->format('M d, Y') : '—' }}</p>
                                <p class="text-xs text-gray-500">{{ $campaign->scheduled_at ? $campaign->scheduled_at->format('g:i A') : '' }}</p>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('campaigns.show', $campaign) }}" 
                                       class="p-2 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition"
                                       title="View">
                                        <i class="fas fa-eye text-sm"></i>
                                    </a>
                                    <a href="{{ route('campaigns.edit', $campaign) }}" 
                                       class="p-2 text-gray-400 hover:text-green-600 hover:bg-green-50 rounded-lg transition"
                                       title="Edit">
                                        <i class="fas fa-edit text-sm"></i>
                                    </a>
                                    <button onclick="duplicateCampaign({{ $campaign->id }})"
                                            class="p-2 text-gray-400 hover:text-purple-600 hover:bg-purple-50 rounded-lg transition"
                                            title="Duplicate">
                                        <i class="fas fa-copy text-sm"></i>
                                    </button>
                                    <form action="{{ route('campaigns.destroy', $campaign) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Are you sure you want to delete this campaign?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition"
                                                title="Delete">
                                            <i class="fas fa-trash text-sm"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $campaigns->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>

<script>
    function duplicateCampaign(campaignId) {
        if (!confirm('Duplicate this campaign?')) return;
        
        fetch(`/campaigns/${campaignId}/duplicate`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = data.redirect;
            }
        });
    }
</script>
@endsection