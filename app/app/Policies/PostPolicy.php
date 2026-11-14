<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use App\Enums\PostStatus;

class PostPolicy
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
    public function view(User $user, Post $post): bool
    {
        // Admins and lawyers can view all posts.
        if ($user->isAdmin() || $user->isLawyer()) {
            return true;
        }

        // Users can only view published posts.
        return $user->isUser()
            && $post->status === PostStatus::PUBLISHED
            && $post->published_at !== null
            && $post->published_at->isPast();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isLawyer();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Post $post): bool
    {
        return $user->isAdmin() || $user->isLawyer();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Post $post): bool
    {
        return $user->isAdmin() || $user->isLawyer();
    }
}
