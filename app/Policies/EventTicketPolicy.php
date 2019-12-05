<?php

namespace App\Policies;

use App\Models\EventTicket;
use App\Models\User;

class EventTicketPolicy extends Policy
{
    /**
     * Determine whether the user can redeem the ticket.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EventTicket  $ticket
     * @return mixed
     */
    public function redeem(User $user, EventTicket $ticket)
    {
        return $ticket->event->isPublished() &&
               $ticket->event->isNotExpired() &&
               optional($user->subscription)->isActive() &&
               $user->tickets()->whereDate('redeemed_at', '>=', now()->startOfMonth())->doesntExist();
    }

    /**
     * Determine whether the user can view any tickets.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function viewAny(User $user)
    {
        //
    }

    /**
     * Determine whether the user can view the ticket.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EventTicket  $ticket
     * @return mixed
     */
    public function view(User $user, EventTicket $ticket)
    {
        //
    }

    /**
     * Determine whether the user can create tickets.
     *
     * @param  \App\Models\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        //
    }

    /**
     * Determine whether the user can update the ticket.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EventTicket  $ticket
     * @return mixed
     */
    public function update(User $user, EventTicket $ticket)
    {
        //
    }

    /**
     * Determine whether the user can delete the ticket.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EventTicket  $ticket
     * @return mixed
     */
    public function delete(User $user, EventTicket $ticket)
    {
        //
    }

    /**
     * Determine whether the user can restore the ticket.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EventTicket  $ticket
     * @return mixed
     */
    public function restore(User $user, EventTicket $ticket)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the ticket.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\EventTicket  $ticket
     * @return mixed
     */
    public function forceDelete(User $user, EventTicket $ticket)
    {
        //
    }
}
