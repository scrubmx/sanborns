@extends('layouts.app')

@section('content')

    <div class="custom-box--size">
        <div class="container mt-4 mt-md-0">
            <div class="row justify-content-center">
                <div class="col-md-12 col-lg-10">
                    <div class="custom-box">
                        <div class="row">
                            <div class="col-md-6 order-1 order-md-0">
                                <img src="{{ asset('images/login.png') }}" class="login--image" alt="Sanborns login">
                            </div>
                            <div class="col-md-6 auth__container-box d-flex align-items-center order-0 order-md-1">
                                <form action="{{ route('login') }}" method="POST" >
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">

                                    <h5 class="text-primary-light mb-2">¡Hola!</h5>
                                    <p class="text-medium text-secondary">Para disfrutar de nuestras recompensas ingresa los siguientes campos.</p>
                                    <div class="form-group">
                                        <label class="custom-label">Correo electrónico</label>
                                        <div class="login-form--icons position-relative">
                                            <i class="fa fa-envelope-o" aria-hidden="true"></i>
                                            <input type="email" class="custom-input" name="email" value="{{ old('email') }}" placeholder="Escribe tu correo electrónico" tabindex="1" required autofocus>
                                            @error('email')
                                                <span class="help-block text-primary small">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="password" class="custom-label">Contraseña</label>
                                        <div class="login-form--icons position-relative">
                                            <i class="fa fa-key" aria-hidden="true"></i>
                                            <i class="fa fa-eye password-visible" aria-hidden="true"></i>
                                            <input id="password" type="password" class="custom-input " name="password" placeholder="Escribe tu contraseña" tabindex="2" required>
                                            @error('password')
                                                <span class="help-block small text-primary">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-lg mt-2 mb-3" tabindex="3" data-loading-text="Un momento por favor...">Ingresar</button>
                                    <div class="d-lg-flex d-sm-flex d-md-block justify-content-between align-items-baseline">
                                        <div class="form-group mb-0">
                                            <div class="custom-checkbox">
                                                <label class="custom-label">
                                                    <input type="checkbox" name="remember" tabindex="4">
                                                    <span class="custom-control-indicator"></span> Recordar contraseña
                                                </label>
                                            </div>
                                        </div>
                                        <a href="{{ route('password.request') }}" class="text-pointer text-small font-weight-bold text-info" tabindex="-1">
                                            ¿Olvidaste tu contraseña?
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
