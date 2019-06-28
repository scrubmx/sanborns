@extends('layouts.app')

@section('content')

    <div class="container">
        @can('download', $ticket)
            <div class="alert box-space fade show p-0" role="alert">
                <div class="row align-items-center">
                    <div class="col-lg-4 d-none d-flex justify-content-md-center align-items-md-start">
                        <div class="d-flex justify-content-center flex-column bg-info-light text-center w-100 py-3 py-md-4">
                            <img src="/images/icons/ticket.svg" class="alert--image mb-2" alt="Boleto">
                            <p class="text-sm-small text-white m-0">Ya has ocupado este boleto</p>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-8 col-sm-6">
                        <div class="p-3 p-sm-0 pl-sm-3 pl-lg-0 py-sm-3 py-lg-0">
                            <p class="small mb-3">Solo puedes descargar 1 boleto por mes. Pero tenemos otras recompensas que podrían interesarte.</p>
                            <p class="small mb-0">Si tienes dudas puedes contactarnos a nuestro teléfono <a href="tel:5555406843" class="text-success">(55) 5540-6843</a> de lunes a jueves de 11:00 hrs a las 17:00 hrs y viernes de 11:00 a 15:00 hrs.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 text-center">
                        <a href="{{ url('/boletos') }}" class="btn btn-info-light mb-3 mb-sm-0">Ver más boletos</a>
                    </div>
                </div>
            </div>
        @elseif(optional(auth()->user())->hasTicketCooldown())
            <div class="alert box-space fade show p-0" role="alert">
                <div class="row align-items-center">
                    <div class="col-lg-4 d-none d-flex justify-content-md-center align-items-md-start">
                        <div class="d-flex justify-content-center flex-column bg-info-light text-center w-100 py-3 py-md-4">
                            <img src="/images/icons/ticket.svg" class="alert--image mb-2" alt="Boleto">
                            <p class="text-sm-small text-white m-0">Ya has ocupado un boleto</p>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-8 col-sm-6">
                        <div class="p-3 p-sm-0 pl-sm-3 pl-lg-0 py-sm-3 py-lg-0">
                            <p class="small mb-3">Solo puedes descargar 1 boleto por mes. Pero tenemos otros boletos que pueden interesarte.</p>
                            <p class="small mb-0">Si tienes dudas puedes contactarte a nuestro teléfono <a href="tel:5555406843" class="text-success">(55) 5540-6843</a> de lunes a jueves de 11:00 hrs a las 17:00 hrs y viernes de 11:00 a 15:00 hrs.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 text-center">
                        <a href="/boletos" class="btn btn-info-light mb-3 mb-sm-0">Ver más boletos</a>
                    </div>
                </div>
            </div>
        @elseif(! $availableFolio)
            <!--Show when ticket is sold out-->
            <div class="alert box-space fade show p-0" role="alert">
                <div class="row align-items-center">
                    <div class="col-lg-4 d-none d-flex justify-content-md-center align-items-md-start">
                        <div class="d-flex justify-content-center flex-column bg-info-light text-center w-100 py-3 py-md-4">
                            <img src="/images/icons/soldout.svg" class="alert--image mb-2" alt="Boleto">
                            <p class="text-sm-small text-white px-3 m-0">Lo sentimos, por el momento nuestros boletos se han agotado</p>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-8 col-sm-6">
                        <div class="p-3 p-sm-0 pl-sm-3 pl-lg-0 py-sm-3 py-lg-0">
                            <p class="small mb-3">Pronto tendremos más boletos. Pero recuerda que tenemos otros boletos que pueden interesarte.</p>
                            <p class="small mb-0">Si tienes dudas puedes contactarte a nuestro teléfono <a href="tel:5555406843" class="text-success">(55) 5540-6843</a> de lunes a jueves de 11:00 hrs a las 17:00 hrs y viernes de 11:00 a 15:00 hrs.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6 text-center">
                        <a href="/boletos" class="btn btn-info-light mb-3 mb-sm-0">Ver más boletos</a>
                    </div>
                </div>
            </div>
        @endif

        <div class="row box-space">
            <div class="col-md-7">
                <img src="{{ $ticket->present()->single_image(635, 400) }}" class="tickets--image image-single img-fluid" alt="{{ $ticket->present()->title }}">
            </div>
            <div class="col-md-5 mt-3 mt-md-0">
                <h3 class="mt-1">{{ $ticket->present()->title }}</h3>
                <div class="list-item--description list-item--description-date">
                    <p class="featured-content--date text-small">Vigencia del boleto</p>
                    <p class="featured-content--description text-small">{{ $ticket->present()->valid_to_date }}</p>
                </div>
                <div class="list-item--description list-item--description-address">
                    <p class="featured-content--date text-small">Ubicación</p>
                    <p class="featured-content--description text-small">{{ $ticket->present()->venue }}</p>
                </div>
                <div class="d-none d-lg-block">
                    @can('download', $ticket)
                        <a href="{{ route('ticket.download', $ticket) }}" class="btn btn-lg btn-primary">Descargar ahora</a>
                    @elsecan('redeem', $ticket)
                        <form action="{{ route('tickets.show.modal') }}">
                            <button class="btn btn-lg btn-primary">Reservar ahora</button>
                        </form>
                    @elseif(! $availableFolio)
                        <button class="btn btn-success" disabled>Agotado</button>
                    @endif
                </div>
            </div>
        </div>
        <div class="row box-space">
            <div class="col-12">
                <div class="nav-tablist">
                    <nav>
                        <div class="nav" role="tablist">
                            <a class="nav-item nav-link active" data-toggle="tab" href="#ticket--description" role="tab" aria-selected="true">Descripción del boleto</a>
                            <a class="nav-item nav-link" data-toggle="tab" href="#ticket--legals" role="tab" aria-selected="false">Términos y condiciones</a>
                        </div>
                    </nav>
                    <div class="tab-content single mb-3">
                        <div class="tab-pane fade show active" id="ticket--description" role="tabpanel">
                            {!! $ticket->present()->content !!}
                        </div>
                        <div class="tab-pane fade" id="ticket--legals" role="tabpanel">
                            {!! $ticket->present()->legal !!}
                        </div>
                    </div>
                </div>
                @can('download', $ticket)
                    <a href="{{ route('ticket.download', $ticket) }}" class="btn btn-lg btn-primary">Descargar ahora</a>
                @elsecan('redeem', $ticket)
                    <form action="{{ route('tickets.show.modal') }}">
                        <button class="btn btn-lg btn-primary">Reservar ahora</button>
                    </form>
                @elseif(! $availableFolio)
                    <button class="btn btn-success" disabled>Agotado</button>
                @endif
            </div>
        </div>
        <!--Show next event-->
        @if($recommended)
            <div class="row">
                <div class="col-12">
                    <hr>
                    <h3>También podría interesarte</h3>
                    <a href="{{ $recommended->present()->url }}">
                        <div class="row">
                            <div class="col-md-7">
                                <img src="{{ $recommended->present()->featured_image }}" class="tickets--image" alt="{{ $recommended->present()->title }}">
                            </div>
                            <div class="col-md-5">
                                <div class="featured-content">
                                    <h2 class="mt-1">{{ $recommended->present()->title }}</h2>
                                    <div class="list-item--description list-item--description-date">
                                        <p class="featured-content--date text-small">Vigencia del boleto</p>
                                        <p class="featured-content--description text-small">{{ $recommended->present()->valid_to_date }}</p>
                                    </div>
                                    <div class="list-item--description list-item--description-address">
                                        <p class="featured-content--date text-small">Ubicación</p>
                                        <p class="featured-content--description text-small">{{ $recommended->present()->venue }}</p>
                                    </div>
                                    <span class="btn btn-lg btn-primary">Saber más</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        @endif
    </div>

@endsection
