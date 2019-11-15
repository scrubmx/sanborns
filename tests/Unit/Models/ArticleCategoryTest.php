<?php

namespace Tests\Unit\Models;

use App\Models\ArticleCategory;
use Tests\TestCase;

class ArticleCategoryTest extends TestCase
{
    /** @test */
    public function it_uses_sluggable_trait()
    {
        $category = new ArticleCategory;

        $this->assertArrayHasKey(\App\Models\Traits\Sluggable::class, class_uses($category));
        $this->assertEquals('name', $category->buildSlugFrom());
        $this->assertEquals('slug', $category->saveSlugTo());
    }

    /** @test */
    public function it_uses_presentable_trait()
    {
        $category = new ArticleCategory;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($category));
        $this->assertInstanceOf(\App\Models\Presenters\ArticleCategoryPresenter::class, $category->present());
    }

    /** @test */
    public function it_uses_soft_deletes_trait()
    {
        $category = new ArticleCategory;

        $this->assertContains(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses($category));
        $this->assertContains('deleted_at', $category->getDates());
    }

    /** @test */
    public function it_has_fillable_properties()
    {
        $category = new ArticleCategory;

        $this->assertEquals($category->getFillable(), ['name']);
    }

    /** @test */
    public function it_has_many_to_article()
    {
        $relation = (new ArticleCategory)->articles();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
        $this->assertInstanceOf(\App\Models\Article::class, $relation->getRelated());
        $this->assertEquals('category_id', $relation->getForeignKeyName());
    }
}
