<?php

namespace Test\Unit\Models;

use App\Models\EventCategory;
use Tests\TestCase;

class EventCategoryTest extends TestCase
{
    /** @test */
    public function it_uses_sluggable_trait()
    {
        $category = new EventCategory;

        $this->assertArrayHasKey(\App\Models\Traits\Sluggable::class, class_uses($category));
        $this->assertEquals('name', $category->buildSlugFrom());
        $this->assertEquals('slug', $category->saveSlugTo());
    }

    /** @test */
    public function it_uses_presentable_trait()
    {
        $category = new EventCategory;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($category));
        $this->assertInstanceOf(\App\Models\Presenters\EventCategoryPresenter::class, $category->present());
    }

    /** @test */
    public function it_has_fillable_properties()
    {
        $category = new EventCategory;

        $this->assertEquals($category->getFillable(), ['name']);
    }

    /** @test */
    public function it_has_many_to_event()
    {
        $relation = (new EventCategory)->events();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
        $this->assertInstanceOf(\App\Models\Event::class, $relation->getRelated());
        $this->assertEquals('category_id', $relation->getForeignKeyName());
    }
}
