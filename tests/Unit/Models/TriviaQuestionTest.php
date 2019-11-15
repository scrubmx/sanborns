<?php

namespace Tests\Units\Models;

use App\Models\TriviaQuestion;
use Tests\TestCase;

class TriviaQuestionTest extends TestCase
{
    /** @test */
    public function it_uses_presentable_trait()
    {
        $question = new TriviaQuestion;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($question));
        $this->assertInstanceOf(\App\Models\Presenters\TriviaQuestionPresenter::class, $question->present());
    }

    /** @test */
    public function it_has_fillable_properties()
    {
        $question = new TriviaQuestion;

        $this->assertEquals($question->getFillable(), [
            'trivia_id',
            'text',
            'order',
        ]);
    }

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
