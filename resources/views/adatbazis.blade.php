<x-mainpage>
    <section class="my-5">
        <div class="container-lg">
            <div class="row">
                @isset($title)
                    <h1>{{ $title }}</h1>
                @endisset

                <div class="col-12 col-md-10 col-lg-8 mx-auto">
                    {{-- Lapozó --}}
                    <div class="mt-3">
                        {{ $products->onEachSide(2)->links() }}
                    </div>

                    {{-- https://getbootstrap.com/docs/5.3/content/tables/ --}}
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered border-secondary-subtle">
                            <thead>
                                <tr>
                                    <th scope="col">Cikkszám</th>
                                    <th scope="col">Kategória</th>
                                    <th scope="col">Név</th>
                                    <th scope="col">Mértékegység</th>
                                    <th scope="col">Mennyiség</th>
                                    <th scope="col">Egységár</th>
                                    <th scope="col">Végösszeg</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $product)
                                    <tr>
                                        <th scope="row">{{ $product->aru_kod }}</th>
                                        <td>{{ optional($product->category)->kat_nev }}</td>
                                        <td>{{ $product->nev }}</td>
                                        <td>{{ $product->egyseg }}</td>
                                        <td>{{ optional($product->sale)->mennyiseg }}</td>
                                        <td>{{ $product->ar }} Ft</td>
                                        <td>{{ $product->osszeg ?? '—' }} Ft</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">Nincs megjeleníthető adat.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Lapozó --}}
                    <div class="mt-3">
                        {{ $products->onEachSide(2)->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-mainpage>
