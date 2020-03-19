<nav class="nav flex-column d-none d-lg-block text-uppercase font-weight-bold small">
    <a href="/account" class="nav-link nav-link-gray mb-2 {{ request()->is('account') ? 'active' : '' }}">
        <svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
            <path fill="currentColor" fill-rule="evenodd" d="M10 20c5.523 0 10-4.477 10-10S15.523 0 10 0 0 4.477 0 10s4.477 10 10 10zM7 6.002A3.003 3.003 0 0110 3c1.657 0 3 1.339 3 3.002v1.996A3.003 3.003 0 0110 11c-1.657 0-3-1.339-3-3.002V6.002zm-3.653 8.442A15.941 15.941 0 0110 13c2.374 0 4.627.517 6.653 1.444A7.992 7.992 0 0110 18a7.992 7.992 0 01-6.653-3.556z"></path>
        </svg>
        <span class="ml-3 font-weight-normal">Mi Cuenta</span>
    </a>
    <a href="/account/subscription" class="nav-link nav-link-gray mb-2 {{ request()->is('account/subscription*') ? 'active' : '' }}">
        <svg  width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
            <path fill="currentColor" fill-rule="evenodd" d="M18 9.87V20H2V9.87c.309.085.643.13 1 .13a4.25 4.25 0 002-.508V14h10V9.493c.606.323 1.29.507 2 .507a3.78 3.78 0 001-.13zM3 0L.95 6.152C.422 7.73 1.342 9 3 9c1.653 0 3.148-1.33 3.33-2.972L7 0H3zm5 0l-.7 6.3C7.135 7.786 8.217 9 9.72 9h.56c1.506 0 2.586-1.209 2.42-2.7L12 0H8zm5 0l.67 6.028C13.852 7.672 15.343 9 17 9c1.653 0 2.575-1.275 2.05-2.848L17 0h-4z"></path>
        </svg>
        <span class="ml-3 font-weight-normal">Suscripción</span>
    </a>
    <a href="/account/benefits" class="nav-link nav-link-gray mb-2 {{ request()->is('account/benefits*') ? 'active' : '' }}">
        <svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
            <path fill="currentColor" d="M14.83 4H20v6h-1v10H1V10H0V4h5.17A3 3 0 0110 .76 3 3 0 0114.83 4zM8 10H3v8h5v-8zm4 0v8h5v-8h-5zM8 6H2v2h6V6zm4 0v2h6V6h-6zM8 4a1 1 0 100-2 1 1 0 000 2zm4 0a1 1 0 100-2 1 1 0 000 2z"></path>
        </svg>
        <span class="ml-3 font-weight-normal">Beneficios</span>
    </a>
    <a href="/account/tickets" class="nav-link nav-link-gray mb-2 {{ request()->is('account/tickets*') ? 'active' : '' }}">
        <svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
            <path fill="currentColor" fill-rule="evenodd" d="M20 12v5H0v-5a2 2 0 100-4V3h20v5a2 2 0 100 4zM3 5h14v10H3V5zm7 7.083l-2.924 2.035 1.031-3.41-2.839-2.152 3.562-.073L10 5.118l1.17 3.365 3.562.073-2.84 2.152 1.032 3.41L10 12.083z"></path>
        </svg>
        <span class="ml-3 font-weight-normal">Boletos</span>
    </a>
    <a href="/account/experience" class="nav-link nav-link-gray mb-3 {{ request()->is('account/experience*') ? 'active' : '' }}">
        <svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
            <path fill="currentColor" fill-rule="evenodd" d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"></path>
        </svg>
        <span class="ml-3 font-weight-normal">Experiencias</span>
    </a>
</nav>

<div class="d-block d-lg-none">
    <button class="btn btn-outline-secondary dropdown-toggle btn-block mb-4" type="button" data-toggle="collapse" data-target="#collapseNav" aria-expanded="false" aria-controls="collapseNav">
        Mi Cuenta
    </button>
    <div class="collapse bg-white shadow rounded mb-4 py-3" id="collapseNav">
        <a href="/account" class="nav-link nav-link-gray mb-2 {{ request()->is('account') ? 'active' : '' }}">
            <svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                <path fill="currentColor" fill-rule="evenodd" d="M10 20c5.523 0 10-4.477 10-10S15.523 0 10 0 0 4.477 0 10s4.477 10 10 10zM7 6.002A3.003 3.003 0 0110 3c1.657 0 3 1.339 3 3.002v1.996A3.003 3.003 0 0110 11c-1.657 0-3-1.339-3-3.002V6.002zm-3.653 8.442A15.941 15.941 0 0110 13c2.374 0 4.627.517 6.653 1.444A7.992 7.992 0 0110 18a7.992 7.992 0 01-6.653-3.556z"></path>
            </svg>
            <span class="ml-3 font-weight-normal">Mi Cuenta</span>
        </a>
        <a href="/account/subscription" class="nav-link nav-link-gray mb-2 {{ request()->is('account/subscription*') ? 'active' : '' }}">
            <svg  width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                <path fill="currentColor" fill-rule="evenodd" d="M18 9.87V20H2V9.87c.309.085.643.13 1 .13a4.25 4.25 0 002-.508V14h10V9.493c.606.323 1.29.507 2 .507a3.78 3.78 0 001-.13zM3 0L.95 6.152C.422 7.73 1.342 9 3 9c1.653 0 3.148-1.33 3.33-2.972L7 0H3zm5 0l-.7 6.3C7.135 7.786 8.217 9 9.72 9h.56c1.506 0 2.586-1.209 2.42-2.7L12 0H8zm5 0l.67 6.028C13.852 7.672 15.343 9 17 9c1.653 0 2.575-1.275 2.05-2.848L17 0h-4z"></path>
            </svg>
            <span class="ml-3 font-weight-normal">Suscripción</span>
        </a>
        <a href="/account/benefits" class="nav-link nav-link-gray mb-2 {{ request()->is('account/benefits*') ? 'active' : '' }}">
            <svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                <path fill="currentColor" d="M14.83 4H20v6h-1v10H1V10H0V4h5.17A3 3 0 0110 .76 3 3 0 0114.83 4zM8 10H3v8h5v-8zm4 0v8h5v-8h-5zM8 6H2v2h6V6zm4 0v2h6V6h-6zM8 4a1 1 0 100-2 1 1 0 000 2zm4 0a1 1 0 100-2 1 1 0 000 2z"></path>
            </svg>
            <span class="ml-3 font-weight-normal">Beneficios</span>
        </a>
        <a href="/account/tickets" class="nav-link nav-link-gray mb-2 {{ request()->is('account/tickets*') ? 'active' : '' }}">
            <svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                <path fill="currentColor" fill-rule="evenodd" d="M20 12v5H0v-5a2 2 0 100-4V3h20v5a2 2 0 100 4zM3 5h14v10H3V5zm7 7.083l-2.924 2.035 1.031-3.41-2.839-2.152 3.562-.073L10 5.118l1.17 3.365 3.562.073-2.84 2.152 1.032 3.41L10 12.083z"></path>
            </svg>
            <span class="ml-3 font-weight-normal">Boletos</span>
        </a>
        <a href="/account/experience" class="nav-link nav-link-gray mb-2 {{ request()->is('account/experience*') ? 'active' : '' }}">
            <svg width="18" height="18" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                <path fill="currentColor" fill-rule="evenodd" d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"></path>
            </svg>
            <span class="ml-3 font-weight-normal">Experiencias</span>
        </a>
    </div>
</div>
