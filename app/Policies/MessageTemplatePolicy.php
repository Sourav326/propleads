<?php

namespace App\Policies;

use App\Models\MessageTemplate;
use App\Models\User;

class MessageTemplatePolicy
{
    /**
     * Determine if the user can view any templates
     */
    public function viewAny(User $user): bool
    {
        return true; // All authenticated users can view templates
    }

    /**
     * Determine if the user can view the template
     */
    public function view(User $user, MessageTemplate $template): bool
    {
        return $user->company_id === $template->company_id;
    }

    /**
     * Determine if the user can create templates
     */
    public function create(User $user): bool
    {
        return true; // All authenticated users can create templates
    }

    /**
     * Determine if the user can update the template
     */
    public function update(User $user, MessageTemplate $template): bool
    {
        return $user->company_id === $template->company_id;
    }

    /**
     * Determine if the user can delete the template
     */
    public function delete(User $user, MessageTemplate $template): bool
    {
        return $user->company_id === $template->company_id;
    }

    /**
     * Determine if the user can restore the template
     */
    public function restore(User $user, MessageTemplate $template): bool
    {
        return $user->company_id === $template->company_id;
    }

    /**
     * Determine if the user can permanently delete the template
     */
    public function forceDelete(User $user, MessageTemplate $template): bool
    {
        return $user->company_id === $template->company_id;
    }
}