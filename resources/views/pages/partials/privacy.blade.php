@extends('pages.legals')

@section('body')

    <h3 class="text-secondary font-weight-bold">Avisos de privacidad</h3>

    {!! isset($privacy->content) ? $privacy->content : '' !!}

@endsection
