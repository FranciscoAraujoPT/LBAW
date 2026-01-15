<?php

namespace App\Policies;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DonationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Donation $donation): bool
    {
       return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Donation $donation): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Donation $donation): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Donation $donation): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Donation $donation): bool
    {
        return false;
    }

    public function donate(User $user, Donation $donation): bool
    {
        $campaign = $donation->campaign;
        
        // Criador da campanha não pode doar
        if ($campaign->id_user === $user->id) {
            return false;
        }

        // Campanha expirada
        if (now()->greaterThan($campaign->expiry_date)) {
            return false;
        }

        // Campanha já atingiu o objetivo
        if ($campaign->raised >= $campaign->goal) {
            return false;
        }

        // Admin não pode doar
        if ($user->admin()->exists()) {
            return false;
        }

        return true;
    }
}
