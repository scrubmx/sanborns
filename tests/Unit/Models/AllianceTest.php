<?php

namespace Tests\Unit\Models;

use App\Models\Alliance;
use Tests\TestCase;

class AllianceTest extends TestCase
{
    /** @test */
    public function it_is_sluggable()
    {
        $alliance = new Alliance;

        $this->assertArrayHasKey(\App\Models\Traits\Sluggable::class, class_uses($alliance));
        $this->assertEquals('name', $alliance->buildSlugFrom());
        $this->assertEquals('slug', $alliance->saveSlugTo());
    }

    /** @test */
    public function it_has_presenter_collaborator()
    {
        $alliance = new Alliance;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($alliance));
        $this->assertInstanceOf(\App\Models\Presenters\AlliancePresenter::class, $alliance->present());
    }

    /** @test */
    public function it_has_many_to_benefits()
    {
        $relation = (new Alliance)->benefits();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
        $this->assertInstanceOf(\App\Models\Benefit::class, $relation->getRelated());
        $this->assertEquals('alliance_id', $relation->getForeignKeyName());
    }
}
