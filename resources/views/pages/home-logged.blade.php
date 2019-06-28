@extends('layouts.app')

@section('content')

    @if (Auth::check())
        <div class="container mt-4">
            <div class="row">
                <div class="col-12 text-center">
                    <h2 class="text-primary">¡Hola, {{ auth()->user()->name }}!</h2>
                    <p class="text-secondary text-medium mb-1">Disfruta las recompensas y beneficios exclusivos de Sanborns.</p>
                    <p class="text-secondary text-medium m-0">¡Elige los mejores!</p>
                </div>
            </div>
        </div>
    @endif

    <div class="home">
        <div class="container">
            <div class="row home-shadow">
                <div class="col-lg home__item-container--animation-3">
                    <a href="#" style="background-image: url('https://placehold.it/200x180');" class="rounded-xl home__item-container home__item-container--xs image-bg">
                        <div class="px-3">
                            <h5>Revista Digital</h5>
                        </div>
                    </a>
                </div>
                <div class="col-lg col-sm-6 home__item-container--animation-4 mt-lg-0 mt-3 mt-sm-4">
                    <a href="#" style="background-image: url('https://placehold.it/200x180');" class="rounded-xl home__item-container home__item-container--xs image-bg">
                        <div class="px-3">
                            <h5>Beneficios</h5>
                        </div>
                    </a>
                </div>
                <div class="col-lg col-sm-6 home__item-container--animation-3 mt-lg-0 mt-3 mt-sm-4">
                    <a href="#" style="background-image: url('https://placehold.it/200x180');" class="rounded-xl home__item-container home__item-container--xs image-bg">
                        <div class="px-3">
                            <h5>Boletos</h5>
                        </div>
                    </a>
                </div>
                <div class="col-lg col-sm-6 home__item-container--animation-4 mt-lg-0 mt-3 mt-sm-4">
                    <a href="#" style="background-image: url('https://placehold.it/200x180');" class="rounded-xl home__item-container home__item-container--xs image-bg">
                        <div class="px-3">
                            <h5>Experiencias</h5>
                        </div>
                    </a>
                </div>
                <div class="col-lg col-sm-6 home__item-container--animation-3 mt-lg-0 mt-3 mt-sm-4">
                    <a href="#" style="background-image: url('https://placehold.it/200x180');" class="rounded-xl home__item-container home__item-container--xs image-bg">
                        <div class="px-3">
                            <h5>Trivias</h5>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Benefits region -->
            <div class="row">
                <div class="col-12">
                    <div class="header__content flex-column flex-sm-row">
                        <p class="header__title d-inline-block text-center text-sm-left pl-xs-0">Beneficios de esta semana</p>
                        <ul class="list-unstyled list__home--links mb-0">
                            <li class="list-inline-item m-0">
                                <a href="/beneficios" class="active">Ver todos los beneficios</a>
                            </li>
                        </ul>
                    </div>
                    <div id="carousel-benefits" class="carousel slide mt-3" data-ride="carousel">
                        <ol class="carousel-indicators">
                            <li data-target="#carousel-benefits" data-slide-to="0" class="active"></li>
                            <li data-target="#carousel-benefits" data-slide-to="1"></li>
                        </ol>
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <div class="image-bg carousel--image" style="background-image: url('https://via.placeholder.com/1100x350');">
                                    <a href="#" class="carousel__container">
                                        <div class="carousel__container--text">
                                            <h1 class="carousel--title">Lorem ipsum dolor sit amet consectetur adipisicing elit.</h1>
                                            <span class="btn btn-black">Obtener</span>
                                        </div>
                                    </a>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="image-bg carousel--image" style="background-image: url('https://via.placeholder.com/1100x350');">
                                    <a href="#" class="carousel__container">
                                        <div class="carousel__container--text">
                                            <h1 class="carousel--title">Lorem ipsum dolor sit amet consectetur adipisicing elit.</h1>
                                            <span class="btn btn-black">Obtener</span>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <a class="carousel-control-prev d-none d-md-flex" href="#carousel-benefits" role="button" data-slide="prev">
                            <div class="carousel-control">
                                <img src="/images/icons/arrow.svg" class="carousel-control-left" alt="Anterior">
                            </div>
                        </a>
                        <a class="carousel-control-next d-none d-md-flex" href="#carousel-benefits" role="button" data-slide="next">
                            <div class="carousel-control">
                                <img src="/images/icons/arrow.svg" alt="Siguiente">
                            </div>
                        </a>
                    </div>
                    <div class="slider">
                        <a href="#" class="card--link">
                            <div class="image-bg image-featured" style="background-image: url('https://via.placeholder.com/262x155');">
                                <p class="tag tag-primary" data-id="1">Lorem (categoría)</p>
                            </div>
                            <div class="featured-content">
                                <h5 class="featured-content--title mt-2">Lorem ipsum dolor sit amet, consectetur adipisicing elit.</h4>
                                <p class="featured-content--date text-small"><i class="fa fa-calendar-o pr-1" aria-hidden="true"></i>Vigencia al XX de Lorem XXXX</p>
                                <span class="btn btn-primary">Obtener</span>
                            </div>
                        </a>
                        <a href="#" class="card--link">
                            <div class="image-bg image-featured" style="background-image: url('https://via.placeholder.com/262x155');">
                                <p class="tag tag-primary" data-id="1">Lorem (categoría)</p>
                            </div>
                            <div class="featured-content">
                                <h5 class="featured-content--title mt-2">Lorem ipsum dolor sit amet, consectetur adipisicing elit.</h4>
                                <p class="featured-content--date text-small"><i class="fa fa-calendar-o pr-1" aria-hidden="true"></i>Vigencia al XX de Lorem XXXX</p>
                                <span class="btn btn-primary">Obtener</span>
                            </div>
                        </a>
                        <a href="#" class="card--link">
                            <div class="image-bg image-featured" style="background-image: url('https://via.placeholder.com/262x155');">
                                <p class="tag tag-primary" data-id="1">Lorem (categoría)</p>
                            </div>
                            <div class="featured-content">
                                <h5 class="featured-content--title mt-2">Lorem ipsum dolor sit amet, consectetur adipisicing elit.</h4>
                                <p class="featured-content--date text-small"><i class="fa fa-calendar-o pr-1" aria-hidden="true"></i>Vigencia al XX de Lorem XXXX</p>
                                <span class="btn btn-primary">Obtener</span>
                            </div>
                        </a>
                        <a href="#" class="card--link">
                            <div class="image-bg image-featured" style="background-image: url('https://via.placeholder.com/262x155');">
                                <p class="tag tag-primary" data-id="1">Lorem (categoría)</p>
                            </div>
                            <div class="featured-content">
                                <h5 class="featured-content--title mt-2">Lorem ipsum dolor sit amet, consectetur adipisicing elit.</h4>
                                <p class="featured-content--date text-small"><i class="fa fa-calendar-o pr-1" aria-hidden="true"></i>Vigencia al XX de Lorem XXXX</p>
                                <span class="btn btn-primary">Obtener</span>
                            </div>
                        </a>
                        <a href="#" class="card--link">
                            <div class="image-bg image-featured" style="background-image: url('https://via.placeholder.com/262x155');">
                                <p class="tag tag-primary" data-id="1">Lorem (categoría)</p>
                            </div>
                            <div class="featured-content">
                                <h5 class="featured-content--title mt-2">Lorem ipsum dolor sit amet, consectetur adipisicing elit.</h4>
                                <p class="featured-content--date text-small"><i class="fa fa-calendar-o pr-1" aria-hidden="true"></i>Vigencia al XX de Lorem XXXX</p>
                                <span class="btn btn-primary">Obtener</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- News region -->
            <div class="row">
                <div class="col-12">
                    <div class="header__content flex-column flex-sm-row">
                        <p class="header__title d-inline-block text-center text-sm-left pl-xs-0">Últimos artículos</p>
                        <ul class="list-unstyled list__home--links mb-0">
                            <li class="list-inline-item m-0">
                                <a href="/revista" class="active">Ver todos los artículos</a>
                            </li>
                        </ul>
                    </div>
                    <div class="row mt-3">
                        <div class="col-lg-3 col-md-6 col-sm-6 pb-3">
                            <a href="#" class="card--link">
                                <div class="image-bg image-featured" style="background-image: url('https://placehold.it/262x155');">
                                    <p class="tag tag-primary">Lorem (categoría)</p>
                                </div>
                                <div class="featured-content">
                                    <p class="featured-content--date mt-2">Publicado: XX septiembre XXXX</p>
                                    <h5 class="featured-content--title">Dignissimos laboriosam repellendus ut magni ad molestias iure amet.</h5>
                                    <span class="btn btn-primary btn-sm">Leer artículo</span>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 pb-3">
                            <a href="#" class="card--link">
                                <div class="image-bg image-featured" style="background-image: url('https://placehold.it/262x155');">
                                    <p class="tag tag-primary">Lorem (categoría)</p>
                                </div>
                                <div class="featured-content">
                                    <p class="featured-content--date mt-2">Publicado: XX septiembre XXXX</p>
                                    <h5 class="featured-content--title">Dignissimos laboriosam repellendus ut magni ad molestias iure amet.</h5>
                                    <span class="btn btn-primary btn-sm">Leer artículo</span>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 pb-3">
                            <a href="#" class="card--link">
                                <div class="image-bg image-featured" style="background-image: url('https://placehold.it/262x155');">
                                    <p class="tag tag-primary">Lorem (categoría)</p>
                                </div>
                                <div class="featured-content">
                                    <p class="featured-content--date mt-2">Publicado: XX septiembre XXXX</p>
                                    <h5 class="featured-content--title">Dignissimos laboriosam repellendus ut magni ad molestias iure amet.</h5>
                                    <span class="btn btn-primary btn-sm">Leer artículo</span>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 pb-3">
                            <a href="#" class="card--link">
                                <div class="image-bg image-featured" style="background-image: url('https://placehold.it/262x155');">
                                    <p class="tag tag-primary">Lorem (categoría)</p>
                                </div>
                                <div class="featured-content">
                                    <p class="featured-content--date mt-2">Publicado: XX septiembre XXXX</p>
                                    <h5 class="featured-content--title">Dignissimos laboriosam repellendus ut magni ad molestias iure amet.</h5>
                                    <span class="btn btn-primary btn-sm">Leer artículo</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tickets region -->
            <div class="row">
                <div class="col-12">
                    <div class="header__content flex-column flex-sm-row">
                        <p class="header__title d-inline-block text-center text-sm-left pl-xs-0">Boletos exclusivos de esta semana</p>
                        <ul class="list-unstyled list__home--links mb-0">
                            <li class="list-inline-item m-0">
                                <a href="/boletos" class="active">Ver todos los boletos</a>
                            </li>
                        </ul>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12 mb-3">
                            <div class="tickets--box-container border-0">
                                <a href="http://sanborns.test/boletos/conciertos/molestiae-saepe-qui-sunt">
                                    <div class="row">
                                        <div class="col-md-7">
                                            <img src="https://placehold.it/635x400" alt="Molestiae saepe qui sunt." class="tickets--image">
                                        </div>
                                        <div class="col-md-5">
                                            <div class="featured-content">
                                                <h3 class="mt-1">Molestiae saepe qui sunt.</h3>
                                                <div class="list-item--description list-item--description-date">
                                                    <p class="featured-content--date text-small">Vigencia del boleto</p>
                                                    <p class="featured-content--description text-small">13 julio 2019</p>
                                                </div>
                                                <div class="list-item--description list-item--description-address">
                                                    <p class="featured-content--date text-small">Ubicación</p>
                                                    <p class="featured-content--description text-small">id</p>
                                                </div>
                                                <span class="btn btn-lg btn-primary">Saber más</span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contests region -->
            <div class="row">
                <div class="col-12">
                    <div class="image-bg carousel--image" style="background-image: url('https://via.placeholder.com/1100x350');">
                        <a href="#" class="carousel__container">
                            <div class="carousel__container--text">
                                <h1 class="carousel--title">Lorem ipsum dolor sit amet consectetur adipisicing elit.</h1>
                                <p class="text-white text-shadow text-md-large px-lg-5">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Quis, culpa sint</p>
                                <span class="btn btn-lg btn-primary">Ver más</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Experiences region -->
            <div class="row">
                <div class="col-12">
                    <div class="header__content flex-column flex-sm-row">
                        <p class="header__title d-inline-block text-center text-sm-left pl-xs-0">Experiencias que tenemos para ti</p>
                        <ul class="list-unstyled list__home--links mb-0">
                            <li class="list-inline-item m-0">
                                <a href="/experiencias" class="active">Ver todos las experiencias</a>
                            </li>
                        </ul>
                    </div>
                    <div class="row mt-3">
                        <div class="col-lg-5 col-xl-7">
                            <img src="https://via.placeholder.com/635x415" alt="Imagen del beneficio" class="image-benefit image-experience-show img-fluid">
                        </div>
                        <div class="col-lg-7 col-xl-5 mt-3 mt-lg-0">
                            <h3 class="mt-1">Lorem ipsum, dolor sit amet consectetur adipisicing elit.</h3>
                            <p class="text-excerpt">Lorem ipsum dolor sit amet consectetur adipisicing elit. Itaque saepe ut beatae facere inventore culpa assumenda, nemo eius obcaecati neque atque sit commodi explicabo voluptates praesentium minus voluptatibus sapiente pariatur?</p>
                            <div class="list-item--description list-item--description-date">
                                <p class="featured-content--date text-small">Vigencia de la experiencia</p>
                                <p class="featured-content--description text-small">XX de Lorem XXXX</p>
                            </div>
                            <div class="list-item--description list-item--description-address">
                                <p class="featured-content--date text-small">Dirección</p>
                                <p class="featured-content--description text-small">Lorem Ipsum</p>
                            </div>
                            <div class="d-none d-lg-block">
                                <button class="btn btn-lg btn-primary">Saber más</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
