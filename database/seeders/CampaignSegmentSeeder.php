<?php

namespace Database\Seeders;

use App\Models\CampaignSegment;
use App\Models\Company;
use App\Models\Lead;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CampaignSegmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = Company::all();

        if ($companies->isEmpty()) {
            $this->command->info('No companies found. Please run CompanySeeder first.');
            return;
        }

        $segmentDefinitions = [
            [
                'name' => 'Hot Leads - Ready to Buy',
                'description' => 'Leads with high score and immediate timeline',
                'rules' => [
                    ['field' => 'lead_score', 'operator' => '>=', 'value' => 80],
                    ['field' => 'purchase_timeline', 'operator' => '=', 'value' => 'immediate'],
                    ['field' => 'status', 'operator' => '!=', 'value' => 'lost'],
                ],
                'is_dynamic' => true,
            ],
            [
                'name' => 'Warm Leads - Active Interest',
                'description' => 'Leads showing good engagement and medium score',
                'rules' => [
                    ['field' => 'lead_score', 'operator' => 'between', 'value' => [60, 79]],
                    ['field' => 'last_contacted', 'operator' => '<=', 'value' => 7],
                    ['field' => 'status', 'operator' => 'not_in', 'value' => ['lost', 'won']],
                ],
                'is_dynamic' => true,
            ],
            [
                'name' => 'Cold Leads - Needs Nurturing',
                'description' => 'Leads with low score or no recent activity',
                'rules' => [
                    ['field' => 'lead_score', 'operator' => '<=', 'value' => 40],
                    ['field' => 'last_contacted', 'operator' => '>', 'value' => 30],
                ],
                'is_dynamic' => true,
            ],
            [
                'name' => 'High Budget Buyers ($1M+)',
                'description' => 'Leads with budget over $1 million',
                'rules' => [
                    ['field' => 'budget', 'operator' => '>=', 'value' => 1000000],
                    ['field' => 'status', 'operator' => 'in', 'value' => ['new', 'contacted', 'qualified']],
                ],
                'is_dynamic' => true,
            ],
            [
                'name' => 'First-Time Home Buyers',
                'description' => 'Leads likely looking for starter homes',
                'rules' => [
                    ['field' => 'budget', 'operator' => '<=', 'value' => 300000],
                    ['field' => 'property_type', 'operator' => 'in', 'value' => ['apartment', 'house']],
                    ['field' => 'status', 'operator' => 'not_in', 'value' => ['lost', 'won']],
                ],
                'is_dynamic' => true,
            ],
            [
                'name' => 'Luxury Property Seekers',
                'description' => 'Leads interested in luxury properties',
                'rules' => [
                    ['field' => 'property_type', 'operator' => 'in', 'value' => ['villa', 'commercial']],
                    ['field' => 'budget', 'operator' => '>=', 'value' => 800000],
                ],
                'is_dynamic' => true,
            ],
            [
                'name' => 'Location Specific - New York',
                'description' => 'Leads interested in New York area',
                'rules' => [
                    ['field' => 'location', 'operator' => 'contains', 'value' => 'New York'],
                    ['field' => 'status', 'operator' => '!=', 'value' => 'lost'],
                ],
                'is_dynamic' => true,
            ],
            [
                'name' => 'Recently Contacted',
                'description' => 'Leads contacted in the last 7 days',
                'rules' => [
                    ['field' => 'last_contacted', 'operator' => '<=', 'value' => 7],
                    ['field' => 'status', 'operator' => 'not_in', 'value' => ['lost', 'won']],
                ],
                'is_dynamic' => true,
            ],
            [
                'name' => 'Needs Follow-up',
                'description' => 'Leads not contacted in over 2 weeks',
                'rules' => [
                    ['field' => 'last_contacted', 'operator' => '>', 'value' => 14],
                    ['field' => 'status', 'operator' => 'in', 'value' => ['qualified', 'proposal']],
                ],
                'is_dynamic' => true,
            ],
            [
                'name' => 'Apartment Hunters',
                'description' => 'Leads specifically looking for apartments',
                'rules' => [
                    ['field' => 'property_type', 'operator' => '=', 'value' => 'apartment'],
                    ['field' => 'min_bedrooms', 'operator' => '>=', 'value' => 2],
                ],
                'is_dynamic' => true,
            ],
        ];

        foreach ($companies as $company) {
            $segmentCount = 0;

            foreach ($segmentDefinitions as $segmentData) {
                $segment = CampaignSegment::create([
                    'company_id' => $company->id,
                    'name' => $segmentData['name'],
                    'slug' => Str::slug($segmentData['name']) . '-' . $company->id,
                    'description' => $segmentData['description'],
                    'rules' => $segmentData['rules'],
                    'is_dynamic' => $segmentData['is_dynamic'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Calculate lead count for this segment
                $leadCount = $this->calculateSegmentLeadCount($company->id, $segmentData['rules']);
                $segment->update(['lead_count' => $leadCount]);

                $segmentCount++;
            }

            $this->command->info("Created {$segmentCount} segments for company: {$company->name}");
        }
    }

    /**
     * Calculate how many leads would match this segment
     */
    private function calculateSegmentLeadCount($companyId, $rules)
    {
        $query = Lead::where('company_id', $companyId);

        foreach ($rules as $rule) {
            $this->applyRuleToQuery($query, $rule);
        }

        return $query->count();
    }

    /**
     * Apply a rule to the query
     */
    private function applyRuleToQuery($query, $rule)
    {
        switch ($rule['field']) {
            case 'lead_score':
                if ($rule['operator'] === '>=') {
                    $query->where('lead_score', '>=', $rule['value']);
                } elseif ($rule['operator'] === '<=') {
                    $query->where('lead_score', '<=', $rule['value']);
                } elseif ($rule['operator'] === 'between') {
                    $query->whereBetween('lead_score', $rule['value']);
                }
                break;

            case 'purchase_timeline':
                $query->where('purchase_timeline', $rule['value']);
                break;

            case 'status':
                if ($rule['operator'] === '!=') {
                    $query->where('status', '!=', $rule['value']);
                } elseif ($rule['operator'] === 'in') {
                    $query->whereIn('status', $rule['value']);
                } elseif ($rule['operator'] === 'not_in') {
                    $query->whereNotIn('status', $rule['value']);
                } else {
                    $query->where('status', $rule['value']);
                }
                break;

            case 'last_contacted':
                if ($rule['operator'] === '<=') {
                    $query->where('last_contacted_at', '>=', now()->subDays($rule['value']));
                } elseif ($rule['operator'] === '>') {
                    $query->where('last_contacted_at', '<=', now()->subDays($rule['value']));
                }
                break;

            case 'budget':
                if ($rule['operator'] === '>=') {
                    $query->where('budget', '>=', $rule['value']);
                } elseif ($rule['operator'] === '<=') {
                    $query->where('budget', '<=', $rule['value']);
                }
                break;

            case 'property_type':
                if ($rule['operator'] === 'in') {
                    $query->whereIn('property_type', $rule['value']);
                } else {
                    $query->where('property_type', $rule['value']);
                }
                break;

            case 'location':
                $query->where('preferred_location', 'like', "%{$rule['value']}%");
                break;

            case 'min_bedrooms':
                $query->where('min_bedrooms', '>=', $rule['value']);
                break;
        }
    }
}