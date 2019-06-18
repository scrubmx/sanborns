<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\Plan;

class PlanTest extends TestCase
{
    /** @test */
    public function it_uses_presenters()
    {
        $plan = new Plan;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($plan));
        $this->assertInstanceOf(\App\Models\Presenters\PlanPresenter::class, $plan->present());
    }

    /** @test */
    public function it_does_not_have_timestamps()
    {
        $this->assertFalse((new Plan)->timestamps);
    }

    /** @test */
    public function it_casts_the_amount_as_an_integer()
    {
        $plan = (new Plan)->setAttribute('amount', '30');

        $this->assertSame(30, $plan->amount);
    }

    /** @test */
    public function it_casts_the_frequency_as_an_integer()
    {
        $plan = (new Plan)->setAttribute('frequency', '12');

        $this->assertSame(12, $plan->frequency);
    }

    /** @test */
    public function it_casts_the_trial_days_as_an_integer()
    {
        $plan = (new Plan)->setAttribute('trial_days', '30');

        $this->assertSame(30, $plan->trial_days);
    }
}
