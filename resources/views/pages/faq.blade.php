@extends('layouts.app')

@section('content')

    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="header__content">
                    <p class="header__title">Preguntas frecuentes</p>
                </div>
            </div>
        </div>
        <div class="row box-space">
            <div class="col-12 pl-md-4">
                @forelse($faqs as $faq)
                    <p class="faq--question">{{ $faq->title }}</p>
                    <div class="faq--answer mb-3">{!! $faq->content !!}</div>
                @empty
                @endforelse
            </div>
        </div>
    </div>

@endsection
