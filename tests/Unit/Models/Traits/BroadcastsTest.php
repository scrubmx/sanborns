<?php

namespace Tests\Unit\Models\Traits;

use Tests\TestCase;
use App\Models\Traits\Broadcasts;
use Illuminate\Database\Eloquent\Model;

class BroadcastsTest extends TestCase
{
    /** @test */
    public function it_returns_the_broadcast_channel_string()
    {
        $model = new BroadcastsStub(['id' => 42]);

        $channel = $model->broadcastChannel();

        $this->assertEquals('Tests.Unit.Models.Traits.BroadcastsStub.42', $channel);
    }
}

class BroadcastsStub extends Model
{
    use Broadcasts;

    /**
     * Indicates if all mass assignment is enabled.
     *
     * @var bool
     */
    protected static $unguarded = true;
}
