<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Scope;
use App\Traits\BelongsToCompany;

class Property extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'title',
        'slug',
        'description',
        'property_type',
        'transaction_type',
        'price',
        'currency',
        'location',
        'city',
        'state',
        'country',
        'zip_code',
        'area',
        'bedrooms',
        'bathrooms',
        'parking_spots',
        'amenities',
        'images',
        'video_url',
        'status',
        'featured',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'amenities' => 'array',
        'images' => 'array',
        'featured' => 'boolean',
        'price' => 'decimal:2',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($property) {
            $property->slug = \Str::slug($property->title) . '-' . uniqid();
        });
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function scopeByPriceRange($query, $min, $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    public function scopeByLocation($query, $location)
    {
        return $query->where(function($q) use ($location) {
            $q->where('location', 'like', "%{$location}%")
              ->orWhere('city', 'like', "%{$location}%");
        });
    }

    public function scopeByType($query, $type)
    {
        return $query->where('property_type', $type);
    }

    public function scopeByBedrooms($query, $bedrooms)
    {
        return $query->where('bedrooms', '>=', $bedrooms);
    }

    public function getFormattedPriceAttribute(): string
    {
        return '$' . number_format($this->price, 0);
    }

    public function getMainImageAttribute(): ?string
    {
        return $this->images[0] ?? null;
    }

    public function getAmenitiesListAttribute(): array
    {
        $commonAmenities = [
            'parking' => 'Parking',
            'pool' => 'Swimming Pool',
            'gym' => 'Gym',
            'security' => '24/7 Security',
            'elevator' => 'Elevator',
            'ac' => 'Air Conditioning',
            'heating' => 'Heating',
            'furnished' => 'Furnished',
            'balcony' => 'Balcony',
            'garden' => 'Garden',
        ];
        
        $amenities = [];
        foreach ($this->amenities ?? [] as $key => $value) {
            if ($value && isset($commonAmenities[$key])) {
                $amenities[] = $commonAmenities[$key];
            }
        }
        
        return $amenities;
    }

    // app/Models/Property.php (add this relationship)

/**
 * Get the lead interests for this property
 */
public function interests()
{
    return $this->belongsToMany(Lead::class, 'lead_property_interests')
                ->withPivot('interest_level', 'notes', 'viewed_at')
                ->withTimestamps();
}

/**
 * Get the count of leads interested in this property
 */
public function getInterestsCountAttribute()
{
    return $this->interests()->count();
}

/**
 * Get the count of unique inquiries (alias for interests)
 */
public function inquiries()
{
    return $this->interests();
}


public function interestedLeads()
{
    return $this->belongsToMany(Lead::class, 'lead_property_interests')
                ->withPivot('interest_level', 'notes', 'viewed_at', 'contacted_at')
                ->withTimestamps();
}

public function getInterestedLeadsCountAttribute()
{
    return $this->interestedLeads()->count();
}

public function getHotLeadsAttribute()
{
    return $this->interestedLeads()
                ->wherePivot('interest_level', 'high')
                ->get();
}

 // Add this relationship for visits
 public function visits()
 {
     return $this->hasMany(Visit::class);
 }


}