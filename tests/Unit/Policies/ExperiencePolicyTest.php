<?php

namespace Tests\Unit\Policies;

use App\Models\Experience;
use App\Models\Subscription;
use App\Policies\ExperiencePolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExperiencePolicyTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_uses_handles_authorization_trait()
    {
        $policy = new ExperiencePolicy;

        $this->assertArrayHasKey(\Illuminate\Auth\Access\HandlesAuthorization::class, class_uses($policy));
    }

    /** @test */
    public function it_has_necessary_methods_so_before_can_be_called()
    {
        $policy = new ExperiencePolicy;

        $this->assertTrue(method_exists($policy, 'redeem'));
        $this->assertTrue(method_exists($policy, 'download'));
        $this->assertTrue(method_exists($policy, 'viewAny'));
        $this->assertTrue(method_exists($policy, 'view'));
        $this->assertTrue(method_exists($policy, 'create'));
        $this->assertTrue(method_exists($policy, 'update'));
        $this->assertTrue(method_exists($policy, 'delete'));
        $this->assertTrue(method_exists($policy, 'restore'));
        $this->assertTrue(method_exists($policy, 'forceDelete'));
    }

    /** @test */
    public function not_redeem_more_than_one_experience_in_the_same_month()
    {
        $user = factory(Subscription::class)->states('active')->create()->user;
        $experience = factory(Experience::class)->states('published', 'unexpired')->create();
        $user->experiences()->syncWithoutDetaching($experience);

        $this->assertFalse((new ExperiencePolicy)->redeem($user, $experience));
    }

    /** @test */
    public function it_user_can_redeem_one_experience_to_month()
    {
        $user = factory(Subscription::class)->states('active')->create()->user;
        $experience = factory(Experience::class)->states('published', 'unexpired')->create();
        $user->experiences()->attach($experience, ['redeemed_at' => now()->modify('-2 months')]);

        $this->assertTrue((new ExperiencePolicy)->redeem($user, $experience));
    }

    /** @test */
    public function not_redeem_if_users_with_suspended_subscription()
    {
        $user = factory(Subscription::class)->states('suspended')->create()->user;
        $experience = factory(Experience::class)->states('published', 'unexpired')->create();

        $this->assertFalse((new ExperiencePolicy)->redeem($user, $experience));
    }

    /** @test */
    public function redeem_allows_users_with_active_subscriptions()
    {
        $user = factory(Subscription::class)->states('active')->create()->user;
        $experience = factory(Experience::class)->states('published', 'unexpired')->create();

        $this->assertTrue((new ExperiencePolicy)->redeem($user, $experience));
    }

    /** @test */
    public function not_redeem_unpublished_experience()
    {
        $user = factory(Subscription::class)->states('active')->create()->user;
        $experience = factory(Experience::class)->states('unpublished')->create();

        $this->assertFalse((new ExperiencePolicy)->redeem($user, $experience));
    }

    /** @test */
    public function it_user_can_redeem_published_experience()
    {
        $user = factory(Subscription::class)->states('active')->create()->user;
        $experience = factory(Experience::class)->states('published', 'unexpired')->create();

        $this->assertTrue((new ExperiencePolicy)->redeem($user, $experience));
    }

    /** @test */
    public function it_user_cant_download_unpublished_experiences()
    {
        $user = factory(Subscription::class)->states('suspended')->create()->user;
        $experience = factory(Experience::class)->states('unpublished')->create();
        $user->experiences()->syncWithoutDetaching($experience);

        $this->assertFalse((new ExperiencePolicy)->download($user, $experience));
    }

    /** @test */
    public function it_user_can_download_redeemed_the_same_experience_once()
    {
        $user = factory(Subscription::class)->states('active')->create()->user;
        $experience = factory(Experience::class)->states('published', 'unexpired')->create();
        $user->experiences()->syncWithoutDetaching($experience);

        $this->assertTrue((new ExperiencePolicy)->download($user, $experience));
    }
}
