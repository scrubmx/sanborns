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
                            <h5 class="card-title text-primary font-weight-bold">Establecer contraseña</h5>
                            <ul class="text-muted font-weight-lighter">
                                <li>Debe contener al menos 8 caracteres</li>
                                <li>Puede contener letras, números y símbolos</li>
                            </ul>
                            <form action="{{ route('password.store') }}" method="POST" role="form">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <div class="form-group">
                                    <label for="password">Nueva Contraseña</label>
                                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" maxlength="191" autocomplete="new-password" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="password_confirmation">Confirmar contraseña</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" maxlength="191" autocomplete="new-password" required>
                                </div>
                                <button type="submit" id="submit" class="btn btn-block btn-primary">Establecer contraseña</button>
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
