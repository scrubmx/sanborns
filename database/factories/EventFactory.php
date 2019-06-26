<?php

/* @var $factory \Illuminate\Database\Eloquent\Factory */

use Faker\Generator as Faker;
use App\Models\{ Event, EventCategory, Ticket };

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
        'published_at' => $faker->dateTimeBetween('-2 months', '+2 months'),
    ];
});

$factory->define(Ticket::class, function (Faker $faker) {
    return [
        'event_id' => factory(Event::class),
        'folio' => $faker->randomNumber(8),
        'valid_to' => $faker->dateTimeBetween('-2 months', '+2 months'),
    ];
});
