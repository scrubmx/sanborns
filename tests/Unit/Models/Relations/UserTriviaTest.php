<?php

namespace Tests\Unit\Models\Relations;

use App\Models\Relations\UserTrivia;
use Tests\TestCase;

class UserTriviaTest extends TestCase
{
    /** @test */
    public function it_uses_immutables_trait()
    {
        $pivot = new UserTrivia;

        $this->assertArrayHasKey(\App\Models\Traits\Immutables::class, class_uses($pivot));
        $this->assertContains('answered_at', $pivot->getImmutables());
    }

    /** @test */
    public function it_uses_a_custom_table_name()
    {
        $this->assertEquals('user_trivia', (new UserTrivia)->getTable());
    }

    /** @test */
    public function it_does_not_have_timestamps()
    {
        $this->assertFalse((new UserTrivia)->timestamps);
    }

    /** @test */
    public function it_has_answered_at_in_the_dates_array()
    {
        $this->assertContains('answered_at', (new UserTrivia)->getDates());
    }

    /** @test */
    public function it_casts_the_user_id_as_an_integer()
    {
        $role = (new UserTrivia)->setAttribute('user_id', '123');

        $this->assertSame(123, $role->user_id);
    }

    /** @test */
    public function it_casts_the_trivia_id_as_an_integer()
    {
        $role = (new UserTrivia)->setAttribute('trivia_id', '456');

        $this->assertSame(456, $role->trivia_id);
    }

    /** @test */
    public function it_casts_the_score_id_as_an_integer()
    {
        $role = (new UserTrivia)->setAttribute('score', '42');

        $this->assertSame(42, $role->score);
    }
}
