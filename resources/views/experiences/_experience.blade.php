<div class="col-md-6 col-lg-4 col-xl-3 py-2">
    <div class="card h-100">
        <a href="{{ route('experiences.show', $experience) }}" class="stretched-link" title="{{ $experience->present()->title }}">
            <img class="card-img-top rounded" src="{{ $experience->present()->image_index }}" alt="{{ $experience->present()->title }}">
            <a href="#" class="badge badge-primary font-weight-normal position-absolute sticky-top m-3 px-2">
                {{ $experience->present()->tag }}
            </a>
            <div class="card-body mt-2">
                <h5 class="card-title">{{ $experience->present()->title }}</h5>
                <p class="card-text text-muted mt-1">
                    {{ $experience->present()->excerpt }}
                </p>
            </div>
            <div class="card-footer">
                <div class="d-flex align-items-center mt-2">
                    <svg class="text-primary mr-1" width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path fill="currentColor" fill-rule="evenodd" d="M1 3.995C1 2.893 1.893 2 2.995 2h14.01C18.107 2 19 2.893 19 3.995v14.01A1.995 1.995 0 0117.005 20H2.995A1.995 1.995 0 011 18.005V3.995zM3 6h14v12H3V6zm2-6h2v2H5V0zm8 0h2v2h-2V0zM5 9h2v2H5V9zm0 4h2v2H5v-2zm4-4h2v2H9V9zm0 4h2v2H9v-2zm4-4h2v2h-2V9zm0 4h2v2h-2v-2z"></path>
                    </svg>
                    <time datetime="{{ $experience->expires_at }}">
                        Vigencia: {{ $experience->present()->expires_at }}
                    </time>
                </div>
                <div class="d-flex align-items-center mt-2">
                    <svg class="text-primary mr-1" width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path fill="currentColor" fill-rule="evenodd" d="M10 20s7-9.134 7-13A7 7 0 003 7c0 3.866 7 13 7 13zm0-11a2 2 0 100-4 2 2 0 000 4z"></path>
                    </svg>
                    <data value="{{ $experience->location }}">
                        {{ $experience->present()->location }}
                    </data>
                </div>
            </div>
        </a>
    </div>
</div>
