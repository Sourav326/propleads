@extends('layouts.app')

@section('title', 'Leads')
@section('page-title', 'Leads Management')

@section('content')
<div class="py-4">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <p class="text-gray-500 text-sm">Manage and track all your leads in one place.</p>
        </div>
        <a href="{{ route('leads.create') }}"
           class="inline-flex items-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl transition duration-200 shadow-sm">
            <i class="fas fa-plus mr-2"></i> Add New Lead
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6">
        <form method="GET" action="{{ route('leads.index') }}" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                           class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none text-sm"
                           placeholder="Search by name, email, phone, location...">
                </div>
            </div>
            <div class="sm:w-44">
                <select name="status" class="w-full px-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none text-sm">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $key => $label)
                        <option value="{{ $key }}" {{ ($filters['status'] ?? '') == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:w-44">
                <select name="assigned_to" class="w-full px-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none text-sm">
                    <option value="">All Agents</option>
                    @foreach($agents as $agent)
                        <option value="{{ $agent->id }}" {{ ($filters['assigned_to'] ?? '') == $agent->id ? 'selected' : '' }}>{{ $agent->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-medium hover:bg-indigo-700 transition">
                <i class="fas fa-filter mr-1"></i> Filter
            </button>
            @if(array_filter($filters))
            <a href="{{ route('leads.index') }}" class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-200 transition">
                <i class="fas fa-times mr-1"></i> Clear
            </a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @if($leads->isEmpty())
            <div class="flex flex-col items-center justify-center py-16">
                <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mb-4">
                    <i class="fas fa-user-tie text-gray-400 text-2xl"></i>
                </div>
                <h3 class="text-gray-700 font-semibold text-lg">No leads found</h3>
                <p class="text-gray-500 text-sm mt-1">Start by adding your first lead.</p>
                <a href="{{ route('leads.create') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm rounded-xl hover:bg-indigo-700 transition">
                    <i class="fas fa-plus mr-2"></i> Add Lead
                </a>
            </div>
        @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Lead</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Score</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Budget</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Location</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Assigned To</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($leads as $lead)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                                    <span class="text-indigo-600 font-bold text-sm">{{ strtoupper(substr($lead->name, 0, 1)) }}</span>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800">{{ $lead->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $lead->email ?? $lead->phone ?? '—' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $lead->status_badge_color }}">
                                {{ ucfirst($lead->status) }}
                            </span>
                        </td> 
                        <td class="px-6 py-4">
                            @if($lead->lead_score)
                                <div class="flex items-center">
                                    <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                        <div class="rounded-full h-2 {{ $lead->score_badge }}" style="width: {{ $lead->lead_score }}%"></div>
                                    </div>
                                    <span class="text-xs font-medium {{ $lead->score_badge }} px-2 py-1 rounded-full">
                                        {{ $lead->score_label }}
                                    </span>
                                </div>
                            @else
                                <span class="text-xs text-gray-400">Not scored</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-gray-700 font-medium">
                                {{ $lead->budget ? '$' . number_format($lead->budget, 0) : '—' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 hidden lg:table-cell">
                            <span class="text-sm text-gray-600">{{ $lead->preferred_location ?? '—' }}</span>
                        </td>
                        <td class="px-6 py-4 hidden md:table-cell">
                            @if($lead->assignedTo)
                                <div class="flex items-center">
                                    <div class="w-6 h-6 bg-slate-200 rounded-full flex items-center justify-center mr-2">
                                        <span class="text-slate-600 text-xs font-bold">{{ strtoupper(substr($lead->assignedTo->name, 0, 1)) }}</span>
                                    </div>
                                    <span class="text-sm text-gray-600">{{ $lead->assignedTo->name }}</span>
                                </div>
                            @else
                                <span class="text-gray-400 text-sm">Unassigned</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('leads.show', $lead) }}"
                                   class="p-2 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition"
                                   title="View">
                                    <i class="fas fa-eye text-sm"></i>
                                </a>
                                <a href="{{ route('leads.edit', $lead) }}"
                                   class="p-2 text-gray-400 hover:text-green-600 hover:bg-green-50 rounded-lg transition"
                                   title="Edit">
                                    <i class="fas fa-edit text-sm"></i>
                                </a>
                                <form action="{{ route('leads.destroy', $lead) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this lead?')">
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
            {{ $leads->appends($filters)->links() }}
        </div>
        @endif
    </div>

</div>
@endsection