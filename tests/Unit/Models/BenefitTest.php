<?php

namespace Tests\Units\Models;

use Tests\TestCase;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\{ Benefit, BenefitCategory, Alliance };

class BenefitTest extends TestCase
{
     /** @test */
    public function it_can_be_soft_deleted()
    {
        $benefit = new Benefit;

        $this->assertContains(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses($benefit));
        $this->assertContains('deleted_at', $benefit->getDates());
    }

    /** @test */
    public function it_is_sluggable()
    {
        $benefit = new Benefit;

        $this->assertArrayHasKey(\App\Models\Traits\Sluggable::class, class_uses($benefit));
        $this->assertEquals('title', $benefit->buildSlugFrom());
        $this->assertEquals('slug', $benefit->saveSlugTo());
    }

    /** @test */
    public function it_is_publishable()
    {
        $benefit = new Benefit;

        $this->assertArrayHasKey(\App\Models\Traits\Publishable::class, class_uses($benefit));
    }

    /** @test */
    public function it_has_presenter_collaborator()
    {
        $benefit = new Benefit;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($benefit));
        $this->assertInstanceOf(\App\Models\Presenters\BenefitPresenter::class, $benefit->present());
    }

    /** @test */
    public function it_has_expiration()
    {
        $benefit = new Benefit;

        $this->assertArrayHasKey(\App\Models\Traits\Expiration::class, class_uses($benefit));
    }

    /** @test */
    public function it_belongs_to_a_category()
    {
        $relation = (new Benefit)->category();

        $this->assertInstanceOf(BelongsTo::class, $relation);
        $this->assertInstanceOf(BenefitCategory::class, $relation->getRelated());
        $this->assertEquals('category_id', $relation->getForeignKeyName());
    }

    /** @test */
    public function it_belongs_to_a_ally()
    {
        $relation = (new Benefit)->alliance();

        $this->assertInstanceOf(BelongsTo::class, $relation);
        $this->assertInstanceOf(Alliance::class, $relation->getRelated());
        $this->assertEquals('ally_id', $relation->getForeignKeyName());
    }
}
