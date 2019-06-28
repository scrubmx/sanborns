@extends('layouts.app')

@section('content')

    @if($contests->count())
        <div class="box-white header__scroll">
            <div class="container">
                <div class="row justify-content-lg-center">
                    <div class="col-12">
                        <div class="header__content">
                            <p class="header__title mr-4 d-inline-block">Trivias</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="container">
        <div class="row box-space justify-content-lg-center">
            <div class="col-12">
                <div class="row contest__list">

                    @if($contests->count())
                        @foreach($contests as $key => $contest)
                            <div class="col-12">
                                @include('contests.partials.contest', ['contest' => $contest, 'imageSize' => 635])
                            </div>
                        @endforeach
                    @else
                        <div class="col-12">
                            @include('pages.partials.section-empty', ['section' => 'trivias'])
                        </div><!-- .col-12 -->
                    @endif

                </div>
            </div>
        </div>
    </div>

@endsection
