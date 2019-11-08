<?php

namespace Tests\Unit\Providers;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;
use App\Providers\ViewServiceProvider;

class ViewServiceProviderTest extends TestCase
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

        $this->assertArrayHasKey(ViewServiceProvider::class, $providers);
    }

    /** @test */
    public function it_registers_a_blade_env()
    {
        $provider = (new ViewServiceProvider($this->app));

        $provider->boot();

        $this->assertArrayHasKey('env', Blade::getCustomDirectives());
    }
}
