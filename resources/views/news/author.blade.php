@extends('layouts.app')

@section('content')

<div class="box-shadow-bottom box-white header__scroll">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="header__content">
                        <p class="header__title text-secondary">Revista digital</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row box-space">
            <!--Featured posts-->
            <div class="col-lg-9 order-0 pr-md-3 pl-lg-3 pr-lg-2 px-3">
                <div class="row">
                    @forelse($articles->slice(0, 6) as $key => $article)
                        <div class="col-lg-4 col-md-6 pb-3 pr-md-1 px-md-2">
                            @include('news.partials.small-article', ['article' => $article])
                        </div>
                    @empty
                        <div class="col-md-12 categories-articles-container">
                            <p>No hay artículos</p>
                        </div><!-- .col-md-12 -->
                    @endforelse
                </div>
            </div>
            <!--Authors-->
            <div class="col-lg-3 pb-md-3 pb-4 order-2 order-lg-1">
                <div class="box-sidebar">
                    @include('news.partials.sidebar', ['authors' => $authors])
                </div>
            </div>
            <!--Featured posts-->
            <div class="col-12 order-1 order-lg-2 pl-3">
                <div id="articles-container" class="row">
                    @forelse($articles->slice(6, 8) as $article)
                        <div class="col-lg-3 col-md-6 pb-3 pr-md-1 px-md-2">
                            @include('news.partials.small-article', ['article' => $article])
                        </div>
                    @empty
                    @endforelse
                </div>
                @if(count($articles) == 14)
                    <input type="hidden" id="page-articles" value="1">
                    <input type="hidden" id="author-articles" value="{{ $author->id }}">
                    <div class="text-center pb-3">
                        <button class="btn btn-primary more-news-author">Cargar más</button>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection
