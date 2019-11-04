<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta http-equiv="content-language" content="es-MX">
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="La más completa aplicación para disfrutar de grandes beneficios.">
        <title>Círculo Plus Sanborns</title>
        <link rel="icon" type="image/png" href="/images/favicon.png">
        <link href="/css/app.css" rel="stylesheet">
    </head>
    <body>
        <div id="app">
            @include('layouts._navigation')

            <main>
                @yield('content')
            </main>

            @include('layouts._footer')
        </div><!-- #app -->

        <script src="{{ asset('js/app.js') }}"></script>
    </body>
</html>
