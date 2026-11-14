<?php

namespace App\Policies;

use App\Enums\MessageOwner;
use App\Models\Message;
use App\Models\Question;
use App\Models\User;

class MessagePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin()
            || $user->isLawyer();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Message $message): bool
    {
        // Admins and lawyers can view all messages.
        if ($user->isAdmin() || $user->isLawyer()) {
            return true;
        }

        // Users can only view messages of their own questions.
        return $user->isUser()
            && $message->question?->user_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user , Question $question): bool
    {
            if ( $user->isAdmin() || $user->isLawyer()) {
                return true;}
            if ($user->isUser()){
                return $question->user_id == $user->id;
            }
            return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Message $message): bool
    {
        // Super Admin and Admin can update all messages.
        if ($user->isAdmin()) {
            return true;
        }

        // Lawyer can update lawyer-owned messages.
        if ($user->isLawyer()) {
            return $message->owner === MessageOwner::LAWYER;
        }

        // Users can update only their own messages.
        return $user->isUser()
            && $message->writer_id === $user->id
            && $message->question?->user_id === $user->id
            && $message->owner === MessageOwner::USER;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Message $message): bool
    {
        // Only Super Admin and Admin can delete all messages.
        if ($user->isAdmin()) {
            return true;
        }

        // Users can delete only their own messages.
        return $user->isUser()
            && $message->writer_id === $user->id
            && $message->question?->user_id === $user->id
            && $message->owner === MessageOwner::USER;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Message $message): bool
    {
        return $user->isSuperAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Message $message): bool
    {
        return $user->isSuperAdmin();
    }
}
