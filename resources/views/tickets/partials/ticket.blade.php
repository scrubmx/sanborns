<a href="{{ $ticket->present()->url }}">
    <div class="row">
        <div class="col-md-7">
            <img src="{{ $ticket->present()->featured_image }}" class="tickets--image" alt="{{ $ticket->present()->title }}">
        </div>
        <div class="col-md-5">
            <div class="featured-content">
                <h3 class="mt-1">{{ $ticket->present()->title }}</h3>
                <div class="list-item--description list-item--description-date">
                    <p class="featured-content--date text-small">Vigencia del boleto</p>
                    <p class="featured-content--description text-small">{{ $ticket->present()->valid_to_date }}</p>
                </div>
                <div class="list-item--description list-item--description-address">
                    <p class="featured-content--date text-small">Ubicación</p>
                    <p class="featured-content--description text-small">{{ $ticket->present()->venue }}</p>
                </div>
                @if(auth()->check() && auth()->user()->hasTicket($ticket))
                    <form action="{{ route('ticket.download', $ticket) }}">
                        {{ csrf_field() }}
                        <input type="hidden" name="_method" value="POST">
                        <button class="btn btn-lg btn-primary">Descargar ahora</button>
                    </form>
                @else
                    <span class="btn btn-lg btn-primary">Saber más</span>
                @endif
            </div>
        </div>
    </div>
</a>

