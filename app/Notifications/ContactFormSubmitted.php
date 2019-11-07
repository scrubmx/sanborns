<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactFormSubmitted extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * The name of the person that submitted the contact form.
     *
     * @var string
     */
    public $name;

    /**
     * The email of the person that submitted the contact form.
     *
     * @var string
     */
    public $email;

    /**
     * The message body on the contact form.
     *
     * @var string
     */
    public $body;

    /**
     * The locale to be used when sending the notification.
     *
     * @var string|null
     */
    public $locale = 'es';

    /**
     * Create a new notification instance.
     *
     * @param  string  $name
     * @param  string  $email
     * @param  string  $body
     * @return void
     */
    public function __construct(string $name, string $email, string $body)
    {
        $this->name = $name;
        $this->email = $email;
        $this->body = $body;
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
            ->subject('Mensaje de contacto')
            ->from($this->email, $this->name)
            ->line($this->body)
            ->action('Responder', "mailto:{$this->email}?subject=Re: Contacto ".config('app.name'));
    }
}
