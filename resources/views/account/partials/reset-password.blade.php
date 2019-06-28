<h5 class="text-secondary">Contraseña</h5>
<form id="account-password-form" role="form" method="POST" action="{{ route('profile.reset.password', [Auth::id()]) }}">
    <input type="hidden" name="_token" value="{{ csrf_token() }}">
    <div class="form-group row"><!-- Current password -->
        <label class="col-sm-4 col-form-label text-secondary" for="current-password">Contraseña actual</label>
        <div class="col-sm-8">
            <div class="login-form--icons position-relative">
                <i class="fa fa-eye password-visible mt-1" aria-hidden="true"></i>
                <input class="form-control pr-5" type="password" name="current_password" id="current-password" placeholder="Ingresa tu contraseña actual" />
            </div>
        </div><!-- form-group -->
    </div>
    <div class="form-group row"><!-- New password -->
        <label class="col-sm-4 col-form-label text-secondary" for="new_password">Nueva Contraseña</label>
        <div class="col-sm-8">
            <div class="login-form--icons position-relative">
                <i class="fa fa-eye password-visible mt-1" aria-hidden="true"></i>
                <input class="form-control pr-5" type="password" name="password" id="new_password" placeholder="Ingresa tu nueva contraseña" />
                <span class="help-block text-xsmall mt-1"></span>
            </div>
        </div><!-- form-group -->
    </div>
    <div class="form-group row"><!-- Password confirmation -->
        <label class="col-sm-4 col-form-label text-secondary" for="new_password_confirmation">Confirmar contraseña</label>
        <div class="col-sm-8">
            <div class="login-form--icons position-relative">
                <i class="fa fa-eye password-visible mt-1" aria-hidden="true"></i>
                <input class="form-control pr-5" type="password" name="password_confirmation" id="new_password_confirmation" placeholder="Confirma tu nueva contraseña" />
            </div>
        </div>
    </div><!-- form-group -->
    <div class="form-group d-sm-flex justify-content-between align-items-center mt-4"><!-- submit -->
        <button type="submit" class="btn btn-primary">Guardar</button>
        <span class="float-right text-sm-right text-xsmall ml-sm-4 mt-3 mt-sm-0">Las contraseñas fuertes incluyen números, letras y signos de puntuación.</span>
    </div>
</form>
