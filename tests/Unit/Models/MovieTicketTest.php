<?php

namespace Test\Unit\Models;

use App\Models\MovieTicket;
use Tests\TestCase;

class MovieTicketTest extends TestCase
{
    /** @test */
    public function it_uses_presentable_trait()
    {
        $cinema = new MovieTicket;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($cinema));
        $this->assertInstanceOf(\App\Models\Presenters\MovieTicketPresenter::class, $cinema->present());
    }

    /** @test */
    public function it_has_fillable_properties()
    {
        $cinema = new MovieTicket;

        $this->assertEquals($cinema->getFillable(), [
            'user_id',
            'folio',
            'brand',
            'expires_at',
        ]);
    }

    /** @test */
    public function it_belongs_to_a_user()
    {
        $relation = (new MovieTicket)->user();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertInstanceOf(\App\Models\User::class, $relation->getRelated());
        $this->assertEquals('user_id', $relation->getForeignKeyName());
    }
}
