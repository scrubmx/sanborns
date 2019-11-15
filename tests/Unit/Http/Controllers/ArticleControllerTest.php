<?php

namespace Tests\Unit\Http\Controllers;

use App\Http\Controllers\ArticleController;
use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class ArticleControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function index_displays_the_articles_content()
    {
        factory(Article::class)->times(4)->states('published')->create();

        $this->get(route('articles.index'))
            ->assertSuccessful()
            ->assertSessionHasNoErrors()
            ->assertViewIs('articles.index')
            ->assertViewHas('articles', function (LengthAwarePaginator $articles) {
                return $articles->count() === 4;
            });
    }

    /** @test */
    public function index_excludes_unpublished_articles()
    {
        factory(Article::class)->times(2)->states('published')->create();
        factory(Article::class)->times(2)->states('unpublished')->create();

        $this->get(route('articles.index'))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('articles.index')
             ->assertViewHas('articles', function (LengthAwarePaginator $articles) {
                 return $articles->count() === 2;
             });
    }

    /** @test */
    public function show_displays_the_article_contents()
    {
        $article = factory(Article::class)->states('published')->create();

        $this->get(route('articles.show', $article))
             ->assertSuccessful()
             ->assertSessionHasNoErrors()
             ->assertViewIs('articles.show')
             ->assertViewHas('article', function (Article $actual) use ($article) {
                 return $article->is($actual);
             });
    }

    /** @test */
    public function show_returns_not_found_for_unpublished_articles()
    {
        $article = factory(Article::class)->states('unpublished')->create();

        $this->get(route('articles.show', $article))
             ->assertNotFound()
             ->assertSessionHasNoErrors();
    }

    /** @test */
    public function show_has_an_article_view_counter_middleware()
    {
        $middleware = (new ArticleController)->getMiddleware();

        foreach ($middleware as $item) {
            if ($item['middleware'] === 'article.view') {
                $this->assertEquals($item['options'], ['only' => ['show']]);

                return true;
            }
        };

        $this->fail('Did not found the expected middleware');
    }
}
