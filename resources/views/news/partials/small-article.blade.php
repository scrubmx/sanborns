<a href="{{ $article->present()->url }}" class="card--link">
    <div class="image-bg image-featured--lg" style="background-image: url('{{ $article->present()->index_image }}');">
        <p class="tag tag-primary">{{ $article->present()->category }}</p>
    </div>
    <div class="featured-content">
        <p class="featured-content--date mt-2">Publicado: {{ $article->present()->published_at }}</p>
        <h5 class="featured-content--title">{{ $article->present()->title }}</h5>
        <span class="btn btn-primary btn-sm">Leer artículo</span>
    </div>
</a>
