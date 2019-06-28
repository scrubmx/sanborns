@extends('layouts.error', ['code' => 500])

@section('content')

    <div class="text-center">
        <img src="{{ asset('images/errors/500.svg') }}" class="img-fluid w-lg-75 mb-4" alt="Error 500">
        <div class="w-lg-75 mx-auto">
            <h3 class="text-warning font-weight-bold">Intente actualizar esta página o no dude en contactarnos si el problema persiste.</h3>
        </div>
        <a href="{{ url('/') }}" class="btn btn-primary btn-lg">Ir al inicio</a>
    </div>

@endsection
