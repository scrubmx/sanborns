<div class="contest__container">
    @if (Auth::check() and Auth::user()->isAuthorized())
        <a href="{{ url('/concursos').'/'.$contest->present()->slug }}">
    @elseif (Auth::check() and ! Auth::user()->isAuthorized())
        <a href="{{ route('profile.show') }}#micuenta-reactivate">
    @else
        <a href="{{ route('session.show') }}">
    @endif
        <div class="row">
            <div class="col-md-7">
                <img src="{{ $contest->present()->single_image($imageSize) }}" class="tickets--image" alt="{{ $contest->present()->title }}">
            </div>
            <div class="col-md-5">
                <div class="featured-content">
                    <span class="text-capitalize {{ $contest->present()->category_id == 1 ? 'tag-primary' : 'tag-secondary' }}">{{ $contest->category }}</span>
                    <h3 class="mt-3 mb-3 h-auto">{{ $contest->present()->title }}</h3>
                    <p class="text-success mb-3 h-auto">{{ $contest->present()->excerpt }}</p>
                    <div class="list-item--description list-item--description-date">
                        <p class="featured-content--date text-small">Vigencia de la trivia</p>
                        <p class="featured-content--description text-small">{{ $contest->present()->closing_at }}</p>
                    </div>
                    <span class="btn btn-primary btn-lg">Saber más</span>
                </div>
            </div>
        </div>
    </a>
</div>
