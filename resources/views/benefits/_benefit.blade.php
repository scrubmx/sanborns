<a href="{{ $benefit->present()->url }}" class="card--link">
    <div class="image-bg image-featured--lg" style="background-image: url('{{ $benefit->present()->featured_image }}');">
        <p class="tag">{{ $benefit->present()->tag }}</p>
    </div>
    <div class="featured-content">
        <h5 class="featured-content--title mt-2">
            {{ $benefit->present()->discount }} / {{ $benefit->present()->title }}
        </h5>
        <p class="featured-content--date d-flex align-items-center text-small">
            <img src="/mages/icons/calendar.svg" class="svg svg--sm text-secondary mr-1" alt="Calendario">
            <span>Vigencia: {{ $benefit->present()->expires_at }}</span>
        </p>
        <span class="btn btn-primary">Obtener</span>
    </div>
</a>
