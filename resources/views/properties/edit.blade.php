@extends('layouts.app')

@section('title', 'Edit Property')
@section('page-title', 'Edit Property')

@section('content')
<div class="py-4 max-w-4xl mx-auto">

    <div class="mb-6">
        <a href="{{ route('properties.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition">
            <i class="fas fa-arrow-left mr-2"></i> Back to Properties
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-semibold text-gray-800">
                <i class="fas fa-edit mr-2 text-indigo-500"></i>Edit: {{ $property->title }}
            </h3>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $property->status_badge }}">
                {{ ucfirst($property->status) }}
            </span>
        </div>

        <form action="{{ route('properties.update', $property) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Property Title <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $property->title) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm @error('title') border-red-500 @enderror"
                           placeholder="e.g., Luxury 3BR Apartment in Downtown" required>
                    @error('title')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description <span class="text-red-500">*</span></label>
                    <textarea name="description" rows="5"
                              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm resize-none @error('description') border-red-500 @enderror"
                              placeholder="Detailed description of the property..." required>{{ old('description', $property->description) }}</textarea>
                    @error('description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Property Type <span class="text-red-500">*</span></label>
                    <select name="property_type" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm" required>
                        <option value="">Select Type</option>
                        <option value="apartment" {{ old('property_type', $property->property_type) == 'apartment' ? 'selected' : '' }}>Apartment</option>
                        <option value="house" {{ old('property_type', $property->property_type) == 'house' ? 'selected' : '' }}>House</option>
                        <option value="villa" {{ old('property_type', $property->property_type) == 'villa' ? 'selected' : '' }}>Villa</option>
                        <option value="commercial" {{ old('property_type', $property->property_type) == 'commercial' ? 'selected' : '' }}>Commercial</option>
                        <option value="land" {{ old('property_type', $property->property_type) == 'land' ? 'selected' : '' }}>Land</option>
                    </select>
                    @error('property_type')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Transaction Type <span class="text-red-500">*</span></label>
                    <select name="transaction_type" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm" required>
                        <option value="">Select</option>
                        <option value="sale" {{ old('transaction_type', $property->transaction_type) == 'sale' ? 'selected' : '' }}>For Sale</option>
                        <option value="rent" {{ old('transaction_type', $property->transaction_type) == 'rent' ? 'selected' : '' }}>For Rent</option>
                    </select>
                    @error('transaction_type')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Price <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500">$</span>
                        </div>
                        <input type="number" name="price" value="{{ old('price', $property->price) }}"
                               class="w-full pl-8 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm @error('price') border-red-500 @enderror"
                               placeholder="500000" min="0" required>
                    </div>
                    @error('price')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Currency</label>
                    <select name="currency" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm">
                        <option value="USD" {{ old('currency', $property->currency) == 'USD' ? 'selected' : '' }}>USD</option>
                        <option value="EUR" {{ old('currency', $property->currency) == 'EUR' ? 'selected' : '' }}>EUR</option>
                        <option value="GBP" {{ old('currency', $property->currency) == 'GBP' ? 'selected' : '' }}>GBP</option>
                    </select>
                </div>
            </div>

            <!-- Location Information -->
            <h4 class="text-lg font-semibold text-gray-800 mb-4">📍 Location Details</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Full Address <span class="text-red-500">*</span></label>
                    <input type="text" name="location" value="{{ old('location', $property->location) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm @error('location') border-red-500 @enderror"
                           placeholder="Street address, area..." required>
                    @error('location')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">City <span class="text-red-500">*</span></label>
                    <input type="text" name="city" value="{{ old('city', $property->city) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm @error('city') border-red-500 @enderror"
                           placeholder="New York" required>
                    @error('city')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">State</label>
                    <input type="text" name="state" value="{{ old('state', $property->state) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm"
                           placeholder="NY">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Country <span class="text-red-500">*</span></label>
                    <input type="text" name="country" value="{{ old('country', $property->country) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm"
                           required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Zip Code</label>
                    <input type="text" name="zip_code" value="{{ old('zip_code', $property->zip_code) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm"
                           placeholder="10001">
                </div>
            </div>

            <!-- Property Details -->
            <h4 class="text-lg font-semibold text-gray-800 mb-4">🏠 Property Details</h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Area (sq ft)</label>
                    <input type="number" name="area" value="{{ old('area', $property->area) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm"
                           placeholder="2500" min="0">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bedrooms</label>
                    <input type="number" name="bedrooms" value="{{ old('bedrooms', $property->bedrooms) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm"
                           placeholder="3" min="0">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bathrooms</label>
                    <input type="number" name="bathrooms" value="{{ old('bathrooms', $property->bathrooms) }}" step="0.5"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm"
                           placeholder="2.5" min="0">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Parking Spots</label>
                    <input type="number" name="parking_spots" value="{{ old('parking_spots', $property->parking_spots) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm"
                           placeholder="2" min="0">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status <span class="text-red-500">*</span></label>
                    <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm" required>
                        <option value="available" {{ old('status', $property->status) == 'available' ? 'selected' : '' }}>Available</option>
                        <option value="pending" {{ old('status', $property->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="sold" {{ old('status', $property->status) == 'sold' ? 'selected' : '' }}>Sold</option>
                        <option value="rented" {{ old('status', $property->status) == 'rented' ? 'selected' : '' }}>Rented</option>
                    </select>
                </div>

                <div class="flex items-center">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" name="featured" value="1" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" {{ old('featured', $property->featured) ? 'checked' : '' }}>
                        <span class="text-sm font-medium text-gray-700">Mark as Featured</span>
                    </label>
                </div>
            </div>

            <!-- Amenities -->
            <h4 class="text-lg font-semibold text-gray-800 mb-4">✨ Amenities</h4>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                @php
                    $amenities = $property->amenities ?? [];
                @endphp
                
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="parking" value="1" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" {{ isset($amenities['parking']) && $amenities['parking'] ? 'checked' : '' }}>
                    <span class="text-sm text-gray-700">Parking</span>
                </label>
                
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="pool" value="1" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" {{ isset($amenities['pool']) && $amenities['pool'] ? 'checked' : '' }}>
                    <span class="text-sm text-gray-700">Swimming Pool</span>
                </label>
                
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="gym" value="1" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" {{ isset($amenities['gym']) && $amenities['gym'] ? 'checked' : '' }}>
                    <span class="text-sm text-gray-700">Gym</span>
                </label>
                
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="security" value="1" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" {{ isset($amenities['security']) && $amenities['security'] ? 'checked' : '' }}>
                    <span class="text-sm text-gray-700">24/7 Security</span>
                </label>
                
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="elevator" value="1" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" {{ isset($amenities['elevator']) && $amenities['elevator'] ? 'checked' : '' }}>
                    <span class="text-sm text-gray-700">Elevator</span>
                </label>
                
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="ac" value="1" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" {{ isset($amenities['ac']) && $amenities['ac'] ? 'checked' : '' }}>
                    <span class="text-sm text-gray-700">Air Conditioning</span>
                </label>
                
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="heating" value="1" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" {{ isset($amenities['heating']) && $amenities['heating'] ? 'checked' : '' }}>
                    <span class="text-sm text-gray-700">Heating</span>
                </label>
                
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="furnished" value="1" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" {{ isset($amenities['furnished']) && $amenities['furnished'] ? 'checked' : '' }}>
                    <span class="text-sm text-gray-700">Furnished</span>
                </label>
                
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="balcony" value="1" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" {{ isset($amenities['balcony']) && $amenities['balcony'] ? 'checked' : '' }}>
                    <span class="text-sm text-gray-700">Balcony</span>
                </label>
                
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="garden" value="1" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" {{ isset($amenities['garden']) && $amenities['garden'] ? 'checked' : '' }}>
                    <span class="text-sm text-gray-700">Garden</span>
                </label>
            </div>

            <!-- Current Images -->
            @if($property->images && count($property->images) > 0)
            <h4 class="text-lg font-semibold text-gray-800 mb-4">📸 Current Images</h4>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                @foreach($property->images as $index => $image)
                <div class="relative group" id="image-{{ $index }}">
                    <img src="{{ asset('storage/' . $image) }}" alt="Property image" class="w-full h-32 object-cover rounded-lg">
                    <button type="button" 
                            onclick="deleteImage('{{ $image }}', {{ $index }})"
                            class="absolute top-2 right-2 w-8 h-8 bg-red-500 text-white rounded-full opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Upload New Images -->
            <h4 class="text-lg font-semibold text-gray-800 mb-4">📸 Add New Images</h4>
            <div class="mb-8">
                <div class="flex items-center justify-center w-full">
                    <label class="flex flex-col w-full h-32 border-2 border-gray-300 border-dashed rounded-xl cursor-pointer hover:bg-gray-50 transition">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <i class="fas fa-cloud-upload-alt text-gray-400 text-2xl mb-2"></i>
                            <p class="mb-1 text-sm text-gray-500"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                            <p class="text-xs text-gray-400">PNG, JPG, GIF up to 2MB</p>
                        </div>
                        <input type="file" name="new_images[]" class="hidden" multiple accept="image/*">
                    </label>
                </div>
            </div>

            <!-- Video URL -->
            <h4 class="text-lg font-semibold text-gray-800 mb-4">🎥 Video Tour</h4>
            <div class="mb-8">
                <input type="url" name="video_url" value="{{ old('video_url', $property->video_url) }}"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm"
                       placeholder="https://www.youtube.com/watch?v=...">
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-between mt-8 pt-6 border-t border-gray-100">
                <button type="button" 
                        onclick="if(confirm('Are you sure you want to delete this property?')) document.getElementById('delete-form').submit();"
                        class="px-5 py-2.5 text-sm font-medium text-red-600 border border-red-200 rounded-xl hover:bg-red-50 transition">
                    <i class="fas fa-trash mr-2"></i>Delete Property
                </button>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('properties.index') }}" class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition">Cancel</a>
                    <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition shadow-sm">
                        <i class="fas fa-save mr-2"></i> Save Changes
                    </button>
                </div>
            </div>
        </form>

        <!-- Delete Form (hidden) -->
        <form id="delete-form" action="{{ route('properties.destroy', $property) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>


<script>
    function deleteImage(imagePath, index) {
        if (!confirm('Are you sure you want to delete this image?')) return;
        
        fetch('{{ route("properties.delete-image", $property) }}', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ image: imagePath })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById(`image-${index}`).remove();
            }
        });
    }

    // Preview new images before upload
    document.querySelector('input[name="new_images[]"]').addEventListener('change', function(e) {
        const files = e.target.files;
        if (files.length === 0) return;
        
        const previewContainer = document.createElement('div');
        previewContainer.className = 'grid grid-cols-2 md:grid-cols-4 gap-4 mt-4 mb-4';
        previewContainer.id = 'new-image-preview';
        
        // Remove existing preview if any
        const existingPreview = document.getElementById('new-image-preview');
        if (existingPreview) {
            existingPreview.remove();
        }
        
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'w-full h-32 object-cover rounded-lg';
                
                const div = document.createElement('div');
                div.className = 'relative';
                div.appendChild(img);
                
                previewContainer.appendChild(div);
            }
            
            reader.readAsDataURL(file);
        }
        
        // Insert preview after the file input
        this.parentElement.parentElement.appendChild(previewContainer);
    });
</script>
@endsection