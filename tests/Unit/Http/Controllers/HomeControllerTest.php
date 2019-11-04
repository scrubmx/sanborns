<?php

namespace Tests\Unit\Http\Controllers;

use Tests\TestCase;

class HomeControllerTest extends TestCase
{
    /** @test */
    public function it_displays_the_home_page()
    {
        $this->followingRedirects()
             ->get('/')
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('home');
    }
}
