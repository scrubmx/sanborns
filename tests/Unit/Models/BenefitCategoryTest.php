<?php

namespace Test\Unit\Models;

use Tests\TestCase;
use App\Models\{ Benefit, BenefitCategory };
use Illuminate\Database\Eloquent\Relations\HasMany;

class BenefitCategoryTest extends TestCase
{
    /** @test */
    public function it_can_be_soft_deleted()
    {
        $category = new BenefitCategory;

        $this->assertContains(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses($category));
        $this->assertContains('deleted_at', $category->getDates());
    }

    /** @test */
    public function it_is_sluggable()
    {
        $category = new BenefitCategory;

        $this->assertArrayHasKey(\App\Models\Traits\Sluggable::class, class_uses($category));
        $this->assertEquals('name', $category->buildSlugFrom());
        $this->assertEquals('slug', $category->saveSlugTo());
    }

    /** @test */
    public function it_has_presenter_collaborator()
    {
        $category = new BenefitCategory;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($category));
        $this->assertInstanceOf(\App\Models\Presenters\BenefitCategoryPresenter::class, $category->present());
    }

    /** @test */
    public function it_has_many_to_benefit()
    {
        $relation = (new BenefitCategory)->benefits();

        $this->assertInstanceOf(HasMany::class, $relation);
        $this->assertInstanceOf(Benefit::class, $relation->getRelated());
        $this->assertEquals('category_id', $relation->getForeignKeyName());
    }

    /** @test */
    public function it_only_show_not_empty_category()
    {
        $this->markTestIncomplete('TODO: Implement this test');
    }
}
