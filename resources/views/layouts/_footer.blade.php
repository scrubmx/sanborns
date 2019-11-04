<footer class="footer">
    <div class="container">
        <div class="footer__container--shadow">
            <div class="row align-items-center text-center text-lg-left">
                <div class="col-lg-3 footer--logo">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('images/logo.svg') }}" class="footer--logo-image mb-2 mb-lg-0" alt="Logo Círculo Plus Sanborns">
                    </a>
                </div>
                <div class="col-lg-9">
                    <ul class="footer__list list-unstyled text-small m-0">
                        <li><a href="{{ url('/terminos-y-condiciones') }}">Términos y condiciones</a><span class="d-none d-lg-inline"> | </span></li>
                        <li><a href="{{ url('/aviso-de-privacidad') }}">Avisos de privacidad</a><span class="d-none d-lg-inline"> | </span></li>
                        <li><a href="{{ url('/preguntas-frecuentes') }}">Preguntas frecuentes</a><span class="d-none d-lg-inline"> | </span></li>
                        <li class="text-secondary-light">{{ date('Y') }} © Círculo Plus Sanborns</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>
