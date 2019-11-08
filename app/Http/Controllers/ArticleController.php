<?php

namespace App\Http\Controllers;

use App\Models\Article;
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
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $articles = Article::with('author', 'category')->published()->latest('published_at')->paginate();

        return view('articles.index')->with(compact('articles'));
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
            ->published()
            ->limit(6)
            ->get();

        $related = $article->category->articles()
            ->with('author', 'category')
            ->latest('published_at')
            ->exclude($recommended)
            ->exclude($article)
            ->published()
            ->limit(6)
            ->get();

        return view('articles.show')->with(compact('article', 'related', 'recommended'));
    }
}
