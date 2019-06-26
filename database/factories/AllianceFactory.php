<?php

/* @var $factory \Illuminate\Database\Eloquent\Factory */

use App\Models\Alliance;
use Faker\Generator as Faker;

$factory->define(Alliance::class, function (Faker $faker) {
    return [
        'name' => $faker->company,
        'web' => $faker->domainName,
    ];
});
