@extends('layouts.error', ['code' => 403])

@section('content')

    <div class="row align-items-center">
        <div class="col-lg-7 mb-4 mb-lg-0">
            <img src="{{ asset('images/errors/403.svg') }}" class="img-fluid" alt="Error 403">
        </div>
        <div class="col-lg-5 pl-lg-4 pl-xl-5 text-center text-lg-left">
            <h3 class="text-warning font-weight-bold"><span class="text-primary">Has intentado acceder a un recurso</span>,  pero el servidor en el cual se encuentra este recurso no permite este método de solicitud</h3>
            <a href="{{ url('/') }}" class="btn btn-primary btn-lg">Ir al inicio</a>
        </div>
    </div>

@endsection
