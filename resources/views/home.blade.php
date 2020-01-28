@extends('layouts.app')

@section('content')
<div class="container home pt-5">

    <section class="home-featured">
        <div class="card shadow bg-dark text-white h-100">
            <img class="card-img h-100" src="https://via.placeholder.com/540x450" alt="Card image">
            <div class="card-img-overlay d-flex flex-column justify-content-center justify-content-md-end">
                <h2 class="card-title font-weight-bold mb-2">Siempre a tiempo con estilo</h2>
                <p class="card-text mb-2">10% de descuento adicional a miembros Círculo Plus Sanborns todos los lunes.</p>
                <a href="#" class="btn btn-primary stretched-link mx-auto">Seguir leyendo</a>
            </div>
        </div><!-- .card -->
    </section><!-- .home-featured -->

    <section class="home-featured-aside">
        <div class="card shadow bg-dark text-white">
            <img class="card-img h-100" src="https://via.placeholder.com/255x210" alt="Card image">
            <div class="card-img-overlay d-flex flex-column justify-content-center justify-content-md-end">
                <h4 class="card-title font-weight-bold">Acuario Inbursa</h4>
                <p class="card-text">El más grande de toda Latinoamérica</p>
                <a href="#" class="btn btn-primary stretched-link mx-auto">Seguir leyendo</a>
            </div>
        </div><!-- .card -->

        <div class="card shadow bg-dark text-white">
            <img class="card-img h-100" src="https://via.placeholder.com/255x210" alt="Card image">
            <div class="card-img-overlay d-flex flex-column justify-content-center justify-content-md-end">
                <h4 class="card-title font-weight-bold">Cine gratis</h4>
                <p class="card-text">Un boleto completamente gratis en Cinépolis sala tradicional</p>
                <a href="#" class="btn btn-primary stretched-link mx-auto">Seguir leyendo</a>
            </div>
        </div><!-- .card -->

        <div class="card shadow bg-dark text-white">
            <img class="card-img h-100" src="https://via.placeholder.com/255x210" alt="Card image">
            <div class="card-img-overlay d-flex flex-column justify-content-center justify-content-md-end">
                <h4 class="card-title font-weight-bold">Estrella de Puebla</h4>
                <p class="card-text">La rueda de observación más grande de Puebla</p>
                <a href="#" class="btn btn-primary stretched-link mx-auto">Seguir leyendo</a>
            </div>
        </div><!-- .card -->

        <div class="card shadow bg-dark text-white">
            <img class="card-img h-100" src="https://via.placeholder.com/255x210" alt="Card image">
            <div class="card-img-overlay d-flex flex-column justify-content-center justify-content-md-end">
                <h4 class="card-title font-weight-bold">FIL GDL 2019</h4>
                <p class="card-text">El evento anual más importante de su tipo en el mundo de habla hispana</p>
                <a href="#" class="btn btn-primary stretched-link mx-auto">Seguir leyendo</a>
            </div>
        </div><!-- .card -->
    </section><!-- .home-featured-aside -->

    <section class="home-banner">
        <div class="card shadow h-100 text-white">
            <div class="card-img-overlay d-md-flex align-items-md-center">
                <div class="row no-gutters">
                    <div class="col-sm-5 col-md-4 d-flex align-items-center">
                        <img src="/images/card.png" class="card-img" alt="Tarjeta Sanborns">
                    </div>
                    <div class="col-sm-7 col-md-8 ">
                        <div class="card-body text-white d-flex flex-column align-items-start justify-content-center ml-3">
                            <h5 class="card-title">¿Quieres saber más del crédito Sanborns?</h5>
                            <p class="m-0">Gana beneficios únicos, sin cargos por apertura ni anualidades y con la posibilidad de solicitar tarjetas adicionales.</p>
                            <dl class="card-text">
                                <dt class="mt-2">20% de descuento en tu primera compra.</dt>
                                <dt class="mt-2">Hasta 10% de descuento adicional en tiendas Sanborns a la cuenta revolvente.</dt>
                            </dl>
                            <a href="{{ route('leads.create') }}" class="btn btn-light mt-2">Saber más</a>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- .card -->
    </section><!-- .home-banner -->

    <section class="home-info">
        <div class="card shadow h-100 bg-dark text-white text-center">
            <img class="card-img h-100" src="/images/home/bg-info.png" alt="Sanborns Info">
            <div class="card-img-overlay d-flex flex-column align-items-center justify-content-center">
                <h5 class="card-title">¿Quieres ser parte de Círculo Plus Sanborns?</h5>
                <p class="card-text">Escríbenos estos datos y nosotros te contactaremos para informarte los pasos a seguir</p>
                <form action="" method="POST" class="d-sm-flex" role="form">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <div class="mb-3 mb-sm-0 mr-sm-3">
                        <label class="sr-only" for="info__name">Nombre</label>
                        <input type="text" class="form-control border-0" id="info__name" name="name" maxlength="191" placeholder="Nombre" required>
                    </div>
                    <div class="mb-3 mb-sm-0 mr-sm-3">
                        <label class="sr-only" for="info_email">Correo electrónico</label>
                        <input type="email" class="form-control border-0" id="info_email" name="email" maxlength="191" placeholder="Correo" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Enviar</button>
                </form>
            </div>
        </div><!-- .card -->
    </section><!-- .home-info -->

</div><!-- .grid-container -->
@endsection
