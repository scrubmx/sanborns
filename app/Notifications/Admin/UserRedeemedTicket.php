<?php

namespace App\Notifications\Admin;

use App\Models\EventTicket;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class UserRedeemedTicket extends Notification
{
    use Queueable;

    /**
     * @var \App\Models\EventTicket
     */
    private $ticket;

    /**
     * Create a new notification instance.
     *
     * @param  \App\Models\EventTicket  $ticket
     * @return void
     */
    public function __construct(EventTicket $ticket)
    {
        $this->ticket = $ticket;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
                ->cc('aarteaga@datacreativa.rocks')
                ->subject('Círculo Plus Sanborns: Boleto redimido')
                ->markdown('mail.admin.ticket', [
                    'ticket' => $this->ticket,
                ]);
    }
}
