<?php

namespace Test\Unit\Models;

use App\Models\Event;
use App\Models\EventCategory;
use Tests\TestCase;

class EventCategoryTest extends TestCase
{
    /** @test */
    public function it_is_sluggable()
    {
        $category = new EventCategory;

        $this->assertArrayHasKey(\App\Models\Traits\Sluggable::class, class_uses($category));
        $this->assertEquals('name', $category->buildSlugFrom());
        $this->assertEquals('slug', $category->saveSlugTo());
    }

    /** @test */
    public function it_has_presenter_collaborator()
    {
        $category = new EventCategory;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($category));
        $this->assertInstanceOf(\App\Models\Presenters\EventCategoryPresenter::class, $category->present());
    }

    /** @test */
    public function it_has_many_to_event()
    {
        $relation = (new EventCategory)->events();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
        $this->assertInstanceOf(Event::class, $relation->getRelated());
        $this->assertEquals('category_id', $relation->getForeignKeyName());
    }
}
