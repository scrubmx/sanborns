@extends('layouts.app')

@section('content')

    <div class="custom-box--size">
        <div class="container mt-4 mt-md-0">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="custom-box">
                        <div class="row align-items-xl-center">
                            <div class="col-md-6 order-1 order-md-0">
                                <img src="{{ asset('images/login.png') }}" class="login--image" alt="Imagen de ingreso">
                            </div>
                            <div class="col-md-6 auth__container-box order-0 order-md-1">
                                <!--Hide this form and show message below when user saves changes-->
                                <div>
                                    <form role="form" method="POST" action="{{ route('password.update') }}">

                                        <!-- csrf token -->
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                        <!-- password reset token -->
                                        <input type="hidden" name="token" value="{{ $token }}">

                                        <h5 class="text-primary-light mb-1">Nueva contraseña</h5>
                                        <p class="text-medium text-secondary">Ingresa tu nueva contraseña</p>
                                        <div class="form-group mt-3">
                                            <label for="password" class="custom-label">Tu correo</label>
                                            <div class="login-form--icons position-relative">
                                                <i class="fa fa-envelope-o" aria-hidden="true"></i>
                                                <input type="text" class="custom-input" name="email" placeholder="Correo electrónico"required autocomplete="email" value="{{ old('email') }}">
                                            </div>
                                        </div>
                                        <div class="form-group mt-3">
                                            <label for="password" class="custom-label">Escribe tu nueva contraseña</label>
                                            <div class="login-form--icons position-relative">
                                                <i class="fa fa-key" aria-hidden="true"></i>
                                                <i class="fa fa-eye password-visible" aria-hidden="true"></i>
                                                <input type="password" class="custom-input" name="password" placeholder="Nueva contraseña">
                                            </div>
                                        </div>
                                        <div class="form-group pb-2">
                                            <label for="password_confirmation" class="custom-label">Confirma la contraseña</label>
                                            <div class="login-form--icons position-relative">
                                                <i class="fa fa-key" aria-hidden="true"></i>
                                                <i class="fa fa-eye password-visible" aria-hidden="true"></i>
                                                <input type="password" class="custom-input" name="password_confirmation" placeholder="Confirmar contraseña">
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary" data-loading-text="Un momento por favor...">Guardar contraseña</button>
                                    </form>
                                </div>
                                <!--Hidden with d-none. Show this message when user saves changes-->
                                <div class="success-message text-center d-none mt-4 mt-md-0">
                                    <div class="icon__container">
                                        <i class="fa fa-check gray-light" aria-hidden="true"></i>
                                    </div>
                                    <h5 class="text-primary-light mt-4 pt-3">Ha cambiado tu contraseña</h5>
                                    <p class="text-medium text-secondary pb-md-4 pb-3">Ahora puede seguir disfrutando de la plataforma y sus beneficios</p>
                                    <a href="{{ url('/beneficios') }}" class="btn btn-primary btn-lg">Ver beneficios</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
