@extends('layouts.app')

@section('content')
<div class="container pt-5">
    <div class="row">

        <div class="col-12">
            @include('events._banner')
        </div>

        @each('events._event', $events, 'event')

    </div><!-- .row -->
</div><!-- .container -->
@endsection
