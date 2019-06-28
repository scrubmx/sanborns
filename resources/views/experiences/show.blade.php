@extends('layouts.app')

@section('content')

    <div class="container">

        @if(optional(auth()->user())->hasExperience($experience))
            <div class="alert box-space fade show p-0" role="alert">
                <div class="row align-items-center">
                    <div class="col-lg-4 d-none d-flex justify-content-md-center align-items-md-start">
                        <div class="d-flex justify-content-center flex-column bg-info-light text-center w-100 py-3 py-md-4">
                            <img src="/images/icons/ticket.svg" class="alert--image mb-2" alt="Boleto">
                            <p class="text-sm-small text-white m-0">Ya has guardado esta experiencia</p>
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-4 col-md-7 col-sm-6">
                        <div class="p-3 p-sm-0 pl-sm-3 pl-lg-0 py-sm-3 py-lg-0">
                            <p class="small mb-3">Solo puedes descargar una experiencia por mes. Pero tenemos otras experiencias que pueden interesarte.</p>
                            <p class="small mb-0">Si tienes dudas puedes contactarnos a nuestro teléfono <a href="tel:5555406843" class="text-success">(55) 5540-6843</a> de lunes a jueves de 11:00 hrs a las 17:00 hrs y viernes de 11:00 a 15:00 hrs.</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-5 col-sm-6 text-center">
                        <a href="{{ route('experience.index') }}" class="btn btn-info-light mb-3 mb-sm-0">Ver más experiencias</a>
                    </div>
                </div>
            </div>
        @elseif(optional(auth()->user())->hasExperienceCooldown())
            <div class="alert box-space fade show p-0" role="alert">
                <div class="row align-items-center">
                    <div class="col-lg-4 d-none d-flex justify-content-md-center align-items-md-start">
                        <div class="d-flex justify-content-center flex-column bg-info-light text-center w-100 py-3 py-md-4">
                            <img src="/images/icons/ticket.svg" class="alert--image mb-2" alt="Boleto">
                            <p class="text-sm-small text-white m-0">Ya has guardado una experiencia este mes</p>
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-4 col-md-7 col-sm-6">
                        <div class="p-3 p-sm-0 pl-sm-3 pl-lg-0 py-sm-3 py-lg-0">
                            <p class="small mb-3">Solo puedes descargar una experiencia por mes. Pero tenemos otras experiencias que pueden interesarte.</p>
                            <p class="small mb-0">Si tienes dudas puedes contactarte a nuestro teléfono <a href="tel:55000000" class="text-success">55 00 00 00</a> de lunes a jueves de 11:00 hrs a las 17:00 hrs y viernes de 11:00 a 15:00 hrs.</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-5 col-sm-6 text-center">
                        <a href="{{ route('experience.index') }}" class="btn btn-info-light mb-3 mb-sm-0">Ver más experiencias</a>
                    </div>
                </div>
            </div>
        @elseif($experience->isOutOfStock())
            <div class="alert box-space fade show p-0" role="alert">
                <div class="row align-items-center">
                    <div class="col-lg-4 d-none d-flex justify-content-md-center align-items-md-start">
                        <div class="d-flex justify-content-center flex-column bg-info-light text-center w-100 py-3 py-md-4">
                            <img src="/images/icons/soldout.svg" class="alert--image mb-2" alt="Boleto">
                            <p class="text-sm-small text-white px-3 m-0">Lo sentimos, por el momento nuestra experiencia se han agotado</p>
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-4 col-md-7 col-sm-6">
                        <div class="p-3 p-sm-0 pl-sm-3 pl-lg-0 py-sm-3 py-lg-0">
                            <p class="small mb-3">Pronto tendremos más experiencias como ésta. Pero recuerda que tenemos otras experiencias increíbles que pueden interesarte.</p>
                            <p class="small mb-0">Si tienes dudas puedes contactarnos a nuestro teléfono <a href="tel:5555406843" class="text-success">(55) 5540-6843</a> de lunes a jueves de 11:00 hrs a las 17:00 hrs y viernes de 11:00 a 15:00 hrs.</p>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-5 col-sm-6 text-center">
                        <a href="{{ route('experience.index') }}" class="btn btn-info-light mb-3 mb-sm-0">Ver más experiencias</a>
                    </div>
                </div>
            </div>
        @endif

        <div class="row box-space">
            <div class="col-lg-5 col-xl-7">
                <img src="{{ $experience->present()->featured_image(635, 415) }}" class="image-benefit image-experience-show img-fluid" alt="{{ $experience->present()->title }}">
            </div>
            <div class="col-lg-7 col-xl-5 mt-3 mt-lg-0">
                <h3 class="mt-1">{{ $experience->present()->title }}</h3>
                <p class="text-excerpt">{!! $experience->present()->excerpt !!}</p>
                <div class="list-item--description list-item--description-date">
                    <p class="featured-content--date text-small">Vigencia de la experiencia</p>
                    <p class="featured-content--description text-small">{{ $experience->present()->valid_to }}</p>
                </div>
                <div class="list-item--description list-item--description-address">
                    <p class="featured-content--date text-small">Dirección</p>
                    <p class="featured-content--description text-small">{{ $experience->present()->city }}</p>
                    <p class="featured-content--description text-small">{{ $experience->present()->venue }}</p>
                </div>
                <div class="d-none d-lg-block">
                    @guest
                        <a href="{{ route('session.show') }}" class="btn btn-lg btn-primary">Guardar ahora</a>
                    @else
                        @can('add', $experience)
                            <form action="{{ route('experience.store', $experience) }}" method="POST">
                                {{ csrf_field() }}
                                <button type="submit" class="btn btn-primary">Guardar</button>
                            </form>
                        @elsecan('download', $experience)
                            <a href="{{ route('experience.download', $experience) }}" class="btn btn-lg btn-primary">Descargar ahora</a>
                        @endcan
                    @endguest
                </div>
            </div>
        </div>
        <div class="row box-space">
            <div class="col-12">
                <div class="nav-tablist mb-3">
                    <nav>
                        <div class="nav" role="tablist">
                            <a class="nav-item nav-link active" data-toggle="tab" href="#experience--description" role="tab" aria-selected="true">Descripción de la experiencia</a>
                            <a class="nav-item nav-link" data-toggle="tab" href="#experience--legals" role="tab" aria-selected="false">Términos y condiciones</a>
                        </div>
                    </nav>
                    <div class="tab-content single">
                        <div class="tab-pane fade show active" id="experience--description" role="tabpanel">
                            {!! $experience->present()->content !!}
                        </div>
                        <div class="tab-pane fade" id="experience--legals" role="tabpanel">
                            {!! $experience->present()->legal !!}
                        </div>
                    </div>
                </div>
                @guest
                    <a href="{{ route('session.show') }}" class="btn btn-lg btn-primary">Guardar ahora</a>
                @else
                    @can('add', $experience)
                        <form action="{{ route('experience.store', $experience) }}" method="POST">
                            {{ csrf_field() }}
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </form>
                    @elsecan('download', $experience)
                        <a href="{{ route('experience.download', $experience) }}" class="btn btn-lg btn-primary">Descargar ahora</a>
                    @endcan
                @endguest
            </div>
        </div>
        @if($related->count())
            <div class="row">
                <div class="col-12">
                    <hr>
                    <h2>También podría interesarte</h2>
                    <div class="slider">
                        @foreach($related as $experience)
                            <a href="{{ $experience->present()->url }}" class="card--link">
                                <div class="image-bg image-featured" style="background-image: url('{{ $experience->present()->single_image }}');">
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
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>

@endsection
