<?php

namespace Tests\Units\Models;

use Tests\TestCase;
use App\Models\{ Contest, Question, Answer };

class QuestionTest extends TestCase
{
    /** @test */
    public function it_belongs_to_a_contest()
    {
        $relation = (new Question)->contest();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertInstanceOf(Contest::class, $relation->getRelated());
        $this->assertEquals('contest_id', $relation->getForeignKeyName());
    }

    /** @test */
    public function it_has_many_to_answer()
    {
        $relation = (new Question)->answers();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
        $this->assertInstanceOf(Answer::class, $relation->getRelated());
        $this->assertEquals('question_id', $relation->getForeignKeyName());
    }
}
