@extends('layouts.error', ['code' => 500, 'summary' => 'Server Error'])

@section('content')
<div class="text-center my-md-4">
    <img src="/images/errors/500.svg" class="img-fluid w-lg-75 mb-4" alt="Error 500">
    <h3>Intente volver a cargar la página</h3>
    <p>Si el problema persiste, no dudes en contactarnos</p>
</div>
@endsection
