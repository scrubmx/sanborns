<?php

namespace Tests\Unit\Providers;

use App\Providers\EventServiceProvider;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class EventServiceProviderTest extends TestCase
{
    /**
     * The Illuminate application instance.
     *
     * @var \Illuminate\Foundation\Application
     */
    protected $app;

    /** @test */
    public function it_is_registered_in_the_array_of_providers()
    {
        $providers = $this->app->getLoadedProviders();

        $this->assertArrayHasKey(EventServiceProvider::class, $providers);
    }

    public function it_registers_an_array_of_event_listeners()
    {
        $provider = (new EventServiceProvider($this->app));

        Event::shouldReceive('listen')->once()->withArgs(function ($event, $listener) {
            return $event === \Illuminate\Auth\Events\Login::class &&
                   $listener === \App\Listeners\UpdateLoginTimestamps::class;
        });

        $provider->boot();
    }
}
