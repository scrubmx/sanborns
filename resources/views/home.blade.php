@extends('layouts.app')

@section('content')
<main class="container home pt-5">

    <section class="home-featured">
        <div class="card shadow bg-dark text-white">
            <img class="card-img" src="https://circuloplussanborns.imgix.net/featured_image/2019/08/1094/Home-3.jpg?w=540&h=450&fit=crop&crop=faces" alt="Card image">
            <div class="card-img-overlay d-flex flex-column justify-content-end">
                <h2 class="card-title font-weight-bold mb-2">Siempre a tiempo con estilo</h2>
                <p class="card-text mb-2">10% de descuento adicional a miembros Círculo Plus Sanborns todos los lunes.</p>
            </div>
        </div><!-- .card -->
    </section><!-- .home-featured -->

    <section class="home-featured-aside">
        <div class="card shadow bg-dark text-white">
            <img class="card-img" src="https://circuloplussanborns.imgix.net/small_image/2019/08/890/auario-inbursa.jpg?w=255&h=210&fit=crop&crop=faces" alt="Card image">
            <div class="card-img-overlay d-flex flex-column justify-content-end">
                <h4 class="card-title font-weight-bold">Siempre a tiempo con estilo</h4>
                <p class="card-text">10% de descuento adicional a miembros Círculo Plus Sanborns todos los lunes.</p>
            </div>
        </div><!-- .card -->

        <div class="card shadow bg-dark text-white">
            <img class="card-img" src="https://circuloplussanborns.imgix.net/small_image/2019/08/893/cinepolis.jpg?w=255&h=210&fit=crop&crop=faces" alt="Card image">
            <div class="card-img-overlay d-flex flex-column justify-content-end">
                <h4 class="card-title font-weight-bold">Siempre a tiempo con estilo</h4>
                <p class="card-text">10% de descuento adicional a miembros Círculo Plus Sanborns todos los lunes.</p>
            </div>
        </div><!-- .card -->

        <div class="card shadow bg-dark text-white">
            <img class="card-img" src="https://circuloplussanborns.imgix.net/small_image/2019/09/1446/Estrella-de-Puebla-.jpg?w=255&h=210&fit=crop&crop=faces" alt="Card image">
            <div class="card-img-overlay d-flex flex-column justify-content-end">
                <h4 class="card-title font-weight-bold">Siempre a tiempo con estilo</h4>
                <p class="card-text">10% de descuento adicional a miembros Círculo Plus Sanborns todos los lunes.</p>
            </div>
        </div><!-- .card -->

        <div class="card shadow bg-dark text-white">
            <img class="card-img" src="https://circuloplussanborns.imgix.net/small_image/2019/06/275/simpson.png?w=255&h=210&fit=crop&crop=faces" alt="Card image">
            <div class="card-img-overlay d-flex flex-column justify-content-end">
                <h4 class="card-title font-weight-bold">Siempre a tiempo con estilo</h4>
                <p class="card-text">10% de descuento adicional a miembros Círculo Plus Sanborns todos los lunes.</p>
            </div>
        </div><!-- .card -->
    </section><!-- .home-featured-aside -->

    <section class="home-banner">
        <div class="card shadow h-100 text-white">
            <div class="card-img-overlay d-flex align-items-center">
                <div class="row no-gutters">
                    <div class="col-4 d-flex align-items-center">
                        <img src="/images/card.png" class="card-img" alt="Tarjeta Sanborns">
                    </div>
                    <div class="col-8 ">
                        <div class="card-body text-white d-flex flex-column align-items-start justify-content-center ml-3">
                            <h5 class="card-title">¿Quieres saber más del crédito Sanborns?</h5>
                            <dl>
                                <dt>Sin cargos</dt>
                                <dd>Sin cargos por apertura, anualidad y tarjetas adicionales</dd>
                                <dt class="font-weight-bold mb-1">20% de descuento <sup>*</sup></dt>
                                <dd>Sanborns en Puntos Premier</dd>
                            </dl>
                            <a href="{{ route('leads.create') }}" class="btn btn-light">Saber más</a>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- .card -->
    </section><!-- .home-banner -->

    <section class="home-info">
        <div class="card shadow h-100 bg-dark text-white text-center">
            <img class="card-img" src="/images/home/bg-info.png" alt="Sanborns Info">
            <div class="card-img-overlay d-flex flex-column align-items-center justify-content-center">
                <h5 class="card-title">¿Quieres ser parte de Círculo Plus Sanborns?</h5>
                <p class="card-text">Escríbenos estos datos y nosotros te contactaremos para informarte los pasos a seguir.</p>
                <form action="" method="POST" class="d-flex" role="form">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <div class="mr-3">
                        <label class="sr-only" for="info__name">Nombre</label>
                        <input type="text" class="form-control border-0" id="info__name" name="name" maxlength="191" placeholder="Nombre" required>
                    </div>
                    <div class="mr-3">
                        <label class="sr-only" for="info_email">Correo electrónico</label>
                        <input type="email" class="form-control border-0" id="info_email" name="email" maxlength="191" placeholder="Correo" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Enviar</button>
                </form>
            </div>
        </div><!-- .card -->
    </section><!-- .home-info -->

</main><!-- .grid-container -->
@endsection
