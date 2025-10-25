<x-mainpage>
    <section class="jarallax py-5">
        @isset($title)
            <img src="images/banner-1.jpg" class="jarallax-img" alt="{{ $title }} fejléckép">
            <div class="hero-content py-0 py-md-5">
            <div class="container-lg d-flex flex-column d-md-block align-items-center">
            <h1>{{ $title }}</h1>
            </div>
            </div>
        @endisset
    </section>

    <section class="my-5">
        <div class="container-lg">
            <div class="row">
                <div class="col-12 col-md-10 col-lg-10 mx-auto">
                    {{-- Lapozó finomhangolva: views/vendor/pagination/bootstrap-5.blade.php --}}
                    <div class="mt-3">
                        {{ $products->onEachSide(2)->links() }}
                    </div>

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
                                    <th scope="col">Végösszeg</th>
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
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">Nincs megjeleníthető adat.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $products->onEachSide(2)->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-mainpage>
