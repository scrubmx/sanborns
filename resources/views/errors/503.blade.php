@extends('layouts.error', ['code' => 503, 'summary' => 'Service Unavailable'])

@section('content')
<div class="text-center my-4">
    <img src="/images/errors/503.svg" class="img-fluid w-sm-50" alt="Error 503">
    <h3>Servicio no disponible</h3>
    <p>Este error es temporal, trabajamos para solucionarlo.</p>
</div>
@endsection
