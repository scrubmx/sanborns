<?php

namespace Tests\Unit\Models\Relations;

use App\Models\Relations\UserBenefit;
use Tests\TestCase;

class UserBenefitTest extends TestCase
{
    /** @test */
    public function it_uses_immutables_trait()
    {
        $pivot = new UserBenefit;

        $this->assertArrayHasKey(\App\Models\Traits\Immutables::class, class_uses($pivot));
        $this->assertContains('redeemed_at', $pivot->getImmutables());
    }

    /** @test */
    public function it_uses_a_custom_table_name()
    {
        $this->assertEquals('user_benefit', (new UserBenefit)->getTable());
    }

    /** @test */
    public function it_does_not_have_timestamps()
    {
        $this->assertFalse((new UserBenefit)->timestamps);
    }

    /** @test */
    public function it_has_redeemed_at_in_the_dates_array()
    {
        $this->assertContains('redeemed_at', (new UserBenefit)->getDates());
    }

    /** @test */
    public function it_casts_the_user_id_as_an_integer()
    {
        $role = (new UserBenefit)->setAttribute('user_id', '123');

        $this->assertSame(123, $role->user_id);
    }

    /** @test */
    public function it_casts_the_benefit_id_as_an_integer()
    {
        $role = (new UserBenefit)->setAttribute('benefit_id', '456');

        $this->assertSame(456, $role->benefit_id);
    }
}
