<?php

use App\Models\Alliance;
use App\Models\Benefit;
use Faker\Generator as Faker;

/* @var $factory \Illuminate\Database\Eloquent\Factory */
$factory->define(Benefit::class, function (Faker $faker) {
    return [
        'title' => $faker->sentence,
        'content' => $faker->sentences($nb = 3, $asText = true),
        'legal' => $faker->sentence,
        'cities' => $faker->randomElement([
            'Cancún',
            'Ciudad de México',
            'Estado de México, Jalisco, Nuevo León y Puebla',
            'Guadalajara, Monterrey, Mérida, Puebla y Querétaro',
            'Nacional',
            'Tulum, Quintana Roo',
        ]),
        'type' => $faker->randomElement(['Plus', 'Tradicional']),
        'alliance_id' => factory(Alliance::class),
    ];
});

$factory->state(Benefit::class, 'published', function (Faker $faker) {
    return ['published_at' => $faker->dateTimeBetween('-1 month', '-1 day')];
});

$factory->state(Benefit::class, 'unpublished', function (Faker $faker) {
    return ['published_at' => $faker->dateTimeBetween('+1 day', '+1 month')];
});

$factory->state(Benefit::class, 'expired', function (Faker $faker) {
    return ['expires_at' => $faker->dateTimeBetween('-2 months', '-2 weeks')];
});

$factory->state(Benefit::class, 'unexpired', function (Faker $faker) {
    return ['expires_at' => $faker->dateTimeBetween('+1 day', '+1 month')];
});
