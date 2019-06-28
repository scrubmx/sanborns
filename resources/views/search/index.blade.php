@extends('layouts.app')

@section('content')

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h3>Estos son los resultados de tu búsqueda: <span class="text-primary-light">"{{ $search }}"</span></h3>
            </div>
        </div>
        @if(count($benefits) > 0)
        <div class="row mt-3">
            <div class="col-12">
                <h4 class="pl-3">Beneficios</h4>
                <hr>
            </div>
        </div>
            <div class="row">
                @foreach($benefits as $benefit)
                    <div class="col-lg-4 col-sm-6 pb-3">
                        @include('benefits.partials.benefit', ['benefit' => $benefit, 'imageSize' => 350])
                    </div>
                @endforeach
            </div>
        @endif
        @if(count($contests) > 0)
            <div class="row">
                <div class="col-12">
                    <h4 class="pl-3">Concursos</h4>
                    <hr>
                </div>
                @foreach($contests as $contest)
                    <div class="col-12 pb-4">
                        @include('contests.partials.contest', ['contest' => $contest, 'imageSize' => 635])
                    </div>
                @endforeach
            </div>
        @endif
        @if(count($tickets) > 0)
            <div class="row">
                <div class="col-12">
                    <h4 class="pl-3">Boletos</h4>
                    <hr>
                </div>
            </div>
            <div class="row">
                @foreach($tickets as $ticket)
                    <div class="col-12 pb-3">
                        @include('tickets.partials.ticket', ['ticket' => $ticket, 'imageSize' => 635])
                    </div>
                @endforeach
            </div>
        @endif
        @if(count($experiences) > 0)
        <div class="row mt-3">
            <div class="col-12">
                <h4 class="pl-3">Experiencias</h4>
                <hr>
            </div>
        </div>
            <div class="row">
                @foreach($experiences as $experience)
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
                @endforeach
            </div>
        @endif
        @if(count($articles) > 0)
            <div class="row ">
                <div class="col-12">
                    <h4 class="pl-3">Revista</h4>
                    <hr>
                    <div class="row">
                        @foreach($articles as $article)
                            <div class="col-lg-4 col-sm-6 pb-3">
                                @include('news.partials.small-article', ['article' => $article])
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>

@endsection
