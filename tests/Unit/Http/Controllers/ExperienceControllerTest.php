<?php

namespace Tests\Unit\Http\Controllers;

use App\Models\Experience;
use App\Models\Subscription;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExperienceControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function index_displays_the_experiences_content()
    {
        factory(Experience::class)->times(4)->states('published')->create();

        $this->get(route('experiences.index'))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('experiences.index')
             ->assertViewHas('experiences', function (Collection $experiences) {
                 return $experiences->count() === 4;
             });
    }

    /** @test */
    public function index_excludes_unpublished_experiences()
    {
        factory(Experience::class)->times(2)->states('published')->create();
        factory(Experience::class)->times(2)->states('unpublished')->create();

        $this->get(route('experiences.index'))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('experiences.index')
             ->assertViewHas('experiences', function (Collection $experiences) {
                 return $experiences->count() === 2;
             });
    }

    /** @test */
    public function show_displays_the_experience_contents()
    {
        $experience = factory(Experience::class)->states('published')->create();

        $this->get(route('experiences.show', $experience))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('experiences.show')
             ->assertViewHas('experience', function (Experience $actual) use ($experience) {
                 return $experience->is($actual);
             });
    }

    /** @test */
    public function show_returns_not_found_for_unpublished_experiences()
    {
        $experience = factory(Experience::class)->states('unpublished')->create();

        $this->get(route('experiences.show', $experience))
             ->assertNotFound()
             ->assertSessionHasNoErrors();
    }

    /** @test */
    public function can_view_the_pdf_representation_of_the_experience()
    {
        PDF::shouldReceive('loadView->stream')->andReturn('THE PDF CONTENTS');

        $experience = factory(Experience::class)->states('published', 'unexpired')->create();
        $user = factory(Subscription::class)->state('active')->create()->user;

        $user->experiences()->attach($experience);

        $this->actingAs($user)
             ->from(route('experiences.show', $experience))
             ->get(route('experiences.pdf', $experience))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertSeeText('THE PDF CONTENTS');
    }
}
