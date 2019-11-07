<?php

/* @var $factory \Illuminate\Database\Eloquent\Factory */

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Ticket;
use Faker\Generator as Faker;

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

$factory->state(Event::class, 'valid', function (Faker $faker) {
    return [
        'valid_from' => $faker->dateTimeBetween('-2 months', '+2 months'),
        'valid_to' => $faker->dateTimeBetween('now', '+2 months'),
    ];
});

$factory->state(Event::class, 'expired', function (Faker $faker) {
    return [
        'valid_from' => $faker->dateTimeBetween('-2 months', '-1 months'),
        'valid_to' => $faker->dateTimeBetween('-2 months', '-2 weeks'),
    ];
});

$factory->define(Ticket::class, function (Faker $faker) {
    return [
        'event_id' => factory(Event::class),
        'folio' => $faker->randomNumber(8),
        'valid_to' => $faker->dateTimeBetween('now', '+2 months'),
    ];
});
