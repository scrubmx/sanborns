@extends('layouts.app')

@section('content')
    <div class="container pt-5">
        <div class="row">

            @each('experiences._experience', $experiences, 'experience')

        </div><!-- .row -->
    </div><!-- .container -->
@endsection
