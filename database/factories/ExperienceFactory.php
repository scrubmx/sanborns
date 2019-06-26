<?php

/* @var $factory \Illuminate\Database\Eloquent\Factory */

use App\Models\Experience;
use Faker\Generator as Faker;

$factory->define(Experience::class, function (Faker $faker) {
    return [
        'title' => $faker->sentence,
        'content' => $faker->text(),
        'legal' => $faker->realText(),
        'excerpt' => $faker->text(),
        'location' => $faker->address,
        'stock' => 0,
        'valid_to' => $faker->dateTimeBetween('-2 months', '+2 months'),
        'published_at' => $faker->dateTimeBetween('-2 months', '+2 months'),
    ];
});
