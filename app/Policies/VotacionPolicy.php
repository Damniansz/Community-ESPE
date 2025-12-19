<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Votacion;
use Illuminate\Auth\Access\Response;

class VotacionPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Todos pueden ver votaciones
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Votacion $votacion): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin(); // Solo admin crea
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Votacion $votacion): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Votacion $votacion): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Votacion $votacion): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Votacion $votacion): bool
    {
        return false;
    }
}
