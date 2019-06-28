@extends('layouts.app')

@section('content')

    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="header__content">
                    <p class="header__title mr-4 d-inline-block">Legales</p>
                    <div class="list__benefit--container d-inline-grid d-lg-flex align-items-center">
                        <ul class="list-unstyled d-inline-flex list-inline list__legals--categories m-0">
                            <li class="list-inline-item m-0"><a href="{{ url('/terminos-y-condiciones') }}" class="{{ request()->is('terminos-y-condiciones') ? 'active' : '' }}">Términos y Condiciones</a></li>
                            <li class="list-inline-item m-0"><a href="{{ url('/aviso-de-privacidad') }}" class="{{ request()->is('aviso-de-privacidad') ? 'active' : '' }}">Avisos de privacidad</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="legal container">
        <div class="row box-space mb-5">
            <div class="col-12">
                @yield('body')
            </div>
        </div>
    </div>

@endsection
