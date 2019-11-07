<!doctype html>
<html lang="es">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
        <title>Círculo Plus Sanborns</title>
        <link href="https://fonts.googleapis.com/css?family=Open+Sans" rel="stylesheet">
        <style>
            @media screen and (min-width: 768px) {
                .container {
                    padding: 0 60px 0;
                }
            } @media screen and (min-width: 768px) {
                .navbar-link {
                    margin: 0 10px 0 0;
                }
            } @media screen and (min-width: 768px) {
                .navbar--image {
					width: 160px;
                }
            } @media screen and (min-width: 768px) {
                .footer-container {
                    padding: 45px 5% 0 5%;
                }
            } @media screen and (min-width: 768px) {
                .footer-container--socials {
                    display: inline-block;
                    float: left;
                }
            } @media screen and (min-width: 768px) {
                .footer-container--links {
                    display: inline-block;
                    float: right;
                    text-align: right;
                }
            } @media screen and (min-width: 768px) {
                .container--button {
                    font-size:18px;
                    padding: 13px 18%;
                }
            } @media screen and (min-width: 768px) {
                .container__event--information {
                    display: inline-block;
                    width: 45%;
                }
            } @media screen and (min-width: 768px) {
                .welcome-benefit-image--mobile {
                    display: none;
                }
            } @media screen and (max-width: 767px) {
                .container--button {
                    font-size:16px;
                    padding: 13px 8%;
                }
            } @media screen and (max-width: 767px) {
                .container__event--information {
                    padding: 10px 0;
                    width: 100%;
                }
            } @media screen and (max-width: 767px) {
                .container {
                    padding: 0 5% 20px;
                }
            } @media screen and (max-width: 767px) {
                .navbar-link {
                    padding: 0 9px 0 0;
                }
            } @media screen and (max-width: 767px) {
                .navbar--image {
                    display: block;
				    margin: 0px auto !important;
                    width: 190px;
                }
            } @media screen and (max-width: 767px) {
                .footer-container {
                    padding: 40px 5% 0 5%;
                }
            } @media screen and (max-width: 767px) {
                .footer-container--socials {
                    display: block;
                }
            } @media screen and (max-width: 767px) {
                .footer-container--links {
                    display: block;
                }
            } @media screen and (max-width: 767px) {
                .footer--legals a {
                    display: block;
                    margin-top: 10px;
                }
            } @media screen and (max-width: 767px) {
                .footer--brand {
                    display: block;
                }
            } @media screen and (max-width: 767px) {
                .footer--separator {
                    display: none;
                }
            } @media screen and (max-width: 767px) {
                .welcome-benefit-image--desktop {
                    display: none;
                }
            }
    	</style>
    </head>
    <body style="font-family: 'Open Sans', sans-serif; background-color: #f9f9f9; margin: 0;">
        <center>
            <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse; max-width: 600px; width: 100%; background-color: #FFF;">
                <tr>
                    <td>
                    <div style="padding: 20px 0; text-align: center;">
                        <a href="{{ route('home.index') }}" style="text-decoration: none;">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo Sanborns" class="navbar--image" style="height: auto; margin: 0 30px 0 0; vertical-align: middle;">
                        </a>
                        <p class="navbar-link" style="display: inline-block; font-size: 12px;"><a href="{{ route('news.articles.index') }}" style="color: #9E9E9E; text-decoration:none;">Revista</a></p>
                        <p class="navbar-link" style="display: inline-block; font-size: 12px;"><a href="{{ route('benefits.index') }}" style="color: #9E9E9E; text-decoration:none;">Beneficios</a></p>
                        <p class="navbar-link" style="display: inline-block; font-size: 12px;"><a href="{{ route('tickets.index') }}" style="color: #9E9E9E; text-decoration:none;">Boletos</a></p>
                        <p class="navbar-link" style="display: inline-block; font-size: 12px;"><a href="{{ route('experience.index') }}" style="color: #9E9E9E; text-decoration:none;">Experiencias</a></p>
                        <p class="navbar-link" style="display: inline-block; font-size: 12px; margin-right: 0; padding-right: 0;"><a href="{{ route('trivia.index') }}" style="color: #9E9E9E; text-decoration:none;">Trivias</a></p>
                        <div style="border-bottom: 1px solid #E9E9E9; margin: 10px 5%;"></div>
                    </div>
                    </td>
                </tr>
                <tr>
                    <td>

                        @yield('content')

                    </td>
                </tr>
                <tr>
                    <td>
                        <div style="padding: 0 5%; text-align: center;">
                            <p style="color: #9E9E9E; font-size: 16px; font-weight: bolder; margin-bottom: 15px; text-align: center;">Ahora tu crédito es más que una tarjeta, es<br><span style="color: #EA212E;">Círculo Plus Sanborns</span></p>
                            <div style="color: #9A9898; margin: auto; padding: 20px 0;">
                            @isset(optional($user->autoLogin)->token)
                                <a href="{{ route('login.auto', ['email' => $user->email, 'token' => $user->autoLogin->token]) }}" class="container--button" style="border: 1px solid #EA212E; border-radius: 25px; color: #EA212E; font-weight: bold; text-align: center; text-decoration: none;">Ir al Círculo Plus Sanborns</a>
                            @endisset
                            @empty(optional($user->autoLogin)->token)
                                <a href="{{ route('home.index') }}" class="container--button" style="border: 1px solid #EA212E; border-radius: 25px; color: #EA212E; font-weight: bold; text-align: center; text-decoration: none;">Ir al Círculo Plus Sanborns</a>
                            @endempty
                            </div>
                            <p style="color: #9E9E9E; font-size: 13px; margin: 20px 0 0 0;">El costo de la suscripción a Círculo Plus Sanborns es de <strong style="color: #EA212E;">$75 MXN</strong> al mes.</p>
                            <p style="color: #9E9E9E; font-size: 13px; margin: 0;">El cargo se aplicará en tu tarjeta de crédito Sanborns una vez que haya terminado el periodo gratis de un mes.</p>
                            <p style="color: #9E9E9E; font-size: 13px; margin: 0;">Puedes desactivar tu suscripción en cualquier momento.</p>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="footer-container">
                        <div style="margin-bottom: 30px; text-align: center;">
                            <p style="color: #7B7B7B; font-weight: bold;">¿Necesitas ayuda?</p>
                            <p style="color: #9E9E9E; font-size: 13px; line-height: 1.6;">Por favor envía un correo con tu reporte a <br><a href="mailto:contacto@circuloplussanborns.com"  style="color: #9E9E9E; text-decoration: none;">contacto@circuloplussanborns.com</a></p>
                        </div>
                        <div style="border-bottom: 1px solid #E9E9E9;"></div>
                        <p class="footer--legals" style="color: #9E9E9E; font-size: 12px; text-align:center; margin: 30px 0;"><span class="footer--brand">© Círculo Plus Sanborns 2019</span><span class="footer--separator"> | </span><a href="{{ route('pages.terms') }}" style="color: #9E9E9E; display: inline-block; text-decoration: none;">Términos y condiciones</a> | <a href="{{ route('pages.privacy') }}" style="color: #9E9E9E; display: inline-block; text-decoration: none;">Avisos de privacidad</a></p>
                    </td>
                </tr>
            </table>
        </center>
    </body>
</html>
