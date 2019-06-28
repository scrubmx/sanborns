<p class="sidebar--title-bg">Colaboradores</p>
<div class="sidebar--height-scroll box-white px-2">
    <ul class="list-group list-group-flush my-1">
        @forelse($authors as $key => $author)
            <li class="list-group-item">
                <a href="{{ route('news.authors.index', $author->slug) }}">
                    <img src="{{ $author->present()->featured_image }}" alt="User image" class="rounded-circle mr-2">{{ $author->name }}
                </a>
            </li>
        @empty
        @endforelse
    </ul>
</div>
