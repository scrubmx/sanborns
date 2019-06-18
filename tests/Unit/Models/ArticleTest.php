<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\{ Article, Author, ArticleCategory };
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArticleTest extends TestCase
{
     /** @test */
    public function it_can_be_soft_deleted()
    {
        $category = new Article;

        $this->assertContains(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses($category));
        $this->assertContains('deleted_at', $category->getDates());
    }

    /** @test */
    public function it_is_sluggable()
    {
        $article = new Article;

        $this->assertArrayHasKey(\App\Models\Traits\Sluggable::class, class_uses($article));
        $this->assertEquals('title', $article->buildSlugFrom());
        $this->assertEquals('slug', $article->saveSlugTo());
    }

    /** @test */
    public function it_has_presenter_collaborator()
    {
        $article = new Article;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($article));
        $this->assertInstanceOf(\App\Models\Presenters\ArticlePresenter::class, $article->present());
    }

    /** @test */
    public function it_is_publishable()
    {
        $article = new Article;

        $this->assertArrayHasKey(\App\Models\Traits\Publishable::class, class_uses($article));
    }

    /** @test */
    public function it_belongs_to_a_category()
    {
        $relation = (new Article)->category();

        $this->assertInstanceOf(BelongsTo::class, $relation);
        $this->assertInstanceOf(ArticleCategory::class, $relation->getRelated());
        $this->assertEquals('category_id', $relation->getForeignKeyName());
    }

    /** @test */
    public function it_belongs_to_a_author()
    {
        $relation = (new Article)->author();

        $this->assertInstanceOf(BelongsTo::class, $relation);
        $this->assertInstanceOf(Author::class, $relation->getRelated());
        $this->assertEquals('author_id', $relation->getForeignKeyName());
    }
}
