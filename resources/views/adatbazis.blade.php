<x-mainpage>
    <section class="my-5">
        <div class="container-lg">
            <div class="row">
                @isset($title)
                    <h1>{{ $title }}</h1>
                @endisset
                <div class="col-12 col-md-10 col-lg-8 mx-auto">
                    <div class="table-responsive">
                        <!-- https://getbootstrap.com/docs/5.3/content/tables/ -->
                        <table class="table table-striped table-bordered border-secondary-subtle">
                            <thead>
                                <th scope="col">kat_kod</th>
                                <th scope="col">nev</th>
                                <th scope="col">egyseg</th>
                                <th scope="col">ar</th>
                            </thead>
                            <tbody>
                                @if(count($products) > 0)
                                    @foreach($products as $product)
                                        <tr>
                                            <th scope="row">{{ $product->kat_kod }}</th>
                                            <td>{{ $product->nev }}</td>
                                            <td>{{ $product->egyseg }}</td>
                                            <td>{{ $product->ar }}</td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-mainpage>