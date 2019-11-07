<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

abstract class Policy
{
    use HandlesAuthorization;

    /**
     * Run before all other authorization checks.
     *
     * @param  \App\Models\User  $user
     * @param  string|null  $ability
     * @return bool
     */
    public function before(User $user, $ability = null)
    {
        switch (true) {
            case $user->roles->contains('slug', Role::ADMIN):
            case $user->roles->contains('slug', Role::DEVELOPER):
                return true;
            default:
                return null;
        }
    }
}
