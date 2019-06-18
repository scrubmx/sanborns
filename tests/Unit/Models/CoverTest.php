<?php

namespace Tests\Units\Models;

use App\Models\Cover;
use Tests\TestCase;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\{ Article, Contest, Experience, Benefit, Event };

class CoverTest extends TestCase
{
    /** @test */
    public function it_has_presenter_collaborator()
    {
        $cover = new Cover;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($cover));
        $this->assertInstanceOf(\App\Models\Presenters\CoverPresenter::class, $cover->present());
    }

    /** @test */
    public function it_has_belongs_to_article()
    {
        $relation = (new Cover)->article();

        $this->assertInstanceOf(BelongsTo::class, $relation);
        $this->assertInstanceOf(Article::class, $relation->getRelated());
        $this->assertEquals('article_id', $relation->getForeignKeyName());
    }

    /** @test */
    public function it_has_belongs_to_contest()
    {
        $relation = (new Cover)->contest();

        $this->assertInstanceOf(BelongsTo::class, $relation);
        $this->assertInstanceOf(Contest::class, $relation->getRelated());
        $this->assertEquals('contest_id', $relation->getForeignKeyName());
    }

    /** @test */
    public function it_has_belongs_to_experience()
    {
        $relation = (new Cover)->experience();

        $this->assertInstanceOf(BelongsTo::class, $relation);
        $this->assertInstanceOf(Experience::class, $relation->getRelated());
        $this->assertEquals('experience_id', $relation->getForeignKeyName());
    }

    /** @test */
    public function it_has_belongs_to_benefit()
    {
        $relation = (new Cover)->benefit();

        $this->assertInstanceOf(BelongsTo::class, $relation);
        $this->assertInstanceOf(Benefit::class, $relation->getRelated());
        $this->assertEquals('benefit_id', $relation->getForeignKeyName());
    }

    /** @test */
    public function it_has_belongs_to_event()
    {
        $relation = (new Cover)->event();

        $this->assertInstanceOf(BelongsTo::class, $relation);
        $this->assertInstanceOf(Event::class, $relation->getRelated());
        $this->assertEquals('event_id', $relation->getForeignKeyName());
    }
}
