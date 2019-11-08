<?php

use App\Models\Article;
use App\Models\ArticleAuthor;
use App\Models\ArticleCategory;
use Faker\Generator as Faker;

/* @var $factory \Illuminate\Database\Eloquent\Factory */
$factory->define(ArticleCategory::class, function (Faker $faker) {
    return [
        'name' => $faker->sentence,
    ];
});

$factory->define(Article::class, function (Faker $faker) {
    return [
        'title' => $faker->sentence,
        'subtitle' => $faker->sentence,
        'content' => '<p>'.implode('</p><p>', $faker->paragraphs(10)).'</p>',
        'category_id' => factory(ArticleCategory::class),
        'author_id' => factory(ArticleAuthor::class),
        'published_at' => $faker->dateTimeBetween('-2 months', '+2 months'),
    ];
});

$factory->state(Article::class, 'published', function (Faker $faker) {
    return [
        'published_at' => $faker->dateTimeBetween('-2 months', '-1 day')
    ];
});

$factory->state(Article::class, 'unpublished', function (Faker $faker) {
    return [
        'published_at' => $faker->dateTimeBetween('+1 day', '+2 months')
    ];
});
