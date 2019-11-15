<?php

namespace Tests\Unit\Models;

use App\Models\Ticket;
use Tests\TestCase;

class MovieTicketTest extends TestCase
{
    /** @test */
    public function it_uses_presentable_trait()
    {
        $ticket = new Ticket;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($ticket));
        $this->assertInstanceOf(\App\Models\Presenters\TicketPresenter::class, $ticket->present());
    }

    /** @test */
    public function it_has_fillable_properties()
    {
        $ticket = new Ticket;

        $this->assertEquals($ticket->getFillable(), [
            'event_id',
            'user_id',
            'folio',
            'price',
            'access',
            'zone',
            'row',
            'seat',
        ]);
    }

    /** @test */
    public function it_belongs_to_a_event()
    {
        $relation = (new Ticket)->event();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertInstanceOf(\App\Models\Event::class, $relation->getRelated());
        $this->assertEquals('event_id', $relation->getForeignKeyName());
    }
}
