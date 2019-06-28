<h5 class="text-secondary">Datos personales</h5>
<form id="account-information-form" role="form" method="POST" action="{{ route('profile.update', [Auth::id()]) }}">
    <input type="hidden" name="_token" value="{{ csrf_token() }}">
    <input type="hidden" name="_method" value="patch">
    <div class="form-group row"><!-- Name -->
        <label for="name" class="col-sm-4 col-form-label text-secondary">Nombre</label>
        <div class="col-sm-8">
            <input class="form-control" type="text" name="name" id="name" placeholder="Nombre" value="{{ $user->name }}" required>
        </div>
    </div> <!-- form-group -->
    <div class="form-group row"><!-- Email -->
        <label for="email" class="col-sm-4 col-form-label text-secondary">Correo Electrónico</label>
        <div class="col-sm-8">
            <input class="form-control" type="email" name="email" id="email" placeholder="Correo Electrónico" value="{{ $user->email }}" required>
        </div>
    </div> <!-- form-group -->
    <div class="form-group row"><!-- Phone number -->
        <label for="phone" class="col-sm-4 col-form-label text-secondary">Teléfono</label>
        <div class="col-sm-8">
            <input class="form-control" type="text" name="phone" id="phone" placeholder="01 800 123 456" value="{{ $user->phone }}" />
        </div>
    </div> <!-- form-group -->
    <div class="form-group mt-4"><!-- submit -->
        <button type="submit" class="btn btn-primary">Guardar</button>
    </div><!-- form-group -->
</form>
