@extends('layouts.app')

@section('content')
<div class="container pt-5">
    <div class="row">

        <div class="col-12">
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between border-bottom pb-2 mb-3">
                <h3>Revista Digital</h3>
                <nav class="nav nav-pills nav-fill">
                    <a href="{{ route('articles.index') }}" class="nav-item nav-link {{ request()->has('category') ? '' : 'active' }}">Todo</a>
                    @foreach($categories as $category)
                    <a href="{{ route('articles.index', ['category' => $category->slug]) }}" class="nav-item nav-link {{ request('category') === $category->slug ? 'active' : '' }}">
                        {{ $category->present()->name }}
                    </a>
                    @endforeach
                </nav>
            </div>
        </div>

        @each('articles._article', $articles, 'article')

        <div class="col-12 mt-5">
            {{ $articles->appends(request()->query())->links() }}
        </div>

    </div><!-- .row -->
</div><!-- .container -->
@endsection
