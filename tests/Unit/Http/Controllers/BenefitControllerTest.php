<?php

namespace Tests\Unit\Http\Controllers;

use App\Http\Controllers\BenefitController;
use App\Models\Benefit;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BenefitControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function index_displays_the_benefits_content()
    {
        factory(Benefit::class)->times(4)->states('published', 'unexpired')->create();

        $this->get(route('benefits.index'))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('benefits.index')
             ->assertViewHas('benefits', function (Collection $benefits) {
                 return $benefits->count() === 4;
             });
    }

    /** @test */
    public function index_excludes_expired_benefits()
    {
        factory(Benefit::class)->times(3)->states('published', 'unexpired')->create();
        factory(Benefit::class)->times(3)->states('published', 'expired')->create();

        $this->get(route('benefits.index'))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('benefits.index')
             ->assertViewHas('benefits', function (Collection $benefits) {
                 return $benefits->count() === 3;
             });
    }

    /** @test */
    public function index_excludes_unpublished_benefits()
    {
        factory(Benefit::class)->times(2)->states('published', 'unexpired')->create();
        factory(Benefit::class)->times(2)->states('unpublished', 'unexpired')->create();

        $this->get(route('benefits.index'))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('benefits.index')
             ->assertViewHas('benefits', function (Collection $benefits) {
                 return $benefits->count() === 2;
             });
    }

    /** @test */
    public function show_displays_the_benefit_contents()
    {
        $benefit = factory(Benefit::class)->states('published', 'unexpired')->create();

        $this->get(route('benefits.show', $benefit))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('benefits.show')
             ->assertViewHas('benefit', function (Benefit $actual) use ($benefit) {
                 return $benefit->is($actual);
             });
    }

    /** @test */
    public function show_returns_not_found_for_unpublished_benefits()
    {
        $benefit = factory(Benefit::class)->states('unpublished')->create();

        $this->get(route('benefits.show', $benefit))
             ->assertNotFound()
             ->assertSessionHasNoErrors();
    }

    /** @test */
    public function it_uses_auth_middleware_for_index_and_show_routes()
    {
        $middleware = (new BenefitController)->getMiddleware();

        foreach ($middleware as $item) {
            if ($item['middleware'] === 'auth') {
                $this->assertEquals($item['options'], ['except' => ['index', 'show']]);

                return true;
            }
        };

        $this->fail('Did not found the expected middleware');
    }

    /** @test */
    public function redeem_links_the_benefit_to_the_user()
    {
        $benefit = factory(Benefit::class)->states('published', 'unexpired')->create();
        $subscription = factory(Subscription::class)->state('active')->create();

        $this->actingAs($subscription->user)
             ->post(route('benefits.redeem', $benefit))
             ->assertRedirect();

        $this->assertDatabaseHas('user_benefit', [
            'user_id' => $subscription->user_id,
            'benefit_id' => $benefit->id,
        ]);
    }
}
