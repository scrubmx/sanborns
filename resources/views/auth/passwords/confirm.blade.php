@extends('layouts.app')

@section('content')
    <div class="container pt-5">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card bg-white shadow mb-3">
                    <div class="card-body px-5 py-3">
                        <h5 class="card-title text-primary font-weight-bold">{{ __('Confirm Password') }}</h5>
                        <p>{{ __('Please confirm your password before continuing.') }}</p>
                        <form method="POST" action="{{ route('password.confirm') }}">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <div class="form-group">
                                <label for="password">{{ __('Password') }}</label>
                                <password-toggle>
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                                </password-toggle>
                                @error('password')
                                    <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-block btn-primary">{{ __('Confirm Password') }}</button>
                        </form>

                        <div class="text-center my-3">
                            @if(Route::has('password.request'))
                                <a class="btn btn-link" href="{{ route('password.request') }}">{{ __('Forgot Your Password?') }}</a>
                            @endif
                            <p class="small text-muted">
                                Si tienes problemas para acceder con tu cuenta ponerte en contacto con nosotros.
                                <a href="mailto:contacto@circuloplussanborns.com" tabindex="-1">contacto@circuloplussanborns.com</a>
                            </p>
                        </div>
                    </div><!-- .card-body -->
                </div><!-- .card -->
            </div><!-- .col -->
        </div><!-- .row -->
    </div><!-- .container -->
@endsection
