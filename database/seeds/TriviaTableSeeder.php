<?php

use App\Models\Trivia;
use App\Models\TriviaAnswer as Answer;
use App\Models\TriviaQuestion as Question;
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
        factory(Trivia::class)->states('published', 'unexpired')->times(3)->create()->each(function ($trivia) {
            factory(Question::class)->times(3)->create(['trivia_id' => $trivia->id])->each(function ($question) {
                factory(Answer::class)->times(3)->create(['question_id' => $question->id]);
            });
        });
    }
}
