<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\{ Article, ArticleCategory };
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArticleCategoryTest extends TestCase
{
    /** @test */
    public function it_can_be_soft_deleted()
    {
        $category = new ArticleCategory;

        $this->assertContains(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses($category));
        $this->assertContains('deleted_at', $category->getDates());
    }

    /** @test */
    public function it_is_sluggable()
    {
        $category = new ArticleCategory;

        $this->assertArrayHasKey(\App\Models\Traits\Sluggable::class, class_uses($category));
        $this->assertEquals('name', $category->buildSlugFrom());
        $this->assertEquals('slug', $category->saveSlugTo());
    }

    /** @test */
    public function it_has_presenter_collaborator()
    {
        $category = new ArticleCategory;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($category));
        $this->assertInstanceOf(\App\Models\Presenters\ArticleCategoryPresenter::class, $category->present());
    }

    /** @test */
    public function it_has_many_to_article()
    {
        $relation = (new ArticleCategory)->articles();

        $this->assertInstanceOf(HasMany::class, $relation);
        $this->assertInstanceOf(Article::class, $relation->getRelated());
        $this->assertEquals('category_id', $relation->getForeignKeyName());
    }
}
