<?php

use App\Models\Cinema;
use Faker\Generator as Faker;

/* @var $factory \Illuminate\Database\Eloquent\Factory */
$factory->define(Cinema::class, function (Faker $faker) {
    return [
        'folio' => $faker->randomNumber(5),
        'brand' => $faker->randomElement([
            Cinema::BRAND_CINEMEX,
            Cinema::BRAND_CINEPOLIS,
        ]),
        'expires_at' => $faker->dateTimeBetween('now', '+4 months'),
    ];
});
