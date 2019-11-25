<?php

namespace Tests\Unit\Http\Controllers;

use App\Http\Controllers\EventController;
use App\Models\Event;
use App\Models\Subscription;
use App\Models\Ticket;
use App\Notifications\Admin\UserRedeemedTicket;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class EventControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_uses_auth_middleware_for_index_and_show_routes()
    {
        $middleware = (new EventController)->getMiddleware();

        foreach ($middleware as $item) {
            if ($item['middleware'] === 'auth') {
                $this->assertEquals($item['options'], ['except' => ['index', 'show']]);

                return true;
            }
        };

        $this->fail('Did not found the expected middleware');
    }

    /** @test */
    public function index_displays_the_event_tickets_content()
    {
        factory(Event::class)->times(4)->states('published', 'unexpired')->create();

        $this->get(route('events.index'))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('events.index')
             ->assertViewHas('events', function (Collection $events) {
                 return $events->count() === 4;
             });
    }

    /** @test */
    public function index_excludes_expired_events()
    {
        factory(Event::class)->times(3)->states('published', 'unexpired')->create();
        factory(Event::class)->times(3)->states('published', 'expired')->create();

        $this->get(route('events.index'))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('events.index')
             ->assertViewHas('events', function (Collection $events) {
                 return $events->count() === 3;
             });
    }

    /** @test */
    public function index_excludes_unpublished_events()
    {
        factory(Event::class)->times(2)->states('published', 'unexpired')->create();
        factory(Event::class)->times(2)->states('unpublished', 'unexpired')->create();

        $this->get(route('events.index'))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('events.index')
             ->assertViewHas('events', function (Collection $events) {
                 return $events->count() === 2;
             });
    }

    /** @test */
    public function show_displays_the_event_contents()
    {
        $event = factory(Event::class)->states('published', 'unexpired')->create();

        $this->get(route('events.show', $event))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('events.show')
             ->assertViewHas('event', function (Event $actual) use ($event) {
                 return $event->is($actual);
             });
    }

    /** @test */
    public function show_returns_not_found_for_unpublished_events()
    {
        $event = factory(Event::class)->states('unpublished')->create();

        $this->get(route('events.show', $event))
             ->assertNotFound()
             ->assertSessionHasNoErrors();
    }

    /** @test */
    public function redeem_attaches_an_event_ticket_to_the_user_account()
    {
        Notification::fake();
        Carbon::setTestNow('now');

        $event = factory(Event::class)->states('published', 'unexpired')->create();
        $ticket = factory(Ticket::class)->create(['event_id' => $event->id]);
        $subscription = factory(Subscription::class)->state('active')->create();

        $this->actingAs($subscription->user)
             ->from(route('events.index'))
             ->post(route('events.redeem', $event))
             ->assertRedirect(route('events.index'))
             ->assertSessionHasNoErrors()
             ->assertSessionHas('success', 'El boleto se guardo correctamente en tu cuenta.');

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'user_id' => $subscription->user_id,
            'event_id' => $event->id,
            'redeemed_at' => Carbon::getTestNow()->format('Y-m-d h:i:s'),
            'deleted_at' => null,
        ]);

        Notification::assertSentTo(new AnonymousNotifiable, UserRedeemedTicket::class);
    }

    /** @test */
    public function redeem_checks_if_there_is_available_tickets_for_the_event()
    {
        $event = factory(Event::class)->states('published', 'unexpired')->create();
        $subscription = factory(Subscription::class)->state('active')->create();

        $this->actingAs($subscription->user)
            ->from(route('events.index'))
            ->post(route('events.redeem', $event))
            ->assertRedirect(route('events.index'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Los boletos para este evento se encuentran agotados.');
    }

    /** @test */
    public function redeem_throws_authorization_exception()
    {
        $event = factory(Event::class)->states('published', 'unexpired')->create();
        $subscription = factory(Subscription::class)->state('suspended')->create();

        factory(Ticket::class)->create(['event_id' => $event->id]);

        $this->actingAs($subscription->user)
             ->from(route('events.index'))
             ->post(route('events.redeem', $event))
             ->assertForbidden();
    }
}
