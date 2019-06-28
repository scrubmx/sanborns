@foreach($articles as $article)
    <div class="col-lg-3 col-md-6 pb-3">
        @include('news.partials.small-article', ['article' => $article])
    </div>
@endforeach
