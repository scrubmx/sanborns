@extends('layouts.app')

@section('content')

    <div class="custom-box--size">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="text-center my-4">
                        <img src="{{ asset('images/errors/503.svg') }}" class="img-fluid w-sm-50" alt="Error 503">
                        <h2 class="text-primary-dark">Servicio no disponible</h2>
                        <h4 class="font-weight-bold">Este error es temporal, trabajamos para solucionarlo.</h4>
                        <a href="{{ url('/') }}" class="btn btn-primary btn-lg">Ir al inicio</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
