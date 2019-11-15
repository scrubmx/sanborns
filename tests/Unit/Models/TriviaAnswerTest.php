<?php

namespace Tests\Unit\Models;

use App\Models\TriviaAnswer;
use Tests\TestCase;

class TriviaAnswerTest extends TestCase
{
    /** @test */
    public function it_uses_presentable_trait()
    {
        $answer = new TriviaAnswer;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($answer));
        $this->assertInstanceOf(\App\Models\Presenters\TriviaAnswerPresenter::class, $answer->present());
    }

    /** @test */
    public function it_has_fillable_properties()
    {
        $answer = new TriviaAnswer;

        $this->assertEquals($answer->getFillable(), [
            'question_id',
            'text',
            'correct',
            'order',
        ]);
    }

    /** @test */
    public function it_belongs_to_a_question()
    {
        $relation = (new TriviaAnswer)->question();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertInstanceOf(\App\Models\TriviaQuestion::class, $relation->getRelated());
        $this->assertEquals('question_id', $relation->getForeignKeyName());
    }
}
