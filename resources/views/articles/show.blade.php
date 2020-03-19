@extends('layouts.app')

@section('content')
<div class="container pt-5">
    <div class="row">
        <div class="col-12">
            <h2 class="pb-md-1">{{ $article->present()->title }}</h2>
            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center mb-3">
                <a href="{{ route('articles.index', ['category' => $article->category->slug]) }}" class="badge badge-primary font-weight-normal px-2">{{ $article->category->present()->name }}</a>
                <div class="d-flex align-items-center ml-md-3 my-2 my-md-0">
                    <svg class="text-primary mr-2" width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path fill="currentColor" fill-rule="evenodd" d="M1 3.995C1 2.893 1.893 2 2.995 2h14.01C18.107 2 19 2.893 19 3.995v14.01A1.995 1.995 0 0117.005 20H2.995A1.995 1.995 0 011 18.005V3.995zM3 6h14v12H3V6zm2-6h2v2H5V0zm8 0h2v2h-2V0zM5 9h2v2H5V9zm0 4h2v2H5v-2zm4-4h2v2H9V9zm0 4h2v2H9v-2zm4-4h2v2h-2V9zm0 4h2v2h-2v-2z"></path>
                    </svg>
                    <time datetime="{{ $article->published_at }}">
                        {{ $article->present()->published_at }}
                    </time>
                </div>
                <div class="d-flex align-items-center ml-md-3">
                    <svg class="text-primary mr-2" width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path fill="currentColor" fill-rule="evenodd" d="M10 20c5.523 0 10-4.477 10-10S15.523 0 10 0 0 4.477 0 10s4.477 10 10 10zM7 6.002A3.003 3.003 0 0110 3c1.657 0 3 1.339 3 3.002v1.996A3.003 3.003 0 0110 11c-1.657 0-3-1.339-3-3.002V6.002zm-3.653 8.442A15.941 15.941 0 0110 13c2.374 0 4.627.517 6.653 1.444A7.992 7.992 0 0110 18a7.992 7.992 0 01-6.653-3.556z"></path>
                    </svg>
                    <data value="{{ $article->author->name }}">
                        {{ $article->author->present()->name }}
                    </data>
                </div>
            </div>
            <figure>
                <img src="{{ $article->present()->image_show }}" alt="{{ $article->present()->title }}" class="img-fluid">
                <figcaption>{{ $article->present()->subtitle }}</figcaption>
            </figure>
            <div>{!! $article->present()->content !!}</div>
        </div><!-- .col -->
    </div><!-- .row -->

    <div class="row">
        <div class="col-12 border-top mt-3 pt-3">
            <h2>Relacionados</h2>
        </div>
        @each('articles._article', $related, 'article')
    </div><!-- .row -->

    <div class="row">
        <div class="col-12 border-top mt-3 pt-3">
            <h2>Recomendados</h2>
        </div>
        @each('articles._article', $recommended, 'article')
    </div><!-- .row -->
</div><!-- .container -->
@endsection
