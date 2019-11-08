@extends('layouts.error', ['code' => 404, 'summary' => 'Not Found'])

@section('content')
<div class="text-center my-md-4">
    <img src="/images/errors/404.svg" class="img-fluid mb-4" alt="Error 404">
    <h3>Hubo un error, por favor inténtelo de nuevo más tarde.</h3>
</div>
@endsection
