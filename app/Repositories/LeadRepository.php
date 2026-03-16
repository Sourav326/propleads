<?php

namespace App\Repositories;

use App\Models\Lead;
use App\Models\User;
use App\Repositories\Contracts\LeadRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class LeadRepository implements LeadRepositoryInterface
{
    public function getAllForCompany(int $companyId, array $filters = []): LengthAwarePaginator
{
    $query = Lead::with(['assignedTo'])
        ->forCompany($companyId);

    if (!empty($filters['search'])) {
        $search = $filters['search'];
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%")
              ->orWhere('preferred_location', 'like', "%{$search}%");
        });
    }

    if (!empty($filters['status'])) {
        $query->where('status', $filters['status']);
    }

    if (!empty($filters['assigned_to'])) {
        $query->where('assigned_to', $filters['assigned_to']);
    }

    // Handle limit for dashboard
    if (!empty($filters['limit'])) {
        return $query->orderBy('created_at', 'desc')->paginate($filters['limit']);
    }

    return $query->orderBy('created_at', 'desc')->paginate(15);
}

    public function findByIdForCompany(int $id, int $companyId): ?Lead
    {
        return Lead::with([
                'assignedTo',
                'company',
                'messages' => function ($query) {
                    $query->latest();
                }
            ])
            ->forCompany($companyId)
            ->find($id);
    }

    public function create(array $data): Lead
    {
        return Lead::create($data);
    }

    public function update(Lead $lead, array $data): Lead
    {
        $lead->update($data);
        return $lead->fresh();
    }

    public function delete(Lead $lead): bool
    {
        return $lead->delete();
    }

    public function getStatsForCompany(int $companyId): array
    {
        $leads = Lead::forCompany($companyId);

        return [
            'total'       => (clone $leads)->count(),
            'new'         => (clone $leads)->where('status', 'new')->count(),
            'contacted'   => (clone $leads)->where('status', 'contacted')->count(),
            'qualified'   => (clone $leads)->where('status', 'qualified')->count(),
            'won'         => (clone $leads)->where('status', 'won')->count(),
            'lost'        => (clone $leads)->where('status', 'lost')->count(),
            'total_budget' => (clone $leads)->sum('budget'),
            'won_budget'  => (clone $leads)->where('status', 'won')->sum('budget'),

            // lead score statistics
            'hot_leads'   => (clone $leads)->where('lead_score', '>=', 80)->count(),
            'warm_leads'  => (clone $leads)->whereBetween('lead_score', [60, 79])->count(),
            'cold_leads'  => (clone $leads)->whereBetween('lead_score', [40, 59])->count(),
        ];
    }

    public function getAgentsForCompany(int $companyId): Collection
    {
        return User::where('company_id', $companyId)
            ->whereHas('roles', fn($q) => $q->whereIn('name', ['owner', 'agent']))
            ->orderBy('name')
            ->get();
    }

    // method to get leads for dashboard
    public function getLeadsForDashboard(int $companyId): Collection
    {
        return Lead::forCompany($companyId)
            ->select(['id', 'name', 'lead_score', 'qualification_status', 'status', 'created_at'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    }
}