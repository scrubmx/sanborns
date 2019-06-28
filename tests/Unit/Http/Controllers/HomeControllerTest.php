<?php

namespace Tests\Unit\Http\Controllers;

use Tests\TestCase;
use App\Models\Cover;
use Illuminate\Foundation\Testing\RefreshDatabase;

class HomeControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_displays_the_home_page()
    {
        $this->get('/')
             ->assertSuccessful()
             ->assertViewIs('pages.home');
    }
}
