@extends('layouts.app')

@section('content')
<div class="container pt-5">
    <div class="row justify-content-lg-center">
        <div class="col-lg-10">
            <div class="card bg-white shadow mb-3">
                <div class="row no-gutters">
                    <div class="col-sm-5 d-none d-sm-block">
                        <img class="card-img-left" src="/images/login.png" alt="Sanborns Ingresar">
                    </div>
                    <div class="col-sm-7">
                        <div class="card-body px-3 px-md-5 py-3">
                            <h5 class="card-title text-primary font-weight-bold">Ingresar</h5>
                            <form action="{{ route('login') }}" method="POST" role="form">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <div class="form-group">
                                    <label for="login__email">Correo electrónico</label>
                                    <input type="email" id="login__email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" maxlength="191" autocomplete="email" required autofocus>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="login__password">Contraseña</label>
                                    <password-toggle>
                                        <input type="password" id="login__password" name="password" class="form-control @error('password') is-invalid @enderror" maxlength="191" autocomplete="current-password" required>
                                    </password-toggle>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="custom-control custom-switch mr-sm-2 my-3">
                                    <input type="checkbox" id="login__remember" name="remember" class="custom-control-input" {{ old('remember') ? 'checked' : '' }}>
                                    <label for="login__remember" class="custom-control-label">Mantener mi sesión abierta</label>
                                </div>
                                <button type="submit" id="login__submit" class="btn btn-block btn-primary">Ingresar</button>
                            </form>
                            <div class="text-center my-3">
                                <a href="{{ route('password.request') }}">{{ __('Forgot Your Password?') }}</a>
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
