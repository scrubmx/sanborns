<?php


use App\Models\ArticleAuthor;
use Faker\Generator as Faker;

/* @var $factory \Illuminate\Database\Eloquent\Factory */
$factory->define(ArticleAuthor::class, function (Faker $faker) {
    return ['name' => $faker->firstName.' '.$faker->lastName];
});
