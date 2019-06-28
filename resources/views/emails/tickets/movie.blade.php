@extends('layouts.email')

@section('content')

    <div style="padding: 0 5%; text-align: center;">
        <h3 style="color: #00667D;">¡Hola, <span>{{ $user->name }}</span>!</h3>
        <p style="color: #00667D; font-size: 14px; margin: 0 0 15px;">Adjuntamos tu boleto de cine gratis en sala tradicional. Deberás presentarlo directamente en taquilla.</p>
        <img src="{{ asset('images/email/movie-ticket.png') }}" style="height: auto; margin: 0 auto 20px; width: 40%;" alt="Imagen promoción">
    </div>

@endsection
