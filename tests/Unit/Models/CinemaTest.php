<?php

namespace Test\Unit\Models;

use Tests\TestCase;
use App\Models\{ Cinema, User };
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CinemaTest extends TestCase
{
    /** @test */
    public function it_has_presenter_collaborator()
    {
        $cinema = new Cinema;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($cinema));
        $this->assertInstanceOf(\App\Models\Presenters\CinemaPresenter::class, $cinema->present());
    }

    /** @test */
    public function it_belongs_to_a_user()
    {
        $relation = (new Cinema)->user();

        $this->assertInstanceOf(BelongsTo::class, $relation);
        $this->assertInstanceOf(User::class, $relation->getRelated());
        $this->assertEquals('user_id', $relation->getForeignKeyName());
    }
}
