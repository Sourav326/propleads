@extends('layouts.app')

@section('title', $property->title)
@section('page-title', 'Property Details')

@section('content')
<div class="py-4 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('properties.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition">
            <i class="fas fa-arrow-left mr-2"></i> Back to Properties
        </a>
        <div class="flex flex-wrap gap-3">
        <button onclick="showMatchingLeads({{ $property->id }})" 
            class="inline-flex items-center px-4 py-2 bg-purple-600 text-white text-sm rounded-xl hover:bg-purple-700 transition">
        <i class="fas fa-people-arrows mr-2"></i> Find Matching Leads
    </button>
            <a href="{{ route('properties.edit', $property) }}" class="inline-flex items-center px-4 py-2.5 bg-indigo-600 text-white text-sm rounded-xl hover:bg-indigo-700 transition">
                <i class="fas fa-edit mr-2"></i> Edit Property
            </a>
            <form action="{{ route('properties.destroy', $property) }}" method="POST" onsubmit="return confirm('Delete this property permanently?')" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center px-4 py-2.5 border border-red-200 text-red-600 text-sm rounded-xl hover:bg-red-50 transition">
                    <i class="fas fa-trash mr-2"></i> Delete Property
                </button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Image Gallery -->
        @if($property->images && count($property->images) > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-1 h-96">
            <div class="md:col-span-2 h-full">
                <img src="{{ asset('storage/' . $property->images[0]) }}" alt="{{ $property->title }}" class="w-full h-full object-cover">
            </div>
            <div class="grid grid-cols-2 md:grid-cols-1 gap-1 h-full">
                @for($i = 1; $i < min(3, count($property->images)); $i++)
                <img src="{{ asset('storage/' . $property->images[$i]) }}" alt="{{ $property->title }}" class="w-full h-full object-cover">
                @endfor
            </div>
        </div>
        @endif

        <div class="p-6">
            <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">{{ $property->title }}</h1>
                    <p class="text-gray-500 text-sm mt-1">
                        <i class="fas fa-map-marker-alt mr-1 text-gray-400"></i> {{ $property->location }}
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-3xl font-bold text-indigo-600">{{ $property->formatted_price }}</p>
                    <p class="text-sm text-gray-500">{{ ucfirst($property->transaction_type) }}</p>
                </div>
            </div>

            <!-- Property Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 py-6 border-y border-gray-100">
                @if($property->property_type != 'land')
                <div class="text-center">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                        <i class="fas fa-bed text-blue-600"></i>
                    </div>
                    <p class="text-sm font-medium text-gray-700">{{ $property->bedrooms ?? '0' }} Beds</p>
                </div>
                <div class="text-center">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                        <i class="fas fa-bath text-green-600"></i>
                    </div>
                    <p class="text-sm font-medium text-gray-700">{{ $property->bathrooms ?? '0' }} Baths</p>
                </div>
                @endif
                <div class="text-center">
                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                        <i class="fas fa-vector-square text-purple-600"></i>
                    </div>
                    <p class="text-sm font-medium text-gray-700">{{ number_format($property->area) }} sq ft</p>
                </div>
                @if($property->parking_spots > 0)
                <div class="text-center">
                    <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                        <i class="fas fa-parking text-orange-600"></i>
                    </div>
                    <p class="text-sm font-medium text-gray-700">{{ $property->parking_spots }} Parking</p>
                </div>
                @endif
            </div>

            <!-- Description -->
            <div class="py-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Description</h3>
                <p class="text-gray-600 leading-relaxed">{{ $property->description }}</p>
            </div>

            <!-- Amenities -->
            @if($property->amenities_list && count($property->amenities_list) > 0)
            <div class="py-6 border-t border-gray-100">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Amenities</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    @foreach($property->amenities_list as $amenity)
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span>{{ $amenity }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Property Details -->
            <div class="py-6 border-t border-gray-100">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Property Details</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <div>
                        <p class="text-xs text-gray-500">Property Type</p>
                        <p class="text-sm font-medium text-gray-800 capitalize">{{ $property->property_type }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Status</p>
                        <p class="text-sm font-medium">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $property->status_badge }}">
                                {{ ucfirst($property->status) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Year Built</p>
                        <p class="text-sm font-medium text-gray-800">2020</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Similar Properties -->
    @if(isset($similar) && $similar->count() > 0)
    <div class="mt-8">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Similar Properties</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($similar as $similarProperty)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
                <div class="h-48 bg-gray-200">
                    @if($similarProperty->main_image)
                    <img src="{{ asset('storage/' . $similarProperty->main_image) }}" alt="{{ $similarProperty->title }}" class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center bg-indigo-100">
                        <i class="fas fa-home text-indigo-400 text-4xl"></i>
                    </div>
                    @endif
                </div>
                <div class="p-4">
                    <h4 class="font-semibold text-gray-800">{{ $similarProperty->title }}</h4>
                    <p class="text-sm text-gray-500 mt-1">{{ $similarProperty->city }}</p>
                    <div class="flex items-center justify-between mt-3">
                        <span class="text-lg font-bold text-indigo-600">{{ $similarProperty->formatted_price }}</span>
                        <a href="{{ route('properties.show', $similarProperty) }}" class="text-indigo-600 hover:text-indigo-800">
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection