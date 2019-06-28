@extends('layouts.app')

@section('content')

    <div class="home">
        <div class="container home-shadow">
            <div class="row">
                @if($cover = $covers->shift())
                    <div class="col-lg-6">
                        <a href="{{ $cover->present()->url }}" style="background-image: url('{{ $cover->present()->featured_image }}');" class="rounded-xl home__item-container home__item-container--lg image-bg">
                            <div class="px-3 px-sm-4">
                                <h3>{!! $cover->present()->title !!}</h3>
                                <p>{!! $cover->present()->excerpt !!}</p>
                            </div>
                        </a>
                    </div>
                @endif
                <div class="col-lg-6 home__item-container--animation-1">
                    <div class="row">
                        @foreach($covers->take(2) as $cover)
                            <div class="col-sm-6">
                                <a href="{{ $cover->present()->url }}" style="background-image: url('{{ $cover->present()->small_image }}');" class="rounded-xl home__item-container home__item-container--sm image-bg">
                                    <div class="px-3">
                                        <h3>{!! $cover->present()->title !!}</h3>
                                        <p>{!! $cover->present()->excerpt !!}</p>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                    <div class="row mt-0 mt-sm-4">
                        @foreach($covers->slice(2) as $cover)
                            <div class="col-sm-6">
                                <a href="{{ $cover->present()->url }}" style="background-image: url('{{ $cover->present()->small_image }}');" class="rounded-xl home__item-container home__item-container--sm image-bg">
                                    <div class="px-3">
                                        <h3>{!! $cover->present()->title !!}</h3>
                                        <p>{!! $cover->present()->excerpt !!}</p>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="row home__item-container--animation-2 mt-0 mt-sm-4">
                <div class="col-12 mb-4">
                    <div style="background: url('/images/home-contact.png') center 20% / cover no-repeat;" class="rounded-xl home__item-container home__item-container--md image-bg image--form-bg">
                        <div class="row justify-content-center">
                            <div class="col-xg-7 col-gt-8 col-xl-9">
                                <div class="home__item-user px-3 px-sm-4">
                                    <h2>¿Quieres ser parte de Círculo Plus Sanborns?</h2>
                                    <p class="mb-3">Escríbenos estos datos y nosotros te contactaremos para informarte los pasos a seguir.</p>
                                    <form action="{{ route('newsletter.store') }}" method="POST">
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
