<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all companies or create a default one
        $companies = Company::all();
        
        if ($companies->isEmpty()) {
            $companies = Company::factory(3)->create();
        }

        // Property types and their configurations
        $propertyTypes = [
            'apartment' => [
                'price_range' => [200000, 850000],
                'bedrooms_range' => [1, 4],
                'bathrooms_range' => [1, 3],
                'area_range' => [600, 2500],
            ],
            'house' => [
                'price_range' => [350000, 1500000],
                'bedrooms_range' => [3, 6],
                'bathrooms_range' => [2, 5],
                'area_range' => [1500, 4500],
            ],
            'villa' => [
                'price_range' => [800000, 3500000],
                'bedrooms_range' => [4, 8],
                'bathrooms_range' => [3, 7],
                'area_range' => [3000, 8000],
            ],
            'commercial' => [
                'price_range' => [500000, 5000000],
                'bedrooms_range' => [0, 0],
                'bathrooms_range' => [1, 4],
                'area_range' => [1000, 10000],
            ],
            'land' => [
                'price_range' => [100000, 2000000],
                'bedrooms_range' => [0, 0],
                'bathrooms_range' => [0, 0],
                'area_range' => [5000, 50000],
            ],
        ];

        // Cities with their states
        $locations = [
            ['city' => 'New York', 'state' => 'NY', 'country' => 'US', 'zip' => '10001'],
            ['city' => 'Los Angeles', 'state' => 'CA', 'country' => 'US', 'zip' => '90001'],
            ['city' => 'Chicago', 'state' => 'IL', 'country' => 'US', 'zip' => '60601'],
            ['city' => 'Houston', 'state' => 'TX', 'country' => 'US', 'zip' => '77001'],
            ['city' => 'Phoenix', 'state' => 'AZ', 'country' => 'US', 'zip' => '85001'],
            ['city' => 'Philadelphia', 'state' => 'PA', 'country' => 'US', 'zip' => '19101'],
            ['city' => 'San Antonio', 'state' => 'TX', 'country' => 'US', 'zip' => '78201'],
            ['city' => 'San Diego', 'state' => 'CA', 'country' => 'US', 'zip' => '92101'],
            ['city' => 'Dallas', 'state' => 'TX', 'country' => 'US', 'zip' => '75201'],
            ['city' => 'San Jose', 'state' => 'CA', 'country' => 'US', 'zip' => '95101'],
            ['city' => 'Austin', 'state' => 'TX', 'country' => 'US', 'zip' => '78701'],
            ['city' => 'Jacksonville', 'state' => 'FL', 'country' => 'US', 'zip' => '32099'],
            ['city' => 'Fort Worth', 'state' => 'TX', 'country' => 'US', 'zip' => '76101'],
            ['city' => 'Columbus', 'state' => 'OH', 'country' => 'US', 'zip' => '43085'],
            ['city' => 'Charlotte', 'state' => 'NC', 'country' => 'US', 'zip' => '28201'],
            ['city' => 'San Francisco', 'state' => 'CA', 'country' => 'US', 'zip' => '94101'],
            ['city' => 'Indianapolis', 'state' => 'IN', 'country' => 'US', 'zip' => '46201'],
            ['city' => 'Seattle', 'state' => 'WA', 'country' => 'US', 'zip' => '98101'],
            ['city' => 'Denver', 'state' => 'CO', 'country' => 'US', 'zip' => '80201'],
            ['city' => 'Washington', 'state' => 'DC', 'country' => 'US', 'zip' => '20001'],
        ];

        // Street names for addresses
        $streetNames = [
            'Main St', 'Broadway', 'Park Ave', 'Elm St', 'Oak Ave', 'Maple Dr',
            'Cedar Ln', 'Pine St', 'Washington Ave', 'Lake Shore Dr', 'River Rd',
            'Highland Ave', 'Sunset Blvd', 'Hollywood Blvd', 'Wall St', 'Fifth Ave',
            'Madison Ave', 'Lexington Ave', 'Beacon St', 'Commonwealth Ave',
            'Michigan Ave', 'Las Vegas Blvd', 'Bourbon St', 'Ocean Dr',
            'Rodeo Dr', 'Peachtree St', 'Market St', 'King St', 'Queen St'
        ];

        // Property titles templates
        $titleTemplates = [
            'apartment' => [
                'Luxury {bedrooms}BR Apartment in {city}',
                'Modern {bedrooms} Bedroom Condo with City View',
                'Spacious {bedrooms}BR Downtown Apartment',
                'Renovated {bedrooms}BR Loft in {city}',
                'Penthouse Suite with Rooftop Access',
                'Cozy {bedrooms}BR Apartment near {city} Center',
                'Contemporary {bedrooms}BR Flat with Parking',
                'Skyline View {bedrooms}BR Apartment',
            ],
            'house' => [
                'Beautiful {bedrooms}BR Family Home in {city}',
                'Spacious {bedrooms}BR House with Backyard',
                'Charming {bedrooms}BR Colonial Style Home',
                'Modern {bedrooms}BR House with Pool',
                'Elegant {bedrooms}BR Mansion in {city}',
                'Cozy {bedrooms}BR Cottage near Downtown',
                'Renovated Victorian {bedrooms}BR Home',
                '{bedrooms}BR Contemporary House with Garden',
            ],
            'villa' => [
                'Luxury {bedrooms}BR Villa with Ocean View',
                'Private {bedrooms}BR Mediterranean Villa',
                'Exclusive {bedrooms}BR Villa with Pool',
                'Stunning {bedrooms}BR Villa in {city}',
                'Luxurious {bedrooms}BR Estate with Gardens',
                '{bedrooms}BR Hillside Villa with Panoramic Views',
            ],
            'commercial' => [
                'Prime Office Space in Downtown {city}',
                'Retail Storefront on Main Street',
                'Warehouse with Loading Dock',
                'Medical Office Building',
                'Mixed-Use Commercial Property',
                'Restaurant Space with Full Kitchen',
                'Shopping Center Retail Unit',
            ],
            'land' => [
                'Residential Land in Prime Location',
                'Commercial Development Parcel',
                'Scenic Buildable Lot with Views',
                'Agricultural Land with Water Rights',
                'Subdivision Ready Land Parcel',
                'Lakefront Buildable Lot',
                'Golf Course Community Lot',
            ],
        ];

        // Amenities by property type
        $amenityOptions = [
            'apartment' => ['parking', 'pool', 'gym', 'security', 'elevator', 'ac', 'heating', 'furnished', 'balcony'],
            'house' => ['parking', 'pool', 'gym', 'security', 'ac', 'heating', 'furnished', 'balcony', 'garden', 'fireplace', 'basement'],
            'villa' => ['parking', 'pool', 'gym', 'security', 'elevator', 'ac', 'heating', 'furnished', 'balcony', 'garden', 'fireplace', 'wine_cellar'],
            'commercial' => ['parking', 'security', 'elevator', 'ac', 'heating', 'loading_dock', 'storefront'],
            'land' => ['utilities', 'road_access', 'cleared', 'surveyed', 'fenced'],
        ];

        // Transaction types
        $transactionTypes = ['sale', 'rent'];

        // Statuses with weights (for realistic distribution)
        $statuses = [
            'available' => 70, // 70% available
            'pending' => 15,    // 15% pending
            'sold' => 10,       // 10% sold
            'rented' => 5,      // 5% rented
        ];

        // Create 10-20 properties per company
        foreach ($companies as $company) {
            $propertyCount = rand(10, 20);
            
            for ($i = 0; $i < $propertyCount; $i++) {
                // Select random property type
                $propertyType = array_rand($propertyTypes);
                $typeConfig = $propertyTypes[$propertyType];
                
                // Select random location
                $location = $locations[array_rand($locations)];
                
                // Generate random values based on property type
                $bedrooms = $typeConfig['bedrooms_range'][1] > 0 
                    ? rand($typeConfig['bedrooms_range'][0], $typeConfig['bedrooms_range'][1]) 
                    : null;
                
                $bathrooms = $typeConfig['bathrooms_range'][1] > 0 
                    ? rand($typeConfig['bathrooms_range'][0] * 2, $typeConfig['bathrooms_range'][1] * 2) / 2 
                    : null;
                
                $area = rand($typeConfig['area_range'][0], $typeConfig['area_range'][1]);
                $price = rand($typeConfig['price_range'][0], $typeConfig['price_range'][1]);
                
                // Select transaction type with 70% sale, 30% rent
                $transactionType = rand(1, 100) <= 70 ? 'sale' : 'rent';
                
                // Adjust price for rent (monthly)
                if ($transactionType === 'rent') {
                    $price = $price / 100; // Convert to monthly rent
                }
                
                // Generate address
                $streetNumber = rand(100, 9999);
                $streetName = $streetNames[array_rand($streetNames)];
                $fullAddress = "{$streetNumber} {$streetName}, {$location['city']}, {$location['state']} {$location['zip']}";
                
                // Generate title
                $titleTemplate = $titleTemplates[$propertyType][array_rand($titleTemplates[$propertyType])];
                $title = str_replace(
                    ['{bedrooms}', '{city}'],
                    [$bedrooms ?? 'Studio', $location['city']],
                    $titleTemplate
                );
                
                // Generate description
                $description = $this->generateDescription($propertyType, $bedrooms, $bathrooms, $area, $location['city']);
                
                // Generate amenities
                $amenities = [];
                $availableAmenities = $amenityOptions[$propertyType];
                $amenityCount = rand(3, count($availableAmenities));
                $selectedAmenities = array_rand(array_flip($availableAmenities), $amenityCount);
                
                foreach ($selectedAmenities as $amenity) {
                    $amenities[$amenity] = true;
                }
                
                // Generate random images (placeholder URLs)
                $images = [];
                $imageCount = rand(3, 8);
                for ($j = 0; $j < $imageCount; $j++) {
                    $images[] = "https://picsum.photos/800/600?random=" . rand(1, 1000);
                }
                
                // Select status based on weights
                $statusRoll = rand(1, 100);
                $cumulative = 0;
                $status = 'available';
                foreach ($statuses as $s => $weight) {
                    $cumulative += $weight;
                    if ($statusRoll <= $cumulative) {
                        $status = $s;
                        break;
                    }
                }
                
                // Create the property
                Property::create([
                    'company_id' => $company->id,
                    'title' => $title,
                    'slug' => Str::slug($title) . '-' . uniqid(),
                    'description' => $description,
                    'property_type' => $propertyType,
                    'transaction_type' => $transactionType,
                    'price' => $price,
                    'currency' => 'USD',
                    'location' => $fullAddress,
                    'city' => $location['city'],
                    'state' => $location['state'],
                    'country' => $location['country'],
                    'zip_code' => $location['zip'],
                    'area' => $area,
                    'bedrooms' => $bedrooms,
                    'bathrooms' => $bathrooms,
                    'parking_spots' => in_array('parking', array_keys($amenities)) ? rand(1, 4) : 0,
                    'amenities' => $amenities,
                    'images' => $images,
                    'video_url' => rand(1, 100) <= 20 ? 'https://www.youtube.com/watch?v=' . Str::random(11) : null,
                    'status' => $status,
                    'featured' => rand(1, 100) <= 15 ? true : false, // 15% featured
                    'created_at' => now()->subDays(rand(1, 365)),
                    'updated_at' => now(),
                ]);
            }
        }
        
        // Create some specific showcase properties for better demo
        $this->createShowcaseProperties($companies->first());
    }
    
    /**
     * Generate realistic property description
     */
    private function generateDescription($type, $bedrooms, $bathrooms, $area, $city)
    {
        $descriptions = [
            'apartment' => [
                "Welcome to this stunning {$bedrooms} bedroom, {$bathrooms} bathroom apartment in the heart of {$city}. Featuring an open floor plan, modern finishes, and breathtaking city views. The gourmet kitchen includes stainless steel appliances, quartz countertops, and custom cabinetry. The master suite offers a walk-in closet and spa-like bathroom. Building amenities include a fitness center, rooftop terrace, and 24-hour concierge.",
                
                "Experience luxury living in this spacious {$bedrooms}BR apartment located in prime {$city} location. The unit boasts hardwood floors throughout, floor-to-ceiling windows, and a private balcony. The chef's kitchen is equipped with top-of-the-line appliances and wine cooler. Residents enjoy access to a swimming pool, gym, and residents' lounge.",
            ],
            'house' => [
                "This magnificent {$bedrooms} bedroom, {$bathrooms} bathroom home sits on a quiet tree-lined street in {$city}. The property features a gourmet kitchen opening to a family room, formal dining room, and a luxurious master suite with spa bath. Outside, enjoy a professionally landscaped yard with patio, perfect for entertaining. Additional features include hardwood floors, crown molding, and a two-car garage.",
                
                "Welcome to your dream home in {$city}! This stunning {$bedrooms}BR property offers the perfect blend of elegance and comfort. The main level features an open concept living area with fireplace, gourmet kitchen with island, and home office. Upstairs, the master suite boasts a sitting area and luxury bath. The finished basement includes a media room and wine cellar.",
            ],
            'villa' => [
                "Discover unparalleled luxury in this exquisite {$bedrooms} bedroom villa in {$city}. Perched on a hillside, this property offers panoramic ocean views from every room. The open concept design features marble floors, a state-of-the-art kitchen, and floor-to-ceiling windows. Outside, an infinity pool, outdoor kitchen, and lush tropical landscaping create the ultimate resort-style living.",
                
                "This magnificent {$bedrooms}BR Mediterranean-style villa in {$city} embodies sophisticated living. The property features grand entertaining spaces, a chef's kitchen with premium appliances, and a luxurious master suite with his-and-her baths. Outdoor amenities include a swimming pool, tennis court, and beautifully manicured gardens.",
            ],
            'commercial' => [
                "Prime commercial space available in downtown {$city}. This versatile property features an open floor plan, high ceilings, and abundant natural light. Perfect for office, retail, or restaurant use. Recent renovations include new HVAC, electrical, and plumbing systems. Located in a high-traffic area with excellent visibility and easy access to public transportation.",
                
                "Exceptional investment opportunity in {$city}. This mixed-use property offers retail space on the ground floor with office space above. The building has been meticulously maintained and features recent updates including a new roof and parking lot. Current tenants include established businesses with long-term leases.",
            ],
            'land' => [
                "Rare opportunity to own this prime {$area} sq ft parcel in {$city}. Zoned for residential development, this lot offers stunning views and is ready to build. Utilities are available at the street. The property is located in a desirable neighborhood close to schools, shopping, and recreation.",
                
                "Excellent development opportunity in fast-growing {$city}. This parcel is approved for mixed-use development with entitlements in place. The property features road frontage, utilities available, and is located near major transportation corridors. Perfect for residential or commercial development.",
            ],
        ];
        
        $typeDescriptions = $descriptions[$type] ?? $descriptions['house'];
        return $typeDescriptions[array_rand($typeDescriptions)];
    }
    
    /**
     * Create showcase properties for demo purposes
     */
    private function createShowcaseProperties($company)
    {
        if (!$company) return;
        
        $showcaseProperties = [
            [
                'title' => 'Luxury Penthouse with Panoramic Views',
                'property_type' => 'apartment',
                'transaction_type' => 'sale',
                'price' => 2850000,
                'bedrooms' => 3,
                'bathrooms' => 3.5,
                'area' => 3200,
                'city' => 'New York',
                'featured' => true,
                'description' => "Experience the pinnacle of luxury living in this stunning penthouse overlooking Central Park. This extraordinary residence features 3 bedrooms, 3.5 bathrooms, and over 3,200 sq ft of meticulously designed living space. The great room boasts 12-foot ceilings, floor-to-ceiling windows, and a gas fireplace. The chef's kitchen is equipped with custom cabinetry, marble countertops, and top-of-the-line appliances. The master suite offers a private terrace, walk-in closet, and spa-like bathroom with steam shower. Building amenities include a fitness center, pool, and 24-hour doorman.",
                'amenities' => ['parking' => true, 'pool' => true, 'gym' => true, 'security' => true, 'elevator' => true, 'ac' => true, 'heating' => true, 'furnished' => true, 'balcony' => true],
                'images' => ['https://images.unsplash.com/photo-1600607687939-ce8a6c25118c', 'https://images.unsplash.com/photo-1600607687644-aac4c3eac7f4', 'https://images.unsplash.com/photo-1600607687920-4e2a09cf159d'],
            ],
            [
                'title' => 'Modern Beachfront Villa',
                'property_type' => 'villa',
                'transaction_type' => 'sale',
                'price' => 4250000,
                'bedrooms' => 5,
                'bathrooms' => 6,
                'area' => 5500,
                'city' => 'Los Angeles',
                'featured' => true,
                'description' => "Welcome to your private paradise in Malibu. This stunning beachfront villa offers 5 bedrooms, 6 bathrooms, and direct access to a pristine beach. The open-concept living area features floor-to-ceiling windows showcasing breathtaking ocean views. The gourmet kitchen is a chef's dream with professional-grade appliances and marble countertops. The master suite occupies the entire upper level with a private terrace, fireplace, and spa-like bath. Outdoor amenities include an infinity pool, hot tub, fire pit, and outdoor kitchen.",
                'amenities' => ['parking' => true, 'pool' => true, 'gym' => true, 'security' => true, 'ac' => true, 'heating' => true, 'furnished' => false, 'balcony' => true, 'garden' => true, 'fireplace' => true],
                'images' => ['https://images.unsplash.com/photo-1600585154340-be6161a56a0c', 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9', 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3'],
            ],
            [
                'title' => 'Historic Mansion in Beverly Hills',
                'property_type' => 'house',
                'transaction_type' => 'sale',
                'price' => 12500000,
                'bedrooms' => 7,
                'bathrooms' => 9,
                'area' => 12000,
                'city' => 'Los Angeles',
                'featured' => true,
                'description' => "Step into history with this magnificent estate in the heart of Beverly Hills. Originally built in 1925 and completely restored, this 7-bedroom, 9-bathroom mansion offers 12,000 sq ft of timeless elegance. Features include original hardwood floors, hand-carved moldings, and grand entertaining spaces. The chef's kitchen is equipped with two islands and professional-grade appliances. The grounds include a pool, tennis court, and lush gardens.",
                'amenities' => ['parking' => true, 'pool' => true, 'gym' => true, 'security' => true, 'ac' => true, 'heating' => true, 'furnished' => false, 'balcony' => true, 'garden' => true, 'fireplace' => true, 'basement' => true],
                'images' => ['https://images.unsplash.com/photo-1600585154526-990dced4db0d', 'https://images.unsplash.com/photo-1600566753376-12c8ab7fb75b', 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3'],
            ],
            [
                'title' => 'Downtown Commercial Building',
                'property_type' => 'commercial',
                'transaction_type' => 'sale',
                'price' => 3500000,
                'bedrooms' => 0,
                'bathrooms' => 4,
                'area' => 8500,
                'city' => 'Chicago',
                'featured' => false,
                'description' => "Prime commercial investment opportunity in downtown Chicago. This mixed-use building features retail space on the ground floor and office space on upper levels. The property is fully leased to credit tenants with long-term agreements. Recent renovations include new roof, HVAC systems, and elevator. Located in a thriving business district with excellent visibility and foot traffic.",
                'amenities' => ['parking' => true, 'security' => true, 'elevator' => true, 'ac' => true, 'heating' => true, 'loading_dock' => true, 'storefront' => true],
                'images' => ['https://images.unsplash.com/photo-1486406146926-c627a92ad1ab', 'https://images.unsplash.com/photo-1497366754035-f200968a6e72', 'https://images.unsplash.com/photo-1497366216548-37526070297c'],
            ],
            [
                'title' => 'Luxury Rental in South Beach',
                'property_type' => 'apartment',
                'transaction_type' => 'rent',
                'price' => 8500,
                'bedrooms' => 2,
                'bathrooms' => 2,
                'area' => 1400,
                'city' => 'Miami',
                'featured' => true,
                'description' => "Experience the ultimate Miami lifestyle in this stunning South Beach rental. This 2-bedroom, 2-bathroom apartment offers ocean views, modern finishes, and resort-style amenities. Features include an open floor plan, gourmet kitchen with stainless steel appliances, and a private balcony overlooking the ocean. Building amenities include a rooftop pool, fitness center, and concierge services.",
                'amenities' => ['parking' => true, 'pool' => true, 'gym' => true, 'security' => true, 'elevator' => true, 'ac' => true, 'heating' => true, 'furnished' => true, 'balcony' => true],
                'images' => ['https://images.unsplash.com/photo-1512917774080-9991f1c4c750', 'https://images.unsplash.com/photo-1512917774080-9991f1c4c751', 'https://images.unsplash.com/photo-1512917774080-9991f1c4c752'],
            ],
        ];
        
        foreach ($showcaseProperties as $propertyData) {
            $location = $this->findLocationByCity($propertyData['city']);
            
            Property::updateOrCreate(
                ['title' => $propertyData['title'], 'company_id' => $company->id],
                [
                    'company_id' => $company->id,
                    'slug' => Str::slug($propertyData['title']) . '-' . uniqid(),
                    'description' => $propertyData['description'],
                    'property_type' => $propertyData['property_type'],
                    'transaction_type' => $propertyData['transaction_type'],
                    'price' => $propertyData['price'],
                    'currency' => 'USD',
                    'location' => "123 Ocean Drive, {$propertyData['city']}, " . ($location['state'] ?? 'FL') . " 33139",
                    'city' => $propertyData['city'],
                    'state' => $location['state'] ?? 'FL',
                    'country' => 'US',
                    'zip_code' => $location['zip'] ?? '33139',
                    'area' => $propertyData['area'],
                    'bedrooms' => $propertyData['bedrooms'],
                    'bathrooms' => $propertyData['bathrooms'],
                    'parking_spots' => $propertyData['amenities']['parking'] ?? false ? 2 : 0,
                    'amenities' => $propertyData['amenities'],
                    'images' => $propertyData['images'],
                    'status' => 'available',
                    'featured' => $propertyData['featured'],
                ]
            );
        }
    }
    
    /**
     * Find location by city name
     */
    private function findLocationByCity($city)
    {
        $locations = [
            'New York' => ['state' => 'NY', 'zip' => '10001'],
            'Los Angeles' => ['state' => 'CA', 'zip' => '90001'],
            'Chicago' => ['state' => 'IL', 'zip' => '60601'],
            'Miami' => ['state' => 'FL', 'zip' => '33139'],
        ];
        
        return $locations[$city] ?? ['state' => 'CA', 'zip' => '90210'];
    }
}