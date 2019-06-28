@extends('layouts.email')

@section('content')

    <div style="padding: 0 5%; text-align: center;">
        <h3 style="color: #00667D;">¡Hola, <span>{{ $user->name }}</span>!</h3>
        <p style="color: #9E9E9E; margin: 0 0 25px;">Fuiste seleccionado por <strong>Crédito Sanborns</strong> para formar parte de <strong>Círculo Plus Sanborns</strong>, el club de recompensas exclusivo para tarjetahabientes Sanborns que <strong style="color: #EA212E;">hoy te ofrece acceso gratuito.</strong></p>
        <img src="{{ asset('images/email/welcome-benefit.png') }}" class="welcome-benefit-image--desktop" style="height: auto; margin-bottom: 0; width: 100%;" alt="Imagen beneficio">
        <img src="{{ asset('images/email/welcome-benefit-mobile.png') }}" class="welcome-benefit-image--mobile" style="height: auto; margin-bottom: 0; width: 100%;" alt="Imagen beneficio">
        <div style="text-align: center;">
            <p style="color: #9E9E9E; font-size: 15px; margin: 5px;">Inicia sesión para disfrutar tu recompensa exclusiva:</p>
            <p style="color: #EA212E; font-weight: bold; margin-bottom: 5px;">Usuario: <span style="color: #9E9E9E;">{{ $user-> name }}</span></p>
            <p style="color: #EA212E; font-weight: bold; margin: 0 0 20px;">Contraseña: <span style="color: #9E9E9E;">{{ $user-> provisional_password }}</span></p>
        </div>
        <div style="color: #9A9898; margin: auto; padding: 20px 0; width: 100%;">
            <a href="{{ route('login.auto', ['email' => $user->email, 'token' => $user->autoLogin->token]) }}" style="background-color: #EA212E; border-radius: 25px; color: #FFFFFF; font-size: 18px; font-weight: bold; padding: 15px 33%; text-align: center; text-decoration: none;">Empezar</a>
        </div>
        <div style="margin-bottom: 30px;">
            <p style="color: #9E9E9E; font-size: 14px; padding: 15px 0; text-align: center;">La contraseña proporcionada es temporal<br>Una vez inicies sesión podrás cambiarla.</p>
            <p style="color: #EA212E; font-weight: bold; margin: 0 0 10px; text-align: center;">¿Por qué estoy recibiendo este email?</p>
            <p style="color: #9E9E9E; font-size: 14px; margin: 0;">En <strong>Sanborns</strong> te hemos seleccionado para ser parte de este nuevo club de beneficios exclusivos para usuarios de la tarjeta <strong>Crédito Sanborns</strong>. Porque queremos consentirte con la más extensa y variada gama de beneficios exclusivos en las mejores marcas. ¡No dejes pasar esta oportunidad!</p>
        </div>
    </div>

@endsection
