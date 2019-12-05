<?php

namespace Tests\Unit\Models;

use App\Models\EventTicket;
use Tests\TestCase;

class EventTicketTest extends TestCase
{
    /** @test */
    public function it_uses_immutables_trait()
    {
        $pivot = new EventTicket;

        $this->assertArrayHasKey(\App\Models\Traits\Immutables::class, class_uses($pivot));
        $this->assertContains('redeemed_at', $pivot->getImmutables());
    }

    /** @test */
    public function it_uses_presentable_trait()
    {
        $ticket = new EventTicket;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($ticket));
        $this->assertInstanceOf(\App\Models\Presenters\EventTicketPresenter::class, $ticket->present());
    }

    /** @test */
    public function it_uses_soft_deletes_trait()
    {
        $ticket = new EventTicket;

        $this->assertArrayHasKey(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses($ticket));
        $this->assertContains('deleted_at', $ticket->getDates());
    }

    /** @test */
    public function it_has_fillable_properties()
    {
        $ticket = new EventTicket;

        $this->assertEquals($ticket->getFillable(), [
            'id',
            'user_id',
            'event_id',
            'folio',
            'price',
            'service_charge',
            'access',
            'zone',
            'row',
            'seat',
            'redeemed_at',
        ]);
    }

    /** @test */
    public function it_mutates_date_columns_to_carbon()
    {
        $dates = (new EventTicket)->getDates();

        $this->assertContains('redeemed_at', $dates);
    }

    /** @test */
    public function it_belongs_to_a_event()
    {
        $relation = (new EventTicket)->event();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertInstanceOf(\App\Models\Event::class, $relation->getRelated());
        $this->assertEquals('event_id', $relation->getForeignKeyName());
    }
}
