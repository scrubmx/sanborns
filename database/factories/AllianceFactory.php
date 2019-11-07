<?php

use App\Models\Alliance;
use Faker\Generator as Faker;

/* @var $factory \Illuminate\Database\Eloquent\Factory */
$factory->define(Alliance::class, function (Faker $faker) {
    return [
        'name' => $faker->company,
        'web' => $faker->domainName,
    ];
});
