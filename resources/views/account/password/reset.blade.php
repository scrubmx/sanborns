@extends('layouts.app')

@section('content')

    <div class="bg-white box-shadow-bottom">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="header__content">
                        <p class="header__title text-secondary">Restablecer Contraseña</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row box-space mb-5">
            <div class="col-12 col-lg-10">
                <div class="pl-lg-3">
                    <p class="text-gray">Las contraseñas fuertes incluyen números, letras y signos de puntuación.</p>
                    <hr>
                    <form action="{{ route('password.post.reset') }}" method="POST">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="password">Nueva Contraseña</label>
                                    <input type="password" class="form-control" id="password" name="password">
                                </div><!-- .form-group -->
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="confirmation">Confirmar Contraseña</label>
                                    <input type="password" class="form-control" id="confirmation" name="password_confirmation">
                                </div><!-- .form-group -->
                            </div>
                        </div>
                        <hr>
                        <button class="btn btn-primary">Restablecer contraseña</button>
                    </form>
                </div>
            </div>
        </div><!-- .row -->
    </div><!-- .container -->

@endsection
