<?php

use App\Models\Role;
use App\Models\User;
use Faker\Generator as Faker;
use Illuminate\Support\Str;

/* @var $factory \Illuminate\Database\Eloquent\Factory */
$factory->define(User::class, function (Faker $faker) {
    return [
        'sanborns_id' => $faker->numerify('########'),
        'name' => $faker->name,
        'email' => $faker->unique()->safeEmail,
        'phone' => $faker->phoneNumber,
        'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
        'remember_token' => Str::random(10),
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
