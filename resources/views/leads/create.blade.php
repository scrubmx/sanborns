@extends('layouts.app')

@section('content')
<div class="container pt-5">
    <div class="row">

        <div class="col-12">
            @include('leads._banner')
        </div><!-- .col -->

        <div class="col-12 text-center mt-5">
            <h2 class="text-primary font-weight-bold">Beneficios de la tarjeta de crédito Sanborns</h2>
            <p>Conoce los beneficios de pertenecer a crédito Sanborns</p>
        </div><!-- .col -->

        <div class="col-12">
            <div class="row align-items-start">
                <div class="col-lg-4 col-md-6 mt-3">
                    <div class="d-flex align-items-start rounded p-3">
                        <div class="bg-white rounded-circle flex-shrink-0 p-3">
                            <img src="{{ asset('images/icons/reward.svg') }}" width="50" alt="Icono beneficio">
                        </div>
                        <div class="pl-3">
                            <h6 class="mb-2">Sé parte de nuestro programa de recompensas</h6>
                            <p class="text-secondary m-0">Aprovecha beneficios por mucho más de $3,000 MXN<sup>*</sup> cada mes.</p>
                            <p class="small font-italic mt-2"><sup>*</sup>No canjeables por efectivo.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mt-3">
                    <div class="d-flex align-items-start rounded p-3">
                        <div class="bg-white rounded-circle flex-shrink-0 p-3">
                            <img src="{{ asset('images/icons/secure.svg') }}" width="50" alt="Icono beneficio">
                        </div>
                        <div class="pl-3">
                            <h6 class="mb-2">Seguros Bienestar Sanborns con Inbursa</h6>
                            <p class="text-secondary m-0">Con cargo mensual a tu tarjeta.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mt-3">
                    <div class="d-flex align-items-start rounded p-3">
                        <div class="bg-white rounded-circle flex-shrink-0 p-3">
                            <img src="{{ asset('images/icons/restore.svg') }}" width="50" alt="Icono beneficio">
                        </div>
                        <div class="pl-3">
                            <h6 class="mb-2">10% de descuento</h6>
                            <p class="text-secondary m-0">En consumos mayores a $50 MXN en restaurante, pastelería, bar y Sanborns Café.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mt-3">
                    <div class="d-flex align-items-start rounded p-3">
                        <div class="bg-white rounded-circle flex-shrink-0 p-3">
                            <img src="{{ asset('images/icons/card.svg') }}" width="50" alt="Icono beneficio">
                        </div>
                        <div class="pl-3">
                            <h6 class="mb-2">Sin cargos</h6>
                            <p class="text-secondary m-0">Sin cargos por apertura, anualidad o tarjetas adicionales.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mt-3">
                    <div class="d-flex align-items-start rounded p-3">
                        <div class="bg-white rounded-circle flex-shrink-0 p-3">
                            <img src="{{ asset('images/icons/shop.svg') }}" width="50" alt="Icono beneficio">
                        </div>
                        <div class="pl-3">
                            <h6 class="mb-2">20% de descuento</h6>
                            <p class="text-secondary m-0">En tu primer compra.<sup>*</sup></p>
                            <p class="small font-italic mt-2"><sup>*</sup>Consulta departamentos, marcas y artículos participantes en tiendas.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mt-3">
                    <div class="d-flex align-items-start rounded p-3">
                        <div class="bg-white rounded-circle flex-shrink-0 p-3">
                            <img src="{{ asset('images/icons/transfer.svg') }}" width="50" alt="Icono beneficio">
                        </div>
                        <div class="pl-3">
                            <h6 class="mb-2">Transfiere tus puntos</h6>
                            <p class="text-secondary m-0">Tus puntos Sanborns pueden ser puntos premiere.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mt-3">
                    <div class="d-flex align-items-start rounded p-3">
                        <div class="bg-white rounded-circle flex-shrink-0 p-3">
                            <img src="{{ asset('images/icons/plan.svg') }}" width="50" alt="Icono beneficio">
                        </div>
                        <div class="pl-3">
                            <h6 class="mb-2">Plan tarifario Telcel</h6>
                            <p class="text-secondary m-0">Con cargo a tu tarjeta.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mt-3">
                    <div class="d-flex align-items-start rounded p-3">
                        <div class="bg-white rounded-circle flex-shrink-0 p-3">
                            <img src="{{ asset('images/icons/discount.svg') }}" width="50" alt="Icono beneficio">
                        </div>
                        <div class="pl-3">
                            <h6 class="mb-2">Hasta 10% de descuento</h6>
                            <p class="text-secondary m-0">Adicional en tus compras en tiendas Sanborns a la cuenta revolvente.<sup>*</sup></p>
                            <p class="small font-italic mt-2"><sup>*</sup>Consulta departamentos, marcas y artículos participantes en tiendas.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- .col -->

        <div class="col-12">
            <!-- wizard -->
        </div><!-- .col -->

    </div><!-- .row -->
</div><!-- .container -->
@endsection
