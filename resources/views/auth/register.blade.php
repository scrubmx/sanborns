@extends('layouts.app')

@section('content')

    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="header__content">
                    <p class="header__title">Suscribirme</p>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row box-space register__container--responsive">
            <div class="col-lg-9">
                <form id="form-subcribe-user" action="" method="POST">
                    <input type="hidden" name="token_id" id="token_id">
                    <input type="hidden" name="device_session_id" id="device_session_id">
                    <input type="hidden" id="site_url" value="{{ url('/') }}">
                    <input type="hidden" name="selectedPlanId" value="mensual">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <div class="tab-content pl-lg-3" id="register-content">
                        <div class="tab-pane fade show active" id="register-information" role="tabpanel" aria-labelledby="register-info">
                            <div class="text-secondary">
                                <p>Disfruta el mejor contenido de entretenimiento, grandes beneficios, experiencias, premios y mucho más en nuestra plataforma.</p>
                                <p>El costo por ser parte de nuestra plataforma de lealtad es de <strong class="text-primary">$ 75 MXN al mes.</strong></p>
                                <p>El cargo por ser parte será recurrente mes a mes, a partir del día que realices tu suscripción. Puedes cancelar cuando sea y hacer uso de la plataforma, hasta que termine tu periodo actual de facturación.</p>
                                <p class="text-dark"><strong>Suscríbete y sé parte de Sanborns</strong></p>
                            </div>
                            <div class="text-center text-md-left">
                                <a id="subscription-next-personal" class="btn btn-primary btn-sm text-white">Siguiente</a>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="personal" role="tabpanel" aria-labelledby="personal-tab">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name" class="control-label">Nombre de usuario</label>
                                        <input type="text" id="name" name="name" aria-describedby="userHelp" placeholder="Escribe tu nombre de usuario" class="form-control validate" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email" class="control-label">Correo Electrónico</label>
                                        <input type="email" id="email" name="email" aria-describedby="emailHelp" placeholder="Escribe tu correo electrónico" class="form-control validate" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="password" class="control-label">Contraseña</label>
                                        <input type="password" name="password" id="password" aria-describedby="passwordHelp" placeholder="Escribe tu contraseña" class="form-control validate" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone" class="control-label">Teléfono</label>
                                        <input type="tel" id="phone" name="phone" aria-describedby="phoneHelp" placeholder="Escribe tu teléfono" class="form-control validate" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="birthday" class="control-label">Fecha de nacimiento</label>
                                        <div class="form-inline-items subscribe__select--item box-shadow">
                                            <select name="birthdayDay" class="form--select validate" required>
                                                <option value="" disabled="disabled" selected="selected">Día</option>
                                                @for ($i = 1; $i <= 31; $i++)
                                                    <option value="{{ $i }}">{{ $i }}</option>
                                                @endfor
                                            </select>
                                            <select name="birthdayMonth" class="form--select validate" required>
                                                <option value="" disabled="disabled" selected="selected">Mes</option>
                                                @for ($i = 1; $i <= 12; $i++)
                                                    <option value="{{ $i }}">{{ $i }}</option>
                                                @endfor
                                            </select>
                                            <select name="birthdayYear" class="form--select validate" required>
                                                <option value="" disabled="disabled" selected="selected">Año</option>
                                                @for ($i = 1930; $i <= 2001; $i++)
                                                    <option value="{{ $i }}">{{ $i }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="gender" class="control-label">Sexo</label>
                                        <div class="form-inline-items box-shadow">
                                            <div class="custom-control subscribe__radio--item">
                                                <label class="control-label">
                                                    <input value="male" name="gender" type="radio" checked>
                                                    <span class="radio--text">Hombre</span>
                                                </label>
                                            </div>
                                            <div class="custom-control subscribe__radio--item">
                                                <label class="control-label">
                                                    <input value="female" name="gender" type="radio">
                                                    <span class="radio--text">Mujer</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row justify-content-between py-2">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <div class="custom-checkbox">
                                            <label for="newsletter" class="text-small text-gray">
                                                <input id="newsletter" name="newsletter" tabindex="-1" type="checkbox">
                                                <span class="custom-control-indicator"></span>
                                                Quiero que me mantengan informado de las últimas promociones y noticias.
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="offset-md-1 col-md-6">
                                    <p class="text-small text-gray">Ya tengo una cuenta
                                        <a href="{{ url('/ingresar') }}">Ingresar ahora</a>
                                    </p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="text-center text-md-left">
                                        <a class="btn btn-primary btn-sm text-white validate-form-personal">Siguiente</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="payment" role="tabpanel" aria-labelledby="payment-tab">
                            <div class="tablist-account-container">
                                <ul class="nav nav-tabs tablist-account" id="paymentTab" role="tablist">
                                    <li class="pl-0">
                                        <a class="link-info d-inline-block active" id="card-tab" data-toggle="tab" href="#card" role="tab" aria-controls="card" aria-selected="true">TDD/TDC</a>
                                    </li>
                                    <li>
                                        <a class="link-info d-inline-block" id="transfer-tab" data-toggle="tab" href="#transfer" role="tab" aria-controls="transfer" aria-selected="false">Tiendas de conveniencia</a>
                                    </li>
                                    <li>
                                        <a class="link-info d-inline-block" id="prepaid-tab" data-toggle="tab" href="#prepaid" role="tab" aria-controls="prepaid" aria-selected="false">Prepago</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="tab-content" id="payment-content">
                                <div class="tab-pane fade show active" id="card" role="tabpanel" aria-labelledby="card-tab">
                                    <div class="row mt-2">
                                        <div class="col">
                                            <p class="text-large">Ingresa los datos de tu tarjeta de crédito o débito</p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="card-name">Nombre del titular</label>
                                                <input type="text" id="card-name" name="card[holder_name]" aria-describedby="cardNameHelp" placeholder="Escribe el nombre del titular" class="form-control" autocomplete="off" data-openpay-card="holder_name">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="card-number">Número de tarjeta</label>
                                                <input type="tel" id="card-number" name="card[card_number]" aria-describedby="cardNumberHelp" placeholder="Escribe los dígitos de la tarjeta" maxlength="16" class="form-control" autocomplete="off" data-openpay-card="card_number">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="card-cvc">Código de seguridad</label>
                                                <input type="password" id="card-cvc" name="card[cvv2]" aria-describedby="cardCvcHelp" placeholder="Escribe el código de seguridad" class="form-control" autocomplete="off" data-openpay-card="cvv2">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="gender" class="control-label">Tipo de tarjeta</label>
                                                <div class="form-inline-items box-shadow">
                                                    <div class="custom-control subscribe__radio--item">
                                                        <label class="control-label">
                                                            <input value="debit" name="card[type]" type="radio">
                                                            <span class="radio--text">Débito</span>
                                                        </label>
                                                    </div>
                                                    <div class="custom-control subscribe__radio--item">
                                                        <label class="control-label">
                                                            <input value="credit" name="card[type]" type="radio">
                                                            <span class="radio--text">Crédito</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="control-label">Expiración de la tarjeta</label>
                                                <div class="form-inline-items subscribe__select--item box-shadow">

                                                    {!! Form::cardExpMonth() !!}

                                                    {!! Form::cardExpYear() !!}

                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="text-center text-md-left">
                                                <button class="btn btn-primary btn-sm mb-2 mt-md-0 mt-3 confirm-payment-openpay-card" data-toggle="modal" data-target="#subscribeCheckout">Suscribir</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="transfer" role="tabpanel" aria-labelledby="transfer-tab">
                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <p class="text-large">Enviaremos a tu correo las instrucciones del depósito</p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-7">
                                            <div class="form-group">
                                                <label for="phone">Ingresa tu teléfono para contactarnos en caso de un problema</label>
                                                <input type="tel" id="phone-help" name="phone_contact" aria-describedby="phoneHelp" placeholder="Escribe los dígitos del teléfono" class="form-control">
                                                <button class="btn btn-primary btn-sm mt-3 confirm-payment-openpay-store">Enviar instrucciones a mi correo</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <p class="text-xsmall text-gray mb-1">Una vez que tu depósito haya sido realizado y aprobado se te notificará vía correo electrónico que tu membresía ha sido activada.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="prepaid" role="tabpanel" aria-labelledby="prepaid-tab">
                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <p class="text-large">Ingresa tu código de prepago en el siguiente campo</p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-7">
                                            <div class="form-group">
                                                <label for="code">Código:</label>
                                                <input type="text" id="code" aria-describedby="codeHelp" placeholder="Escribe los dígitos del código" class="form-control">
                                                <button class="btn btn-primary btn-sm mt-3">Redimir código</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-12">
                                    <p class="text-xsmall text-gray">Sanborns activará tu membresía y te facturará el cargo <span class="text-uppercase text-primary">mensual</span> (actualmente de $ 75 MXN).</p>
                                    <p class="text-xsmall text-gray">Tu siguiente cargo se realizará el <span class="text-uppercase text-primary">{{ $ended }}</span>.</p>
                                    <p class="text-xsmall text-gray">Al hacer click en el botón "Suscribir", aceptas nuestros <a href="/terminos-y-condiciones">Términos y condiciones</a> y <a href="/aviso-de-privacidad">Aviso de privacidad</a>, y declaras que tienes más de 18 años. Puedes cancelar la membresía en cualquier momento desde tu cuenta online.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <!-- Sidebar menu -->
            <div class="col-lg-3 pb-md-3 pb-4 pt-4 pt-lg-0">
                <div class="box-sidebar">
                    <div class="box-white px-2">
                        <ul class="nav nav-tabs sidebar-nav list-group list-group-flush border-0 py-1" id="register-tab" role="tablist">
                            <li class="nav-item list-group-item">
                                <a class="link-info active" id="register-info-tab" data-toggle="tab" href="#register-information" role="tab" aria-controls="register-information" aria-selected="false">Suscribir</a>
                            </li>
                            <li class="nav-item list-group-item">
                                <a class="link-info" id="personal-tab" data-toggle="tab" href="#personal" role="tab" aria-controls="personal" aria-selected="false">Datos personales</a>
                            </li>
                            <li class="nav-item list-group-item">
                                <a class="link-info" id="payment-tab" data-toggle="tab" href="#payment" role="tab" aria-controls="payment" aria-selected="false">Métodos de pago</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
