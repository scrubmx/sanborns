<?php

namespace Tests\Unit\Http\Controllers;

use Tests\TestCase;

class ErrorControllerTest extends TestCase
{
    /** @test */
    public function show_displays_the_error_page_when_the_view_is_found()
    {
        $this->get(route('errors.show', 500))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('errors.500');
    }

    /** @test */
    public function show_returns_not_found_when_the_view_does_not_exist()
    {
        $this->get(route('errors.show', 999))
             ->assertNotFound()
             ->assertSessionHasNoErrors();
    }
}
