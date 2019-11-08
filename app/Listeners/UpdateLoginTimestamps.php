<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;

class UpdateLoginTimestamps
{
    /**
     * Handler that runs when the user logs in.
     *
     * @param  \Illuminate\Auth\Events\Login  $event
     * @return void
     */
    public function handle(Login $event)
    {
        /** @var \App\Models\User $user */
        $user = $event->user;
        $timestamp = $user->freshTimestamp();

        if (is_null($user->first_login)) {
            $user->setAttribute('first_login', $timestamp);
        }

        $user->setAttribute('last_login', $timestamp)->save();
    }
}
