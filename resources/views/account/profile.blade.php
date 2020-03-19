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
                    Mi Cuenta
                </div>
                <div class="card-body p-4 p-sm-5">
                    <div class="row">
                        <div class="col-lg-4">
                            <h5 class="text-uppercase small mb-3">Información personal</h5>
                            <p class="text-muted small">Nunca compartimos información personal de nuestros usuarios</p>
                        </div>
                        <div class="col-lg-8">
                            <form action="{{ route('account.update') }}" method="POST" role="form">
                                <input type="hidden" name="_method" value="PATCH">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <div class="form-group">
                                    <label for="user_name">Nombre</label>
                                    <input
                                        type="text"
                                        class="form-control @error('name') is-invalid @enderror"
                                        id="user_name"
                                        name="name"
                                        value="{{ $user->name }}"
                                        maxlength="191"
                                        autocomplete="name"
                                        required
                                        autofocus
                                    >
                                    @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="user_email">Correo electrónico</label>
                                    <input
                                        type="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        id="user_email"
                                        name="email"
                                        value="{{ $user->email }}"
                                        maxlength="191"
                                        autocomplete="email"
                                        required
                                    >
                                    @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="user_phone">Teléfono</label>
                                    <input
                                        type="tel"
                                        class="form-control @error('phone') is-invalid @enderror"
                                        id="user_phone"
                                        name="phone"
                                        value="{{ $user->phone }}"
                                        v-mask="'(##) ####-####'"
                                        autocomplete="phone"
                                        minlength="10"
                                        aria-describedby="user_phone_help"
                                    >
                                    <small id="user_phone_help" class="form-text text-muted">10 dígitos incluyendo lada</small>
                                    @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-outline-primary mt-2">Actualizar datos</button>
                            </form>
                        </div>
                    </div>

                    <div class="row pt-4 my-5">
                        <div class="col-lg-4">
                            <h5 class="text-uppercase small mb-3">Contraseña</h5>
                            <ul class="text-muted small pl-2 mb-3">
                                <li>Mínimo 8 caracteres</li>
                                <li>Puedes usar mayúsculas y minúsculas</li>
                                <li>Puede contener números</li>
                                <li>Puede contener símbolos</li>
                            </ul>
                        </div>
                        <div class="col-lg-8">
                            <form action="{{ route('account.password.update') }}" method="POST" role="form">
                                <input type="hidden" name="_method" value="PATCH">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <div class="form-group">
                                    <label for="new_password">Nueva Contraseña</label>
                                    <input
                                        type="password"
                                        class="form-control @error('new_password') is-invalid @enderror"
                                        id="new_password"
                                        name="new_password"
                                        minlength="8"
                                        maxlength="191"
                                        autocomplete="new-password"
                                        required
                                    >
                                    @error('new_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="new_password_confirmation">Confirmar nueva contraseña</label>
                                    <input
                                        type="password"
                                        class="form-control @error('new_password_confirmation') is-invalid @enderror"
                                        id="new_password_confirmation"
                                        name="new_password_confirmation"
                                        minlength="8"
                                        maxlength="191"
                                        autocomplete="new-password"
                                        required
                                    >
                                    @error('new_password_confirmation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="password">Contraseña actual</label>
                                    <input
                                        type="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        id="password"
                                        name="password"
                                        placeholder="contraseña actual"
                                        required
                                    >
                                    @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-outline-primary mt-2">Cambiar contraseña</button>
                            </form>
                        </div>
                    </div>
                </div><!-- .card-body -->
            </div><!-- .card -->
        </div><!-- .col -->
    </div><!-- .row -->
</div><!-- .container -->
@endsection
