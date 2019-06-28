@extends('layouts.app')

@section('content')

    <div class="container">
        <div class="row mb-3 mt-2">
            <div class="col-12">
                <div class="header__content">
                    <h4 class="mb-2">¡Hola, {{ auth()->user()->name }}, estos son tus datos!</h4>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6">
                @include('account.partials.membership')
            </div>
            <div class="col-lg-6 mt-4 mt-lg-0">
                @include('account.partials.reset-password')
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <hr>
                <h5 class="text-secondary mt-3">{{ auth()->user()->hasBeenCancelled() ? 'Cuenta cancelada' : 'Desactivar cuenta' }}</h5>
                <p class="text-secondary mb-1">Comunícate con nosotros al Centro de atención a clientes Círculo Plus Sanborns al: <a href="tel:5555406843" class="text-primary">(55) 5540-6843</a>.</p>
                <p class="text-secondary mb-1">De lunes a jueves de 11:00 a 17:00 horas y viernes de 11:00 a 15:00 horas.</p>
                <p class="text-secondary">¡Con gusto te ayudaremos!</p>
                @unless(auth()->user()->hasBeenCancelled())
                    <form action="{{ route('subscription.cancel.store') }}" method="POST">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <button type="submit" class="btn btn-primary btn-lg mt-2">Cancelar suscripción</button>
                    </form>
                @endif
            </div>
        </div>
        <div class="row">
            <div class="col-12 account__benefits">
                <hr>
                @include('account.partials.records')
            </div>
        </div>
    </div>

@endsection
