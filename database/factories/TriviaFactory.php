<?php

use App\Models\Trivia;
use App\Models\TriviaAnswer;
use App\Models\TriviaQuestion;
use Faker\Generator as Faker;

/* @var $factory \Illuminate\Database\Eloquent\Factory */
$factory->define(Trivia::class, function (Faker $faker) {
    return [
        'title' => $faker->sentence,
        'content' => $faker->text(),
        'legal' => $faker->realText(),
        'published_at' => $faker->dateTimeBetween('-2 months', '+2 months'),
    ];
});

$factory->state(Trivia::class, 'published', function (Faker $faker) {
    return ['published_at' => $faker->dateTimeBetween('-2 months', '+2 months')];
});

$factory->state(Trivia::class, 'expired', function (Faker $faker) {
    return ['expires_at' => $faker->dateTimeBetween('-2 months', '-2 weeks')];
});

$factory->define(TriviaQuestion::class, function (Faker $faker) {
    return [
        'trivia_id' => factory(Trivia::class),
        'text' => $faker->text,
    ];
});

$factory->define(TriviaAnswer::class, function (Faker $faker) {
    return [
        'text' => $faker->text,
        'correct' => false,
        'question_id' => factory(TriviaQuestion::class),
    ];
});
