@extends('layouts.app')

@section('content')

    <div class="container">
        <div class="row mt-4 pb-0 pb-md-3 justify-content-lg-center">
            <div class="col-12">
                <div class="contest__container">
                    <div class="row">
                        <div class="col-md-7">
                            <span class="text-capitalize {{ $contest->present()->category_id == 1 ? 'tag-primary' : 'tag-secondary' }}">{{ $contest->category }}</span>
                            <h3 class="my-3">{{ $contest->present()->title }}</h3>
                            <img src="{{ $contest->present()->single_image }}" class="tickets--image image-single img-fluid" alt="{{ $contest->present()->title }}">
                            <h5 class="text-secondary mt-3">Descripción de la trivia</h5>
                            <p class="mb-3 h-auto">{!! $contest->present()->content !!}</p>
                            @unless($contest->questions->isEmpty())
                                @can('answer', $contest)
                                    <h5 class="text-secondary mt-3">Contesta la trivia correctamente y conviértete en uno de los ganadores</h5>
                                    @include('contests.partials.questions', ['contest' => $contest])
                                @endcan
                            @endunless
                        </div>
                        <div class="col-md-5 mt-4 mt-md-0">
                            @if(auth()->user()->hasAnsweredContest($contest))
                                <div class="alert fade show p-0 mb-4" role="alert">
                                    <div class="row align-items-center">
                                        <div class="col-12 d-none d-flex justify-content-md-center align-items-md-start">
                                            <div class="d-flex align-items-center bg-info-light text-center w-100 py-2">
                                                <img src="/images/icons/ticket.svg" class="alert--image-trivia ml-3 mr-2" alt="Boleto">
                                                <p class="text-sm-small text-white pr-3 m-0">Ya has participado en esta trivia</p>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="p-3">
                                                <p class="small mb-2">Solo puedes participar una vez en cada trivia. Pero tenemos otras trivias que pueden interesarte.</p>
                                                <a href="/concursos" class="btn btn-info-light mb-2">Ver más trivias</a>
                                                <p class="small mb-0">Si tienes dudas puedes contactarnos a nuestro teléfono <a href="tel:5555406843" class="text-success">(55) 5540-6843</a> de lunes a jueves de 11:00 a 17:00 horas y viernes de 11:00 a 15:00 horas.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="contest--legals rounded">
                                <h6 class="bg-secondary text-white py-2 px-3 m-0">Términos y condiciones de la trivia</h6>
                                <div class="small p-3">
                                    {!! $contest->present()->legal !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if($recommended)
            <div class="row justify-content-lg-center">
                <div class="col-12">
                    <hr>
                </div>
            </div>
            <div class="row justify-content-lg-center">
                <div class="col-12">
                    <h3>También podría interesarte</h3>
                    <div class="contest__container">
                        <a href="{{ $recommended->present()->url }}">
                            <div class="row">
                                <div class="col-md-7">
                                    <img src="{{ $recommended->present()->single_image }}" class="tickets--image" alt="{{ $recommended->present()->title }}">
                                </div>
                                <div class="col-md-5">
                                    <div class="featured-content">
                                        <span class="text-capitalize {{ $recommended->present()->category_id == 1 ? 'tag-primary' : 'tag-secondary' }}">{{ $recommended->category }}</span>
                                        <h3 class="mt-3 mb-3 h-auto">{{ $recommended->present()->title }}</h3>
                                        <p class="text-success mb-3 h-auto">{{ $recommended->present()->excerpt }}</p>
                                        <div class="list-item--description list-item--description-date">
                                            <p class="featured-content--date text-small">Vigencia de la trivia</p>
                                            <p class="featured-content--description text-small">{{ $recommended->present()->closing_at }}</p>
                                        </div>
                                        <span class="btn btn-primary btn-lg">Saber más</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>

@endsection
