<?php

namespace Tests\Unit\Models;

use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Event;
use Mockery\MockInterface;
use Tests\TestCase;

class SubscriptionTest extends TestCase
{
    /** @test */
    public function it_uses_immutables_trait()
    {
        $subscription = new Subscription;

        $this->assertArrayHasKey(\App\Models\Traits\Immutables::class, class_uses($subscription));
        $this->assertContains('id', $subscription->getImmutables());
        $this->assertContains('started_at', $subscription->getImmutables());
    }

    /** @test */
    public function it_uses_presentable_trait()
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
    public function it_casts_the_next_payment_date_as_a_date()
    {
        $subscription = (new Subscription)->setAttribute('next_payment_date', '2019-12-31');

        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $subscription->next_payment_date);
    }

    /** @test */
    public function it_mutates_date_columns_to_carbon()
    {
        $dates = (new Subscription)->getDates();

        $this->assertContains('started_at', $dates);
        $this->assertContains('trial_end', $dates);
        $this->assertContains('paid_at', $dates);
        $this->assertContains('paid_until', $dates);
        $this->assertContains('canceled_at', $dates);
    }

    /** @test */
    public function it_belongs_to_a_plan()
    {
        $relation = (new Subscription)->plan();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertInstanceOf(\App\Models\Plan::class, $relation->getRelated());
    }

    /** @test */
    public function it_belongs_to_a_user()
    {
        $relation = (new Subscription)->user();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertInstanceOf(\App\Models\User::class, $relation->getRelated());
    }

    /** @test */
    public function it_knows_how_to_mark_itself_as_started()
    {
        Carbon::setTestNow('now');

        /** @var \App\Models\Subscription|\Mockery\MockInterface $subscription */
        $subscription = $this->mock(Subscription::class, function (MockInterface $mock) {
            $mock->makePartial()->shouldReceive('save')->once()->andReturnTrue();
        })->setRelation('plan', (new Plan)->setAttribute('trial_days', 0));

        $subscription->start();

        $this->assertNotNull($subscription->started_at);
        $this->assertEquals(Carbon::getTestNow()->timestamp, $subscription->started_at->timestamp);
    }

    /** @test */
    public function it_has_a_method_to_check_if_the_subscription_has_been_started()
    {
        $subscription = (new Subscription)->setAttribute('started_at', null);
        $this->assertFalse($subscription->isStarted());

        $subscription = (new Subscription)->setAttribute('started_at', now()->addMonth());
        $this->assertFalse($subscription->isStarted());

        $subscription = (new Subscription)->setAttribute('started_at', now());
        $this->assertTrue($subscription->isStarted());
    }

    /** @test */
    public function it_has_a_method_to_check_if_the_subscription_is_active()
    {
        $ongoing = (new Subscription)->forceFill([
            'started_at' => Carbon::yesterday(),
            'paid_until' => Carbon::tomorrow(),
        ]);

        $onTrial = (new Subscription)->forceFill([
            'started_at' => Carbon::yesterday(),
            'trial_end' => Carbon::tomorrow(),
        ]);

        $noTrial = (new Subscription)->forceFill([
            'started_at' => null,
            'trial_end' => null,
        ]);

        $expired = (new Subscription)->forceFill([
            'started_at' => Carbon::yesterday(),
            'paid_until' => Carbon::yesterday(),
        ]);

        $unknown = (new Subscription)->forceFill([
            'started_at' => Carbon::yesterday(),
            'paid_until' => null,
        ]);

        $this->assertTrue($ongoing->isActive());
        $this->assertTrue($onTrial->isActive());
        $this->assertFalse($noTrial->isActive());
        $this->assertFalse($expired->isActive());
        $this->assertFalse($unknown->isActive());
    }

    /** @test */
    public function it_reports_trial_status()
    {
        $subscription = new Subscription;
        $this->assertFalse($subscription->isTrialing());

        $subscription->setAttribute('trial_end', now()->subDay());
        $this->assertFalse($subscription->isTrialing());

        $subscription->setAttribute('trial_end', now()->addDay());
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

        /** @var \App\Models\Subscription|\Mockery\MockInterface $subscription */
        $subscription = $this->mock(Subscription::class, function (MockInterface $mock) {
            $mock->makePartial()
                 ->shouldReceive('save')->once()
                 ->andSet('id', 42)
                 ->andReturnTrue();
        });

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

        /** @var \App\Models\Subscription|\Mockery\MockInterface $subscription */
        $subscription = $this->mock(Subscription::class, function (MockInterface $mock) {
            $mock->makePartial()
                 ->shouldReceive('save')->once()
                 ->andReturnFalse();
        });

        $subscription->cancel();

        Event::assertNotDispatched('eloquent.canceled: '.get_class($subscription));
        Event::assertDispatched('eloquent.canceling: '.get_class($subscription));
    }

    /** @test */
    public function it_has_observable_renew_events()
    {
        $observables = (new Subscription)->getObservableEvents();

        $this->assertContains('renewing', $observables);
        $this->assertContains('renewed', $observables);
    }

    /** @test */
    public function it_has_a_method_to_renew_the_subscription()
    {
        Event::fake();
        Carbon::setTestNow('now');

        /** @var \App\Models\Subscription|\Mockery\MockInterface $subscription */
        $subscription = $this->mock(Subscription::class, function (MockInterface $mock) {
            $mock->makePartial()->shouldReceive('save')->once()->andReturnTrue();
        })
        ->setRelation('plan', new Plan)
        ->setAttribute('started_at', now()->subDay());

        $subscription->renew();

        $this->assertTrue($subscription->isActive(), 'The subscription is not active as expected');
        $this->assertEquals($subscription->paid_at->timestamp, Carbon::getTestNow()->timestamp);
        $this->assertEquals($subscription->paid_until->timestamp, Carbon::getTestNow()->addMonthsWithOverflow($subscription->plan->duration)->timestamp);

        $callback = function ($e, $model) use ($subscription) {
            return $subscription->is($model);
        };

        Event::assertDispatched('eloquent.renewing: '.get_class($subscription), $callback);
        Event::assertDispatched('eloquent.renewed: '.get_class($subscription), $callback);
        Event::assertNotDispatched('eloquent.starting: '.get_class($subscription), $callback);
        Event::assertNotDispatched('eloquent.started: '.get_class($subscription), $callback);
        Event::assertNotDispatched('eloquent.reactivating: '.get_class($subscription), $callback);
        Event::assertNotDispatched('eloquent.reactivated: '.get_class($subscription), $callback);
    }

    /** @test */
    public function renew_should_start_the_subscription_when_is_not_started()
    {
        Event::fake();
        Carbon::setTestNow('now');

        /** @var \App\Models\Subscription|\Mockery\MockInterface $subscription */
        $subscription = $this->mock(Subscription::class, function (MockInterface $mock) {
            $mock->makePartial()->shouldReceive('save')->once()->andReturnTrue();
        })
        ->setRelation('plan', new Plan)
        ->setAttribute('subscription_start', null);

        $this->assertTrue($subscription->isNotActive());
        $subscription->renew();

        $this->assertTrue($subscription->isStarted());
        $this->assertTrue($subscription->isActive(), 'The subscription is not active as expected');
        $this->assertEquals($subscription->paid_at->timestamp, Carbon::getTestNow()->timestamp);
        $this->assertEquals($subscription->paid_until->timestamp, Carbon::getTestNow()->addMonthsWithOverflow($subscription->plan->frequency)->timestamp);

        $callback = function ($e, $model) use ($subscription) {
            return $subscription->is($model);
        };

        Event::assertDispatched('eloquent.starting: '.get_class($subscription), $callback);
        Event::assertDispatched('eloquent.started: '.get_class($subscription), $callback);
        Event::assertNotDispatched('eloquent.renewing: '.get_class($subscription), $callback);
        Event::assertNotDispatched('eloquent.renewed: '.get_class($subscription), $callback);
        Event::assertNotDispatched('eloquent.reactivating: '.get_class($subscription), $callback);
        Event::assertNotDispatched('eloquent.reactivated: '.get_class($subscription), $callback);
    }

    /** @test */
    public function renew_should_dispatch_the_reactivation_events_if_the_subscription_was_canceled()
    {
        Event::fake();
        Carbon::setTestNow('now');
        /** @var \App\Models\Subscription|\Mockery\MockInterface $subscription */
        $subscription = $this->mock(Subscription::class, function (MockInterface $mock) {
            $mock->makePartial()->shouldReceive('save')->once()->andReturnTrue();
        })
        ->setRelation('plan', new Plan)
        ->setAttribute('started_at', Carbon::getTestNow())
        ->setAttribute('canceled_at', Carbon::getTestNow()->copy()->subDay());

        $this->assertFalse($subscription->isActive());
        $this->assertFalse($subscription->isNotStarted());

        $subscription->renew();

        $this->assertTrue($subscription->isNotCanceled());
        $this->assertTrue($subscription->isActive(), 'The subscription is not active as expected');
        $this->assertEquals($subscription->paid_at->timestamp, Carbon::getTestNow()->timestamp);
        $this->assertEquals($subscription->paid_until->timestamp, Carbon::getTestNow()->addMonthsWithOverflow($subscription->plan->frequency)->timestamp);

        $callback = function ($e, $model) use ($subscription) {
            return $subscription->is($model);
        };

        Event::assertNotDispatched('eloquent.starting: '.get_class($subscription), $callback);
        Event::assertNotDispatched('eloquent.started: '.get_class($subscription), $callback);
        Event::assertDispatched('eloquent.renewing: '.get_class($subscription), $callback);
        Event::assertDispatched('eloquent.renewed: '.get_class($subscription), $callback);
        Event::assertDispatched('eloquent.reactivating: '.get_class($subscription), $callback);
        Event::assertDispatched('eloquent.reactivated: '.get_class($subscription), $callback);
    }
}
