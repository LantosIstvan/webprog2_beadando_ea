<div id="siteHeader" class="row align-items-center py-3 border-bottom g-0">
    <!-- LOGÓ -->
    <div class="col-6 col-lg-2 order-1 d-flex gap-3 justify-content-center">
        <a href="{{ route('fooldal') }}" class="d-inline-flex align-items-center">
            <img src="images/logo.svg" alt="{{ config('app.name', 'Laravel') }}" class="img-fluid" style="height:41px;width:auto;">
        </a>
    </div>
    <!-- USER AKCIÓK -->
    <div class="col-6 col-lg-1 order-2 order-lg-3 d-flex justify-content-center">
        @if (Route::has('fooldal'))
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
                        @if (Route::has('fooldal'))
                            <li><a class="dropdown-item" href="{{ route('admin') }}">Admin</a></li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('kijelentkezes') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Kijelentkezés</button>
                            </form>
                        </li>
                    @else
                        <li><a class="dropdown-item" href="{{ route('bejelentkezes') }}">Bejelentkezés</a></li>
                        <li><a class="dropdown-item" href="{{ route('regisztracio') }}">Regisztráció</a></li>
                    @endauth
                </ul>
            </div>
        @endif
    </div>
    <!-- FŐ MENÜ -->
    <div class="col-12 col-lg-9 order-3 order-lg-2">
        <ul class="navbar-nav list-unstyled d-flex flex-row gap-3 gap-lg-5 justify-content-center flex-wrap align-items-center mb-0 fw-bold text-uppercase text-dark">
            @include('menu_items')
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
                @if (Route::has('fooldal'))
                    <li><a class="d-block px-4 py-3 text-decoration-none text-dark" href="{{ route('admin') }}">Admin</a></li>
                @endif
                <li class="border-top">
                    <form method="POST" action="{{ route('kijelentkezes') }}" class="m-0">
                        @csrf
                        <button type="submit" class="d-block w-100 text-start px-4 py-3 btn btn-link text-decoration-none">Kijelentkezés</button>
                    </form>
                </li>
            @else
                <li><a class="d-block px-4 py-3 text-decoration-none text-dark" href="{{ route('bejelentkezes') }}">Bejelentkezés</a></li>
                <li class="border-top"><a class="d-block px-4 py-3 text-decoration-none text-dark" href="{{ route('regisztracio') }}">Regisztráció</a></li>
            @endauth
        </ul>
    </div>
</div>
