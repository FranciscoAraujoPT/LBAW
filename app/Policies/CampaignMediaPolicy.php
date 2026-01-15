<?php

namespace App\Policies;

use App\Models\CampaignMedia;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CampaignMediaPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, CampaignMedia $campaignMedia): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, CampaignMedia $campaignMedia): bool
    {
        return $user->id === $campaignMedia->campaign->id_user;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, CampaignMedia $campaignMedia): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, CampaignMedia $campaignMedia): bool
    {
        return $user->id === $campaignMedia->campaign->id_user;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, CampaignMedia $campaignMedia): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, CampaignMedia $campaignMedia): bool
    {
        return false;
    }
}
