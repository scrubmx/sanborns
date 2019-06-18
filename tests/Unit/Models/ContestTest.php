<?php

namespace Tests\Units\Models;

use Tests\TestCase;
use App\Models\{ Contest, Question };
use Illuminate\Database\Eloquent\Relations\{ HasMany, BelongsTo };

class ContestTest extends TestCase
{
    /** @test */
    public function it_can_be_soft_deleted()
    {
        $contest = new Contest;

        $this->assertContains(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses($contest));
        $this->assertContains('deleted_at', $contest->getDates());
    }

    /** @test */
    public function it_is_sluggable()
    {
        $contest = new Contest;

        $this->assertArrayHasKey(\App\Models\Traits\Sluggable::class, class_uses($contest));
        $this->assertEquals('title', $contest->buildSlugFrom());
        $this->assertEquals('slug', $contest->saveSlugTo());
    }

    /** @test */
    public function it_is_publishable()
    {
        $contest = new Contest;

        $this->assertArrayHasKey(\App\Models\Traits\Publishable::class, class_uses($contest));
    }

    /** @test */
    public function it_has_presenter_collaborator()
    {
        $contest = new Contest;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($contest));
        $this->assertInstanceOf(\App\Models\Presenters\ContestPresenter::class, $contest->present());
    }

    /** @test */
    public function it_has_expiration()
    {
        $contest = new Contest;

        $this->assertArrayHasKey(\App\Models\Traits\Expiration::class, class_uses($contest));
    }

    /** @test */
    public function it_has_many_to_question()
    {
        $relation = (new Contest)->questions();

        $this->assertInstanceOf(HasMany::class, $relation);
        $this->assertInstanceOf(Question::class, $relation->getRelated());
        $this->assertEquals('contest_id', $relation->getForeignKeyName());
    }
}
