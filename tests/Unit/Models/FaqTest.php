<?php

namespace Tests\Units\Models;

use App\Models\Faq;
use Tests\TestCase;

class FaqTest extends TestCase
{
    /** @test */
    public function it_can_be_soft_deleted()
    {
        $faq = new Faq;

        $this->assertContains(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses($faq));
        $this->assertContains('deleted_at', $faq->getDates());
    }

    /** @test */
    public function it_has_presenter_collaborator()
    {
        $faq = new Faq;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($faq));
        $this->assertInstanceOf(\App\Models\Presenters\FaqPresenter::class, $faq->present());
    }
}
