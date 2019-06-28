@extends('layouts.email')

@section('content')

    <div style="padding: 0 5%; text-align: center;">
        <h3 style="color: #00667D;">¡Muchas gracias por contactarnos!</h3>
        <p style="color: #9E9E9E; font-size: 14px; margin: 0 0 15px;">Pronto te tendremos respuesta de cómo poder pertenecer a nuestro Círculo Plus Sanborns.</p>
        <img src="{{ asset('images/email/contact.png') }}" style="height: auto; margin: 0 auto 20px; width: 80%;" alt="Imagen promoción">
    </div>

@endsection
