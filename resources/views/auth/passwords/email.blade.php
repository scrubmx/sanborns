<div class="recover-form d-none">
    <form action="/password/email" method="POST">
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <h5 class="text-primary-light mb-2">¿Olvidaste tu contaseña?</h5>
        <p class="text-medium text-secondary">Escribe tu correo electrónico y te enviaremos un mensaje que te dirá cómo recuperarla</p>
        <div class="form-group py-3">
            <label for="email" class="custom-label">Escribe tu correo electrónico y te enviaremos las instrucciones</label>
            <div class="login-form--icons position-relative">
                <i class="fa fa-envelope-o" aria-hidden="true"></i>
                <input type="email" class="custom-input" name="email" value="{{ old('email') }}" placeholder="Escribe tu correo electrónico">
            </div>
        </div>
        <button id="recover-message" type="submit" class="btn btn-primary" data-loading-text="Un momento por favor...">Restablecer contraseña</button>
    </form><!--.recover-form-->
</div>

<!--Message to show after recover password email has been sent -->
<div class="recover-message text-center d-none mt-4 mt-md-0">
    <div class="icon__container">
        <i class="fa fa-envelope gray-light" aria-hidden="true"></i>
    </div>
    <h5 class="text-primary-light mt-4 pt-3">Revisa tu correo electrónico para reactivar tu contraseña</h5>
    <p class="text-medium text-secondary pb-md-4 pb-3">¡Sigue las instrucciones que te enviamos para restablecer la contraseña!</p>
    <a href="/" class="btn btn-primary btn-lg">Regresar al inicio</a>
</div> <!--.recover-message-->
