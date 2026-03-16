<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller // Make sure it extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $user = Auth::user();
        
        $query = Property::where('company_id', $user->company_id);
        
        // Get stats for the cards
        $stats = [
            'total' => Property::where('company_id', $user->company_id)->count(),
            'available' => Property::where('company_id', $user->company_id)->where('status', 'available')->count(),
            'sold' => Property::where('company_id', $user->company_id)->whereIn('status', ['sold', 'rented'])->count(),
            'featured' => Property::where('company_id', $user->company_id)->where('featured', true)->count(),
            'total_value' => Property::where('company_id', $user->company_id)->where('status', 'available')->sum('price'),
        ];
        
        // Filters
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('location', 'like', "%{$request->search}%")
                  ->orWhere('city', 'like', "%{$request->search}%");
            });
        }
        
        if ($request->filled('property_type')) {
            $query->where('property_type', $request->property_type);
        }
        
        if ($request->filled('transaction_type')) {
            $query->where('transaction_type', $request->transaction_type);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
        
        if ($request->filled('bedrooms')) {
            $query->where('bedrooms', '>=', $request->bedrooms);
        }
        
        $properties = $query->orderBy('featured', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        $filters = $request->only(['search', 'property_type', 'transaction_type', 'status', 'min_price', 'max_price', 'bedrooms']);
        
        return view('properties.index', compact('properties', 'filters', 'stats'));
    }

    public function create()
    {
        return view('properties.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'property_type' => 'required|in:apartment,house,villa,commercial,land',
            'transaction_type' => 'required|in:sale,rent',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'nullable|string|max:255',
            'country' => 'required|string|max:255',
            'zip_code' => 'nullable|string|max:20',
            'area' => 'nullable|numeric|min:0',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|numeric|min:0',
            'parking_spots' => 'nullable|integer|min:0',
            'status' => 'required|in:available,sold,rented,pending',
            'featured' => 'nullable|boolean',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video_url' => 'nullable|url',
        ]);

        // Handle amenities
        $amenities = [];
        foreach (['parking', 'pool', 'gym', 'security', 'elevator', 'ac', 'heating', 'furnished', 'balcony', 'garden'] as $amenity) {
            $amenities[$amenity] = $request->has($amenity);
        }
        $validated['amenities'] = $amenities;

        // Handle images
        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties/' . Auth::user()->company_id, 'public');
                $images[] = $path;
            }
            $validated['images'] = $images;
        }

        $validated['company_id'] = Auth::user()->company_id;
        
        // Generate slug
        $validated['slug'] = \Str::slug($validated['title']) . '-' . uniqid();
        
        Property::create($validated);

        return redirect()->route('properties.index')
            ->with('success', 'Property created successfully!');
    }

    public function show(Property $property)
    {
        // Check if property belongs to user's company
        if ($property->company_id !== Auth::user()->company_id) {
            abort(403, 'Unauthorized access.');
        }
        
        // Increment view count
        $property->increment('views_count');
        
        // Get similar properties
        $similar = Property::where('company_id', $property->company_id)
            ->where('id', '!=', $property->id)
            ->where('property_type', $property->property_type)
            ->where('status', 'available')
            ->limit(3)
            ->get();
        
        return view('properties.show', compact('property', 'similar'));
    }

    public function edit(Property $property)
    {
        // Check if property belongs to user's company
        if ($property->company_id !== Auth::user()->company_id) {
            abort(403, 'Unauthorized access.');
        }
        
        return view('properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        // Check if property belongs to user's company
        if ($property->company_id !== Auth::user()->company_id) {
            abort(403, 'Unauthorized access.');
        }
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'property_type' => 'required|in:apartment,house,villa,commercial,land',
            'transaction_type' => 'required|in:sale,rent',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'nullable|string|max:255',
            'country' => 'required|string|max:255',
            'zip_code' => 'nullable|string|max:20',
            'area' => 'nullable|numeric|min:0',
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|numeric|min:0',
            'parking_spots' => 'nullable|integer|min:0',
            'status' => 'required|in:available,sold,rented,pending',
            'featured' => 'nullable|boolean',
            'video_url' => 'nullable|url',
        ]);

        // Handle amenities
        $amenities = [];
        foreach (['parking', 'pool', 'gym', 'security', 'elevator', 'ac', 'heating', 'furnished', 'balcony', 'garden'] as $amenity) {
            $amenities[$amenity] = $request->has($amenity);
        }
        $validated['amenities'] = $amenities;

        // Update slug if title changed
        if ($property->title !== $validated['title']) {
            $validated['slug'] = \Str::slug($validated['title']) . '-' . uniqid();
        }

        $property->update($validated);

        return redirect()->route('properties.index')
            ->with('success', 'Property updated successfully!');
    }

    public function destroy(Property $property)
    {
        // Check if property belongs to user's company
        if ($property->company_id !== Auth::user()->company_id) {
            abort(403, 'Unauthorized access.');
        }
        
        // Delete images
        if ($property->images) {
            foreach ($property->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }
        
        $property->delete();

        return redirect()->route('properties.index')
            ->with('success', 'Property deleted successfully!');
    }

    public function uploadImages(Request $request, Property $property)
    {
        // Check if property belongs to user's company
        if ($property->company_id !== Auth::user()->company_id) {
            abort(403, 'Unauthorized access.');
        }
        
        $request->validate([
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $images = $property->images ?? [];
        
        foreach ($request->file('images') as $image) {
            $path = $image->store('properties/' . $property->company_id, 'public');
            $images[] = $path;
        }
        
        $property->update(['images' => $images]);

        return response()->json(['success' => true, 'images' => $images]);
    }

    public function deleteImage(Request $request, Property $property)
    {
        // Check if property belongs to user's company
        if ($property->company_id !== Auth::user()->company_id) {
            abort(403, 'Unauthorized access.');
        }
        
        $request->validate(['image' => 'required|string']);
        
        $images = $property->images ?? [];
        $images = array_filter($images, fn($img) => $img !== $request->image);
        
        Storage::disk('public')->delete($request->image);
        
        $property->update(['images' => array_values($images)]);

        return response()->json(['success' => true]);
    }
    
    /**
     * Get matching leads for a property (AJAX endpoint)
     */
    public function matchingLeads(Property $property)
    {
        if ($property->company_id !== Auth::user()->company_id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
    
        // Get leads without strict filters
        $leads = Lead::where('company_id', Auth::user()->company_id)
            ->where('status', '!=', 'lost')
            ->limit(50)
            ->get()
            ->map(function ($lead) use ($property) {
    
                $matchScore = 0;
                $totalCriteria = 0;
                $details = [];
    
                /* ---------------- Budget Match ---------------- */
    
                if ($lead->budget && $property->price) {
    
                    $totalCriteria += 40;
    
                    $budgetDiff = abs($lead->budget - $property->price) / $property->price;
    
                    if ($budgetDiff <= 0.1) {
                        $matchScore += 40;
                        $details[] = 'Budget: Perfect match';
                    } elseif ($budgetDiff <= 0.2) {
                        $matchScore += 30;
                        $details[] = 'Budget: Good match';
                    } elseif ($budgetDiff <= 0.3) {
                        $matchScore += 20;
                        $details[] = 'Budget: Fair match';
                    } else {
                        $details[] = 'Budget: Outside range';
                    }
    
                } else {
                    $totalCriteria += 40;
                    $details[] = 'Budget: Not specified';
                }
    
                /* ---------------- Location Match ---------------- */
    
                if ($lead->preferred_location) {
    
                    $totalCriteria += 35;
    
                    if ($property->city && stripos($lead->preferred_location, $property->city) !== false) {
                        $matchScore += 35;
                        $details[] = 'Location: City match';
                    } elseif ($property->state && stripos($lead->preferred_location, $property->state) !== false) {
                        $matchScore += 25;
                        $details[] = 'Location: State match';
                    } else {
                        $details[] = 'Location: No match';
                    }
    
                } else {
                    $totalCriteria += 35;
                    $details[] = 'Location: Not specified';
                }
    
                /* ---------------- Property Type ---------------- */
    
                if ($lead->property_type) {
    
                    $totalCriteria += 25;
    
                    if ($lead->property_type === $property->property_type) {
                        $matchScore += 25;
                        $details[] = 'Type: Exact match';
                    } elseif ($this->isSimilarPropertyType($lead->property_type, $property->property_type)) {
                        $matchScore += 15;
                        $details[] = 'Type: Similar match';
                    } else {
                        $details[] = 'Type: No match';
                    }
    
                } else {
                    $totalCriteria += 25;
                    $details[] = 'Type: Not specified';
                }
    
                $percentage = $totalCriteria > 0
                    ? min(round(($matchScore / $totalCriteria) * 100), 100)
                    : 0;
    
                $interestLevel = 'low';
    
                if ($percentage >= 70) {
                    $interestLevel = 'high';
                } elseif ($percentage >= 40) {
                    $interestLevel = 'medium';
                }
    
                return [
                    'id' => $lead->id,
                    'name' => $lead->name,
                    'email' => $lead->email,
                    'phone' => $lead->phone,
                    'initials' => strtoupper(substr($lead->name, 0, 1)),
                    'budget' => $lead->budget,
                    'budget_formatted' => $lead->budget ? '$' . number_format($lead->budget) : 'Not specified',
                    'location' => $lead->preferred_location ?? 'Any',
                    'property_type' => $lead->property_type ?? 'Any',
                    'status' => $lead->status,
                    'match_percentage' => $percentage,
                    'interest_level' => $interestLevel,
                    'match_details' => $details,
                    'view_url' => route('leads.show', $lead),
                ];
            })
            ->sortByDesc('match_percentage')
            ->take(10)
            ->values();
    
        return response()->json([
            'success' => true,
            'property' => [
                'id' => $property->id,
                'title' => $property->title,
                'price' => $property->formatted_price,
            ],
            'leads' => $leads,
            'total_matches' => $leads->count(),
        ]);
    }
    
    
}