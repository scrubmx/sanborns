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
            <form class="col-lg-7" action="{{ route('contact.store') }}" method="POST">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="pl-lg-3">
                    {!! isset($contact->content) ? $contact->content : '' !!}
                    <p class="text-gray">No dudes en escribir</p>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Nombre</label>
                                <input type="text" id="name" class="form-control" aria-describedby="name" placeholder="Nombre completo" name="name" value="" required autofocus>
                            </div>
                        </div>
                        <div class="col-md-6 ml-auto">
                            <div class="form-group">
                                <label for="email">Correo Electrónico</label>
                                <input type="email" id="email" class="form-control" aria-describedby="email" placeholder="Escribe tu correo electrónico" name="email" value="" required autofocus>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="message">Mensaje</label>
                                <textarea id="message" class="form-control" placeholder="Escibe tu mensaje" name="message" value="" rows="5" cols="50" required autofocus></textarea>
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
                        <ul class="list-unstyled">
                            <li class="sidebar--title">Teléfono</li>
                            <li class="sidebar--info">
                                <a href="tel:5555406843">(55) 5540-6843</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
