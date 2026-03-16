<?php

namespace App\Policies;

use App\Models\CampaignSegment;
use App\Models\User;

class CampaignSegmentPolicy
{
    /**
     * Determine if the user can view any segments
     */
    public function viewAny(User $user): bool
    {
        return true; // All authenticated users can view segments
    }

    /**
     * Determine if the user can view the segment
     */
    public function view(User $user, CampaignSegment $segment): bool
    {
        return $user->company_id === $segment->company_id;
    }

    /**
     * Determine if the user can create segments
     */
    public function create(User $user): bool
    {
        return true; // All authenticated users can create segments
    }

    /**
     * Determine if the user can update the segment
     */
    public function update(User $user, CampaignSegment $segment): bool
    {
        return $user->company_id === $segment->company_id;
    }

    /**
     * Determine if the user can delete the segment
     */
    public function delete(User $user, CampaignSegment $segment): bool
    {
        return $user->company_id === $segment->company_id;
    }

    /**
     * Determine if the user can restore the segment
     */
    public function restore(User $user, CampaignSegment $segment): bool
    {
        return $user->company_id === $segment->company_id;
    }

    /**
     * Determine if the user can permanently delete the segment
     */
    public function forceDelete(User $user, CampaignSegment $segment): bool
    {
        return $user->company_id === $segment->company_id;
    }
}