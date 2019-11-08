@extends('layouts.app')

@section('content')
<div class="container pt-5">
    <div class="row">

        <div class="col-12">
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between border-bottom pb-2 mb-3">
                <h3>Beneficios</h3>
                <nav class="nav nav-pills nav-fill">
                    <a class="nav-item nav-link active" href="#">Todos</a>
                    <a class="nav-item nav-link" href="#">Plus</a>
                    <a class="nav-item nav-link" href="#">Tradicional</a>
                </nav>
            </div>
        </div>

        @each('benefits._benefit', $benefits, 'benefit')

        <div class="col-12 mt-5">
            {{ $benefits->links() }}
        </div>
    </div><!-- .row -->
</div><!-- .container -->
@endsection
