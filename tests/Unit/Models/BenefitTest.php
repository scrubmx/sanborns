<?php

namespace Tests\Units\Models;

use App\Models\Benefit;
use Tests\TestCase;

class BenefitTest extends TestCase
{
    /** @test */
    public function it_uses_excludable_trait()
    {
        $benefit = new Benefit;

        $this->assertArrayHasKey(\App\Models\Traits\Excludable::class, class_uses($benefit));
    }

    /** @test */
    public function it_uses_expiration_trait()
    {
        $benefit = new Benefit;

        $this->assertArrayHasKey(\App\Models\Traits\Expiration::class, class_uses($benefit));
    }

    /** @test */
    public function it_uses_sluggable_trait()
    {
        $benefit = new Benefit;

        $this->assertArrayHasKey(\App\Models\Traits\Sluggable::class, class_uses($benefit));
        $this->assertEquals('title', $benefit->buildSlugFrom());
        $this->assertEquals('slug', $benefit->saveSlugTo());
    }

    /** @test */
    public function it_uses_publishable_trait()
    {
        $benefit = new Benefit;

        $this->assertArrayHasKey(\App\Models\Traits\Publishable::class, class_uses($benefit));
    }

    /** @test */
    public function it_uses_presentable_trait()
    {
        $benefit = new Benefit;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($benefit));
        $this->assertInstanceOf(\App\Models\Presenters\BenefitPresenter::class, $benefit->present());
    }

    /** @test */
    public function it_uses_soft_deletes_trait()
    {
        $benefit = new Benefit;

        $this->assertContains(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses($benefit));
        $this->assertContains('deleted_at', $benefit->getDates());
    }

    /** @test */
    public function it_has_fillable_properties()
    {
        $benefit = new Benefit;

        $this->assertEquals($benefit->getFillable(), [
            'title',
            'web',
            'content',
            'excerpt',
            'legal',
            'cities',
            'discount',
            'type',
            'featured',
            'expires_at',
        ]);
    }

    /** @test */
    public function it_casts_attributes_to_native_types()
    {
        $casts = (new Benefit)->getCasts();

        $this->assertSame([
            'id' => 'int',
            'alliance_id' => 'int',
            'featured' => 'bool',
            'expires_at' => 'date',
        ], $casts);
    }

    /** @test */
    public function it_belongs_to_a_ally()
    {
        $relation = (new Benefit)->alliance();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertInstanceOf(\App\Models\Alliance::class, $relation->getRelated());
        $this->assertEquals('alliance_id', $relation->getForeignKeyName());
    }
}
