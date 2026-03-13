<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        // Demo Company 1
        $company1 = Company::create([
            'name'      => 'Apex Realty Group',
            'slug'      => 'apex-realty-' . Str::random(6),
            'email'     => 'info@apexrealty.com',
            'phone'     => '+1-555-100-2000',
            'address'   => '123 Business Ave',
            'city'      => 'New York',
            'country'   => 'US',
            'is_active' => true,
        ]);

        $owner1 = User::create([
            'company_id' => $company1->id,
            'name'       => 'John Smith',
            'email'      => 'owner@apexrealty.com',
            'password'   => bcrypt('password'),
        ]);
        $owner1->assignRole('owner');

        $agent1 = User::create([
            'company_id' => $company1->id,
            'name'       => 'Sarah Johnson',
            'email'      => 'sarah@apexrealty.com',
            'password'   => bcrypt('password'),
        ]);
        $agent1->assignRole('agent');

        $agent2 = User::create([
            'company_id' => $company1->id,
            'name'       => 'Mike Davis',
            'email'      => 'mike@apexrealty.com',
            'password'   => bcrypt('password'),
        ]);
        $agent2->assignRole('agent');

        // Seed leads for company 1
        $leads = [
            ['name' => 'Alice Thompson', 'email' => 'alice@email.com', 'phone' => '555-111-2001', 'status' => 'new', 'budget' => 450000, 'preferred_location' => 'Manhattan, NY', 'source' => 'Website'],
            ['name' => 'Bob Martinez', 'email' => 'bob@email.com', 'phone' => '555-111-2002', 'status' => 'contacted', 'budget' => 320000, 'preferred_location' => 'Brooklyn, NY', 'source' => 'Referral'],
            ['name' => 'Carol White', 'email' => 'carol@email.com', 'phone' => '555-111-2003', 'status' => 'qualified', 'budget' => 780000, 'preferred_location' => 'Midtown, NY', 'source' => 'Google Ads'],
            ['name' => 'David Lee', 'email' => 'david@email.com', 'phone' => '555-111-2004', 'status' => 'proposal', 'budget' => 215000, 'preferred_location' => 'Queens, NY', 'source' => 'Facebook'],
            ['name' => 'Emma Wilson', 'email' => 'emma@email.com', 'phone' => '555-111-2005', 'status' => 'negotiation', 'budget' => 560000, 'preferred_location' => 'Upper East Side, NY', 'source' => 'Website'],
            ['name' => 'Frank Brown', 'email' => 'frank@email.com', 'phone' => '555-111-2006', 'status' => 'won', 'budget' => 390000, 'preferred_location' => 'Hoboken, NJ', 'source' => 'Referral'],
            ['name' => 'Grace Chen', 'email' => 'grace@email.com', 'phone' => '555-111-2007', 'status' => 'lost', 'budget' => 150000, 'preferred_location' => 'Jersey City, NJ', 'source' => 'Cold Call'],
            ['name' => 'Henry Adams', 'email' => 'henry@email.com', 'phone' => '555-111-2008', 'status' => 'new', 'budget' => 675000, 'preferred_location' => 'SoHo, NY', 'source' => 'Website'],
            ['name' => 'Isabella Turner', 'email' => 'isabella@email.com', 'phone' => '555-111-2009', 'status' => 'contacted', 'budget' => 290000, 'preferred_location' => 'Bronx, NY', 'source' => 'Zillow'],
            ['name' => 'James Hall', 'email' => 'james@email.com', 'phone' => '555-111-2010', 'status' => 'qualified', 'budget' => 825000, 'preferred_location' => 'Tribeca, NY', 'source' => 'Google Ads'],
            ['name' => 'Karen Scott', 'email' => 'karen@email.com', 'phone' => '555-111-2011', 'status' => 'new', 'budget' => 410000, 'preferred_location' => 'Staten Island, NY', 'source' => 'Referral'],
            ['name' => 'Liam Harris', 'email' => 'liam@email.com', 'phone' => '555-111-2012', 'status' => 'won', 'budget' => 510000, 'preferred_location' => 'Chelsea, NY', 'source' => 'Website'],
            ['name' => 'Mia Clark', 'email' => 'mia@email.com', 'phone' => '555-111-2013', 'status' => 'proposal', 'budget' => 349000, 'preferred_location' => 'Harlem, NY', 'source' => 'Facebook'],
            ['name' => 'Noah Lewis', 'email' => 'noah@email.com', 'phone' => '555-111-2014', 'status' => 'lost', 'budget' => 195000, 'preferred_location' => 'Astoria, NY', 'source' => 'Cold Call'],
            ['name' => 'Olivia Young', 'email' => 'olivia@email.com', 'phone' => '555-111-2015', 'status' => 'negotiation', 'budget' => 620000, 'preferred_location' => 'West Village, NY', 'source' => 'Referral'],
        ];

        $agents = [$agent1->id, $agent2->id, null];
        foreach ($leads as $i => $lead) {
            Lead::create(array_merge($lead, [
                'company_id'  => $company1->id,
                'assigned_to' => $agents[$i % 3],
            ]));
        }
    }
}