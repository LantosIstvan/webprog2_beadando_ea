{{-- https://getbootstrap.com/docs/5.3/content/tables/ --}}
<div class="table-responsive">
    <table class="table table-striped table-bordered border-secondary-subtle">
        <thead>
            <tr>
                <th scope="col">{{ request()->routeIs('adatbazis.*') ? "Cikkszám" : "Árukód" }}</th>
                <th scope="col">Termékfotó</th>
                <th scope="col">Név</th>
                @if(request()->routeIs('adatbazis.*'))
                    <th scope="col">Kategória</th>
                @endif
                <th scope="col">Mértékegység</th>
                @if(request()->routeIs('adatbazis.*'))
                    <th scope="col">Mennyiség</th>
                @endif
                <th scope="col">Egységár</th>
                @if(request()->routeIs('adatbazis.*'))
                    <th scope="col">Bevétel</th>
                @endif
                @if(request()->routeIs('crud.*'))
                    <th scope="col">Műveletek</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <th scope="row">{{ request()->routeIs('adatbazis.*') ? $product->product_code : $product->getKey() }}</th>
                    <td>
                        <img
                            src="{{ asset($product->product_pic) }}"
                            alt="{{ $product->nev }}"
                            class="img-fluid img-thumbnail"
                            style="max-width: 100px;"
                        >
                    </td>
                    <td>{{ $product->nev }}</td>
                    @if(request()->routeIs('adatbazis.*'))
                        <td>{{ optional($product->category)->kat_nev }}</td>
                    @endif
                    <td>{{ $product->egyseg }}</td>
                    @if(request()->routeIs('adatbazis.*'))
                        <td>{{ optional($product->sale)->mennyiseg ? optional($product->sale)->mennyiseg : '—' }}</td>
                    @endif
                    <td>{{ number_format($product->ar, 0, ',', ' ') . ' Ft'}}</td>
                    @if(request()->routeIs('adatbazis.*'))
                        <td>{{ $product->osszeg ? number_format($product->osszeg, 0, ',', ' ') . ' Ft' : '—' }}</td>
                    @endif

                    @if(request()->routeIs('crud.*'))
                        <td class="text-nowrap">
                            <!-- Szerkesztés: kulcs átadása -->
                            <a href="{{ route('crud.edit', $product->getKey()) }}" class="btn btn-sm btn-outline-primary me-1">Szerkesztés</a>
                            <!-- Törlés: szintén kulccsal -->
                            <form action="{{ route('crud.destroy', $product->getKey()) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Biztos törli az árut?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Törlés</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ request()->routeIs('crud.*') ? 6 : 8 }}" class="text-center text-muted py-4">Nincs megjeleníthető adat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
