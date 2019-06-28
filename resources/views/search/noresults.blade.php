@extends('layouts.app')

@section('content')

    <div class="container">
        <div class="row mt-4">
            <div class="col-12">
                <h3>Búsqueda</h3>
                <p class="text-gray text-large pl-3">No se encontraron coincidencias para: <strong class="text-primary-light">{{ $search }}</strong></p>
                <hr>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <p class="text-gray text-large">Intenta buscar de nuevo con otra palabra similar</p>
                <form action="{{ route('search') }}">
                    <i class="fa fa-search text-primary"></i>
                    <input type="text" class="form--search" name="search" placeholder="Escribe tu búsqueda aquí">
                    <button type="submit" class="hidden border-0"></button>
                </form>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-12">
                <p class="text-gray text-large">O puedes visitar nuestras secciones</p>
                <ul class="list-unstyled text-large text-md-left text-center">
                    <li><a href="{{ url('/revista') }}">/Revista</a></li>
                    <li><a href="{{ url('/beneficios') }}">/Beneficios</a></li>
                    <li><a href="{{ url('/boletos') }}">/Boletos</a></li>
                    <li><a href="{{ url('/experiencias') }}">/Experiencias</a></li>
                    <li><a href="{{ url('/concursos') }}">/Trivias</a></li>
                </ul>
            </div>
        </div>
    </div>

@endsection
