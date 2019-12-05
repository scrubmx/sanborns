<?php

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\EventTicket;
use Faker\Generator as Faker;

/* @var $factory \Illuminate\Database\Eloquent\Factory */
$factory->define(EventCategory::class, function (Faker $faker) {
    return [
        'name' => $faker->sentence,
    ];
});

$factory->define(Event::class, function (Faker $faker) {
    return [
        'title' => $faker->sentence,
        'city' => $faker->city,
        'venue' => $faker->streetAddress,
        'legal' => $faker->realText(),
        'category_id' => factory(EventCategory::class),
        'expires_at' => $faker->dateTimeBetween('-2 months', '+2 months'),
        'published_at' => $faker->dateTimeBetween('-2 months', '+2 months'),
    ];
});

$factory->state(Event::class, 'published', function (Faker $faker) {
    return ['published_at' => $faker->dateTimeBetween('-1 month', '-1 day')];
});

$factory->state(Event::class, 'unpublished', function (Faker $faker) {
    return ['published_at' => $faker->dateTimeBetween('+1 day', '+1 month')];
});

$factory->state(Event::class, 'expired', function (Faker $faker) {
    return ['expires_at' => $faker->dateTimeBetween('-2 months', '-2 weeks')];
});

$factory->state(Event::class, 'unexpired', function (Faker $faker) {
    return ['expires_at' => $faker->dateTimeBetween('+1 day', '+1 month')];
});

$factory->define(EventTicket::class, function (Faker $faker) {
    return [
        'event_id' => factory(Event::class),
        'folio' => $faker->unique()->randomNumber($nbDigits = 8),
    ];
});
