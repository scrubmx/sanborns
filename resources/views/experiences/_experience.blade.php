<div class="col-sm-6 col-md-4 py-2">
    <div class="card h-100">
        <a href="{{ route('experiences.show', $experience) }}" class="stretched-link">
            <img class="card-img-top rounded" src="{{ $experience->present()->image_index }}" alt="{{ $experience->present()->title }}">
            <a href="#" class="badge badge-primary font-weight-normal position-absolute sticky-top m-3 px-2">
                {{ $experience->present()->tag }}
            </a>
            <div class="card-body">
                <p class="card-text text-muted mt-1">
                    <svg class="svg-icon text-primary mr-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M1 3.995C1 2.893 1.893 2 2.995 2h14.01C18.107 2 19 2.893 19 3.995v14.01A1.995 1.995 0 0117.005 20H2.995A1.995 1.995 0 011 18.005V3.995zM3 6h14v12H3V6zm2-6h2v2H5V0zm8 0h2v2h-2V0zM5 9h2v2H5V9zm0 4h2v2H5v-2zm4-4h2v2H9V9zm0 4h2v2H9v-2zm4-4h2v2h-2V9zm0 4h2v2h-2v-2z"></path>
                    </svg>
                    Vigencia: {{ $experience->present()->expires_at }}
                </p>
                <h5 class="card-title">{{ $experience->present()->title }}</h5>
            </div>
        </a>
    </div>
</div>
