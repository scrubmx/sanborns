<?php

use App\Models\Plan;
use Faker\Generator as Faker;

/* @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Plan::class, function (Faker $faker) {
    return [
        'id' => str_random(5),
        'name' => ucfirst($faker->word),
        'amount' => $faker->randomElement([100, 150, 200, 250, 300]),
        'frequency' => $faker->randomElement([1, 3, 6, 12]),
        'interval' => 'month',
    ];
});
