@if (Route::has('login'))
    <div id="siteHeader" class="row align-items-center py-3 border-bottom g-0">
        <!-- LOGÓ -->
        <div class="col-6 col-lg-2 order-1 d-flex gap-3 justify-content-center">
            <a href="{{ route('fooldal.index') }}" class="d-inline-flex align-items-center">
                <img src="{{ asset('images/logo.svg') }}" alt="{{ config('app.name', 'Laravel') }}" class="img-fluid" style="height:41px;width:auto;">
            </a>
        </div>
        <!-- USER AKCIÓK -->
        <div class="col-6 col-lg-1 order-2 order-lg-3 d-flex justify-content-center">
            <!-- MOBIL: OFFCANVAS (látszik < lg) -->
            <a class="p-2 d-inline-flex align-items-center d-lg-none" data-bs-toggle="offcanvas" href="#userMenuOffcanvas" role="button" aria-controls="userMenuOffcanvas">
                <svg width="24" height="24" aria-hidden="true"><use xlink:href="#user"></use></svg>
                <span class="visually-hidden">Felhasználói menü</span>
            </a>
            <!-- DESKTOP: DROPDOWN (látszik ≥ lg) -->
            <div class="dropdown d-none d-lg-block">
                <a class="p-2 d-inline-flex align-items-center dropdown-toggle me-lg-3" id="userDropdownDesktop" data-bs-toggle="dropdown" aria-expanded="false" role="button">
                    <svg width="24" height="24" aria-hidden="true"><use xlink:href="#user"></use></svg>
                    <span class="visually-hidden">Felhasználói menü</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdownDesktop">
                    @auth
                        <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Kijelentkezés</button>
                            </form>
                        </li>
                    @else
                        <li><a class="dropdown-item" href="{{ route('login') }}">Bejelentkezés</a></li>
                        @if (Route::has('register'))
                            <li><a class="dropdown-item" href="{{ route('register') }}">Regisztráció</a></li>
                        @endif
                    @endauth
                </ul>
            </div>
        </div>
        <!-- FŐ MENÜ -->
        <div class="col-12 col-lg-9 order-3 order-lg-2">
            <ul class="navbar-nav list-unstyled d-flex flex-row gap-3 gap-lg-5 justify-content-center flex-wrap align-items-center mb-0 fw-bold text-uppercase text-dark">
                @include('components.navigation')
            </ul>
        </div>
    </div>

    <!-- MOBIL OFFCANVAS TARTALOM (teljes szélességű) -->
    <div class="offcanvas offcanvas-top" tabindex="-1" id="userMenuOffcanvas" aria-labelledby="userMenuOffcanvasLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="userMenuOffcanvasLabel">Felhasználói menü</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Bezárás"></button>
        </div>
        <div class="offcanvas-body p-0">
            <ul class="list-unstyled mb-0">
                @auth
                    <li><a class="d-block px-4 py-3 text-decoration-none text-dark" href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="border-top">
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="d-block w-100 text-start px-4 py-3 btn btn-link text-decoration-none">Kijelentkezés</button>
                        </form>
                    </li>
                @else
                    <li><a class="d-block px-4 py-3 text-decoration-none text-dark" href="{{ route('login') }}">Bejelentkezés</a></li>
                    @if (Route::has('register'))
                        <li class="border-top"><a class="d-block px-4 py-3 text-decoration-none text-dark" href="{{ route('register') }}">Regisztráció</a></li>
                    @endif
                @endauth
            </ul>
        </div>
    </div>
@endif
