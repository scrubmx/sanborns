<?php

use App\Models\MovieTicket;
use Faker\Generator as Faker;

/* @var $factory \Illuminate\Database\Eloquent\Factory */
$factory->define(MovieTicket::class, function (Faker $faker) {
    return [
        'folio' => $faker->randomNumber(6),
        'brand' => $faker->randomElement([
            MovieTicket::BRAND_CINEMEX,
            MovieTicket::BRAND_CINEPOLIS,
        ]),
        'expires_at' => $faker->dateTimeBetween('now', '+4 months'),
    ];
});
