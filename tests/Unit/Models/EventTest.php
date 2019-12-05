<?php

namespace Tests\Units\Models;

use App\Models\Event;
use Tests\TestCase;

class EventTest extends TestCase
{
    /** @test */
    public function it_uses_expirable_trait()
    {
        $event = new Event;

        $this->assertArrayHasKey(\App\Models\Traits\Expiration::class, class_uses($event));
    }

    /** @test */
    public function it_uses_publishable_trait()
    {
        $event = new Event;

        $this->assertArrayHasKey(\App\Models\Traits\Publishable::class, class_uses($event));
    }

    /** @test */
    public function it_has_presenter_collaborator()
    {
        $event = new Event;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($event));
        $this->assertInstanceOf(\App\Models\Presenters\EventPresenter::class, $event->present());
    }

    /** @test */
    public function it_uses_sluggable_trait()
    {
        $event = new Event;

        $this->assertArrayHasKey(\App\Models\Traits\Sluggable::class, class_uses($event));
        $this->assertEquals('title', $event->buildSlugFrom());
        $this->assertEquals('slug', $event->saveSlugTo());
    }

    /** @test */
    public function it_uses_soft_deletes_trait()
    {
        $event = new Event;

        $this->assertContains(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses($event));
        $this->assertContains('deleted_at', $event->getDates());
    }

    /** @test */
    public function it_has_fillable_properties()
    {
        $event = new Event;

        $this->assertEquals($event->getFillable(), [
            'title',
            'content',
            'city',
            'legal',
            'venue',
            'address',
        ]);
    }

    /** @test */
    public function it_has_many_to_tickets()
    {
        $relation = (new Event)->tickets();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
        $this->assertInstanceOf(\App\Models\EventTicket::class, $relation->getRelated());
        $this->assertEquals('event_id', $relation->getForeignKeyName());
    }

    /** @test */
    public function it_belongs_to_a_category()
    {
        $relation = (new Event)->category();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertInstanceOf(\App\Models\EventCategory::class, $relation->getRelated());
        $this->assertEquals('category_id', $relation->getForeignKeyName());
    }
}
