@extends('layouts.app')

@section('content')

    @if($articles->count())
        <div class="box-white navigation--categories">
            <div class="container">
                <div class="row justify-content-lg-center">
                    <div class="col-12">
                        <div class="header__content">
                            <p class="header__title mr-4 d-inline-block">Revista Digital</p>
                            <div class="list__benefit--container d-inline-grid d-lg-flex align-items-center">
                                <ul class="list-unstyled d-inline-flex list-inline list__articles--categories m-0">
                                    <li class="list-inline-item m-0"><a href="{{ url('/revista') }}" class="{{ active('revista') }}">Todas</a></li>
                                    @foreach($categories as $category)
                                        <li class="list-inline-item m-0"><a href="{{ url('/revista/') }}/{{ $category->slug }}" class="{{ active('revista/'.$category->slug) }}">{{ $category->name }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="container box-space">
        <div class="row justify-content-lg-center">
            <!--Featured posts-->
            <div class="col-lg-12">

                    <div id="articles-container" class="row">
                        @forelse($articles->take(16) as $article)
                            <div class="col-lg-4 col-sm-6 pb-3">
                                @include('news.partials.small-article', ['article' => $article])
                            </div>
                        @empty
                            <div class="col-12">
                                @include('pages.partials.section-empty', ['section' => 'artículos'])
                            </div><!-- .col-12 -->
                        @endforelse
                    </div>

                {{ $articles->links() }}
            </div>
        </div>
    </div>

@endsection
