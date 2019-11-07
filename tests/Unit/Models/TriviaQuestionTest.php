<?php

namespace Tests\Units\Models;

use App\Models\TriviaQuestion;
use Tests\TestCase;

class TriviaQuestionTest extends TestCase
{
    /** @test */
    public function it_belongs_to_a_contest()
    {
        $relation = (new TriviaQuestion)->trivia();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertInstanceOf(\App\Models\Trivia::class, $relation->getRelated());
        $this->assertEquals('trivia_id', $relation->getForeignKeyName());
    }

    /** @test */
    public function it_has_many_to_answer()
    {
        $relation = (new TriviaQuestion)->answers();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
        $this->assertInstanceOf(\App\Models\TriviaAnswer::class, $relation->getRelated());
        $this->assertEquals('question_id', $relation->getForeignKeyName());
    }
}
