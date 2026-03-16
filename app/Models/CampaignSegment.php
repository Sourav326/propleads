<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToCompany;

class CampaignSegment extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'name',
        'slug',
        'description',
        'rules',
        'lead_count',
        'is_dynamic',
        'last_calculated_at',
    ];

    protected $casts = [
        'rules' => 'array',
        'is_dynamic' => 'boolean',
        'last_calculated_at' => 'datetime',
    ];

    public function getLeads()
    {
        $query = Lead::where('company_id', $this->company_id);
        
        // Apply segment rules
        foreach ($this->rules as $rule) {
            $this->applyRule($query, $rule);
        }
        
        return $query->get();
    }

    public function getLeadsCount()
    {
        $query = Lead::where('company_id', $this->company_id);
        
        foreach ($this->rules as $rule) {
            $this->applyRule($query, $rule);
        }
        
        return $query->count();
    }

    private function applyRule($query, $rule)
    {
        switch ($rule['field']) {
            case 'status':
                $query->where('status', $rule['value']);
                break;
            case 'lead_score':
                $this->applyScoreRule($query, $rule);
                break;
            case 'budget':
                $this->applyBudgetRule($query, $rule);
                break;
            case 'location':
                $query->where('preferred_location', 'like', "%{$rule['value']}%");
                break;
            case 'property_type':
                $query->where('property_type', $rule['value']);
                break;
            case 'timeline':
                $query->where('purchase_timeline', $rule['value']);
                break;
            case 'created_at':
                $this->applyDateRule($query, $rule);
                break;
            case 'last_contacted':
                $this->applyLastContactedRule($query, $rule);
                break;
            case 'tags':
                $query->whereJsonContains('tags', $rule['value']);
                break;
        }
    }

    private function applyScoreRule($query, $rule)
    {
        switch ($rule['operator']) {
            case '>=':
                $query->where('lead_score', '>=', $rule['value']);
                break;
            case '<=':
                $query->where('lead_score', '<=', $rule['value']);
                break;
            case 'between':
                $query->whereBetween('lead_score', $rule['value']);
                break;
        }
    }

    private function applyBudgetRule($query, $rule)
    {
        switch ($rule['operator']) {
            case '>=':
                $query->where('budget', '>=', $rule['value']);
                break;
            case '<=':
                $query->where('budget', '<=', $rule['value']);
                break;
            case 'between':
                $query->whereBetween('budget', $rule['value']);
                break;
        }
    }

    private function applyDateRule($query, $rule)
    {
        switch ($rule['operator']) {
            case 'last_days':
                $query->where('created_at', '>=', now()->subDays($rule['value']));
                break;
            case 'range':
                $query->whereBetween('created_at', $rule['value']);
                break;
        }
    }

    private function applyLastContactedRule($query, $rule)
    {
        switch ($rule['operator']) {
            case 'more_than_days':
                $query->where('last_contacted_at', '<=', now()->subDays($rule['value']));
                break;
            case 'less_than_days':
                $query->where('last_contacted_at', '>=', now()->subDays($rule['value']));
                break;
            case 'never':
                $query->whereNull('last_contacted_at');
                break;
        }
    }

    public function updateLeadCount()
    {
        $this->update([
            'lead_count' => $this->getLeadsCount(),
            'last_calculated_at' => now(),
        ]);
    }
}