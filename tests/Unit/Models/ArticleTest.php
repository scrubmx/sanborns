<?php

namespace Tests\Unit\Models;

use App\Models\Article;
use Tests\TestCase;

class ArticleTest extends TestCase
{
    /** @test */
    public function it_uses_excludable_trait()
    {
        $article = new Article;

        $this->assertArrayHasKey(\App\Models\Traits\Excludable::class, class_uses($article));
    }

    /** @test */
    public function it_uses_publishable_trait()
    {
        $article = new Article;

        $this->assertArrayHasKey(\App\Models\Traits\Publishable::class, class_uses($article));
        $this->assertContains('published_at', $article->getDates());
    }

    /** @test */
    public function it_uses_presentable_trait()
    {
        $article = new Article;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($article));
        $this->assertInstanceOf(\App\Models\Presenters\ArticlePresenter::class, $article->present());
    }

    /** @test */
    public function it_uses_sluggable_trait()
    {
        $article = new Article;

        $this->assertArrayHasKey(\App\Models\Traits\Sluggable::class, class_uses($article));
        $this->assertContains('title', $article->buildSlugFrom());
        $this->assertContains('slug', $article->saveSlugTo());
    }

    /** @test */
    public function it_uses_searchable_trait()
    {
        $article = new Article;

        $this->assertArrayHasKey(\Laravel\Scout\Searchable::class, class_uses($article));
        $this->assertEquals($article->isPublished(), $article->shouldBeSearchable());
    }

    /** @test */
    public function it_uses_soft_deletes_trait()
    {
        $article = new Article;

        $this->assertArrayHasKey(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses($article));
        $this->assertContains('deleted_at', $article->getDates());
    }

    /** @test */
    public function it_has_fillable_properties()
    {
        $article = new Article;

        $this->assertEquals($article->getFillable(), [
            'title',
            'subtitle',
            'excerpt',
            'content',
        ]);
    }

    /** @test */
    public function it_belongs_to_a_category()
    {
        $relation = (new Article)->category();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertInstanceOf(\App\Models\ArticleCategory::class, $relation->getRelated());
        $this->assertEquals('category_id', $relation->getForeignKeyName());
    }

    /** @test */
    public function it_belongs_to_a_author()
    {
        $relation = (new Article)->author();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertInstanceOf(\App\Models\ArticleAuthor::class, $relation->getRelated());
        $this->assertEquals('author_id', $relation->getForeignKeyName());
    }
}
