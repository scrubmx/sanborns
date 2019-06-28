 @extends('layouts.app')

@section('content')

    @if ($featured->count())
        <div class="container box-space">
            <div class="row">
                <div class="col-12">
                    <div id="carousel-benefits" class="carousel slide" data-ride="carousel">
                        <ol class="carousel-indicators">
                            @if ($featured->count() > 1)
                                @foreach ($featured as $benefit)
                                    <li data-target="#carousel-benefits" data-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}"></li>
                                @endforeach
                            @endif
                        </ol>
                        <div class="carousel-inner">
                            @foreach ($featured as $benefit)
                                <div class="carousel-item{{ $loop->first ? ' active' : '' }}">
                                    <div class="image-bg carousel--image" style="background-image: url('{{ $benefit->present()->carousel_image }}');">
                                        <a href="{{ $benefit->present()->url }}" class="carousel__container">
                                            <div class="carousel__container--text">
                                                <h1 class="carousel--title">{{ $benefit->present()->title }}</h1>
                                                <span class="btn btn-black">Obtener</span>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @if ($featured->count() > 1)
                            <a class="carousel-control-prev d-none d-md-flex" href="#carousel-benefits" role="button" data-slide="prev">
                                <div class="carousel-control">
                                    <img src="/images/icons/arrow.svg" class="carousel-control-left" alt="Anterior">
                                </div>
                            </a>
                            <a class="carousel-control-next d-none d-md-flex" href="#carousel-benefits" role="button" data-slide="next">
                                <div class="carousel-control">
                                    <img src="/images/icons/arrow.svg" alt="Siguiente">
                                </div>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($benefits->count())
        <!-- Categories -->
        <div class="navigation--categories box-white">
            <div class="container">
                <div class="row justify-content-lg-center">
                    <div class="col-12">
                        <div class="header__content">
                            <p class="header__title mr-4 d-inline-block">Beneficios</p>
                            <div class="list__benefit--container d-inline-grid d-lg-flex align-items-center">
                                <ul class="list-unstyled d-inline-flex list-inline list__benefit--categories m-0">
                                    <li class="list-inline-item m-0"><a href="{{ url('/beneficios') }}" class="{{ active('beneficios') }}">Todos</a></li>
                                    @forelse ($categories as $category)
                                        <li class="list-inline-item m-0"><a href="{{ $category->present()->url }}" class="{{ active('beneficios/categoria/'.$category->slug) }}">{{ $category->present()->name }}</a></li>
                                    @empty
                                    @endforelse
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="container box-space">
        <div class="row">
            @forelse ($benefits as $benefit)
                <div class="col-lg-4 col-sm-6 pb-3">
                    @include('benefits.partials.benefit', ['benefit' => $benefit, 'imageSize' => 270])
                </div>
            @empty
                @unless ($featured->count())
                    <div class="col-12">
                        @include('pages.partials.section-empty', ['section' => 'beneficios'])
                    </div><!-- .col-12 -->
                @endif
            @endforelse
            <div class="col-12">
                {{ $benefits->links() }}
            </div>
        </div>
    </div>

@endsection
