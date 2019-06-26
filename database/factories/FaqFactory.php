<?php

/* @var $factory \Illuminate\Database\Eloquent\Factory */

use App\Models\Faq;
use Faker\Generator as Faker;

$factory->define(Faq::class, function (Faker $faker) {
    return [
        'title' => $faker->sentence(6).'?',
        'content' => $faker->paragraph(1),
    ];
});

$factory->state(Faq::class, 'user', function (Faker $faker) {
    return [
        'category' => 'usuario',
    ];
});

$factory->state(Faq::class, 'account', function (Faker $faker) {
    return [
        'category' => 'cuenta',
    ];
});
