@extends('layouts.app')

@section('content')
<div class="container pt-5">
    <div class="row">

        <div class="col-12">
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between border-bottom pb-2 mb-3">
                <h3>Revista Digital</h3>
                <nav class="nav nav-pills nav-fill">
                    <a class="nav-item nav-link active" href="#">Todo</a>
                    <a class="nav-item nav-link" href="#">Vida y estilo</a>
                    <a class="nav-item nav-link" href="#">Celebridades</a>
                    <a class="nav-item nav-link" href="#">Entretenimiento</a>
                </nav>
            </div>
        </div>

        @each('articles._article', $articles, 'article')

        <div class="col-12 mt-5">
            {{ $articles->links() }}
        </div>

    </div><!-- .row -->
</div><!-- .container -->
@endsection
