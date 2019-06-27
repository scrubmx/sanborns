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
        'valid_from' => $faker->dateTimeBetween('-2 months', '+2 months'),
        'valid_to' => $faker->dateTimeBetween('now', '+2 months'),
        'published_at' => $faker->dateTimeBetween('-2 months', '+2 months'),
    ];
});

$factory->state(Benefit::class, 'published', function (Faker $faker) {
    return ['published_at' => $faker->dateTime];
});

$factory->state(Benefit::class, 'valid', function (Faker $faker) {
    return ['valid_to' => $faker->dateTimeBetween('+2 weeks', '+2 months')];
});

$factory->state(Benefit::class, 'expired', function (Faker $faker) {
    return ['valid_to' => $faker->dateTimeBetween('-2 months', '-2 weeks')];
});
