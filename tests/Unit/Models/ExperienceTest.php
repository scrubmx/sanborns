<?php

namespace Tests\Units\Models;

use App\Models\Experience;
use App\Models\ExperienceCategory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Tests\TestCase;

class ExperienceTest extends TestCase
{
    /** @test */
    public function it_can_be_soft_deleted()
    {
        $experience = new Experience;

        $this->assertContains(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses($experience));
        $this->assertContains('deleted_at', $experience->getDates());
    }

    /** @test */
    public function it_is_sluggable()
    {
        $experience = new Experience;

        $this->assertArrayHasKey(\App\Models\Traits\Sluggable::class, class_uses($experience));
        $this->assertEquals('title', $experience->buildSlugFrom());
        $this->assertEquals('slug', $experience->saveSlugTo());
    }

    /** @test */
    public function it_is_publishable()
    {
        $experience = new Experience;

        $this->assertArrayHasKey(\App\Models\Traits\Publishable::class, class_uses($experience));
    }

    /** @test */
    public function it_has_presenter_collaborator()
    {
        $experience = new Experience;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($experience));
        $this->assertInstanceOf(\App\Models\Presenters\ExperiencePresenter::class, $experience->present());
    }
}
