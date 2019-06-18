<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\{ Answer, Question };
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnswerTest extends TestCase
{
    /** @test */
    public function it_belongs_to_a_question()
    {
        $relation = (new Answer)->question();

        $this->assertInstanceOf(BelongsTo::class, $relation);
        $this->assertInstanceOf(Question::class, $relation->getRelated());
        $this->assertEquals('question_id', $relation->getForeignKeyName());
    }
}
