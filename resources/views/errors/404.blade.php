@extends('layouts.error', ['code' => 404])

@section('content')

    <div class="text-center my-md-4">
        <img src="{{ asset('images/errors/404.svg') }}" class="img-fluid mb-4" alt="Error 404">
        <h3 class="text-warning font-weight-bold">Hubo un error, por favor inténtelo de nuevo más tarde.</h3>
        <a href="{{ url('/') }}" class="btn btn-primary btn-lg">Ir al inicio</a>
    </div>

@endsection
