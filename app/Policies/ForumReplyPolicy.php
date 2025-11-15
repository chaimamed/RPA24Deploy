<?php

namespace App\Policies;

use App\Models\ForumReply;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ForumReplyPolicy
{
    /**
     * Determine if the user can delete the reply.
     */
    public function delete(User $user, ForumReply $reply): bool
    {
        // Owner can delete their own reply, or admin/superadmin can delete any
        return $reply->user_id === $user->id || 
               in_array($user->role, ['admin', 'superadmin']);
    }
}
