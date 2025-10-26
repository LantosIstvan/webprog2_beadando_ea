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

    {{-- A TS ezt a JSON-t olvassa be --}}
    <script id="diagram-payload" type="application/json">
        {!! json_encode($diagramPayload, JSON_UNESCAPED_UNICODE) !!}
    </script>
    {{-- Chart.js --}}
    <section class="my-5">
        <div class="container-lg">
            <div class="row">
                <div class="col-12 col-md-10 col-lg-10 mx-auto">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h2 class="h5 m-0">Bevétel és eladott mennyiség</h2>
                                <small class="text-muted">
                                    Top {{ count($diagramPayload['labels'] ?? []) }} termék
                                </small>
                            </div>
                            <div style="height: 360px">
                                <canvas id="revenueChart" height="160"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Táblázat --}}
    <section class="my-5">
        <div class="container-lg">
            <div class="row">
                <div class="col-12 col-md-10 col-lg-10 mx-auto">
                    @include('table_item')
                </div>
            </div>
        </div>
    </section>
</x-mainpage>
