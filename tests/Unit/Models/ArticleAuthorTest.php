<?php

namespace Tests\Unit\Models;

use App\Models\ArticleAuthor;
use Tests\TestCase;

class ArticleAuthorTest extends TestCase
{
    /** @test */
    public function it_uses_sluggable_trait()
    {
        $author = new ArticleAuthor;

        $this->assertArrayHasKey(\App\Models\Traits\Sluggable::class, class_uses($author));
        $this->assertContains('name', $author->buildSlugFrom());
        $this->assertContains('slug', $author->saveSlugTo());
    }

    /** @test */
    public function it_has_presenter_collaborator()
    {
        $author = new ArticleAuthor;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($author));
        $this->assertInstanceOf(\App\Models\Presenters\ArticleAuthorPresenter::class, $author->present());
    }

    /** @test */
    public function it_uses_soft_deletes_trait()
    {
        $author = new ArticleAuthor;

        $this->assertArrayHasKey(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses($author));
        $this->assertContains('deleted_at', $author->getDates());
    }

    /** @test */
    public function it_has_fillable_properties()
    {
        $author = new ArticleAuthor;

        $this->assertEquals($author->getFillable(), [
            'name',
            'caption',
            'bio'
        ]);
    }

    /** @test */
    public function it_has_many_to_article()
    {
        $relation = (new ArticleAuthor)->articles();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
        $this->assertInstanceOf(\App\Models\Article::class, $relation->getRelated());
        $this->assertEquals('author_id', $relation->getForeignKeyName());
    }
}
