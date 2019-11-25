@extends('layouts.app')

@section('content')
<div class="container pt-5">
    <div class="card mb-3">
        <div class="row">
            <div class="col-md-5 position-relative">
                <img src="{{ $experience->present()->image_show }}" class="img-fluid rounded h-100" alt="{{ $experience->present()->title }}">
            </div>
            <div class="col-md-7">
                <div class="card-body">
                    <a href="#" class="badge badge-primary font-weight-normal">{{ $experience->present()->tag }}</a>
                    <h5 class="card-title mt-3">{{ $experience->present()->title }}</h5>
                    <div class="d-flex align-items-center mb-2">
                        <svg class="text-primary mr-1" width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill="currentColor" fill-rule="evenodd" d="M1 3.995C1 2.893 1.893 2 2.995 2h14.01C18.107 2 19 2.893 19 3.995v14.01A1.995 1.995 0 0117.005 20H2.995A1.995 1.995 0 011 18.005V3.995zM3 6h14v12H3V6zm2-6h2v2H5V0zm8 0h2v2h-2V0zM5 9h2v2H5V9zm0 4h2v2H5v-2zm4-4h2v2H9V9zm0 4h2v2H9v-2zm4-4h2v2h-2V9zm0 4h2v2h-2v-2z"></path>
                        </svg>
                        Vigencia: {{ $experience->present()->expires_at }}
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <svg class="text-primary mr-1" width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill="currentColor" fill-rule="evenodd" d="M10 20s7-9.134 7-13A7 7 0 003 7c0 3.866 7 13 7 13zm0-11a2 2 0 100-4 2 2 0 000 4z"></path>
                        </svg>
                        <data value="{{ $experience->location }}">
                            {{ $experience->present()->location }}
                        </data>
                    </div>
                    <p class="card-text">{!! $experience->present()->content !!}</p>
                    @can('redeem', $experience)
                    <form action="{{ route('experiences.redeem', $experience) }}" method="POST" role="form">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <button type="submit" class="btn btn-primary">Reservar ahora</button>
                    </form>
                    @endcan
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-12">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="content-tab" data-toggle="tab" href="#content" role="tab" aria-controls="content" aria-selected="true">Descripción</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="legal-tab" data-toggle="tab" href="#legal" role="tab" aria-controls="legal" aria-selected="false">Términos y condiciones</a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="content" role="tabpanel" aria-labelledby="content-tab">
                        <div class="p-4">
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                            <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="legal" role="tabpanel" aria-labelledby="legal-tab">
                        <div class="p-4">
                            {!! $experience->present()->legal !!}
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- .row -->
    </div><!-- .card -->
</div><!-- .container -->
@endsection
