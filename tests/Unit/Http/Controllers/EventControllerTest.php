<?php

namespace Tests\Unit\Http\Controllers;

use App\Models\Event;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventControllerTest extends TestCase
{
    use RefreshDatabase;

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
}
