<?php

use App\Models\Article;
use App\Models\ArticleAuthor;
use App\Models\ArticleCategory;
use Illuminate\Database\Seeder;

class ArticlesTableSeeder extends Seeder
{
    /**
     * @var array
     */
    protected $authors = [
        ['name' => 'Anna Spencer'],
        ['name' => 'Clementina Barton'],
        ['name' => 'Kayley Thiel'],
        ['name' => 'Alex Velázquez'],
        ['name' => 'Nora Morales'],
        ['name' => 'Eduardo Cámara'],
        ['name' => 'Redacción'],
        ['name' => 'Iván González'],
        ['name' => 'Paulina Martínez'],
        ['name' => 'Alberto Ugalde'],
        ['name' => 'Susana Sánchez'],
    ];

    /**
     * @var array
     */
    protected $categories = [
        ['name' => 'Vida y estilo'],
        ['name' => 'Celebridades'],
        ['name' => 'Entretenimiento'],
    ];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $authors = collect($this->authors)->map(function ($author) {
            return factory(ArticleAuthor::class)->create($author)->id;
        });

        $categories = collect($this->categories)->map(function ($category) {
            return factory(ArticleCategory::class)->create($category)->id;
        });

        $categories->crossJoin($authors) // All possible category/author permutations
            ->transform(function ($permutation) {
                return array_combine(['category_id', 'author_id'], $permutation);
            })->each(function ($attrs) {
                factory(Article::class)->states('published')->create($attrs);
            });
    }
}
