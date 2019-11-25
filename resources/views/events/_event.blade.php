<div class="col-12 pt-4">
    <div class="card">
        <div class="row">
            <div class="col-md-7 position-relative">
                <a href="{{ route('events.show', $event) }}" title="{{ $event->present()->title }}">
                    <img src="{{ $event->present()->image_index }}" class="img-fluid rounded h-100" alt="{{ $event->present()->title }}">
                </a>
            </div>
            <div class="col-md-5">
                <div class="card-body mt-3 mt-md-0">
                    <h5 class="card-title">{{ $event->present()->title }}</h5>
                    <div class="d-flex align-items-center mb-2">
                        <svg class="text-primary mr-1" width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill="currentColor" fill-rule="evenodd" d="M1 3.995C1 2.893 1.893 2 2.995 2h14.01C18.107 2 19 2.893 19 3.995v14.01A1.995 1.995 0 0117.005 20H2.995A1.995 1.995 0 011 18.005V3.995zM3 6h14v12H3V6zm2-6h2v2H5V0zm8 0h2v2h-2V0zM5 9h2v2H5V9zm0 4h2v2H5v-2zm4-4h2v2H9V9zm0 4h2v2H9v-2zm4-4h2v2h-2V9zm0 4h2v2h-2v-2z"></path>
                        </svg>
                        <time datetime="{{ $event->expires_at }}">
                            Vigencia: {{ $event->present()->expires_at }}
                        </time>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <svg class="text-primary mr-1" width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill="currentColor" fill-rule="evenodd" d="M10 20s7-9.134 7-13A7 7 0 003 7c0 3.866 7 13 7 13zm0-11a2 2 0 100-4 2 2 0 000 4z"></path>
                        </svg>
                        {{ $event->present()->city }}
                    </div>
                    <a href="{{ route('events.show', $event) }}" class="btn btn-primary my-3">Saber más</a>
                </div>
            </div>
        </div>
    </div>
</div>
