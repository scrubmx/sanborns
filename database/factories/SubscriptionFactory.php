<?php

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Faker\Generator as Faker;

/* @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Subscription::class, function (Faker $faker) {
    return [
        'id' => $faker->regexify('sub_([A-Za-z0-9]){17}'),
        'user_id' => factory(User::class),
        'plan_id' => factory(Plan::class),
    ];
});

$factory->state(Subscription::class, 'active', function (Faker $faker) {
    return [
        'trial_end' => null,
        'paid_at' => $faker->dateTimeBetween('-1 month', '-1 day'),
        'paid_until' => $date = $faker->dateTimeBetween('+1 day', '+1 month'),
        'next_payment_date' => $date,
    ];
});

$factory->state(Subscription::class, 'trial', function (Faker $faker) {
    return [
        'trial_end' => $date = $faker->dateTimeBetween('+1 day', '+1 month'),
        'paid_at' => null,
        'paid_until' => null,
        'next_payment_date' => $date,
    ];
});

$factory->state(Subscription::class, 'suspended', function (Faker $faker) {
    return [
        'trial_end' => null,
        'paid_at' => $faker->dateTimeBetween('-6 months', '-2 month'),
        'paid_until' => $date = $faker->dateTimeBetween('-1 month', '-1 day'),
        'next_payment_date' => $date,
    ];
});

$factory->state(Subscription::class, 'canceled', function (Faker $faker) {
    return ['canceled_at' => $faker->dateTimeBetween('-1 month', '-1 day')];
});
