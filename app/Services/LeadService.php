<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\User;
use App\Repositories\Contracts\LeadRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class LeadService
{
    public function __construct(
        protected LeadRepositoryInterface $leadRepository
    ) {}

    public function getLeads(User $user, array $filters = []): LengthAwarePaginator
    {
        return $this->leadRepository->getAllForCompany($user->company_id, $filters);
    }

    public function getLead(int $id, User $user): ?Lead
    {
        return $this->leadRepository->findByIdForCompany($id, $user->company_id);
        
    }

    public function createLead(User $user, array $data): Lead
    {
        $data['company_id'] = $user->company_id;
        return $this->leadRepository->create($data);
    }

    public function updateLead(Lead $lead, User $user, array $data): Lead
    {
        $this->authorizeCompany($lead, $user);
        return $this->leadRepository->update($lead, $data);
    }

    public function deleteLead(Lead $lead, User $user): bool
    {
        $this->authorizeCompany($lead, $user);
        return $this->leadRepository->delete($lead);
    }

    public function getDashboardStats(User $user): array
    {
        return $this->leadRepository->getStatsForCompany($user->company_id);
    }

    // method to get dashboard leads
    public function getDashboardLeads(User $user): Collection
    {
        return $this->leadRepository->getLeadsForDashboard($user->company_id);
    }

    public function getAgents(User $user): Collection
    {
        return $this->leadRepository->getAgentsForCompany($user->company_id);
    }

    protected function authorizeCompany(Lead $lead, User $user): void
    {
        if ($lead->company_id !== $user->company_id) {
            abort(403, 'Unauthorized action.');
        }
    }
}