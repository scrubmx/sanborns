@component('mail::message')

{{ $ticket->user->name }} redimió un boleto para: {{ $ticket->event->title }}

@component('mail::table')
|            |                               |
| ---------- | ----------------------------- |
| Nombre     | {{ $ticket->user->present()->name }}                                                              |
| Correo     | <a href="mailto:{{ $ticket->user->present()->email }}">{{ $ticket->user->present()->email }}</a>  |
| Teléfono   | <a href="tel:{{ $ticket->user->phone }}">{{ $ticket->user->present()->phone }}</a>                |
| Evento     | {{ $ticket->event->present()->title }}                                                            |
| Boleto     | {{ $ticket->present()->folio }}                                                                   |
@endcomponent

{{ config('app.name') }}
@endcomponent
