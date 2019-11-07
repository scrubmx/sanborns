<?php

namespace Tests\Units\Models;

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Tests\TestCase;

class EventTest extends TestCase
{
    /** @test */
    public function it_can_be_soft_deleted()
    {
        $event = new Event;

        $this->assertContains(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses($event));
        $this->assertContains('deleted_at', $event->getDates());
    }

    /** @test */
    public function it_is_sluggable()
    {
        $event = new Event;

        $this->assertArrayHasKey(\App\Models\Traits\Sluggable::class, class_uses($event));
        $this->assertEquals('title', $event->buildSlugFrom());
        $this->assertEquals('slug', $event->saveSlugTo());
    }

    /** @test */
    public function it_is_publishable()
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
    public function it_has_expiration()
    {
        $event = new Event;

        $this->assertArrayHasKey(\App\Models\Traits\Expiration::class, class_uses($event));
    }

    /** @test */
    public function it_has_many_to_tickets()
    {
        $relation = (new Event)->tickets();

        $this->assertInstanceOf(HasMany::class, $relation);
        $this->assertInstanceOf(Ticket::class, $relation->getRelated());
        $this->assertEquals('event_id', $relation->getForeignKeyName());
    }

    /** @test */
    public function it_belongs_to_a_category()
    {
        $relation = (new Event)->category();

        $this->assertInstanceOf(BelongsTo::class, $relation);
        $this->assertInstanceOf(EventCategory::class, $relation->getRelated());
        $this->assertEquals('category_id', $relation->getForeignKeyName());
    }
}
