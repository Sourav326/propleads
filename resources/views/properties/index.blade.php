@extends('layouts.app')

@section('title', 'Properties')
@section('page-title', 'Property Management')

@section('content')
<div class="py-4">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <p class="text-gray-500 text-sm">Manage your property inventory, track listings, and match with leads.</p>
        </div>
        <a href="{{ route('properties.create') }}"
           class="inline-flex items-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl transition duration-200 shadow-sm">
            <i class="fas fa-plus mr-2"></i> Add New Property
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase">Total</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['total'] ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-building text-blue-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase">Available</p>
                    <p class="text-2xl font-bold text-green-600">{{ $stats['available'] ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase">Sold/Rented</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['sold'] ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-tag text-purple-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase">Featured</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $stats['featured'] ?? 0 }}</p>
                </div>
                <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-star text-yellow-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase">Total Value</p>
                    <p class="text-lg font-bold text-gray-800">${{ number_format($stats['total_value'] ?? 0) }}</p>
                </div>
                <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-dollar-sign text-indigo-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6">
        <form method="GET" action="{{ route('properties.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search -->
                <div class="md:col-span-2">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" name="search" value="{{ $filters['search'] ?? '' }}"
                               class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none text-sm"
                               placeholder="Search by title, location, city...">
                    </div>
                </div>

                <!-- Property Type -->
                <div>
                    <select name="property_type" class="w-full px-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none text-sm">
                        <option value="">All Types</option>
                        <option value="apartment" {{ ($filters['property_type'] ?? '') == 'apartment' ? 'selected' : '' }}>Apartment</option>
                        <option value="house" {{ ($filters['property_type'] ?? '') == 'house' ? 'selected' : '' }}>House</option>
                        <option value="villa" {{ ($filters['property_type'] ?? '') == 'villa' ? 'selected' : '' }}>Villa</option>
                        <option value="commercial" {{ ($filters['property_type'] ?? '') == 'commercial' ? 'selected' : '' }}>Commercial</option>
                        <option value="land" {{ ($filters['property_type'] ?? '') == 'land' ? 'selected' : '' }}>Land</option>
                    </select>
                </div>

                <!-- Transaction Type -->
                <div>
                    <select name="transaction_type" class="w-full px-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none text-sm">
                        <option value="">All Transactions</option>
                        <option value="sale" {{ ($filters['transaction_type'] ?? '') == 'sale' ? 'selected' : '' }}>For Sale</option>
                        <option value="rent" {{ ($filters['transaction_type'] ?? '') == 'rent' ? 'selected' : '' }}>For Rent</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <!-- Min Price -->
                <div>
                    <input type="number" name="min_price" value="{{ $filters['min_price'] ?? '' }}"
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none text-sm"
                           placeholder="Min Price">
                </div>

                <!-- Max Price -->
                <div>
                    <input type="number" name="max_price" value="{{ $filters['max_price'] ?? '' }}"
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none text-sm"
                           placeholder="Max Price">
                </div>

                <!-- Bedrooms -->
                <div>
                    <select name="bedrooms" class="w-full px-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none text-sm">
                        <option value="">Bedrooms</option>
                        <option value="1" {{ ($filters['bedrooms'] ?? '') == '1' ? 'selected' : '' }}>1+ Beds</option>
                        <option value="2" {{ ($filters['bedrooms'] ?? '') == '2' ? 'selected' : '' }}>2+ Beds</option>
                        <option value="3" {{ ($filters['bedrooms'] ?? '') == '3' ? 'selected' : '' }}>3+ Beds</option>
                        <option value="4" {{ ($filters['bedrooms'] ?? '') == '4' ? 'selected' : '' }}>4+ Beds</option>
                        <option value="5" {{ ($filters['bedrooms'] ?? '') == '5' ? 'selected' : '' }}>5+ Beds</option>
                    </select>
                </div>

                <!-- Status -->
                <div>
                    <select name="status" class="w-full px-3 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none text-sm">
                        <option value="">All Status</option>
                        <option value="available" {{ ($filters['status'] ?? '') == 'available' ? 'selected' : '' }}>Available</option>
                        <option value="sold" {{ ($filters['status'] ?? '') == 'sold' ? 'selected' : '' }}>Sold</option>
                        <option value="rented" {{ ($filters['status'] ?? '') == 'rented' ? 'selected' : '' }}>Rented</option>
                        <option value="pending" {{ ($filters['status'] ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>

                <!-- Filter Buttons -->
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-medium hover:bg-indigo-700 transition">
                        <i class="fas fa-filter mr-1"></i> Filter
                    </button>
                    @if(array_filter($filters))
                    <a href="{{ route('properties.index') }}" class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl text-sm font-medium hover:bg-gray-200 transition">
                        <i class="fas fa-times"></i>
                    </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Properties Grid/Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @if($properties->isEmpty())
            <div class="flex flex-col items-center justify-center py-16">
                <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mb-4">
                    <i class="fas fa-home text-gray-400 text-2xl"></i>
                </div>
                <h3 class="text-gray-700 font-semibold text-lg">No properties found</h3>
                <p class="text-gray-500 text-sm mt-1">Start by adding your first property.</p>
                <a href="{{ route('properties.create') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm rounded-xl hover:bg-indigo-700 transition">
                    <i class="fas fa-plus mr-2"></i> Add Property
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Property</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Price</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Location</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Views</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach($properties as $property)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-gray-200 rounded-lg overflow-hidden mr-3 flex-shrink-0">
                                        @if($property->main_image)
                                            <img src="{{ asset('storage/' . $property->main_image) }}" 
                                                 alt="{{ $property->title }}" 
                                                 class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-indigo-100 flex items-center justify-center">
                                                <i class="fas fa-home text-indigo-400"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">{{ $property->title }}</p>
                                        <p class="text-xs text-gray-500">ID: #{{ $property->id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium capitalize
                                    {{ $property->property_type == 'apartment' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $property->property_type == 'house' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $property->property_type == 'villa' ? 'bg-purple-100 text-purple-800' : '' }}
                                    {{ $property->property_type == 'commercial' ? 'bg-orange-100 text-orange-800' : '' }}
                                    {{ $property->property_type == 'land' ? 'bg-yellow-100 text-yellow-800' : '' }}">
                                    {{ ucfirst($property->property_type) }}
                                </span>
                                <p class="text-xs text-gray-500 mt-1">{{ ucfirst($property->transaction_type) }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-semibold text-gray-800">{{ $property->formatted_price }}</p>
                                @if($property->area)
                                <p class="text-xs text-gray-500">{{ number_format($property->area) }} sq ft</p>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-700">{{ $property->city }}</p>
                                <p class="text-xs text-gray-500">{{ Str::limit($property->location, 20) }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                    {{ $property->status == 'available' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $property->status == 'sold' ? 'bg-red-100 text-red-800' : '' }}
                                    {{ $property->status == 'rented' ? 'bg-purple-100 text-purple-800' : '' }}
                                    {{ $property->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}">
                                    {{ ucfirst($property->status) }}
                                </span>
                                @if($property->featured)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 ml-1">
                                    <i class="fas fa-star mr-1 text-xs"></i> Featured
                                </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <span class="text-sm text-gray-700">{{ $property->views_count ?? 0 }}</span>
                                    <i class="fas fa-eye text-gray-400 text-xs"></i>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('properties.show', $property) }}"
                                       class="p-2 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition"
                                       title="View">
                                        <i class="fas fa-eye text-sm"></i>
                                    </a>
                                    <a href="{{ route('properties.edit', $property) }}"
                                       class="p-2 text-gray-400 hover:text-green-600 hover:bg-green-50 rounded-lg transition"
                                       title="Edit">
                                        <i class="fas fa-edit text-sm"></i>
                                    </a>
                                    <button type="button"
                                            onclick="openMatchModal({{ $property->id }})"
                                            class="p-2 text-gray-400 hover:text-purple-600 hover:bg-purple-50 rounded-lg transition"
                                            title="Match with leads">
                                        <i class="fas fa-people-arrows text-sm"></i>
                                    </button>
                                    <form action="{{ route('properties.destroy', $property) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Are you sure you want to delete this property?')">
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
                {{ $properties->appends($filters)->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Match with Leads Modal -->
<div id="matchModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-indigo-100 sm:mx-0 sm:h-10 sm:w-10">
                        <i class="fas fa-people-arrows text-indigo-600"></i>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-semibold text-gray-900" id="modal-title">
                            Match with Leads
                        </h3>
                        <div class="mt-4" id="matchModalContent">
                            <!-- Loader -->
                            <div class="flex justify-center py-8">
                                <i class="fas fa-spinner fa-spin text-indigo-600 text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="button" onclick="closeMatchModal()" class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

@endsection


<script>
   function openMatchModal(propertyId) {
    const modal = document.getElementById('matchModal');
    const content = document.getElementById('matchModalContent');
    
    modal.classList.remove('hidden');
    
    // Show loading state
    content.innerHTML = '<div class="flex justify-center py-8"><i class="fas fa-spinner fa-spin text-indigo-600 text-2xl"></i></div>';
    
    // Load matching leads via AJAX
    fetch(`/properties/${propertyId}/matching-leads`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log(data);
            if (data.success && data.leads && data.leads.length > 0) {
                let html = `
                    <div class="mb-4 p-3 bg-indigo-50 rounded-lg">
                        <p class="text-sm font-medium text-indigo-800">${data.property.title}</p>
                        <p class="text-xs text-indigo-600">Price: ${data.property.price}</p>
                    </div>
                    <div class="space-y-3 max-h-96 overflow-y-auto">
                `;
                
                data.leads.forEach(lead => {
                    // Determine badge color based on interest level
                    let badgeColor = 'bg-gray-100 text-gray-800';
                    if (lead.interest_level === 'high') badgeColor = 'bg-green-100 text-green-800';
                    else if (lead.interest_level === 'medium') badgeColor = 'bg-yellow-100 text-yellow-800';
                    
                    html += `
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl hover:bg-gray-100 transition">
                            <div class="flex items-center flex-1">
                                <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                                    <span class="text-indigo-600 font-bold text-sm">${lead.initials}</span>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-medium text-gray-800">${lead.name}</p>
                                        <span class="text-xs px-2 py-1 rounded-full ${badgeColor}">${lead.match_percentage}% Match</span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Budget: ${lead.budget_formatted} | ${lead.location} | ${lead.property_type}
                                    </p>
                                    <div class="flex flex-wrap gap-1 mt-1">
                                        ${lead.match_details ? lead.match_details.slice(0, 2).map(detail => 
                                            `<span class="text-xs px-1.5 py-0.5 bg-gray-200 text-gray-600 rounded">${detail}</span>`
                                        ).join('') : ''}
                                    </div>
                                </div>
                            </div>
                            <a href="${lead.view_url}" target="_blank" class="ml-3 text-indigo-600 hover:text-indigo-800 flex-shrink-0">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                        </div>
                    `;
                });
                
                html += '</div>';
                content.innerHTML = html;
            } else {
                content.innerHTML = `
                    <div class="text-center py-8">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-users text-gray-400 text-2xl"></i>
                        </div>
                        <p class="text-gray-500">No matching leads found</p>
                        <p class="text-xs text-gray-400 mt-1">Try adjusting your property criteria</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            content.innerHTML = `
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-exclamation-triangle text-red-500 text-2xl"></i>
                    </div>
                    <p class="text-red-500">Error loading matches</p>
                    <p class="text-xs text-gray-400 mt-1">Please try again</p>
                </div>
            `;
        });
}

function closeMatchModal() {
    const modal = document.getElementById('matchModal');
    modal.classList.add('hidden');
}
    
    
    
    // Close modal when clicking outside
    document.getElementById('matchModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeMatchModal();
        }
    });
</script>
