<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="content-language" content="es-MX">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="La más completa aplicación para disfrutar de grandes beneficios.">
    <title>Círculo Plus Sanborns &raquo; {{ $sumary ?? 'Server Error' }}</title>
    <link rel="icon" type="image/png" href="/images/favicon.png">
    <link href="/css/app.css" rel="stylesheet">
</head>
<body>
    <div id="app">
        @include('layouts._navbar')

        <main>
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        @yield('content')
                        <div class="text-center">
                            <a href="/" class="btn btn-primary">Ir al inicio</a>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        @include('layouts._footer')
    </div><!-- #app -->
</body>
</html>
