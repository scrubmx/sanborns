@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-lg-3">
            @include('account._sidebar')
        </div>
        <div class="col-lg-9">
            <div class="card bg-white shadow-sm">
                <div class="card-header border-bottom px-5 py-3 text-uppercase">
                    Suscripción
                </div>
                <div class="card-body p-5">

                    @if($user->subscription)
                        <div class="row">
                            <div class="col-lg-8">
                                <p class="text-muted mb-0">
                                    Plan actual
                                    @if($user->subscription->isCanceled())
                                        <span class="badge badge-primary font-weight-normal ml-2">Cancelado</span>
                                    @endif
                                </p>
                                <h2 class="mt-2">
                                    {{ $subscription->plan->present()->name }}
                                    <small>{{ $subscription->plan->present()->amount }}</small>
                                </h2>
                                <p class="mt-3 mb-0">{{ $subscription->plan->present()->description }}</p>
                                <p class="text-muted small mt-1">Activa hasta: {{ $subscription->present()->next_payment_date }}</p>
                            </div>
                            <div class="col-lg-4">
                                @if($user->subscription->isNotCanceled())
                                <form action="{{ route('account.subscription.cancel') }}" method="POST" role="form">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <btn-confirm class="btn btn-outline-secondary btn-block">Cancelar suscripción</btn-confirm>
                                </form>
                                @endif
                            </div>
                        </div><!-- .row -->
                    @else
                        <div class="row">
                            <div class="col-md-4 d-flex align-items-center">
                                <img src="/images/card.png" alt="Tarjeta Sanborns" class="card-img">
                            </div>
                            <div class="col-md-8">
                                <div class="d-flex flex-column align-items-start justify-content-center ml-3">
                                    <h5 class="card-title">¿Quieres saber más del crédito Sanborns?</h5>
                                    <dl>
                                        <dt>Sin cargos</dt>
                                        <dd>Sin cargos por apertura, anualidad y tarjetas adicionales</dd>
                                        <dt class="font-weight-bold mb-1">20% de descuento <sup>*</sup></dt>
                                        <dd>Sanborns en Puntos Premier</dd>
                                    </dl>
                                    <a href="http://bit.ly/2om42sf" class="btn btn-primary">Saber más</a>
                                </div>
                            </div>
                        </div><!-- .row -->
                    @endif

                </div><!-- .card-body -->
            </div><!-- .card -->
        </div><!-- .col -->
    </div><!-- .row -->
</div><!-- .container -->
@endsection
