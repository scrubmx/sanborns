@extends('layouts.error', ['code' => 403, 'summary' => 'Forbidden'])

@section('content')
<div class="text-center my-md-4">
    <img src="/images/errors/403.svg" class="img-fluid" alt="Error 403">
    <h3>Acceso denegado o prohibido</h3>
    <p>No tienes los privilegios para la acción que has solicitado</p>
</div>
@endsection
