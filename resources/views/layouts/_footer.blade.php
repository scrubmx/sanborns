<footer class="footer">
    <div class="container">
        <div class="footer__container--shadow">
            <div class="row align-items-center text-center text-lg-left">
                <div class="col-lg-3 footer--logo">
                    <a href="/">
                        <img src="/images/logo.svg" class="footer--logo-image mb-2 mb-lg-0" alt="Círculo Plus Sanborns">
                    </a>
                </div>
                <div class="col-lg-9">
                    <ul class="footer__list list-unstyled text-small m-0">
                        <li><a href="{{ route('pages.terms') }}">Términos y condiciones</a><span class="d-none d-lg-inline"> | </span></li>
                        <li><a href="{{ route('pages.privacy') }}">Avisos de privacidad</a><span class="d-none d-lg-inline"> | </span></li>
                        <li><a href="{{ route('pages.faq') }}">Preguntas frecuentes</a><span class="d-none d-lg-inline"> | </span></li>
                        <li class="text-secondary-light">{{ now()->format('Y') }} © Círculo Plus Sanborns</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>
