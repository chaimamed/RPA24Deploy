<?php

namespace App\Policies;

use App\Models\ForumPost;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ForumPostPolicy
{
    /**
     * Determine if the user can delete the post.
     */
    public function delete(User $user, ForumPost $post): bool
    {
        // Owner can delete their own post, or admin/superadmin can delete any
        return $post->user_id === $user->id || 
               in_array($user->role, ['admin', 'superadmin']);
    }

    /**
     * Determine if the user can pin/unpin posts.
     */
    public function pin(User $user): bool
    {
        return in_array($user->role, ['admin', 'superadmin']);
    }

    /**
     * Determine if the user can mark posts as solved.
     */
    public function markSolved(User $user): bool
    {
        return in_array($user->role, ['admin', 'superadmin']);
    }
}