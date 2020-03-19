@extends('layouts.app')

@section('content')
<div class="container pt-5">
    <div class="row justify-content-lg-center">
        <div class="col-lg-10">
            <div class="card bg-white shadow mb-3">
                <div class="row no-gutters">
                    <div class="col-sm-5 d-none d-sm-block">
                        <img class="card-img-left" src="/images/password.jpg" alt="Sanborns Contraseña">
                    </div>
                    <div class="col-sm-7">
                        <div class="card-body px-4 px-md-5 py-3">
                            <h5 class="card-title text-primary font-weight-bold">Restablecer contraseña</h5>
                            <p class="text-muted font-weight-lighter">
                                Se enviará un enlace a tu dirección de correo electrónico para restablecer tu contraseña.
                            </p>
                            <form action="{{ route('password.email') }}" method="POST" role="form">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <div class="form-group">
                                    <label for="email">Correo electrónico</label>
                                    <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" maxlength="191" autocomplete="email" required autofocus>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-block btn-primary">Restablecer</button>
                            </form>
                            <div class="text-center my-4">
                                <a href="{{ route('login') }}">Iniciar sesión con otra cuenta</a>
                                <p class="small text-muted">
                                    Si tienes problemas para acceder con tu cuenta ponerte en contacto con nosotros.
                                    <a href="mailto:contacto@circuloplussanborns.com" tabindex="-1">contacto@circuloplussanborns.com</a>
                                </p>
                            </div>
                        </div><!-- .card-body -->
                    </div><!-- .col -->
                </div><!-- .row -->
            </div><!-- .card -->
        </div><!-- .col -->
    </div><!-- .row -->
</div><!-- .container -->
@endsection
