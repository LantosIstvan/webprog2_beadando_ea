<li class="nav-item {{ Request::is('/') || Request::is('fooldal*') ? 'active' : '' }}">
    <a href="{{ route('fooldal.index') }}" class="nav-link">Főoldal</a>
</li>
<li class="nav-item {{ Request::is('adatbazis*') ? 'active' : '' }}">
    <a href="{{ route('adatbazis.index') }}" class="nav-link">Adatbázis</a>
</li>
<li class="nav-item {{ Request::is('diagram*') ? 'active' : '' }}">
    <a href="{{ route('diagram.index') }}" class="nav-link">Diagram</a>
</li>
<li class="nav-item {{ Request::is('crud*') ? 'active' : '' }}">
    <a href="{{ route('crud.index') }}" class="nav-link">CRUD</a>
</li>
<li class="nav-item {{ Request::is('kapcsolat*') ? 'active' : '' }}">
    <a href="{{ route('kapcsolat.index') }}" class="nav-link">Kapcsolat</a>
</li>
@if (Route::has('login'))
    @auth
        <li class="nav-item {{ Request::is('uzenetek*') ? 'active' : '' }}">
            <a href="{{ route('uzenetek.index') }}" class="nav-link">Üzenetek</a>
        </li>
        @if (auth()->user()->role == 1)
            <li class="nav-item {{ Request::is('admin*') ? 'active' : '' }}">
                <a href="{{ route('admin.index') }}" class="nav-link">Admin</a>
            </li>
        @endif
    @endauth
@endif
