<div class="col-sm-6 col-lg-4 py-2">
    <div class="card h-100">
        <a href="{{ route('articles.show', $article) }}" class="stretched-link" title="{{ $article->present()->title }}">
            <img class="card-img-top rounded mb-2" src="{{ $article->present()->image_index }}" alt="{{ $article->present()->title }}">
            <a href="{{ route('articles.index', ['category' => $article->category->slug]) }}" class="badge badge-primary font-weight-normal position-absolute sticky-top m-3 px-2">
                {{ $article->category->present()->name }}
            </a>
            <div class="card-body">
                <time class="card-text text-muted" datetime="{{ $article->published_at }}">
                    {{ $article->present()->published_at }}
                </time>
                <h5 class="card-title" title="{{ $article->present()->title }}">{{ $article->present()->title }}</h5>
            </div>
        </a>
    </div>
</div>
