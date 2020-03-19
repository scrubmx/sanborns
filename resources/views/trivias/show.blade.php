@extends('layouts.app')

@section('content')
    <div class="container pt-5">
        <div class="row">
            <div class="col-12">
                <h2>{{ $trivia->present()->title }}</h2>
                <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center mb-3">
                    <a href="#" class="badge badge-primary font-weight-normal px-2">Plus</a>
                    <div class="d-flex align-items-center mt-2 mt-md-0 ml-md-3">
                        <svg class="text-primary mr-1" width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill="currentColor" fill-rule="evenodd" d="M1 3.995C1 2.893 1.893 2 2.995 2h14.01C18.107 2 19 2.893 19 3.995v14.01A1.995 1.995 0 0117.005 20H2.995A1.995 1.995 0 011 18.005V3.995zM3 6h14v12H3V6zm2-6h2v2H5V0zm8 0h2v2h-2V0zM5 9h2v2H5V9zm0 4h2v2H5v-2zm4-4h2v2H9V9zm0 4h2v2H9v-2zm4-4h2v2h-2V9zm0 4h2v2h-2v-2z"></path>
                        </svg>
                        <time datetime="{{ $trivia->expires_at }}">
                            Vigencia: {{ $trivia->present()->expires_at }}
                        </time>
                    </div>
                </div>
            </div><!-- .col -->

            <div class="col-md-7">
                <figure>
                    <img src="{{ $trivia->present()->image_show }}" class="img-fluid rounded" alt="{{ $trivia->present()->title }}" title="{{ $trivia->present()->title }}">
                    <figcaption class="mt-2">{{ $trivia->present()->subtitle }}</figcaption>
                </figure>
                <div class="mt-4">{!! $trivia->present()->content !!}</div>

                @can('answer', $trivia)
                    @includeWhen($trivia->questions->isNotEmpty(), 'trivias._questions')
                @endcan
            </div><!-- .col -->

            <div class="col-md-5">
                <div class="card bg-white shadow-sm p-3 p-md-4">
                    <h5 class="card-header">Términos y condiciones</h5>
                    <div class="card-text my-3">
                      {!! $trivia->present()->legal !!}
                    </div>
                </div>
            </div><!-- .col -->
        </div><!-- .row -->
    </div><!-- .container -->
@endsection
