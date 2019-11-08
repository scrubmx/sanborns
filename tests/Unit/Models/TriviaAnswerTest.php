<?php

namespace Tests\Unit\Models;

use App\Models\TriviaAnswer;
use Tests\TestCase;

class TriviaAnswerTest extends TestCase
{
    /** @test */
    public function it_belongs_to_a_question()
    {
        $relation = (new TriviaAnswer)->question();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertInstanceOf(\App\Models\TriviaQuestion::class, $relation->getRelated());
        $this->assertEquals('question_id', $relation->getForeignKeyName());
    }
}
