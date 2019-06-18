<?php

use App\Models\Plan;
use App\Models\User;
use App\Models\Subscription;
use Faker\Generator as Faker;

/* @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Subscription::class, function (Faker $faker) {
    return [
        'id' => $faker->regexify('sub_([A-Za-z0-9]){17}'),
        'user_id' => factory(User::class),
        'plan_id' => factory(Plan::class),
        'provider' => 'sanborns',
        'customer_id' => $faker->regexify('cus_([A-Za-z0-9]){17}'),
    ];
});

$factory->state(Subscription::class, 'active', function (Faker $faker) {
    return [
        'trial_start' => null,
        'trial_end' => null,
        'billing_cycle_start' => $faker->dateTimeBetween('-1 month', '-1 day'),
        'billing_cycle_end' => $faker->dateTimeBetween('+1 day', '+1 month'),
    ];
});

$factory->state(Subscription::class, 'trial', function (Faker $faker) {
    return [
        'trial_start' => $faker->dateTimeBetween('-1 month', '-1 day'),
        'trial_end' => $faker->dateTimeBetween('+1 day', '+1 month'),
        'billing_cycle_start' => $faker->dateTimeBetween('+1 month', '+2 month'),
        'billing_cycle_end' => $faker->dateTimeBetween('+2 month', '+3 month'),
    ];
});

$factory->state(Subscription::class, 'expired', function (Faker $faker) {
    return [
        'trial_start' => null,
        'trial_end' => null,
        'billing_cycle_start' => $faker->dateTimeBetween('-6 months', '-2 month'),
        'billing_cycle_end' => $faker->dateTimeBetween('-1 month', '-1 day'),
    ];
});

$factory->state(Subscription::class, 'canceled', function (Faker $faker) {
    return ['canceled_at' => $faker->dateTimeBetween('-1 month', '-1 day')];
});
