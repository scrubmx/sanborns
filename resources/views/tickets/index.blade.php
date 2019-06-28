@extends('layouts.app')

@section('content')

    <div class="container box-space">
        <div class="row">
            <div class="col-12">
                <div class="image-bg carousel--image" style="background-image: url('/images/movie/background.png');">
                    <div class="carousel__container movie__content">
                        <div class="carousel__container--text">
                            <img src="/images/movie/brand.svg" class="image__movie--brand" alt="Imagen de marca">
                            <div>
                                @if (auth()->check())
                                    @if ($movieTicket)
                                        @if (auth()->user()->canRedeemMovieTicket())
                                            <h2 class="carousel--title">Hola {{ auth()->user()->name }}, tienes un boleto gratis para sala tradicional.</h2>
                                            <form action="{{ route('movie.tickets.store', $movieTicket->id) }}" method="POST">
                                                    {{ csrf_field() }}
                                                    <button class="btn btn-primary btn-lg">Solicitar</button>
                                            </form>
                                        @else
                                            <div>
                                                <h2 class="carousel--title">Hola {{ auth()->user()->name }}, ya has ocupado esta recompensa.</h2>
                                                <p class="text-white text-shadow m-0">Solo puedes ocupar este boleto una vez al mes.</p>
                                            </div>
                                        @endif
                                    @else
                                        @if (! auth()->user()->canRedeemMovieTicket())
                                            <div>
                                                <h2 class="carousel--title">Hola {{ auth()->user()->name }}, ya has ocupado esta recompensa.</h2>
                                                <p class="text-white text-shadow m-0">Solo puedes ocupar este boleto una vez al mes.</p>
                                            </div>
                                        @else
                                            <div class="d-sm-flex align-items-center">
                                                <div>
                                                    <img src="/images/movie/soldout.svg" class="image__movie--soldout" alt="Imagen agotado">
                                                </div>
                                                <h2 class="carousel--title m-0">Hola {{ auth()->user()->name }}, por el momento no tenemos boletos disponibles. Regresa pronto y disfruta los accesos a los mejores eventos.</h2>
                                            </div>
                                        @endif
                                    @endif
                                @else
                                    <h2 class="carousel--title">Hola Usuario de Círculo Plus Sanborns, tienes un boleto gratis para sala tradicional.</h2>
                                    <a href="/ingresar" class="btn btn-primary btn-lg">Solicitar</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container box-space">
        <div class="row">
            @forelse ($tickets as $ticket)
                <div class="col-12 mb-3">
                    <div class="tickets--box-container">
                        @include('tickets.partials.ticket', ['ticket' => $ticket, 'imageSize' => 850])
                    </div>
                </div>
            @empty
                <div class="col-12">
                    @include('pages.partials.section-empty', ['section' => 'boletos'])
                </div><!-- .col-12 -->
            @endforelse
        </div>
    </div>

@endsection
