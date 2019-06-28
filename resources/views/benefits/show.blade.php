@extends('layouts.app')

@section('content')

    <div class="container">
        @can('download', $benefit)
            <div class="alert box-space fade show p-0" role="alert">
                <div class="row align-items-center">
                    <div class="col-lg-4 d-none d-flex justify-content-md-center align-items-md-start">
                        <div class="d-flex justify-content-center flex-column bg-info-light text-center w-100 py-3 py-md-4">
                            <img src="/images/icons/gift.svg" class="alert--image mb-2" alt="Beneficio">
                            <p class="text-sm-small text-white m-0">Ya has ocupado este beneficio</p>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-8 col-sm-6">
                        <div class="p-3 p-sm-0 pl-sm-3 pl-lg-0 py-sm-3 py-lg-0">
                            <p class="small mb-3">Solo puedes descargar este beneficio una vez al mes. Y recuerda que tenemos otros que pueden interesarte.</p>
                            <p class="small mb-0">Si tienes dudas puedes contactarte a nuestro teléfono <a href="tel:5555406843" class="text-success">(55) 5540-6843</a> de lunes a jueves de 11:00 a 17:00 horas y viernes de 11:00 a 15:00 horas.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 text-center">
                        <a href="/beneficios" class="btn btn-info-light mb-3 mb-sm-0">Ver más beneficios</a>
                    </div>
                </div>
            </div>
        @endcan

        <div class="row box-space">
            <div class="col-lg-6">
                <img src="{{ $benefit->present()->featured_image(540, 370) }}" class="image-benefit img-fluid" alt="{{ $benefit->present()->title }}">
            </div>
            <div class="col-lg-6 mt-3 mt-lg-0">
                <span class="{{ $category->id == 1 ? 'tag-primary' : 'tag-secondary' }}">{{ $category->name }}</span>
                <h2 class="mt-3">{{ $benefit->present()->title }}</h2>
                <div class="list-item--description list-item--description-date">
                    <p class="featured-content--date mb-2">Vigencia: {{ $benefit->present()->valid_to }}</p>
                </div>
                <div class="d-flex align-items-baseline">
                    <i class="fa fa-external-link text-primary mr-2" aria-hidden="true"></i>
                    <p class="featured-content--date ml-1">Sitio web: {!! $benefit->present()->web !!}</p>
                </div>
                <p class="text-excerpt">{!! $benefit->present()->excerpt !!}</p>
                <div class="d-none d-lg-block mt-3">
                @guest
                    <p><a href="{{ route('session.show') }}" class="btn btn-primary">
                        Obtener ahora
                    </a></p>
                @elsecan('redeem', $benefit)
                    <form action="{{ route('benefit.store', $benefit) }}" method="POST">
                        {{ csrf_field() }}
                        <button class="btn btn-primary">Obtener ahora</button>
                    </form>
                @endif
                </div>
            </div>
        </div>
        <div class="row box-space">
            <div class="col-12">
                <div class="nav-tablist">
                    <nav>
                        <div class="nav" id="nav-tab" role="tablist">
                            <a class="nav-item nav-link active" data-toggle="tab" href="#benefits-description" role="tab" aria-selected="true">Descripción de beneficio</a>
                            <a class="nav-item nav-link" data-toggle="tab" href="#benefits-profile" role="tab" aria-selected="false">Especificaciones</a>
                            <a class="nav-item nav-link" data-toggle="tab" href="#benefits-terms" role="tab" aria-selected="false">Términos y condiciones</a>
                        </div>
                    </nav>
                    <div class="tab-content single">
                        <div class="tab-pane fade show active" id="benefits-description" role="tabpanel">
                            {!! $benefit->present()->content !!}
                        </div>
                        <div class="tab-pane fade" id="benefits-profile" role="tabpanel">
                            {!! $benefit->present()->description !!}
                        </div>
                        <div class="tab-pane fade" id="benefits-terms" role="tabpanel">
                            {!! $benefit->present()->legal !!}
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                @guest
                    <p><a href="{{ route('session.show') }}" class="btn btn-primary">
                        Obtener ahora
                    </a></p>
                @elsecan('redeem', $benefit)
                    <form action="{{ route('benefit.store', $benefit) }}" method="POST">
                        {{ csrf_field() }}
                        <button class="btn btn-primary">Obtener ahora</button>
                    </form>
                @endif
                </div>
            </div>
        </div>
        @if ($related->count())
            <div class="row">
                <div class="col-12">
                    <hr>
                    <h2>También podría interesarte</h2>
                    <div class="slider">
                        @foreach ($related as $benefit)
                            <a href="{{ $benefit->present()->url }}" class="card--link">
                                <div class="image-bg image-featured" style="background-image: url('{{ $benefit->present()->single_image }}');">
                                    <p class="tag {{ $benefit->category_id == 1 ? 'tag-primary' : 'tag-secondary' }}">{{ $benefit->present()->category }}</p>
                                </div>
                                <div class="featured-content">
                                    <h5 class="featured-content--title mt-2">{{ $benefit->present()->title }}</h4>
                                    <p class="featured-content--date d-flex align-items-center text-small">
                                        <img src="{{ asset('images/icons/calendar.svg') }}" class="svg svg--sm text-secondary mr-1" alt="Calendario">
                                        Vigencia: {{ $benefit->present()->valid_to }}
                                    </p>
                                    <span class="btn btn-primary">Obtener</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>

@endsection
