<?php

namespace Tests\Units\Models;

use App\Models\Experience;
use Tests\TestCase;

class ExperienceTest extends TestCase
{
    /** @test */
    public function it_uses_publishable_trait()
    {
        $experience = new Experience;

        $this->assertArrayHasKey(\App\Models\Traits\Publishable::class, class_uses($experience));
    }

    /** @test */
    public function it_uses_presentable_trait()
    {
        $experience = new Experience;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($experience));
        $this->assertInstanceOf(\App\Models\Presenters\ExperiencePresenter::class, $experience->present());
    }

    /** @test */
    public function it_uses_sluggable_trait()
    {
        $experience = new Experience;

        $this->assertArrayHasKey(\App\Models\Traits\Sluggable::class, class_uses($experience));
        $this->assertEquals('title', $experience->buildSlugFrom());
        $this->assertEquals('slug', $experience->saveSlugTo());
    }

    /** @test */
    public function it_uses_soft_deletes_trait()
    {
        $experience = new Experience;

        $this->assertContains(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses($experience));
        $this->assertContains('deleted_at', $experience->getDates());
    }

    /** @test */
    public function it_has_fillable_properties()
    {
        $experience = new Experience;

        $this->assertEquals($experience->getFillable(), [
            'title',
            'description',
            'location',
            'category',
            'legal',
            'stock',
            'expires_at',
        ]);
    }
}
