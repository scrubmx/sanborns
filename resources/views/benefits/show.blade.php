@extends('layouts.app')

@section('content')
<div class="container pt-5">
    <div class="card mb-3">
        <div class="row">
            <div class="col-md-5 position-relative">
                <img src="{{ $benefit->present()->image_show }}" class="img-fluid rounded h-100" alt="{{ $benefit->present()->title }}">
            </div>
            <div class="col-md-7">
                <div class="card-body">
                    <a href="#" class="badge badge-primary font-weight-normal">{{ $benefit->present()->tag }}</a>
                    <h5 class="card-title mt-3">{{ $benefit->present()->title }}</h5>
                    <div class="d-flex align-items-center mb-2">
                        <svg class="text-primary mr-1" height="15" width="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill="currentColor" fill-rule="evenodd" d="M1 3.995C1 2.893 1.893 2 2.995 2h14.01C18.107 2 19 2.893 19 3.995v14.01A1.995 1.995 0 0117.005 20H2.995A1.995 1.995 0 011 18.005V3.995zM3 6h14v12H3V6zm2-6h2v2H5V0zm8 0h2v2h-2V0zM5 9h2v2H5V9zm0 4h2v2H5v-2zm4-4h2v2H9V9zm0 4h2v2H9v-2zm4-4h2v2h-2V9zm0 4h2v2h-2v-2z"></path>
                        </svg>
                        Vigencia: {{ $benefit->present()->expires_at }}
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <svg class="text-primary mr-1" height="15" width="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill="currentColor" d="M9.26 13a2 2 0 01.01-2.01A3 3 0 009 5H5a3 3 0 000 6h.08a6.06 6.06 0 000 2H5A5 5 0 015 3h4a5 5 0 01.26 10zm1.48-6a2 2 0 01-.01 2.01A3 3 0 0011 15h4a3 3 0 000-6h-.08a6.06 6.06 0 000-2H15a5 5 0 010 10h-4a5 5 0 01-.26-10z"></path>
                        </svg>
                        Sitio web: <a href="{{ $benefit->present()->web }}">{{ $benefit->present()->web }}</a>
                    </div>
                    <p class="card-text">{!! $benefit->present()->content !!}</p>
                    @can('download', $benefit)
                        <a href="{{ route('benefits.pdf', $benefit) }}" class="btn btn-outline-secondary" target="_blank" rel="noopener noreferrer nofollow">
                            <svg class="mt-n1" width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill="currentColor" fill-rule="evenodd" d="M16 16h4V6H0v10h4v-6h12v6zM4 10h12v10H4V10zm2 2h8v6H6v-6zM4 0h12v5H4V0zM2 8h2v2H2V8zm4 0h2v2H6V8z"></path>
                            </svg>
                            <span class="ml-1">Imprimir</span>
                        </a>
                    @elsecan('redeem', $benefit)
                        <form action="{{ route('benefits.redeem', $benefit) }}" method="POST" role="form">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <button type="submit" class="btn btn-primary">Obtener beneficio</button>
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
                            {!! $benefit->present()->legal !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 border-top mt-3 pt-3">
                <h2>Relacionados</h2>
            </div>
            @each('benefits._benefit', $related, 'benefit')
        </div><!-- .row -->

    </div><!-- .card -->
</div><!-- .container -->
@endsection
