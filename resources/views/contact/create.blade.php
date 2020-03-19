@extends('layouts.app')

@section('content')
    <div class="container pt-5">
        <div class="row justify-content-lg-center">
            <div class="col-lg-10">
                <div class="card bg-white shadow mb-3">
                    <div class="row no-gutters">
                        <div class="col-sm-5 d-none d-sm-block">
                            <img class="card-img-left" src="/images/contact.jpg" alt="Sanborns Contacto">
                        </div>
                        <div class="col-sm-7">
                            <div class="card-body px-4 px-md-5 py-3">
                                <h5 class="card-title text-primary font-weight-bold">Contáctanos</h5>
                                <p class="text-muted font-weight-lighter">Envíanos tus comentarios, dudas o sugerencias y nos pondremos en contacto contigo.</p>
                                <form action="{{ route('login') }}" method="POST" role="form">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <div class="form-group">
                                        <label for="name">Nombre</label>
                                        <input type="email" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" maxlength="191" autocomplete="name" required autofocus>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="email">Correo electrónico</label>
                                        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" maxlength="191" autocomplete="email" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="body">Mensaje</label>
                                        <textarea id="body" name="body" class="form-control" placeholder="Escribe tu mensaje" rows="3" cols="50" required>{{ old('body') }}</textarea>
                                    </div>
                                    <button type="submit" id="login__submit" class="btn btn-block btn-primary">Enviar</button>
                                </form>
                                <p class="small text-muted text-center my-3">
                                    Centro de atención a clientes: <a href="tel:5555406843">(55) 5540-6843</a>.<br>
                                    De lunes a viernes de 9:00 a 21:00 horas<br>
                                    sábado y domingo de 9:00 a 20:00 horas.
                                </p>
                            </div><!-- .card-body -->
                        </div><!-- .col -->
                    </div><!-- .row -->
                </div><!-- .card -->
            </div><!-- .col -->
        </div><!-- .row -->
    </div><!-- .container -->
@endsection
