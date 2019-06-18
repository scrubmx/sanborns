<?php

namespace Tests\Unit\Models;

use Mockery;
use Tests\TestCase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Event;
use App\Models\{ Plan, Subscription };
use Illuminate\Foundation\Testing\RefreshDatabase;

class SubscriptionTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_uses_presenters()
    {
        $subscription = new Subscription;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($subscription));
        $this->assertInstanceOf(\App\Models\Presenters\SubscriptionPresenter::class, $subscription->present());
    }

    /** @test */
    public function it_casts_the_user_id_as_an_integer()
    {
        $subscription = (new Subscription)->setAttribute('user_id', '42');

        $this->assertSame(42, $subscription->user_id);
    }

    /** @test */
    public function it_mutates_date_columns_to_carbon()
    {
        $this->assertArraySubset([
            'started_at',
            'billing_cycle_start',
            'billing_cycle_end',
            'trial_start',
            'trial_end',
            'canceled_at',
            'grace_period_until',
        ], (new Subscription)->getDates());
    }

    /** @test */
    public function it_reports_active_status()
    {
        $onTrial = factory(Subscription::class)->states('trial')->make();
        $ongoing = factory(Subscription::class)->states('active')->make();
        $expired = factory(Subscription::class)->states('expired')->make();

        $this->assertTrue($onTrial->isActive());
        $this->assertTrue($ongoing->isActive());
        $this->assertFalse($expired->isActive());
    }

    /** @test */
    public function it_reports_trial_status()
    {
        $subscription = new Subscription;
        $this->assertFalse($subscription->isTrialing());

        $subscription->forceFill(['trial_start' => now()->subMonth(), 'trial_end' => now()->subDay()]);
        $this->assertFalse($subscription->isTrialing());

        $subscription->forceFill(['trial_start' => now()->addDay(), 'trial_end' => now()->addMonth()]);
        $this->assertFalse($subscription->isTrialing());

        $subscription->forceFill(['trial_start' => now()->subMonth(), 'trial_end' => now()->addDay()]);
        $this->assertTrue($subscription->isTrialing());
    }

    /** @test */
    public function it_reports_canceled_status()
    {
        $subscription = (new Subscription)->setAttribute('canceled_at', null);
        $this->assertFalse($subscription->isCanceled());

        $subscription->setAttribute('canceled_at', now()->addDay());
        $this->assertFalse($subscription->isCanceled());

        $subscription->setAttribute('canceled_at', now()->subDay());
        $this->assertTrue($subscription->isCanceled());
    }

    /** @test */
    public function it_belongs_to_a_plan()
    {
        $relation = (new Subscription)->plan();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertInstanceOf(Plan::class, $relation->getRelated());
    }

    /** @test */
    public function it_belongs_to_a_user()
    {
        $relation = (new Subscription)->user();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertInstanceOf(\App\Models\User::class, $relation->getRelated());
    }

    /** @test */
    public function it_has_a_cancel_method()
    {
        Carbon::setTestNow('now');
        $subscription = factory(Subscription::class)->create(['canceled_at' => null]);
        $this->assertNull($subscription->canceled_at);

        $subscription->cancel();

        $this->assertNotNull($subscription->canceled_at);
        $this->assertEquals(Carbon::now()->format('d/m/Y'), Carbon::parse($subscription->canceled_at)->format('d/m/Y'));
    }

    /** @test */
    public function it_has_observable_cancel_events()
    {
        $observables = (new Subscription)->getObservableEvents();

        $this->assertContains('canceled', $observables);
        $this->assertContains('canceling', $observables);
    }

    /** @test */
    public function it_fires_both_cancel_events_when_save_is_successful()
    {
        Event::fake();

        /** @var \App\Models\Subscription $subscription */
        $subscription = Mockery::mock(Subscription::class)
            ->makePartial()
            ->shouldReceive('save')->once()
            ->andSet('id', 42)
            ->andReturnTrue()
            ->getMock();

        $subscription->cancel();

        Event::assertDispatched('eloquent.canceling: '.get_class($subscription), function ($e, $actual) use ($subscription) {
            return $actual->id === $subscription->id;
        });
        Event::assertDispatched('eloquent.canceled: '.get_class($subscription), function ($e, $actual) use ($subscription) {
            return $actual->id === $subscription->id;
        });
    }

    /** @test */
    public function it_only_fires_canceling_event_when_save_fails()
    {
        Event::fake();

        /** @var \App\Models\Subscription $subscription */
        $subscription = Mockery::mock(Subscription::class)
            ->makePartial()
            ->shouldReceive('save')->once()
            ->andReturnFalse()
            ->getMock();

        $subscription->cancel();

        Event::assertNotDispatched('eloquent.canceled: '.get_class($subscription));
        Event::assertDispatched('eloquent.canceling: '.get_class($subscription), function ($e, $actual) use ($subscription) {
            return $actual->id === $subscription->id;
        });
    }

    /** @test */
    public function it_has_a_renew_method()
    {
        Carbon::setTestNow('now');
        $subscription = factory(Subscription::class)->states('canceled')->create();
        $this->assertFalse($subscription->isActive());

        $subscription->renew();

        $this->assertTrue($subscription->isActive());
        $this->assertTrue($subscription->billing_cycle_end->greaterThan(Carbon::getTestNow()));
        $this->assertEquals(Carbon::now()->format('d/m/Y'), Carbon::parse($subscription->billing_cycle_start)->format('d/m/Y'));
    }

    /** @test */
    public function it_has_observable_renew_events()
    {
        $observables = (new Subscription)->getObservableEvents();

        $this->assertContains('renewing', $observables);
        $this->assertContains('renewed', $observables);
    }

    /** @test */
    public function it_fires_both_renew_events_when_save_is_successful()
    {
        Event::fake();

        /** @var \App\Models\Subscription $subscription */
        $subscription = Mockery::spy(Subscription::class)
            ->makePartial()
            ->shouldReceive('save')->once()->andReturnTrue()
            ->andSet('id', 42)
            ->getMock();

        $subscription->setRelation('plan', factory(Plan::class)->create());
        $subscription->renew();

        Event::assertDispatched('eloquent.renewed: '.get_class($subscription), function ($e, $actual) use ($subscription) {
            return $actual->id === $subscription->id;
        });
        Event::assertDispatched('eloquent.renewing: '.get_class($subscription), function ($e, $actual) use ($subscription) {
            return $actual->id === $subscription->id;
        });
    }

    /** @test */
    public function it_only_fires_renewing_event_when_save_fails()
    {
        Event::fake();

        /** @var \App\Models\Subscription $subscription */
        $subscription = Mockery::mock(Subscription::class)
            ->makePartial()
            ->shouldReceive('save')->once()->andReturnFalse()
            ->getMock();

        $subscription->setRelation('plan', factory(Plan::class)->create());
        $subscription->renew();

        Event::assertNotDispatched('eloquent.renewed: '.get_class($subscription));
        Event::assertDispatched('eloquent.renewing: '.get_class($subscription), function ($e, $actual) use ($subscription) {
            return $actual->id === $subscription->id;
        });
    }
}
