<?php

/* @var $factory \Illuminate\Database\Eloquent\Factory */

use App\Models\Cinema;
use Faker\Generator as Faker;

$factory->define(Cinema::class, function (Faker $faker) {
    return [
        'folio' => $faker->randomNumber(5),
        'type' => 'cinepolis',
        'valid_to' => $faker->dateTimeBetween('now', '+4 months'),
    ];
});
