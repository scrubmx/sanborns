@extends('layouts.app')

@section('content')
    <div class="container pt-5">
        <div class="row">

            @each('trivias._trivia', $trivias, 'trivia')

        </div><!-- .row -->
    </div><!-- .container -->
@endsection
