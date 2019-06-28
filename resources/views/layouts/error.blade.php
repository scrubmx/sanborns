<!doctype html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta http-equiv="content-language" content="es-MX">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Círculo Plus Sanborns » {{ $code ?? 500 }}</title>

        <!-- favicon -->
        <link rel="icon" type="image/png" href="/images/favicon.png">

        <!-- styles -->
        <link href="/css/app.css" rel="stylesheet">

    </head>
    <body>

        <div id="app">

            @include('layouts.partials._navigation')

            <div class="custom-box--size">
                <div class="container">
                    <div class="row">
                        <div class="col-12">

                            @yield('content')

                        </div><!-- .col-12 col-md-9 pb-5 -->
                    </div><!-- .row -->
                </div><!-- .container -->
            </div><!-- .main-container -->

            @include('layouts.partials._footer')

        </div><!-- #app -->

        <!-- Scripts -->
        <script src="{{ asset('js/app.js') }}"></script>

        @include('layouts.partials._modals')

    </body>
</html>
