<?php

namespace App\Repositories\Contracts;

use App\Models\Lead;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface LeadRepositoryInterface
{
    public function getAllForCompany(int $companyId, array $filters = []): LengthAwarePaginator;
    public function findByIdForCompany(int $id, int $companyId): ?Lead;
    public function create(array $data): Lead;
    public function update(Lead $lead, array $data): Lead;
    public function delete(Lead $lead): bool;
    public function getStatsForCompany(int $companyId): array;
    public function getAgentsForCompany(int $companyId): Collection;
}