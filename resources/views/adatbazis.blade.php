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

                    @include('table_item')

                    <div class="mt-3">
                        {{ $products->onEachSide(2)->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-mainpage>
