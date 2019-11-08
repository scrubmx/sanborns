<?php

namespace Tests\Unit\Http\Middleware;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleViewTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_increments_an_article_reads_field()
    {
        $article = factory(Article::class)->state('published')->create(['views' => 0]);

        $this->get(route('articles.show', $article))
             ->assertOk()
             ->assertSessionHasNoErrors()
             ->assertViewIs('articles.show');

        $this->assertSame(1, $article->fresh()->views);
    }

    /** @test */
    public function it_does_not_increment_the_view_count_if_the_article_is_unpublished()
    {
        $article = factory(Article::class)->state('unpublished')->create(['views' => 0]);

        $this->get(route('articles.show', $article))
            ->assertSessionHasNoErrors();

        $this->assertSame(0, $article->fresh()->views);
    }

    /** @test */
    public function it_passes_the_request_through_if_the_article_does_not_exist()
    {
        $this->followingRedirects()
             ->get(route('articles.show', 'NON_EXISTENT_ARTICLE'))
             ->assertNotFound()
             ->assertSessionHasNoErrors();
    }
}
