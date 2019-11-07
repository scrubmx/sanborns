<?php

namespace Tests\Unit\Models;

use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Tests\TestCase;

class MovieTicketTest extends TestCase
{
    /** @test */
    public function it_has_presenter_collaborator()
    {
        $ticket = new Ticket;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($ticket));
        $this->assertInstanceOf(\App\Models\Presenters\TicketPresenter::class, $ticket->present());
    }

    /** @test */
    public function it_belongs_to_a_event()
    {
        $relation = (new Ticket)->event();

        $this->assertInstanceOf(BelongsTo::class, $relation);
        $this->assertInstanceOf(Event::class, $relation->getRelated());
        $this->assertEquals('event_id', $relation->getForeignKeyName());
    }
}
