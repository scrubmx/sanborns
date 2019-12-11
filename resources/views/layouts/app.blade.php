<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta http-equiv="content-language" content="es-MX">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="La más completa aplicación para disfrutar de grandes beneficios.">
        <title>Círculo Plus Sanborns &raquo; </title>
        <link rel="icon" type="image/png" href="/images/favicon.png">
        <link href="{{ mix('/css/app.css') }}" rel="stylesheet">
    </head>
    <body>
        <div id="app">
            @include('layouts._navbar')

            <main>
                @yield('content')
            </main>

            @include('layouts._footer')
        </div><!-- #app -->

        <script src="{{ mix('/js/manifest.js') }}"></script>
        <script src="{{ mix('/js/vendor.js') }}"></script>
        <script src="{{ mix('/js/app.js') }}"></script>

        <!-- Scripts to force the view of social media in the single views -->
        <script async src="//www.instagram.com/embed.js"></script>
        <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>

        @include('layouts._alert')
    </body>
</html>
