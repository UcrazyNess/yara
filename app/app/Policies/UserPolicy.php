<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isLawyer();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $targetUser): bool
    {
        return $user->isSuperAdmin()
            || $user->isAdmin()
            || $user->isLawyer()
            || $user->id === $targetUser->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $targetUser): bool
    {
        // Super Admin can update everyone except himself
        // through this policy (self-update is also allowed).
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Admin cannot update Super Admin accounts.
        if ($user->isAdmin()) {
            return ! $targetUser->isSuperAdmin();
        }

        // Users and lawyers can only update their own accounts.
        return $user->id === $targetUser->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $targetUser): bool
    {
        // Prevent deleting your own account.
        if ($user->id === $targetUser->id) {
            return false;
        }
        return $user->isSuperAdmin();
    }
}
