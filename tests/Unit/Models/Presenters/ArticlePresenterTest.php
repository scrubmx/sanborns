<?php

namespace Tests\Unit\Models\Presenters;

use App\Models\Presenters\ArticlePresenter;
use App\Models\Presenters\Presenter;
use Tests\TestCase;

class ArticlePresenterTest extends TestCase
{
    /** @test */
    public function it_extends_presenter_class()
    {
        $this->assertInstanceOf(Presenter::class, new ArticlePresenter);
    }
}
