<nav class="navbar navbar-expand-md navbar-light">
    <div class="container">
        <div class="custom-box position-relative">
            <a class="navbar-brand" href="{{ url('/') }}"></a>
            <!-- Responsive search -->
            <div class="nav-responsive">
                <button id="navbar-toggler" class="navbar-toggler collapsed" type="button" data-toggle="collapse" data-target="#navbar-collapse" aria-controls="navbar-collapse" aria-expanded="false" aria-label="Toggle navigation">
                    <i id="nav-bars"></i>
                </button>
            </div>
            <!-- End responsive search -->
            <div class="collapse navbar-collapse justify-content-end" id="navbar-collapse">
                <div class="w-100 d-md-flex align-items-md-center justify-content-md-start flex-md-row-reverse">
                    <ul class="navbar-nav navbar-user flex-row justify-content-md-end justify-content-between align-items-center">
                        @if (! Auth::check())
                            <!--User not logged-->
                            <li class="nav-item bg-primary nav-item--rounded--right nav-item--padding-x">
                                <a class="nav-link" href="{{ url('/ingresar') }}">Iniciar sesión</a>
                            </li>
                        @else
                            <!--User logged-->
                            <li class="nav-item bg-primary nav-item--padding-x d-md-none">
                                <a class="nav-link dropdown-toggle" data-toggle="collapse" href="#navbar__menu--responsive" role="button" aria-expanded="false" aria-controls="navbar__menu--responsive">Mi cuenta</a>
                            </li>
                            <li class="nav-item bg-primary nav-item--rounded--right nav-item--padding-x dropdown d-none d-md-block">
                                <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#">Mi cuenta</a>
                                <div class="dropdown-menu dropdown-menu-right header__dropdown">
                                    <a href="{{ url('/mi-cuenta') }}"
                                        class="dropdown-item header__dropdown header__buttons header__dropdown-buttons">
                                        <i class="fa fa-user"></i>
                                        Ir a mi cuenta
                                    </a>
                                    @if(auth()->user()->isAdmin())
                                        <div class="dropdown-divider header__dropdown-divider"></div>
                                        <a href="{{ url('/dashboard') }}"
                                            class="dropdown-item header__dropdown header__buttons header__dropdown-buttons">
                                            <i class="fa fa-cog"></i>
                                            Dashboard
                                        </a>
                                    @endif
                                    <div class="dropdown-divider header__dropdown-divider"></div>
                                    <a href="{{ url('/logout') }}"
                                        class="dropdown-item header__dropdown header__buttons header__dropdown-buttons">
                                        <i class="fa fa-sign-out"></i>
                                        Salir
                                    </a>
                                </div>
                            </li>
                        @endif
                    </ul>
                    <ul class="navbar-nav nav-links">
                        @if (Auth::check())
                            <li class="nav-item">
                                <div class="collapse navbar__menu--responsive" id="navbar__menu--responsive">
                                    <a href="{{ url('/mi-cuenta') }}"
                                    class="dropdown-item header__dropdown header__buttons header__dropdown-buttons text-center">
                                        <i class="fa fa-user"></i>
                                        Ir a mi cuenta
                                    </a>
                                    @if(auth()->user()->isAdmin())
                                        <div class="dropdown-divider header__dropdown-divider"></div>
                                        <a href="{{ url('/dashboard') }}"
                                        class="dropdown-item header__dropdown header__buttons header__dropdown-buttons text-center">
                                            <i class="fa fa-cog"></i>
                                            Dashboard
                                        </a>
                                    @endif
                                    <div class="dropdown-divider header__dropdown-divider"></div>
                                    <a href="{{ url('/logout') }}"
                                        class="dropdown-item header__dropdown header__buttons header__dropdown-buttons text-center">
                                        <i class="fa fa-sign-out"></i>
                                        Salir
                                    </a>
                                </div>
                            </li>
                        @endif
                        <li class="nav-item border-top--secondary {{ request()->is('revista/*') ? 'active' : '' }} {{ request()->is('revista*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ url('/revista') }}">Revista</a>
                        </li>
                        <li class="nav-item {{ request()->is('beneficios/*') ? 'active' : '' }} {{ request()->is('beneficios*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ url('/beneficios') }}">Beneficios</a>
                        </li>
                        <li class="nav-item {{ request()->is('boletos/*') ? 'active' : '' }} {{ request()->is('boletos*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ url('/boletos') }}">Boletos</a>
                        </li>
                        <li class="nav-item {{ request()->is('experiencias/*') ? 'active' : '' }} {{ request()->is('experiencias*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ url('/experiencias') }}">Experiencias</a>
                        </li>
                        <li class="nav-item {{ request()->is('concursos/*') ? 'active' : '' }} {{ request()->is('concursos*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ url('/concursos') }}">Trivias</a>
                        </li>
                    </ul>
                    <form action="#" class="form-navbar_search position-relative">
                        <i class="fa fa-search nav--search text-warning" aria-hidden="true"></i>
                        <input type="text" name="search" class="form-control text-small" placeholder="Buscar">
                        <button type="submit" class="d-none"></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>
