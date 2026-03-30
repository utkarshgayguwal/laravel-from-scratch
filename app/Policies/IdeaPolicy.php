<?php

namespace App\Policies;

use App\Models\Idea;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class IdeaPolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Idea $idea)
    {
        return ($user->id === $idea->user_id) ? Response::allow() : Response::denyAsNotFound();
    }


    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Idea $idea)
    {
        return ($user->id === $idea->user_id) ? Response::allow() : Response::denyAsNotFound();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Idea $idea)
    {
        return ($user->id === $idea->user_id) ? Response::allow() : Response::denyAsNotFound();
    }

}
