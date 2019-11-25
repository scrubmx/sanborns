<div class="card mb-5">
    <div class="row no-gutters">
        <div class="col-md-4 position-relative">
            <a href="{{ route('benefits.show', $benefit) }}">
                <img src="{{ $benefit->present()->image_show }}" class="card-img-left rounded" alt="{{ $benefit->present()->title }}">
            </a>
        </div>
        <div class="col-md-8">
            <div class="card-body pl-0 pl-md-3 pt-3 pt-md-0">
                <h5 class="card-title">
                    <a href="{{ route('benefits.show', $benefit) }}">
                        {{ $benefit->present()->title }}
                    </a>
                </h5>
                <p class="card-text">
                    {{ $benefit->present()->excerpt }}<br>
                    <small class="text-muted">Valido al: {{ $benefit->present()->expires_at }}</small>
                </p>
            </div><!-- card-body -->
            <div class="card-footer pl-0 pl-md-3 pt-2">
                <a href="#"  class="btn btn-outline-secondary px-2 mr-4" title="Información">
                    <svg class="mt-n1" width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path fill="currentColor" fill-rule="evenodd" d="M2.929 17.071c3.905 3.905 10.237 3.905 14.142 0 3.905-3.905 3.905-10.237 0-14.142-3.905-3.905-10.237-3.905-14.142 0-3.905 3.905-3.905 10.237 0 14.142zm12.728-1.414A8 8 0 104.343 4.343a8 8 0 0011.314 11.314zM9 11V9h2v6H9v-4zm0-6h2v2H9V5z"></path>
                    </svg>
                </a>
                <a href="#" class="btn btn-outline-secondary px-2 mr-4" title="Calendario">
                    <svg class="mt-n1" width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path fill="currentColor" fill-rule="evenodd" d="M1 3.995C1 2.893 1.893 2 2.995 2h14.01C18.107 2 19 2.893 19 3.995v14.01A1.995 1.995 0 0117.005 20H2.995A1.995 1.995 0 011 18.005V3.995zM3 6h14v12H3V6zm2-6h2v2H5V0zm8 0h2v2h-2V0zM5 9h2v2H5V9zm0 4h2v2H5v-2zm4-4h2v2H9V9zm0 4h2v2H9v-2zm4-4h2v2h-2V9zm0 4h2v2h-2v-2z"></path>
                    </svg>
                </a>
                <!--    
                <a href="#" class="btn btn-outline-secondary px-2 mr-4" title="wallet">
                    <svg class="mt-n1" width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path fill="currentColor" fill-rule="evenodd" d="M0 3.994C0 2.893.893 2 1.995 2h15.012c.548 0 .993.444.993 1v1H2v1h17.007c.548 0 .993.447.993.999v9.998A2.001 2.001 0 0118.01 18H1.99C.892 18 0 17.105 0 16.006V3.994zM16.5 13a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                    </svg>
                </a>
                -->
                <a href="{{ route('benefits.pdf', $benefit) }}" class="btn btn-outline-secondary px-2 mr-4" target="_blank" rel="noopener noreferrer nofollow" title="Imprimir">
                    <svg class="mt-n1 mr" width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path fill="currentColor" fill-rule="evenodd" d="M16 16h4V6H0v10h4v-6h12v6zM4 10h12v10H4V10zm2 2h8v6H6v-6zM4 0h12v5H4V0zM2 8h2v2H2V8zm4 0h2v2H6V8z"></path>
                    </svg>
                </a>
                <form action="{{ route('account.benefits.destroy', $benefit) }}" method="POST" class="d-inline-block" role="form">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="_method" value="DELETE">
                    <btn-confirm class="btn btn-outline-secondary px-2 mr-4" title="Eliminar">
                        <svg class="mt-n1" width="15" height="15" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill="currentColor" fill-rule="evenodd" d="M2 2h16v2H2V2zm6-2h4l2 2H6l2-2zM3 6h14l-1 14H4L3 6zm5 2h1v10H8V8zm3 0h1v10h-1V8z"></path>
                        </svg>
                    </btn-confirm>
                </form>
            </div><!-- card-footer -->
        </div><!-- .col -->
    </div><!-- .row -->
</div><!-- .card -->
