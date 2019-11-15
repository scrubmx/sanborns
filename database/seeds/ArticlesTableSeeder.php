<?php

use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Database\Seeder;

class ArticlesTableSeeder extends Seeder
{
    /**
     * @var array
     */
    protected $names = [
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
        foreach ($this->names as $name) {
            factory(ArticleCategory::class)->create($name);
        }

        $categories = ArticleCategory::get();

        foreach ($categories as $category) {
            factory(Article::class)
                ->times(20)
                ->states('published')
                ->create(['category_id' => $category->id]);
        }
    }
}
