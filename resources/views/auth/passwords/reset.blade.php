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
                            <form action="{{ route('password.update') }}" method="POST" role="form">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="hidden" name="token" value="{{ $token }}">
                                <div class="form-group">
                                    <label for="email">Correo electrónico</label>
                                    <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ $email ?? old('email') }}" maxlength="191" autocomplete="email" required autofocus>
                                    @error('email')
                                        <div class="invalid-feedback" role="alert">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="password">Contraseña</label>
                                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" maxlength="191" autocomplete="new-password" required>
                                    @error('password')
                                        <div class="invalid-feedback" role="alert">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="password_confirmation">Confirmar contraseña</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" maxlength="191" autocomplete="new-password" required>
                                </div>
                                <button type="submit" id="login__submit" class="btn btn-block btn-primary">Restablecer contraseña</button>
                            </form>

                            <div class="text-center my-3">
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
