@extends('layouts.app')

@section('content')

    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="header__content">
                    <p class="header__title">Contáctanos</p>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row box-space mb-5">
            <form class="col-lg-7" action="{{ route('contact.create') }}" method="POST">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="pl-lg-3">
                    <div class="mb-4">
                        <h5>¡Acércate, queremos saber de ti!</h5>
                        <p class="text-gray">Envíanos tus comentarios, dudas o sugerencias y nos pondremos en contacto contigo.</p>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Nombre</label>
                                <input type="text" id="name" name="name" class="form-control" placeholder="Nombre completo" required autofocus>
                            </div>
                        </div>
                        <div class="col-md-6 ml-auto">
                            <div class="form-group">
                                <label for="email">Correo Electrónico</label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="Escribe tu correo electrónico" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="body">Mensaje</label>
                                <textarea id="body" name="body" class="form-control" placeholder="Escribe tu mensaje" rows="5" cols="50" required></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 text-md-right text-center">
                            <button type="submit" class="btn btn-primary">Enviar</button>
                        </div>
                    </div>
                </div>
            </form>
            <!-- The hive team info -->
            <div class="offset-lg-1 col-lg-4 pb-md-3 pb-4 pt-4 pt-lg-0">
                <div class="box-sidebar box-white">
                    <div class="sidebar">
                        <dl class="p-2">
                            <dt>Teléfono</dt>
                            <dd class="mt-2"><a href="tel:5555406843">(55) 5540-6843</a></dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
