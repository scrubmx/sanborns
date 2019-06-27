<?php

/* @var $factory \Illuminate\Database\Eloquent\Factory */

use Faker\Generator as Faker;
use App\Models\{ Author, Article, ArticleCategory };

$factory->define(ArticleCategory::class, function (Faker $faker) {
    return [
        'name' => $faker->sentence,
    ];
});

$factory->define(Article::class, function (Faker $faker) {
    return [
        'title' => $faker->sentence,
        'body' => $faker->text(),
        'category_id' => factory(ArticleCategory::class),
        'author_id' => factory(Author::class),
        'published_at' => $faker->dateTimeBetween('-2 months', '+2 months'),
    ];
});

$factory->state(Article::class, 'published', function (Faker $faker) {
    return [
        'published_at' => $faker->dateTimeBetween('-2 months', 'now')
    ];
});
