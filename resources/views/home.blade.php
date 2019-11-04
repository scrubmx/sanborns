@extends('layouts.app')

@section('content')

    <div class="home">
        <div class="container home-shadow">
            <div class="row">
                <div class="col-12">
                    <h1>...</h1>
                </div>
            </div><!-- .row -->
            <div class="row home__item-container--animation-2 mt-0 mt-sm-4">
                <div class="col-12 mb-4">
                    <div style="background: url('/images/home-contact.png') center 20% / cover no-repeat;" class="rounded-xl home__item-container home__item-container--md image-bg image--form-bg">
                        <div class="row justify-content-center">
                            <div class="col-xg-7 col-gt-8 col-xl-9">
                                <div class="home__item-user px-3 px-sm-4">
                                    <h2>¿Quieres ser parte de Círculo Plus Sanborns?</h2>
                                    <p class="mb-3">Escríbenos estos datos y nosotros te contactaremos para informarte los pasos a seguir.</p>
                                    <form action="#" method="POST">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <div class="form-row home__newsletter-container">
                                            <div class="col">
                                                <input type="text" name="name" id="name" class="form-control text-small" placeholder="Nombre">
                                            </div>
                                            <div class="col mt-2 mt-sm-0">
                                                <input type="email" name="email" id="email" class="form-control text-small" placeholder="Correo">
                                            </div>
                                            <div class="col mt-2 mt-sm-0">
                                                <input type="submit" class="btn btn-primary btn-rounded btn-block" value="Enviar">
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="rounded-xl home__item-container home__item-container--md bg-texture">
                        <div class="row justify-content-center">
                            <div class="col-xg-7 col-gt-8 col-xl-9">
                                <div class="home__item-user px-3 px-sm-4">
                                    <h2>¿Quieres saber más del crédito Sanborns?</h2>
                                    <p class="mb-3">¿Estás interesado en adquirir los beneficios únicos sin cargos por apertura, anualidad y tarjetas adicionales?</p>
                                    <div class="text-center">
                                        <button class="btn btn-primary-dark btn-rounded disabled">Próximamente</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
