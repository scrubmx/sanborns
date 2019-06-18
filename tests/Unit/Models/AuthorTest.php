<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\{ Article, Author };
use Illuminate\Database\Eloquent\Relations\HasMany;

class AuthorTest extends TestCase
{
     /** @test */
    public function it_can_be_soft_deleted()
    {
        $author = new Author;

        $this->assertContains(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses($author));
        $this->assertContains('deleted_at', $author->getDates());
    }

    /** @test */
    public function it_is_sluggable()
    {
        $author = new Author;

        $this->assertArrayHasKey(\App\Models\Traits\Sluggable::class, class_uses($author));
        $this->assertEquals('name', $author->buildSlugFrom());
        $this->assertEquals('slug', $author->saveSlugTo());
    }

    /** @test */
    public function it_has_presenter_collaborator()
    {
        $author = new Author;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($author));
        $this->assertInstanceOf(\App\Models\Presenters\AuthorPresenter::class, $author->present());
    }

    /** @test */
    public function it_has_many_to_article()
    {
        $relation = (new Author)->articles();

        $this->assertInstanceOf(HasMany::class, $relation);
        $this->assertInstanceOf(Article::class, $relation->getRelated());
        $this->assertEquals('author_id', $relation->getForeignKeyName());
    }
}
