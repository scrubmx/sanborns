<?php

namespace Tests\Unit\Models;

use App\Models\TriviaAnswer;
use App\Models\TriviaQuestion;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Tests\TestCase;

class TriviaAnswerTest extends TestCase
{
    /** @test */
    public function it_belongs_to_a_question()
    {
        $relation = (new TriviaAnswer)->question();

        $this->assertInstanceOf(BelongsTo::class, $relation);
        $this->assertInstanceOf(TriviaQuestion::class, $relation->getRelated());
        $this->assertEquals('question_id', $relation->getForeignKeyName());
    }
}
