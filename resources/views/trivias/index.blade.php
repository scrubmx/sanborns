@extends('layouts.app')

@section('content')
    <div class="container pt-5">
        <div class="row">

            <div class="col-12">
                <div class="d-flex flex-column flex-md-row align-items-center justify-content-between border-bottom pb-2 mb-3">
                    <h3>Concursos</h3>
                </div>
            </div>

            @each('trivias._trivia', $trivias, 'trivia')

        </div><!-- .row -->
    </div><!-- .container -->
@endsection
