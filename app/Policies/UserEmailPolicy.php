<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UserEmail;

class UserEmailPolicy extends Policy
{
    /**
     * Determine whether the user can view any user emails.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        //
    }

    /**
     * Determine whether the user can view the user email.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\UserEmail  $userEmail
     * @return mixed
     */
    public function view(User $user, UserEmail $userEmail)
    {
        return $user->owns($userEmail);
    }

    /**
     * Determine whether the user can create user emails.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        //
    }

    /**
     * Determine whether the user can update the user email.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\UserEmail  $userEmail
     * @return mixed
     */
    public function update(User $user, UserEmail $userEmail)
    {
        //
    }

    /**
     * Determine whether the user can delete the user email.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\UserEmail  $userEmail
     * @return mixed
     */
    public function delete(User $user, UserEmail $userEmail)
    {
        //
    }

    /**
     * Determine whether the user can restore the user email.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\UserEmail  $userEmail
     * @return mixed
     */
    public function restore(User $user, UserEmail $userEmail)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the user email.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\UserEmail  $userEmail
     * @return mixed
     */
    public function forceDelete(User $user, UserEmail $userEmail)
    {
        //
    }
}
