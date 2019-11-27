<?php

namespace Tests\Unit\Http\Controllers\Account;

use App\Http\Controllers\Account\ExperienceController;
use App\Models\Experience;
use App\Models\Subscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ExperienceControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_uses_auth_middleware_for_index_and_show_routes()
    {
        $middleware = (new ExperienceController)->getMiddleware();

        $this->assertEquals(['middleware' => 'auth', 'options' => []], $middleware[0] ?? []);
    }

    /** @test */
    public function index_displays_the_user_saved_experience()
    {
        $user = factory(Subscription::class)->states('active')->create()->user;
        $experience = factory(Experience::class)->states('published', 'unexpired')->create();
        $user->experiences()->attach($experience);

        $this->actingAs($user)
             ->get(route('account.experiences.index'))
             ->assertOk()
             ->assertViewIs('account.experiences')
             ->assertSeeText($experience->present()->title);
    }

    /** @test */
    public function destroy_soft_deletes_a_experience_from_the_user_account()
    {
        Carbon::setTestNow('now');

        $user = factory(Subscription::class)->states('active')->create()->user;
        $experience = factory(Experience::class)->states('published', 'unexpired')->create();
        $user->experiences()->attach($experience);

        $this->actingAs($user)
             ->from(route('account.experiences.index'))
             ->followingRedirects()
             ->delete(route('account.experiences.destroy', $experience))
             ->assertSuccessful()
             ->assertViewIs('account.experiences')
             ->assertDontSeeText($experience->present()->title);

        $this->assertDatabaseHas('user_experience', [
            'deleted_at' => Carbon::getTestNow(),
        ]);
    }
}
