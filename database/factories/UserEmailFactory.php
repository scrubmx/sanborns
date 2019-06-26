<?php

/* @var $factory \Illuminate\Database\Eloquent\Factory */

use App\Models\User;
use App\Models\UserEmail;
use Faker\Generator as Faker;

$factory->define(UserEmail::class, function (Faker $faker) {
    return [
        'user_id' => factory(User::class),
        'subject' => $faker->word,
        'sent_at' => $faker->dateTimeBetween('-2 months', 'now'),
        'opened_at' => $faker->dateTimeBetween('now'),
    ];
});
