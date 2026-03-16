<?php

namespace App\Policies;

use App\Models\Campaign;
use App\Models\User;

class CampaignPolicy
{
    public function view(User $user, Campaign $campaign)
    {
        return $user->company_id === $campaign->company_id;
    }

    public function create(User $user)
    {
        return true; // All authenticated users can create
    }

    public function update(User $user, Campaign $campaign)
    {
        return $user->company_id === $campaign->company_id;
    }

    public function delete(User $user, Campaign $campaign)
    {
        return $user->company_id === $campaign->company_id;
    }
}