{{-- https://getbootstrap.com/docs/5.3/content/tables/ --}}
<div class="table-responsive">
    <table class="table table-striped table-bordered border-secondary-subtle">
        <thead>
            <tr>
                <th scope="col">Cikkszám</th>
                <th scope="col">Termékfotó</th>
                <th scope="col">Név</th>
                <th scope="col">Kategória</th>
                <th scope="col">Mértékegység</th>
                <th scope="col">Mennyiség</th>
                <th scope="col">Egységár</th>
                <th scope="col">Bevétel</th>
                @if(request()->routeIs('crud.*'))
                    <th scope="col">Műveletek</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <th scope="row">{{ $product->product_code }}</th>
                    <td>
                        <img
                            src="{{ asset($product->product_pic) }}"
                            alt="{{ $product->nev }}"
                            class="img-fluid img-thumbnail"
                            style="max-width: 100px;"
                        >
                    </td>
                    <td>{{ $product->nev }}</td>
                    <td>{{ optional($product->category)->kat_nev }}</td>
                    <td>{{ $product->egyseg }}</td>
                    <td>{{ optional($product->sale)->mennyiseg }}</td>
                    <td>{{ number_format($product->ar, 0, ',', ' ') . ' Ft'}}</td>
                    <td>{{ $product->osszeg ? number_format($product->osszeg, 0, ',', ' ') . ' Ft' : '—' }}</td>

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
                    <td colspan="{{ request()->routeIs('crud.*') ? 9 : 8 }}" class="text-center text-muted py-4">Nincs megjeleníthető adat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
