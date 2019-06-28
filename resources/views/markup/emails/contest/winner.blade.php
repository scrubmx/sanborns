@extends('layouts.email')

@section('content')

    <div style="padding: 0 5%; text-align: center;">
        <h3 style="color: #00667D;">¡Hola, <span>lorem ipsum</span>!</h3>
        <p style="color: #9E9E9E; margin: 5px 0;">¡Felicidades!, has sido ganador de la trivia:</p>
        <h4 style="color: #EA212E; margin: 5px 0 30px;">Lorem ipsum dolor sit</h4>
        <img src="{{ asset('images/email/trivia.png') }}" style="height: auto; margin-bottom: 20px; width: 80%;" alt="Imagen promoción">
        <div style="margin-bottom: 30px; text-align: center;">
            <p style="color: #9E9E9E; font-size: 15px; margin-bottom: 5px;">Te contactaremos al número que nos proporcionaste para decirte cómo te haremos llegar tu premio.</p>
        </div>
        <div style="color: #9A9898; margin: 30px auto; padding: 20px 0;">
            <a href="#" style="background-color: #EA212E; border-radius: 25px; color: #FFFFFF; font-size:18px; font-weight: bold; padding: 15px 33%; text-align: center; text-decoration: none;">Saber más</a>
        </div>
    </div>

@endsection
