<?php

namespace Tests\Unit\Http\Controllers;

use Tests\TestCase;

class ErrorControllerTest extends TestCase
{
    /** @test */
    public function show_can_display_a_custom_forbidden_page()
    {
        $this->get(route('errors.show', 403))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('errors.403');

        $this->assertFileExists(resource_path('views/errors/403.blade.php'));
    }

    /** @test */
    public function show_can_display_a_custom_not_found_page()
    {
        $this->get(route('errors.show', 404))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('errors.404');

        $this->assertFileExists(resource_path('views/errors/404.blade.php'));
    }

    /** @test */
    public function show_can_display_a_custom_server_error_page()
    {
        $this->get(route('errors.show', 500))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('errors.500');

        $this->assertFileExists(resource_path('views/errors/500.blade.php'));
    }

    /** @test */
    public function show_can_display_a_custom_service_unavailable_page()
    {
        $this->get(route('errors.show', 503))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('errors.503');

        $this->assertFileExists(resource_path('views/errors/503.blade.php'));
    }

    /** @test */
    public function show_returns_not_found_when_the_view_does_not_exist()
    {
        $this->get(route('errors.show', 999))
             ->assertNotFound()
             ->assertSessionHasNoErrors();
    }
}
