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
        factory(Benefit::class)->times(9)->states('published', 'unexpired')->create();

        $this->get('/beneficios')
             ->assertSuccessful()
             ->assertViewHas('featured', function (Collection $featured) {
                 return $featured->count() === 4;
             })
             ->assertViewHas('benefits', function (LengthAwarePaginator $benefits) {
                 return $benefits->total() === 5;
             });
    }

    /** @test */
    public function index_excludes_expired_benefits()
    {
        factory(Benefit::class)->times(6)->states('published', 'unexpired')->create();
        factory(Benefit::class)->times(6)->states('published', 'expired')->create();

        $this->get('/beneficios')
             ->assertSuccessful()
            ->assertViewHas('featured', function (Collection $featured) {
                return $featured->count() === 4;
            })
            ->assertViewHas('benefits', function (LengthAwarePaginator $benefits) {
                return $benefits->total() === 2;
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
                 return $benefits->total() === 0;
             });
    }
}
