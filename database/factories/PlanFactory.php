<?php

use App\Models\Plan;
use Faker\Generator as Faker;

/* @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Plan::class, function (Faker $faker) {
    return [
        'id' => $faker->md5,
        'name' => $faker->domainWord,
        'amount' => $faker->randomElement([7500, 10000, 15000, 20000]),
        'frequency' => $faker->randomElement([1, 3, 6, 12]),
        'interval' => 'month',
    ];
});

$factory->defineAs(Plan::class, 'monthly', function (Faker $faker) {
    return [
        'id' => 'monthly',
        'name' => 'Monthly',
        'amount' => 7500,
        'frequency' => 1,
        'interval' => 'month',
    ];
});
