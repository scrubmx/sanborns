<?php

namespace Test\Unit\Models;

use Tests\TestCase;
use App\Models\{ User, UserEmail };
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserEmailTest extends TestCase
{
    /** @test */
    public function it_has_presenter_collaborator()
    {
        $email = new UserEmail;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($email));
        $this->assertInstanceOf(\App\Models\Presenters\UserEmailPresenter::class, $email->present());
    }

    /** @test */
    public function it_belongs_to_a_user()
    {
        $relation = (new UserEmail)->user();

        $this->assertInstanceOf(BelongsTo::class, $relation);
        $this->assertInstanceOf(User::class, $relation->getRelated());
        $this->assertEquals('user_id', $relation->getForeignKeyName());
    }
}
