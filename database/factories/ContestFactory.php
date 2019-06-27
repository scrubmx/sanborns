<?php

/* @var $factory \Illuminate\Database\Eloquent\Factory */

use Faker\Generator as Faker;
use App\Models\{ Answer, Contest, Question };

$factory->define(Contest::class, function (Faker $faker) {
    return [
        'title' => $faker->sentence,
        'content' => $faker->text(),
        'legal' => $faker->realText(),
        'valid_to' => $faker->dateTimeBetween('now', '+2 months'),
        'published_at' => $faker->dateTimeBetween('-2 months', '+2 months'),
    ];
});

$factory->define(Question::class, function (Faker $faker) {
    return [
        'contest_id' => factory(Contest::class),
        'text' => $faker->text,
    ];
});

$factory->define(Answer::class, function (Faker $faker) {
    return [
        'text' => $faker->text,
        'correct' => false,
        'question_id' => factory(Question::class),
    ];
});

$factory->state(Contest::class, 'valid', function (Faker $faker) {
    return ['valid_to' => $faker->dateTimeBetween('+2 weeks', '+2 months')];
});

$factory->state(Contest::class, 'expired', function (Faker $faker) {
    return ['valid_to' => $faker->dateTimeBetween('-2 months', '-2 weeks')];
});
