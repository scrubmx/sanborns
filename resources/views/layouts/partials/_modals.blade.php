<!-- Benefit (save) modal -->
@if (auth()->check() && Session::has('benefit.saved'))
    <div class="modal fade" id="benefitSaveModal" tabindex="-1" role="dialog" aria-labelledby="benefitSaveModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <img src="{{ asset('images/logo.svg') }}" class="modal--logo" alt="Círculo Plus Sanborns">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <img src="{{ asset('images/icons/close.svg') }}" alt="Cerrar">
                    </button>
                </div>
                <div class="modal-body">
                    <h4 class="text-primary mb-2">¡Se guardó el beneficio en tu cuenta!</h4>
                    <h4>{{ session('benefit.saved')->present()->title }}</h4>
                    <img src="{{ session('benefit.saved')->present()->featured_image(300, 250) }}" class="rounded img-fluid w-75 mb-3" alt="{{ session('benefit.saved')->present()->title }}">
                    <p class="text-large text-warning">Ahora solo descarga tu beneficio e imprímelo para que puedas ir a tu sucursal más cercana y hacerlo válido, o revisa tu correo electrónico y te estará llegando el PDF del beneficio.</p>
                </div>
                <div class="modal-footer pt-0 mb-4">
                    <a href="{{ route('benefit.download', session('benefit.saved')) }}" class="btn btn-primary btn-sm btn-rounded mb-2 mb-sm-0">Descargar</a>
                    <a href="{{ route('profile.show') }}" class="btn btn-outline-primary btn-sm btn-rounded">Ir a mi cuenta</a>
                </div>
            </div>
        </div>
    </div>
@endif

<!-- Ticket (save) modal -->
<!-- Show ONLY if the ticket category is PLUS -->
@if (Session::has('tickets.saved'))
    <div class="modal fade" id="ticketSaveModal" tabindex="-1" role="dialog" aria-labelledby="ticketSaveModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <img src="{{ asset('images/logo.svg') }}" class="modal--logo" alt="Círculo Plus Sanborns">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <img src="{{ asset('images/icons/close.svg') }}" alt="Cerrar">
                    </button>
                </div>
                <form action="{{ route('tickets.store', $ticket) }}" method="POST">
                    <div class="modal-body">
                        <h4 class="text-primary mb-2">Ya tienes tus boletos para</h4>
                        <h4>{{ $ticket->present()->title }}</h4>
                        <img src="{{ $ticket->present()->single_image(500, 300) }}" class="rounded img-fluid mb-3" alt="Imagen Beneficio">
                        <div class="row justify-content-center">
                            <div class="col-md-11 col-lg-10">
                                <h5 class="text-success">Para completar tu reservación es necesario que llenes el siguiente campo</h5>
                                <p>Esto debido a que te contactaremos para darte la confirmación de las entradas</p>
                            </div>
                        </div>
                        <div class="row justify-content-center">
                            <div class="col-md-9 col-lg-6">
                                {{ csrf_field() }}
                                @if(! auth()->user()->phone)
                                    <input type="tel" class="form-control" name="phone" placeholder="Escribe tu número de celular">
                                @else
                                    <input type="tel" class="form-control" placeholder="{{ auth()->user()->phone }}" disabled="">
                                    <input type="hidden" name="phone" value="{{ auth()->user()->phone }}">
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-0 mb-4">
                        <button type="button" class="btn btn-outline-primary mb-2 mb-sm-0" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Reservar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

<!-- Contest modal -->
@if (Session::has('contests.saved'))
    <div class="modal fade" id="contestModal" tabindex="-1" role="dialog" aria-labelledby="contestModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content shadow">
                <div class="modal-header">
                    <img src="{{ asset('images/logo.svg') }}" class="modal--logo" alt="Círculo Plus Sanborns">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <img src="{{ asset('images/icons/close.svg') }}" alt="Cerrar">
                    </button>
                </div>
                <div class="modal-body">
                    <h5 class="text-primary">Ya estás concursando</h5>
                    <h5>Si eres ganador te contactaremos</h5>
                    <img src="{{ $contest->present()->single_image }}" class="rounded img-fluid w-75 mb-3" alt="Imagen Concurso">
                    <p class="text-small">Se te enviará un correo electrónico para informarte que has ganado y los pasos a seguir.</p>
                </div>
            </div>
        </div>
    </div>
@endif

<!-- Subscribe checkout -->
@if (request()->is('registro') ? 'active' : '')
    <div class="modal fade" id="subscribeChecsearchkout" tabindex="-1" role="dialog" aria-labelledby="subscribeCheckoutLabel" aria-hidden="true">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            <span class="text-xsmall d-block">Cerrar</span>
        </button>
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content shadow">
                <div class="modal-header">
                    <h5 class="modal-title text-uppercase text-center px-lg-3 px-0">Confirmación</h5>
                </div>
                <div class="modal-body">
                    <div class="px-lg-3 px-0">
                        <p class="modal--desciption">Tu suscripción a Sanborns es de:</p>
                        <p class="text-primary text-large">$ 75 MXN al mes</p>
                        <p class="modal--desciption">Empezará a partir de <strong class="text-dark">{{ Date::now()->format('d/m/Y') }}</strong> y se renovará <strong class="text-dark">{{ $nextCharge }}</strong></p>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-sm subscribe-payment-openpay-card">Pagar</button>
                            <div class="loader"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

@if( Session::has('newsletter') )
<div class="modal fade" id="newsletterModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow">
            <div class="modal-header">
                <img src="{{ asset('images/logo.svg') }}" class="modal--logo" alt="Círculo Plus Sanborns">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <img src="{{ asset('images/icons/close.svg') }}" alt="Cerrar">
                </button>
            </div>
            <div class="modal-body">
                <h5 class="text-primary">{{ Session::get('newsletter') }}</h5>
                <h5>Pronto te contactaremos para que comiences a disfrutar de todas las recompensas que Círculo Plus Sanborns tiene para ti.</h5>
                <img src="{{ asset('images/modal.png') }}" class="rounded img-fluid w-75 mb-3" alt="Imagen Beneficio">
            </div>
        </div>
    </div>
</div>
@endif

<div class="modal-search">
    <div class="container">
        <div class="row">
            <div class="col-12 modal-search-container">
                <button type="button" class="close">×</button>
                <form action="#">
                    <i class="fa fa-search text-primary"></i>
                    <input type="text" name="search" class="form--search" placeholder="Buscar">
                    <button type="submit" class="d-none"></button>
                </form>
                <p class="mb-0 mt-3">Presiona enter para buscar o ESC para salir</p>
            </div>
        </div>
    </div>
</div>
