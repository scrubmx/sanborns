<?php

namespace Tests\Unit\Http\Controllers\Account;

use App\Http\Controllers\Account\BenefitController;
use App\Models\Benefit;
use App\Models\Subscription;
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

        $this->assertEquals(['middleware' => 'auth', 'options' => []], $middleware[0] ?? []);
    }

    /** @test */
    public function index_displays_the_user_saved_benefits()
    {
        $subscription = factory(Subscription::class)->states('active')->create();
        $benefit1 = factory(Benefit::class)->states('published', 'unexpired')->create();
        $benefit2 = factory(Benefit::class)->states('published', 'unexpired')->create();
        $subscription->user->benefits()->attach($benefit1);

        $this->actingAs($subscription->user)
             ->get(route('account.benefits.index'))
             ->assertOk()
             ->assertViewHas('benefits', function (Collection $benefits) {
                 return $benefits->count() === 1;
             })
             ->assertViewIs('account.benefits')
             ->assertSeeText($benefit1->present()->title)
             ->assertDontSeeText($benefit2->present()->title);
    }

    /** @test */
    public function destroy_soft_deletes_a_benefit_from_the_user_account()
    {
        Carbon::setTestNow('now');

        $subscription = factory(Subscription::class)->states('active')->create();
        $benefit = factory(Benefit::class)->states('published', 'unexpired')->create();
        $subscription->user->benefits()->attach($benefit);

        $this->actingAs($subscription->user)
             ->from(route('account.benefits.index'))
             ->followingRedirects()
             ->delete(route('account.benefits.destroy', $benefit))
             ->assertSuccessful()
             ->assertViewIs('account.benefits')
             ->assertViewHas('benefits', function (Collection $benefits) {
                 return $benefits->count() === 0;
             });

        $this->assertDatabaseHas('user_benefit', [
            'user_id' => $subscription->user_id,
            'benefit_id' => $benefit->id,
            'deleted_at' => Carbon::getTestNow()->format('Y-m-d H:i:s'),
        ]);
    }
}
