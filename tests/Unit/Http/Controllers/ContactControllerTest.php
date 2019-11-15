<?php

namespace Tests\Unit\Http\Controllers;

use App\Http\Controllers\ContactController;
use App\Notifications\ContactFormSubmitted;
use Illuminate\Cache\RateLimiter;
use Illuminate\Http\Response;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ContactControllerTest extends TestCase
{
    /** @test */
    public function create_displays_the_form_to_submit_a_contact_message()
    {
        $this->get('/contact')
             ->assertOk()
             ->assertViewIs('contact.create')
             ->assertSessionDoesntHaveErrors()
             ->assertSeeText('Contáctanos');
    }

    /** @test */
    public function store_sends_a_contact_form_submitted_notification()
    {
        Notification::fake();

        $this->from('/contact')
             ->post('/contact', [
                 'name' => 'John Doe',
                 'email' => 'john@example.com',
                 'body' => 'Test contact form message',
             ])
             ->assertRedirect('/contact')
             ->assertSessionHas('success', '¡Gracias por ponerte en contacto con nosotros!');

        Notification::assertSentTo(new AnonymousNotifiable, ContactFormSubmitted::class, function ($notification, $channels) {
            return $channels === ['mail'] &&
                   $notification->name === 'John Doe' &&
                   $notification->email === 'john@example.com' &&
                   $notification->body === 'Test contact form message';
        });
    }

    /** @test */
    public function store_throttles_requests()
    {
        Notification::fake();

        $this->mock(RateLimiter::class)
             ->shouldReceive(['tooManyAttempts' => true, 'availableIn' => 600]);

        $this->from('/contact')
             ->post('/contact', [
                 'name' => 'John Doe',
                 'email' => 'john@example.com',
                 'body' => 'Test contact form message',
             ])
             ->assertStatus(Response::HTTP_TOO_MANY_REQUESTS)
             ->assertHeader('X-RateLimit-Limit', 3)
             ->assertHeader('X-RateLimit-Remaining', 0)
             ->assertHeader('Retry-After', 600);

        Notification::assertNotSentTo(new AnonymousNotifiable, ContactFormSubmitted::class);
    }

    /** @test */
    public function store_has_a_throttle_requests_middleware()
    {
        $middleware = (new ContactController)->getMiddleware();

        foreach ($middleware as $item) {
            if ($item['middleware'] === 'throttle:3,10') {
                $this->assertEquals($item['options'], ['only' => ['store']]);

                return true;
            }
        };

        $this->fail('Did not found the expected middleware');
    }
}
