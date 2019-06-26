<?php

/* @var $factory \Illuminate\Database\Eloquent\Factory */

use Faker\Generator as Faker;
use App\Models\{ Alliance, Benefit, BenefitCategory };

$factory->define(BenefitCategory::class, function (Faker $faker) {
    return [
        'name' => $faker->sentence,
    ];
});

$factory->define(Benefit::class, function (Faker $faker) {
    return [
        'title' => $faker->sentence,
        'content' => $faker->text(),
        'legal' => $faker->realText(),
        'cities' => $faker->city,
        'category_id' => factory(BenefitCategory::class),
        'ally_id' => factory(Alliance::class),
        'valid_from' => $faker->dateTimeBetween('now', '+2 months'),
        'valid_to' => $faker->dateTimeBetween('-2 months', '+2 months'),
        'published_at' => $faker->dateTimeBetween('-2 months', '+2 months'),
    ];
});
