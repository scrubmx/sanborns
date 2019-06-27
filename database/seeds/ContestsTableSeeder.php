<?php

use Illuminate\Database\Seeder;
use App\Models\{ Answer, Contest, Question};

class ContestsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $contests = factory(Contest::class)->times(3)->states('valid')->create();

        foreach ($contests as $contest) {
            factory(Question::class)->times(3)->create(['contest_id' => $contest->id]);
        }

        $questions = Question::get();

        foreach ($questions as $question) {
            factory(Answer::class)->times(3)->create(['question_id' => $question->id]);
        }
    }
}
