<?php

namespace Tests\Unit\Policies;

use App\Models\Benefit;
use App\Models\Subscription;
use App\Policies\BenefitPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BenefitPolicyTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_uses_handles_authorization_trait()
    {
        $policy = new BenefitPolicy;

        $this->assertArrayHasKey(\Illuminate\Auth\Access\HandlesAuthorization::class, class_uses($policy));
    }

    /** @test */
    public function it_has_all_the_default_methods()
    {
        $policy = new BenefitPolicy;

        $this->assertTrue(method_exists($policy, 'view'));
        $this->assertTrue(method_exists($policy, 'create'));
        $this->assertTrue(method_exists($policy, 'update'));
        $this->assertTrue(method_exists($policy, 'delete'));
        $this->assertTrue(method_exists($policy, 'restore'));
        $this->assertTrue(method_exists($policy, 'forceDelete'));
    }

    /** @test */
    public function redeem_allows_users_with_active_subscriptions()
    {
        $subscription = factory(Subscription::class)->states('active')->create();
        $benefit = factory(Benefit::class)->states('published', 'unexpired')->create();

        $allows = (new BenefitPolicy)->redeem($subscription->user, $benefit);

        $this->assertTrue($allows);
    }

    /** @test */
    public function redeem_denies_users_without_an_active_subscriptions()
    {
        $expired = factory(Subscription::class)->states('suspended')->create();
        $canceled = factory(Subscription::class)->states('canceled')->create();
        $benefit = factory(Benefit::class)->states('published', 'unexpired')->create();

        $this->assertFalse((new BenefitPolicy)->redeem($expired->user, $benefit));
        $this->assertFalse((new BenefitPolicy)->redeem($canceled->user, $benefit));
    }

    /** @test */
    public function redeem_denies_when_benefit_is_not_published()
    {
        $subscription = factory(Subscription::class)->states('active')->create();
        $benefit = factory(Benefit::class)->states('unpublished')->create();

        $this->assertFalse((new BenefitPolicy)->redeem($subscription->user, $benefit));
    }

    /** @test */
    public function redeem_denies_when_benefit_is_already_expired()
    {
        $subscription = factory(Subscription::class)->states('active')->create();
        $benefit = factory(Benefit::class)->states('expired')->create();

        $this->assertFalse((new BenefitPolicy)->redeem($subscription->user, $benefit));
    }
}
