@extends('layouts.app')

@section('content')

    <div class="container box-space">
        <div class="row">
            <div class="col-12">
                <h2 class="magazine__single-title">{{ $article->present()->title }}</h2>
                <div class="d-flex flex-column flex-sm-row align-items-start mt-3">
                    <span class="tag-primary mr-3">{{ $article->present()->category }}</span>
                    <span class="text-secondary-light d-flex align-items-center mt-2 mt-sm-0 mr-3">
                        <img src="{{ asset('images/icons/calendar.svg') }}" class="svg--sm mr-2" alt="Calendario">
                        {{ $article->present()->published_at }}
                    </span>
                    <span class="text-secondary-light mt-2 mt-sm-0"><i class="fa fa-user-circle text-primary pr-2" aria-hidden="true"></i>{{ $article->present()->author }}</span>
                </div>
                <img src="{{ $article->present()->single_image }}" class="article--image-responsive image-single img-fluid my-3">
                <div class="single single--content magazine__single-content">
                    {!! $article->present()->body !!}
                </div>
                <!-- Related -->
                <div class="carousel-related">
                    <hr>
                    <h3>Relacionado</h3>
                    <!--Show 8 items max-->
                    <div class="slider">
                        @forelse($related as $key => $article)
                            @include('news.partials.small-article', ['article' => $article])
                        @empty
                        @endforelse
                    </div>
                </div>
                <!-- Suggestions -->
                <div class="carousel-suggestion mt-3">
                    <h3>Recomendado</h3>
                    <!--Show 8 items max-->
                    <div class="slider">
                        @forelse($recommended as $key => $article)
                            @include('news.partials.small-article', ['article' => $article])
                        @empty
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
