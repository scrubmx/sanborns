<?php

namespace Tests\Units\Models;

use Tests\TestCase;
use App\Models\{ Subscription, CancellationReason };
use Illuminate\Database\Eloquent\Relations\HasMany;

class CancellationReasonTest extends TestCase
{
    /** @test */
    public function it_has_many_to_cancelled_subcription()
    {
        $relation = (new CancellationReason)->subscriptions();

        $this->assertInstanceOf(HasMany::class, $relation);
        $this->assertInstanceOf(Subscription::class, $relation->getRelated());
        $this->assertEquals('reason_id', $relation->getForeignKeyName());
    }
}
