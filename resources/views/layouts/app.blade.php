<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta http-equiv="content-language" content="es-MX">
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=0">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <meta name="description" content="{{ $metadata->description ?? 'La más completa aplicación para disfrutar de grandes beneficios.' }}">

        <title>Círculo Plus Sanborns» {{ $metadata->title ?? 'Círculo Plus Sanborns' }}</title>

        <!-- facebook -->
        <meta property="og:title" content="Círculo Plus Sanborns» {{ $metadata->title ?? 'Círculo Plus Sanborns' }}">
        <meta property="og:type" content="article">
        <meta property="og:url" content="{{ request()->url() }}">
        <meta property="og:image" content="{{ $metadata->image ?? 'https://circuloplussanborns.com/images/logo.svg' }}">
        <meta property="og:description" content="{{ $metadata->description ?? 'La más completa aplicación para disfrutar de grandes beneficios.' }}">

        <!-- twitter -->
        <meta name="twitter:card" content="{{ $metadata->title ?? 'Círculo Plus Sanborns» Círculo Plus Sanborns' }}">
        <meta name="twitter:site" content="@sanborns">
        <meta name="twitter:title" content="{{ $metadata->title ?? 'Círculo Plus Sanborns» Círculo Plus Sanborns' }}">
        <meta name="twitter:description" content="{{ $metadata->description ?? 'La más completa aplicación para disfrutar de grandes beneficios.' }}">
        <meta name="twitter:creator" content="@sanborns">
        <meta name="twitter:image:src" content="{{ $metadata->image ?? 'https://circuloplussanborns.com/images/logo.svg' }}">

        <!-- google+ -->
        <meta itemprop="name" content="{{ $metadata->title ?? 'Círculo Plus Sanborns» Círculo Plus Sanborns' }}">
        <meta itemprop="description" content="{{ $metadata->description ?? 'La más completa aplicación para disfrutar de grandes beneficios.' }}">
        <meta itemprop="image" content="{{ $metadata->image ?? 'https://circuloplussanborns.com/images/logo.svg' }}">

        <!-- favicon -->
        <link rel="icon" type="image/png" href="/images/favicon.png">

        <!-- styles -->
        <link href="/css/app.css" rel="stylesheet">

        <!-- scripts -->
        @include('layouts.partials._analytics')
    </head>
    <body>
        <div id="app">

        @include('layouts.partials._navigation')

        <div class="main-container">
            @yield('content')
        </div>

        @include('layouts.partials._footer')

        </div><!-- #app -->

        <!-- Scripts -->
        @if(request()->is('registro') ? 'active' : '')
            <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
            <script type="text/javascript" src="https://openpay.s3.amazonaws.com/openpay.v1.min.js"></script>
            <script>
                window.openpayKeys = <?php echo json_encode([
                    'id' => config('services.openpay.id'),
                    'publicKey' => config('services.openpay.public'),
                    'sandbox' => config('services.openpay.sandbox')
                ]); ?>
            </script>
        @endif

        <script src="{{ asset('js/app.js') }}"></script>

        @include('layouts.partials._modals')

        @include('layouts.partials._messages')

        @include('layouts.partials._alerts')
    </body>
</html>
