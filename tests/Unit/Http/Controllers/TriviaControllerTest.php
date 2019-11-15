<?php

namespace Tests\Unit\Http\Controllers;

use App\Models\Trivia;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TriviaControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function index_displays_the_trivia_index_content()
    {
        factory(Trivia::class)->times(4)->states('published', 'unexpired')->create();

        $this->get(route('trivias.index'))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('trivias.index')
             ->assertViewHas('trivias', function (Collection $trivias) {
                 return $trivias->count() === 4;
             });
    }

    /** @test */
    public function index_excludes_unpublished_trivias()
    {
        factory(Trivia::class)->times(2)->states('published', 'unexpired')->create();
        factory(Trivia::class)->times(2)->states('unpublished', 'unexpired')->create();

        $this->get(route('trivias.index'))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('trivias.index')
             ->assertViewHas('trivias', function (Collection $trivias) {
                 return $trivias->count() === 2;
             });
    }


    /** @test */
    public function index_excludes_expired_trivias()
    {
        factory(Trivia::class)->times(2)->states('unexpired', 'published')->create();
        factory(Trivia::class)->times(2)->states('expired', 'published')->create();

        $this->get(route('trivias.index'))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('trivias.index')
             ->assertViewHas('trivias', function (Collection $trivias) {
                 return $trivias->count() === 2;
             });
    }

    /** @test */
    public function show_displays_the_trivia_contents()
    {
        $trivia = factory(Trivia::class)->states('published', 'unexpired')->create();

        $this->get(route('trivias.show', $trivia))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('trivias.show')
             ->assertViewHas('trivia', function (Trivia $actual) use ($trivia) {
                 return $trivia->is($actual);
             });
    }

    /** @test */
    public function show_returns_not_found_for_unpublished_trivias()
    {
        $trivia = factory(Trivia::class)->states('unpublished', 'unexpired')->create();

        $this->get(route('trivias.show', $trivia))
             ->assertNotFound()
             ->assertSessionHasNoErrors();
    }

    /** @test */
    public function show_returns_not_found_for_expired_trivias()
    {
        $trivia = factory(Trivia::class)->states('expired', 'published')->create();

        $this->get(route('trivias.show', $trivia))
             ->assertNotFound()
             ->assertSessionHasNoErrors();
    }
}
