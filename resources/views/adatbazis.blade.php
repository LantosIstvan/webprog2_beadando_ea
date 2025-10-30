<x-mainpage>
    @include('components.banner')

    <section class="my-5">
        <div class="container-lg">
            <div class="row">
                <div class="col-12 col-md-10 col-lg-10 mx-auto">
                    @if(request()->routeIs('crud.index'))
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        @if(session('failed'))
                            <div class="alert alert-danger">
                                {{ session('failed') }}
                            </div>
                        @endif
                        <a href="{{ route('crud.create') }}" class="btn btn-success">Új áru felvétele</a>
                    @endif

                    {{-- Lapozó finomhangolva: views/vendor/pagination/bootstrap-5.blade.php --}}
                    <div class="mt-3">
                        {{ $products->onEachSide(2)->links() }}
                    </div>

                    @include('components.table-row')

                    <div class="mt-3">
                        {{ $products->onEachSide(2)->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-mainpage>
