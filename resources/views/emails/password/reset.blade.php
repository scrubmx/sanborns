@extends('layouts.email')

@section('content')

    <div style="padding: 0 5%; text-align: center;">
        <h3 style="color: #00667D;">¡Hola, <span>lorem ipsum</span>!</h3>
        <h4 style="color: #00667D; font-weight: normal; margin: 0 0 20px;">Recientemente solicitaste restablecer la contraseña de tu cuenta de <span style="font-weight: bold;">Círculo Plus Sanborns</span></h4>
        <div style="color: #9E9E9E; margin: auto; padding: 20px 0;">
            <a href="{{ route('password.reset', compact('token')) }}" class="container--button" style="background-color: #ED2534; border-radius: 25px; color: #FFFFFF; font-weight: bold; text-align: center; text-decoration: none;">Restaurar contraseña</a>
        </div>
        <p style="color: #9E9E9E; font-size: 14px; margin-bottom: 20px;">Si ignoras este mensaje, tu contraseña no será modificada. Si no solicitaste restablecer tu contraseña, puedes comunicarte con nosotros.</p>
    </div>

@endsection
