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
                                <form action="{{ route('password.email') }}" method="POST">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <h5 class="text-primary-light mb-2">¿Olvidaste tu contraseña?</h5>
                                    <p class="text-medium text-secondary">Escribe tu correo electrónico y te enviaremos un mensaje que te dirá cómo recuperarla</p>
                                    <div class="form-group py-3">
                                        <label for="email" class="custom-label">Correo electrónico</label>
                                        <div class="login-form--icons position-relative">
                                            <i class="fa fa-envelope-o" aria-hidden="true"></i>
                                            <input type="email" class="custom-input" id="email" name="email" value="{{ old('email') }}" placeholder="Escribe tu correo electrónico" required autofocus>
                                            @error('email')
                                                <div class="help-block text-primary small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary" data-loading-text="Un momento por favor...">Restablecer contraseña</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
