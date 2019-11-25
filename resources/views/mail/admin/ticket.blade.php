@component('mail::message')

# @lang('Hello!')

{{ $ticket->user->name }} redimió un nuevo boleto

@component('mail::table')
<div class="table-responsive">
<table>
    <tr>
        <td style="width: 80px; min-width: 80px;">Nombre</td>
        <td>
            <a href="{{ url('admin/resources/users/'.$ticket->user_id) }}">
                <span class="text-truncate">{{ $ticket->user->present()->name }}</span>
            </a>
        </td>
    </tr>
    <tr>
        <td style="width: 80px; min-width: 80px;">Correo</td>
        <td>
            <a href="mailto:{{ $ticket->user->email }}">
                {{ $ticket->user->present()->email }}
            </a>
        </td>
    </tr>
    <tr>
        <td style="width: 80px; min-width: 80px;">Teléfono</td>
        <td>
            @if($ticket->user->phone)
                <a href="tel:{{ $ticket->user->phone }}">
                    <span class="text-truncate">{{ $ticket->user->present()->phone }}</span>
                </a>
            @else
                <span>&mdash;</span>
            @endif
        </td>
    </tr>
    <tr>
        <td style="width: 80px; min-width: 80px;">Evento</td>
        <td>
            <a href="{{ url('admin/resources/events/'.$ticket->event_id) }}">
                <span class="text-truncate">{{ $ticket->event->present()->title }}</span>
            </a>
        </td>
    </tr>
    <tr>
        <td style="width: 80px; min-width: 80px;">Folio</td>
        <td>{{ $ticket->present()->folio }}</td>
    </tr>
</table>
</div>
@endcomponent

@lang('Regards'),<br>
{{ config('app.name') }}

@endcomponent
