<?php

namespace App\Notifications\Admin;

use App\Models\Experience;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class UserRedeemedExperience extends Notification
{
    use Queueable;

    /**
     * @var \App\Models\Experience
     */
    private $experience;

    /**
     * Create a new notification instance.
     *
     * @param  \App\Models\Experience  $experience
     * @return void
     */
    public function __construct(Experience $experience)
    {
        $this->experience = $experience;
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
            ->subject('Círculo Plus Sanborns: Experiencia redimida')
            ->markdown('mail.admin.experience', [
                'ticket' => $this->experience,
            ]);
    }
}
