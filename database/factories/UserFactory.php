<?php

use App\Models\Role;
use App\Models\User;
use Faker\Generator as Faker;

/* @var $factory \Illuminate\Database\Eloquent\Factory */
$factory->define(User::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
        'sanborns_id' => $faker->numerify('########'),
        'email' => $faker->unique()->safeEmail,
        'phone' => $faker->phoneNumber,
        'password' => 'password',
        'provisional_password' => 'password'
    ];
});

$factory->state(User::class, 'admin', [])
        ->afterCreatingState(User::class, 'admin', function (User $user) {
            $user->roles()->save(
                factory(Role::class, 'admin')->firstOrCreate()
            );
        });

$factory->state(User::class, 'developer', [])
        ->afterCreatingState(User::class, 'developer', function (User $user) {
            $user->roles()->save(
                factory(Role::class, 'developer')->firstOrCreate()
            );
        });
