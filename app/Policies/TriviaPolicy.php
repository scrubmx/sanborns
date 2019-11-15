<?php

namespace App\Policies;

use App\Models\Trivia;
use App\Models\User;

class TriviaPolicy extends Policy
{
    /**
     * Determine whether the user can redeem the trivia.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Trivia  $trivia
     * @return mixed
     */
    public function answer(User $user, Trivia $trivia)
    {
        return $trivia->isPublished() &&
               $trivia->isNotExpired() &&
               optional($user->subscription)->isActive() &&
               ! $user->trivias->contains($trivia);
    }

    /**
     * Determine whether the user can view any trivias.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        //
    }

    /**
     * Determine whether the user can view the trivia.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Trivia  $trivia
     * @return mixed
     */
    public function view(User $user, Trivia $trivia)
    {
        //
    }

    /**
     * Determine whether the user can create trivias.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        //
    }

    /**
     * Determine whether the user can update the trivia.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Trivia  $trivia
     * @return mixed
     */
    public function update(User $user, Trivia $trivia)
    {
        //
    }

    /**
     * Determine whether the user can delete the trivia.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Trivia  $trivia
     * @return mixed
     */
    public function delete(User $user, Trivia $trivia)
    {
        //
    }

    /**
     * Determine whether the user can restore the trivia.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Trivia  $trivia
     * @return mixed
     */
    public function restore(User $user, Trivia $trivia)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the trivia.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Trivia  $trivia
     * @return mixed
     */
    public function forceDelete(User $user, Trivia $trivia)
    {
        //
    }
}
