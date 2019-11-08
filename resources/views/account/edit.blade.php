@extends('layouts.app')

@section('content')
<div class="container pt-5">
    <div class="row">
        <div class="col-12 mb-4">
            <h3 class="border-bottom pb-4">¡Hola, {{ $user->present()->name }}, estos son tus datos!</h3>
        </div>
        <div class="col-sm-6 mb-4">
            @include('account._form_user')
        </div><!-- .col -->
        <div class="col-sm-6 mb-4">
            @include('account._form_password')
        </div><!-- .col -->
        <div class="col-12 mb-4">
            <div class="card h-100 bg-white shadow p-4">
                <h5 class="card-title">Cancelar suscripción</h5>
                <div class="card-body">
                    <p>
                        Comunícate con nosotros al Centro de atención a clientes Círculo Plus Sanborns al:
                        <a href="tel:5555406843">(55) 5540-6843</a>.<br>
                        De lunes a jueves de 11:00 a 17:00 horas y viernes de 11:00 a 15:00 horas.
                    </p>
                    <form method="POST" role="form">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <button type="submit" class="btn btn-primary">Cancelar suscripción</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
