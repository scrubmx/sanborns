@extends('pages.legals')

@section('body')

    <h3 class="text-secondary font-weight-bold">Términos y condiciones</h3>

    {!! isset($term->content) ? $term->content : '' !!}

@endsection
