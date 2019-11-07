<?php

use App\Models\Trivia;
use App\Models\TriviaAnswer;
use App\Models\TriviaQuestion;
use Illuminate\Database\Seeder;

class TriviaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $trivia = factory(Trivia::class)->times(3)->create();

        foreach ($trivia as $model) {
            factory(TriviaQuestion::class)->times(3)->create(['trivia_id' => $model->id]);
        }

        $questions = TriviaQuestion::get();

        foreach ($questions as $question) {
            factory(TriviaAnswer::class)->times(3)->create(['question_id' => $question->id]);
        }
    }
}
