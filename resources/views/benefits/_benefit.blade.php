<div class="col-sm-6 col-lg-4 py-2 isotope-item {{ $benefit->type }}">
    <div class="card h-100">
        <a href="{{ route('benefits.show', $benefit) }}" class="stretched-link" title="{{ $benefit->present()->title }}">
            <img class="card-img-top rounded" src="{{ $benefit->present()->image_index }}" alt="{{ $benefit->present()->title }}">
            <span class="badge badge-primary d-block font-weight-normal position-absolute sticky-top m-3 px-2">
                {{ $benefit->present()->type }}
            </span>
            <div class="card-body mt-2">
                <div class="d-flex align-items-center mb-2">
                    <svg class="text-primary mr-1" width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path fill="currentColor" fill-rule="evenodd" d="M1 3.995C1 2.893 1.893 2 2.995 2h14.01C18.107 2 19 2.893 19 3.995v14.01A1.995 1.995 0 0117.005 20H2.995A1.995 1.995 0 011 18.005V3.995zM3 6h14v12H3V6zm2-6h2v2H5V0zm8 0h2v2h-2V0zM5 9h2v2H5V9zm0 4h2v2H5v-2zm4-4h2v2H9V9zm0 4h2v2H9v-2zm4-4h2v2h-2V9zm0 4h2v2h-2v-2z"></path>
                    </svg>
                    <time datetime="{{ $benefit->expires_at }}">
                        Vigencia: {{ $benefit->present()->expires_at }}
                    </time>
                </div>
                <h5 class="card-title">{{ $benefit->present()->title }}</h5>
            </div>
        </a>
    </div>
</div>
