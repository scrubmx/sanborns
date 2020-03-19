@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <h3 class="mb-4">Preguntas frecuentes</h3>

            <h5 class="text-primary">¿Cómo cancelo mi cuenta?</h5>
            <p>Inicia sesión en Circulo Plus Sanborns, una vez que ingreses a tu cuenta encontrarás la sección de cancelación y ahí deberás hacer clic en el botón "Cancelar membresía". En un breve plazo recibirás un correo electrónico que te notificará que tu suscripción ha sido cancelada.</p>

            <h5 class="text-primary">¿En qué momento comienza mi membresía?</h5>
            <p>En el momento en que recibas el correo electrónico de bienvenida con tus datos de acceso.</p>

            <h5 class="text-primary">¿Qué hago si olvidé mi contraseña?</h5>
            <p>Para cambiar tu contraseña sigue los siguientes pasos:</p>
            <ol class="ml-3">
                <li>Visita la página de <a href="{{ route('login') }}" class="text-break">www.circuloplussanborns.com/ingresar</a></li>
                <li>Haz clic en "¿Olvidaste tu contraseña?"</li>
                <li>Ingresa tu correo electrónico y presiona "Restablecer"</li>
                <li>Te llegará un correo electrónico a la dirección de que registraste con un link que te permitirá restablecer tu contraseña</li>
                <li>Sigue las instrucciones para cambiar la contraseña</li>
                <li>Guarda los cambios</li>
            </ol>

            <h5 class="text-primary">¿Cómo puedo modificar mis datos?</h5>
            <p>Para modificar tu información sigue los siguientes pasos:</p>
            <ol class="ml-3">
                <li>Visita la página de <a href="{{ route('home') }}" class="text-break">www.circuloplussanborns.com</a></li>
                <li>Haz clic en "Iniciar sesión"</li>
                <li>Haz clic en "Ingresar"</li>
                <li>Haz clic en "Ir a mi cuenta"</li>
                <li>Modifica tus datos</li>
                <li>Guarda los cambios</li>
            </ol>

            <h5 class="text-primary">¿Cómo puedo canjear mis beneficios Plus en Sanborns?</h5>
            <p>Deberás presentar tu beneficio digital o impreso directamente en una sucursal Sanborns. Puedes cambiar tus beneficios Plus los días especificados en los Términos y condiciones de cada uno. Puedes cambiar tus beneficios Plus cuantas veces desees en cualquier tienda o sucursal a nivel nacional.</p>

            <h5 class="text-primary">¿Cómo puedo canjear mis beneficios tradicionales?</h5>
            <p>Deberás presentar tu beneficio digital o impreso directamente en las sucursales descritas en los Términos y condiciones de cada uno. Sólo puedes canjear un beneficio por mes y está sujeto a Términos y condiciones de cada uno.</p>
        </div>
    </div>
</div>
@endsection
