@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-3">
                @include('account._sidebar')
            </div>
            <div class="col-lg-9">
                <div class="card bg-white shadow-sm">
                    <div class="card-header border-bottom px-5 py-3 text-uppercase">Experiencias</div>
                    <div class="card-body p-4 p-sm-5">
                        @each('account.partials._experience', $user->experiences, 'experience', 'account.partials._empty')
                    </div><!-- .card-body -->
                </div><!-- .card -->
            </div><!-- .col -->
        </div><!-- .row -->
    </div><!-- .container -->
@endsection
