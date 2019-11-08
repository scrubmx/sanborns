<?php

namespace Tests\Unit\Notifications;

use Tests\TestCase;
use App\Notifications\ContactFormSubmitted;
use Illuminate\Notifications\AnonymousNotifiable;

class ContactFormSubmittedTest extends TestCase
{
    /** @test */
    public function it_is_sent_to_the_queue()
    {
        $notification = new ContactFormSubmitted('John Doe', 'john@example.com', '');

        $this->assertContains(\Illuminate\Bus\Queueable::class, class_uses($notification));
    }

    /** @test */
    public function it_has_locale_set_to_spanish()
    {
        $notification = new ContactFormSubmitted('John Doe', 'john@example.com', '');

        $this->assertEquals('es', $notification->locale);
    }

    /** @test */
    public function it_is_sent_via_email()
    {
        $notification = new ContactFormSubmitted('John Doe', 'john@example.com', '');

        $this->assertEquals(['mail'], $notification->via(new AnonymousNotifiable));
    }

    /** @test */
    public function it_has_the_correct_values_for_view_and_data()
    {
        $notification = new ContactFormSubmitted('John Doe', 'john@example.com', 'Some message');

        $mail = $notification->toMail(new AnonymousNotifiable);

        $this->assertEquals('Mensaje de contacto', $mail->subject);
        $this->assertEquals(['john@example.com', 'John Doe'], $mail->from);
        $this->assertContains('Some message', $mail->introLines);
        $this->assertStringStartsWith("mailto:john@example.com", $mail->actionUrl);
    }
}
