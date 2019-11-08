<?php

namespace App\Http\Middleware;

use Closure;

class ArticleView
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if ($request->method() !== 'GET' || $request->prefetch()) {
            return $next($request);
        }

        $article = $request->route()->parameter('article');

        if (optional($article)->isPublished()) {
            $article->increment('views');
        }

        return $next($request);
    }
}
