<?php

namespace Tests\Unit\Models\Presenters;

use App\Models\Presenters\Presenter;
use App\Models\Presenters\UserPresenter;
use Tests\TestCase;

class UserPresenterTest extends TestCase
{
    /** @test */
    public function it_extends_presenter_class()
    {
        $this->assertInstanceOf(Presenter::class, new UserPresenter);
    }
}
