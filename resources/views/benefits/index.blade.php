@extends('layouts.app')

@section('content')
<div class="container pt-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between border-bottom pb-2 mb-3">
                <h3>Beneficios</h3>
                <nav class="nav nav-pills nav-fill isotope-filters mt-2 mt-md-0">
                    <a class="nav-item nav-link active" data-filter="*" href="#">Todos</a>
                    <a class="nav-item nav-link" data-filter=".Plus" href="#">Plus</a>
                    <a class="nav-item nav-link" data-filter=".Tradicional" href="#">Tradicional</a>
                </nav>
            </div>
        </div>
    </div><!-- .row -->
    <div class="row isotope">
        @each('benefits._benefit', $benefits, 'benefit')
    </div>
</div><!-- .container -->
@endsection
