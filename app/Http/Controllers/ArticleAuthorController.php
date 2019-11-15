<?php

namespace App\Http\Controllers;

use App\Models\ArticleAuthor;
use Illuminate\Http\Request;

class ArticleAuthorController extends Controller
{
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ArticleAuthor  $author
     * @return \Illuminate\Http\Response
     */
    public function show(ArticleAuthor $author)
    {
        $articles = $author->articles()->with('author', 'category')
            ->latest('published_at')
            ->paginate();

        return view('articles.index')->with(compact('articles'));
    }
}
