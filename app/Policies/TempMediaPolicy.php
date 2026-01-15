<?php

namespace App\Policies;

use App\Models\User;
use App\Models\TempMedia;

class TempMediaPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function create(User $user): bool{
        return $user->id !== null;
    }

    public function delete(User $user, TempMedia $tempMedia): bool{
        return $user->id === $tempMedia->id_user;
    }
}
