<?php

namespace Tests\Unit\Http\Controllers;

use App\Http\Controllers\BenefitController;
use App\Models\Benefit;
use App\Models\Subscription;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class BenefitControllerTest extends TestCase
{
    use RefreshDatabase;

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
    public function redeem_attaches_the_benefit_to_the_user_account()
    {
        Carbon::setTestNow('now');

        $benefit = factory(Benefit::class)->states('published', 'unexpired')->create();
        $subscription = factory(Subscription::class)->state('active')->create();

        $this->actingAs($subscription->user)
             ->from(route('benefits.index'))
             ->post(route('benefits.redeem', $benefit))
             ->assertRedirect(route('benefits.index'))
             ->assertSessionHasNoErrors()
             ->assertSessionHas('success', 'El beneficio se guardo correctamente en tu cuenta.');

        $this->assertDatabaseHas('user_benefit', [
            'user_id' => (string) $subscription->user_id,
            'benefit_id' => (string) $benefit->id,
            'redeemed_at' => Carbon::   getTestNow()->format('Y-m-d H:i:s'),
            'deleted_at' => null,
        ]);
    }

    /** @test */
    public function redeem_returns_not_found_when_benefit_does_not_exist()
    {
        $subscription = factory(Subscription::class)->state('active')->create();

        $this->actingAs($subscription->user)
             ->from(route('benefits.index'))
             ->post(route('benefits.redeem', 9999))
             ->assertNotFound()
             ->assertSessionMissing('success');
    }

    /** @test */
    public function redeem_throws_authorization_exception()
    {
        $benefit = factory(Benefit::class)->states('published', 'unexpired')->create();
        $subscription = factory(Subscription::class)->state('suspended')->create();

        $this->actingAs($subscription->user)
             ->from(route('benefits.index'))
             ->post(route('benefits.redeem', $benefit))
             ->assertForbidden()
             ->assertSessionMissing('success');
    }

    /** @test */
    public function pdf_returns_the_pdf_representation_of_the_benefit()
    {
        PDF::shouldReceive('loadView->stream')->andReturn('THE PDF CONTENTS');

        $benefit = factory(Benefit::class)->states('published', 'unexpired')->create();
        $subscription = factory(Subscription::class)->state('active')->create();

        $subscription->user->benefits()->attach($benefit);

        $this->actingAs($subscription->user)
             ->from(route('benefits.show', $benefit))
             ->get(route('benefits.pdf', $benefit))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertSeeText('THE PDF CONTENTS');
    }

    /** @test */
    public function pdf_throws_authorization_exception_when_benefit_is_not_attached_to_the_user_account()
    {
        $benefit = factory(Benefit::class)->states('published', 'unexpired')->create();
        $subscription = factory(Subscription::class)->state('active')->create();

        $this->actingAs($subscription->user)
             ->from(route('benefits.show', $benefit))
             ->get(route('benefits.pdf', $benefit))
             ->assertForbidden();
    }

    /** @test */
    public function pdf_throws_authorization_exception_when_user_account_is_suspended()
    {
        $benefit = factory(Benefit::class)->states('published', 'unexpired')->create();
        $subscription = factory(Subscription::class)->state('suspended')->create();

        $this->actingAs($subscription->user)
             ->from(route('benefits.show', $benefit))
             ->get(route('benefits.pdf', $benefit))
             ->assertForbidden();
    }
}
