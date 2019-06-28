@extends('layouts.app')

@section('content')

    @if ($featured->count())
        <div class="container box-space">
            <div class="row">
                <div class="col-12">
                    <div id="carousel-experiences" class="carousel slide" data-ride="carousel">
                        <ol class="carousel-indicators">
                            @if ($featured->count() > 1)
                                @foreach ($featured as $experience)
                                    <li data-target="#carousel-experiences" data-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}"></li>
                                @endforeach
                            @endif
                        </ol>
                        <div class="carousel-inner">
                            @foreach ($featured as $experience)
                                <div class="carousel-item{{ $loop->first ? ' active' : '' }}">
                                    <div class="image-bg carousel--image" style="background-image: url('{{ $experience->present()->carousel_image }}');">
                                        <a href="{{ $experience->present()->url }}" class="carousel__container">
                                            <div class="carousel__container--text">
                                                <h1 class="carousel--title">{{ $experience->present()->title }}</h1>
                                                <span class="btn btn-black">Saber más</span>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @if ($featured->count() > 1)
                            <a class="carousel-control-prev d-none d-md-flex" href="#carousel-experiences" role="button" data-slide="prev">
                                <div class="carousel-control">
                                    <img src="/images/icons/arrow.svg" class="carousel-control-left" alt="Anterior">
                                </div>
                            </a>
                            <a class="carousel-control-next d-none d-md-flex" href="#carousel-experiences" role="button" data-slide="next">
                                <div class="carousel-control">
                                    <img src="/images/icons/arrow.svg" alt="Siguiente">
                                </div>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($experiences->count())
        <!-- Categories -->
        <div class="container">
            <div class="row justify-content-lg-center">
                <div class="col-12">
                    <div class="header__content">
                        <p class="header__title mr-4 d-inline-block">Experiencias</p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="container box-space">
        <div class="row">
            @forelse ($experiences as $experience)
                <div class="col-sm-6 col-lg-3 mb-3">
                    <a href="{{ $experience->present()->url }}" class="card--link">
                        <div class="image-bg image-featured" style="background-image: url('{{ $experience->present()->featured_image }}');">
                        </div>
                        <div class="featured-content">
                            <h5 class="featured-content--title my-2">{{ $experience->present()->title }}</h5>
                            <p class="featured-content--subtitle">{!! $experience->present()->excerpt !!}</p>
                            <p class="featured-content--date d-flex align-items-center">
                                <img src="{{ asset('images/icons/calendar.svg') }}" class="svg--sm mr-1" alt="Calendario">
                                Vigencia: {{ $experience->present()->valid_to }}
                            </p>
                            <p class="featured-content--date d-flex align-items-center">
                                <img src="{{ asset('images/icons/near-me.svg') }}" class="svg--xs mr-2" alt="Lugar">
                                {{ $experience->present()->city }}
                            </p>
                            <span class="btn btn-primary">Saber más</span>
                        </div>
                    </a>
                </div>
            @empty
                @unless ($featured->count())
                    <div class="col-12">
                        @include('pages.partials.section-empty', ['section' => 'experiencias'])
                    </div><!-- .col-12 -->
                @endif
            @endforelse
        </div>
        <div class="row">
            <div class="col-12">
                {{ $experiences->links() }}
            </div>
        </div>
    </div>

@endsection
