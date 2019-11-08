<?php

namespace Tests\Unit\Http\Controllers;

use App\Models\Benefit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Tests\TestCase;

class BenefitControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function index_displays_the_benefits_content()
    {
        $this->withoutExceptionHandling();

        factory(Benefit::class)->times(5)->states('published', 'unexpired')->create();

        $this->get('/beneficios')
             ->assertSuccessful()
             ->assertViewHas('benefits', function (LengthAwarePaginator $benefits) {
                 return $benefits->count() === 5;
             });
    }

    /** @test */
    public function index_excludes_expired_benefits()
    {
        factory(Benefit::class)->times(4)->states('published', 'unexpired')->create();
        factory(Benefit::class)->times(4)->states('published', 'expired')->create();

        $this->get('/beneficios')
             ->assertSuccessful()
             ->assertViewHas('benefits', function (LengthAwarePaginator $benefits) {
                 return $benefits->count() === 4;
             });
    }

    /** @test */
    public function index_excludes_unpublished_benefits()
    {
        factory(Benefit::class)->times(2)->states('published', 'unexpired')->create();
        factory(Benefit::class)->times(2)->states('unpublished', 'unexpired')->create();

        $this->get('/beneficios')
             ->assertSuccessful()
             ->assertViewHas('benefits', function (LengthAwarePaginator $benefits) {
                 return $benefits->count() === 2;
             });
    }
}
