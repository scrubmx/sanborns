<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * ArticlesController constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('article.view')->only('show');
    }

    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $articles = Article::with('author', 'category')
            ->whereHas('category', function (Builder $query) use ($request) {
                $request->category and $query->where('slug', $request->category);
            })
            ->latest('published_at')
            ->paginate();

        $categories = ArticleCategory::all();

        return view('articles.index')->with(compact('articles', 'categories'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Article  $article
     * @return \Illuminate\View\View
     */
    public function show(Article $article)
    {
        $recommended = Article::with('author', 'category')
            ->orderByDesc('views')
            ->exclude($article)
            ->limit(6)
            ->get();

        $related = $article->category->articles()
            ->with('author', 'category')
            ->latest('published_at')
            ->exclude($recommended)
            ->exclude($article)
            ->limit(6)
            ->get();

        return view('articles.show')->with(compact('article', 'related', 'recommended'));
    }
}
