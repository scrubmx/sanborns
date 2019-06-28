@extends('layouts.email')

@section('content')

    <div style="padding: 0 5%; text-align: center;">
        <h3 style="color: #00667D;">¡Hola, <span>lorem ipsum</span>!</h3>
        <p style="color: #9E9E9E; font-size: 18px; margin: 0 0 5px;">Estamos emocionados por tenerte en Círculo Plus Sanborns.</p>
        <p style="color: #9E9E9E; font-size: 15px;">Tienes un mes gratis para disfrutar de hasta <strong style="color: #EA212E;">3,000 MXN en beneficios</strong> especialmente pensados para ti.</p>
        <p style="color: #EA212E; font-weight: bold;">¡Comencemos!</p>
        <p style="color: #9E9E9E; font-size: 15px;">No importa dónde estés, ¡disfruta este gran beneficio exclusivo!</p>
        <div>
            <img src="{{ asset('images/email/invite.png') }}" style="height: auto; width: 80%; margin: 20px auto;" alt="Imagen promoción">
        </div>
    </div>

@endsection
