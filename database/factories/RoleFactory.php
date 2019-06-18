<?php

/* @var $factory \Illuminate\Database\Eloquent\Factory */

use App\Models\Role;
use Faker\Generator as Faker;

$factory->define(Role::class, function (Faker $faker) {
    return ['name' => $faker->word];
});

$factory->defineAs(Role::class, 'admin', function (Faker $faker) {
    return ['name' => 'Administrator'];
});

$factory->defineAs(Role::class, 'developer', function (Faker $faker) {
    return ['name' => 'Developer'];
});
