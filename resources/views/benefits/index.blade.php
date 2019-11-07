@extends('layouts.app')

@section('content')

    <div class="container box-space">
        <div class="row">
            @each('benefits._benefit', $benefits, 'benefit')

            <div class="col-12">
                {{ $benefits->links() }}
            </div>
        </div><!-- .row-->
    </div><!-- .container-->

@endsection
