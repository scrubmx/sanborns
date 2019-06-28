<a href="{{ $benefit->present()->url }}" class="card--link">
    <div class="image-bg image-featured--lg" style="background-image: url('{{ $benefit->present()->featured_image }}');">
        <p class="tag {{ $benefit->category_id == 1 ? 'tag-primary' : 'tag-secondary' }}">{{ $benefit->present()->category }}</p>
    </div>
    <div class="featured-content">
        <h5 class="featured-content--title mt-2">{{ $benefit->discount }} / {{ $benefit->present()->title }}</h5>
        <p class="featured-content--date d-flex align-items-center text-small">
            <img src="{{ asset('images/icons/calendar.svg') }}" class="svg svg--sm text-secondary mr-1" alt="Calendario">
            Vigencia: {{ $benefit->present()->valid_to }}
        </p>
        <span class="btn btn-primary">Obtener</span>
    </div>
</a>
