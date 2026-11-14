<?php

namespace App\Policies;

use App\Models\Question;
use App\Models\User;

class QuestionPolicy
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
    public function view(User $user, Question $question): bool
    {
        return $user->isAdmin()
            || $user->isLawyer()
            || (
                $user->isUser()
                && $question->user_id === $user->id
            );
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isUser();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Question $question): bool
    {
        // Admins and Super Admins can update all questions.
        if ($user->isSuperAdmin()) {
            return true;
        }
        // Users can update only their own waiting questions.
        return $user->isUser()
            && $question->user_id === $user->id
            && $question->status->value === 'waiting';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Question $question): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isUser()
            && $question->user_id === $user->id
            && $question->status->value === 'waiting';
    }
}
