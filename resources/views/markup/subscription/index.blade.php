<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta http-equiv="content-language" content="es-MX">
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=0">

        <meta name="description" content="{{ $metadata->description ?? 'La más completa aplicación para disfrutar de grandes beneficios.' }}">

        <title>Círculo Plus Sanborns » {{ $metadata->title ?? 'Círculo Plus Sanborns' }}</title>

        <!-- favicon -->
        <link rel="icon" type="image/png" href="/images/favicon.png">

        <!-- styles -->
        <link href="/css/app.css" rel="stylesheet">

        <body>

            <div class="image-bg carousel--image-about" style="background-image: url('/images/subscription-featured.png');">
                <div class="carousel__container position-relative">
                    <div class="carousel__container--bg"></div>
                    <div class="carousel__container--text">
                        <h1 class="carousel--title">Beneficios exclusivos para tarjetahabientes Sanborns.</h1>
                    </div>
                </div>
            </div>

            <div class="container box-space position-relative pt-md-3">
                <div id="carousel-subscription" class="carousel slide" data-ride="carousel">
                    <div class="row flex-lg-wrap">
                        <ol class="custom-carousel-indicators carousel-indicators">
                            <li data-target="#carousel-subscription" data-slide-to="0" class="active"></li>
                            <li data-target="#carousel-subscription" data-slide-to="1"></li>
                        </ol>
                        <div class="col-lg-4 d-lg-flex">
                            <div style="background-image: url('/images/subscription-benefit.png')" class="image-bg about--image-benefits">
                                <h4 class="text-white">Beneficios del crédito Sanborns</h4>
                                <p class="text-white">Para tarjetahabientes Sanborns</p>
                            </div>
                        </div>
                        <div class="col-lg-8 d-lg-flex flex-lg-column mt-3 mt-lg-0">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="box--subscription rounded p-md-5 p-2">
                                                <img src="/images/logo.svg" alt="Logo Círculo Plus Sanborns" class="logo--subscription">
                                                <h4 class="text-success mb-2">Se parte de nuestro programa de recompensas</h4>
                                                <h4 class="text-primary-light mb-2">¡Obtén más de $4,000 MXN en recompensas!</h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row flex-wrap box-space">
                                        <div class="col-sm-6 d-flex">
                                            <div class="bg-light d-flex align-items-start rounded w-100 p-3">
                                                <img src="{{ asset('images/icons/charges.svg') }}" class="icon--xs" alt="icono">
                                                <div class="pl-3">
                                                    <h6 class="text-success my-2">Sin Cargos</h6>
                                                    <p class="text-small text-warning">Por apertura anualidad y tarjetas adicionales</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 d-flex mt-3 mt-sm-0">
                                            <div class="bg-light d-flex align-items-start rounded w-100 p-3">
                                                <img src="{{ asset('images/icons/20-discount.svg') }}" class="icon--sm" alt="icono">
                                                <div class="pl-3">
                                                    <h6 class="text-success my-2">20% de descuento*</h6>
                                                    <p class="text-small text-warning">En tu primer compra</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="row flex-wrap">
                                        <div class="col-sm-6 d-flex">
                                            <div class="bg-light d-flex align-items-start rounded w-100 p-3">
                                                <img src="{{ asset('images/icons/10-discount-shop.svg') }}" class="icon--sm" alt="icono">
                                                <div class="pl-2">
                                                    <h6 class="text-success my-2">10% de descuento adicional*</h6>
                                                    <p class="text-small text-warning">En tus compras de Tienda a la cuenta revolvente</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 d-flex mt-3 mt-sm-0">
                                            <div class="bg-light d-flex align-items-start rounded w-100 p-3">
                                                <img src="{{ asset('images/icons/10-discount-restaurant.svg') }}" class="icon--sm" alt="icono">
                                                <div class="pl-3">
                                                    <h6 class="text-success my-2">10% de descuento</h6>
                                                    <p class="text-small text-warning">En consumos mayores a $50.00 en restaurante, Bar y Sanborns Café</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row flex-wrap box-space">
                                        <div class="col-sm-6 d-flex">
                                            <div class="bg-light d-flex align-items-start rounded w-100 p-3">
                                                <img src="{{ asset('images/icons/offers.svg') }}" class="icon--xs" alt="icono">
                                                <div class="pl-3">
                                                    <h6 class="text-success my-2">Ofertas y Promociones</h6>
                                                    <p class="text-small text-warning">Exclusivas para tarjetahabientes</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 d-flex mt-3 mt-sm-0">
                                            <div class="bg-light d-flex align-items-start rounded w-100 p-3">
                                                <img src="{{ asset('images/icons/rate.svg') }}" class="icon--sm" alt="icono">
                                                <div class="pl-3">
                                                    <h6 class="text-success my-2">Plan tarifario telcel</h6>
                                                    <p class="text-small text-warning">Con cargo a tu tarjeta</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row flex-wrap box-space">
                                        <div class="col-sm-6 d-flex">
                                            <div class="bg-light d-flex align-items-start rounded w-100 p-3">
                                                <img src="{{ asset('images/icons/transfer.svg') }}" class="icon--xs" alt="icono">
                                                <div class="pl-3">
                                                    <h6 class="text-success my-2">Transfiere tus puntos</h6>
                                                    <p class="text-small text-warning">Sanborns en Puntos Premiere</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 d-flex mt-3 mt-sm-0">
                                            <div class="bg-light d-flex align-items-start rounded w-100 p-3">
                                                <img src="{{ asset('images/icons/insurance.svg') }}" class="icon--sm" alt="icono">
                                                <div class="pl-3">
                                                    <h6 class="text-success my-2">Seguros Bienestar sanborns con inbursa</h6>
                                                    <p class="text-small text-warning">Con cargo mensual a tu tarjeta</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="landing__message-image text-center text-md-left">
                <div class="container d-md-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="text-white mb-1">Requisitos para incrementar la línea de crédito:</h5>
                        <p class="small text-white mb-md-0">Con base en el excelente manejo de tu crédito Sanborns y después de 6 meses de tu último incremento podrás solicitarlo.</p>
                    </div>
                    <div class="landing__message-link ml-md-3">
                        <a href="tel:018007105778" class="btn btn-white btn-lg">Contactar asesor</a>
                    </div>
                </div>
            </div>
            <div class="container box-space">
                <!--Hide this container after form is sent-->
                <div class="subscription__container">
                    <form>
                        <div class="row justify-content-center box-space">
                            <div class="col-lg-10 text-center">
                                <h4>¿Te gustaría disfrutar de estos y muchos otros beneficios y experiencias exclusivas?</h4>
                                <p class="text-large">Llena estos sencillos datos que te solicitamos a continuación y pronto te contactaremos</p>
                                <h4 class="text-primary mt-3">Datos personales</h4>
                                <p class="text-large">Llena los datos igual como aparecen en tu identificación oficial</p>
                            </div>
                        </div>
                        <div class="row justify-content-center box-space">
                            <div class="col-lg-10">
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="firstName" class="about-form--label">Nombre</label>
                                        <input type="text" name="firstName" class="form-control pr-4" placeholder="Tu primer nombre" required>
                                        <!--Validation (errors): if input filled is correct when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-check d-none"></span>
                                        <!--Validation (errors): if input filled is incorrect when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-wrong d-none"></span>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="secondName" class="about-form--label">Segundo nombre</label>
                                        <input type="text" name="secondName" class="form-control pr-4" placeholder="Campo opcional">
                                        <!--Validation (errors): if input filled is correct when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-check d-none"></span>
                                        <!--Validation (errors): if input filled is incorrect when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-wrong d-none"></span>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="lastName" class="about-form--label">Primer apellido</label>
                                        <input type="text" name="lastName" class="form-control pr-4" placeholder="Tu primer apellido" required>
                                        <!--Validation (errors): if input filled is correct when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-check d-none"></span>
                                        <!--Validation (errors): if input filled is incorrect when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-wrong d-none"></span>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="lastName" class="about-form--label">Segundo apellido</label>
                                        <input type="text" name="lastName" class="form-control" placeholder="Tu segundo apellido" required>
                                        <!--Validation (errors): if input filled is correct when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-check d-none"></span>
                                        <!--Validation (errors): if input filled is incorrect when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-wrong d-none"></span>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="birth" class="about-form--label">Fecha de nacimiento</label>
                                        <input type="text" name="birth" class="form-control pr-4" placeholder="dd/mm/aaaa" required>
                                        <!--Validation (errors): if input filled is correct when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-check d-none"></span>
                                        <!--Validation (errors): if input filled is incorrect when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-wrong d-none"></span>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="rfc" class="about-form--label">RFC</label>
                                        <input type="text" name="rfc" class="form-control pr-4" placeholder="XXXX000000">
                                        <!--Validation (errors): if input filled is correct when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-check d-none"></span>
                                        <!--Validation (errors): if input filled is incorrect when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-wrong d-none"></span>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="gender" class="about-form--label">Género</label>
                                        <select name="gender" class="form-control custom-select pr-4">
                                            <option value disabled selected>Selecciona una opción</option>
                                        </select>
                                        <!--Validation (errors): if input filled is correct when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-check d-none"></span>
                                        <!--Validation (errors): if input filled is incorrect when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-wrong d-none"></span>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="nationality" class="about-form--label">Nacionalidad</label>
                                        <select name="nationality" class="form-control custom-select pr-4">
                                            <option value disabled selected>Selecciona una opción</option>
                                        </select>
                                        <!--Validation (errors): if input filled is correct when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-check d-none"></span>
                                        <!--Validation (errors): if input filled is incorrect when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-wrong d-none"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row justify-content-center box-space">
                            <div class="col-lg-10 text-center">
                                <h4 class="text-primary">¿Cómo podemos contactarte?</h4>
                                <p class="text-large">Escribe el número de teléfono y correo que más uses</p>
                            </div>
                        </div>
                        <div class="row justify-content-center box-space">
                            <div class="col-lg-10">
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="cellphone" class="about-form--label">Teléfono celular</label>
                                        <input type="tel" name="cellphone" class="form-control pr-4" placeholder="Escribe tu número de teléfono" required>
                                        <!--Validation (errors): if input filled is correct when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-check d-none"></span>
                                        <!--Validation (errors): if input filled is incorrect when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-wrong d-none"></span>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="phone" class="about-form--label">Teléfono fijo</label>
                                        <input type="tel" name="phone" class="form-control pr-4" placeholder="Campo opcional">
                                        <!--Validation (errors): if input filled is correct when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-check d-none"></span>
                                        <!--Validation (errors): if input filled is incorrect when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-wrong d-none"></span>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="userEmail" class="about-form--label">Correo electrónico</label>
                                        <input type="email" name="userEmail" class="form-control pr-4" placeholder="Tu correo electrónico" required>
                                        <!--Validation (errors): if input filled is correct when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-check d-none"></span>
                                        <!--Validation (errors): if input filled is incorrect when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-wrong d-none"></span>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="userEmailConfirm" class="about-form--label">Confirmar correo electrónico</label>
                                        <input type="email" name="userEmailConfirm" class="form-control pr-4" placeholder="Confirma tu correo electrónico" required>
                                        <!--Validation (errors): if input filled is correct when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-check d-none"></span>
                                        <!--Validation (errors): if input filled is incorrect when it is sent. Currently hidden with d-none-->
                                        <span class="validation--icon validation--icon-wrong d-none"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group mb-0">
                                            <div class="custom-checkbox">
                                                <label class="font-weight-bold gray-light">
                                                    <input type="checkbox" name="remember" required>
                                                    <span class="custom-control-indicator"></span>
                                                    Autorizo que se usen mis datos para ser contactado
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center pt-3 pb-4">
                                    <button type="submit" class="btn btn-primary btn-lg">Enviar</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <!--Show this container after form is sent and hide form. Currently hidden with d-none-->
                <div class="subscription__message d-none my-5 py-md-3">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h1 class="text-warning magazine__single-title">¡Muchas gracias!</h1>
                            <h4 class="text-primary-light magazine__single-title">Tu solicitud se ha procesado correctamente</h4>
                            <p class="text-info pb-4">Te enviaremos un correo con la respuesta a tu solicitud</p>
                            <a href="/" class="btn btn-primary btn-lg">Ir al inicio</a>
                        </div>
                    </div>
                </div>
            </div>

            <script src="{{ asset('js/app.js') }}"></script>
        </body>

    </head>
</html>
