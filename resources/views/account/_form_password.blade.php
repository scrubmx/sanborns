<div class="card h-100 bg-white shadow p-4">
    <h5 class="card-title">Contraseña</h5>
    <div class="card-body">
        <form action="" method="POST" role="form">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <div class="form-group row">
                <label for="password" class="col-lg-5 col-form-label">Contraseña actual</label>
                <div class="col-lg-7">
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" maxlength="191" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="form-group row">
                <label for="new_password" class="col-lg-5 col-form-label">Nueva Contraseña</label>
                <div class="col-lg-7">
                    <input type="password" id="new_password" name="new_password" class="form-control @error('new_password') is-invalid @enderror" maxlength="191" autocomplete="new-password" required>
                    @error('new_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="form-group row">
                <label for="new_password_confirmation" class="col-lg-5 col-form-label">Confirmar contraseña</label>
                <div class="col-lg-7">
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-control @error('new_password_confirmation') is-invalid @enderror" maxlength="191" required>
                    @error('new_password_confirmation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="form-group row">
                <div class="col-lg-7">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </div>
        </form>
    </div>
</div><!-- .card -->
