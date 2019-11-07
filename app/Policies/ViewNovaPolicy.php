<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ViewNovaPolicy
{
    use HandlesAuthorization;

    /**
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function __invoke(User $user) : bool
    {
        return $user->roles->contains('slug', Role::ADMIN) ||
               $user->roles->contains('slug', Role::DEVELOPER);
    }
}
