<div class="card h-100 bg-white shadow p-4">
    <h5 class="card-title">Datos personales</h5>
    <div class="card-body">
        <form action="{{ route('account.update') }}" method="POST" role="form">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <div class="form-group row">
                <label for="name" class="col-lg-5 col-form-label">Nombre</label>
                <div class="col-lg-7">
                    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ $user->name }}" maxlength="191" autocomplete="name" required autofocus>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="form-group row">
                <label for="email" class="col-lg-5 col-form-label">Correo electrónico</label>
                <div class="col-lg-7">
                    <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ $user->email }}" maxlength="191" autocomplete="email" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="form-group row">
                <label for="phone" class="col-lg-5 col-form-label">Teléfono</label>
                <div class="col-lg-7">
                    <input type="tel" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ $user->phone }}" autocomplete="phone" required>
                    @error('phone')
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
