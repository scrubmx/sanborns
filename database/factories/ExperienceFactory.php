<?php

use App\Models\Experience;
use Faker\Generator as Faker;

/* @var $factory \Illuminate\Database\Eloquent\Factory */
$factory->define(Experience::class, function (Faker $faker) {
    return [
        'title' => $faker->sentence,
        'content' => $faker->text(),
        'legal' => $faker->realText(),
        'excerpt' => $faker->text(),
        'location' => $faker->city,
        'stock' => 0,
        'expires_at' => $faker->dateTimeBetween('now', '+2 months'),
        'published_at' => $faker->dateTimeBetween('-2 months', '+2 months'),
    ];
});

$factory->state(Experience::class, 'published', function (Faker $faker) {
    return ['published_at' => $faker->dateTimeBetween('-1 month', '-1 day')];
});

$factory->state(Experience::class, 'unpublished', function (Faker $faker) {
    return ['published_at' => $faker->dateTimeBetween('+1 day', '+1 month')];
});

$factory->state(Experience::class, 'expired', function (Faker $faker) {
    return ['expires_at' => $faker->dateTimeBetween('-2 months', '-2 weeks')];
});

$factory->state(Experience::class, 'unexpired', function (Faker $faker) {
    return ['expires_at' => $faker->dateTimeBetween('+1 day', '+1 month')];
});
