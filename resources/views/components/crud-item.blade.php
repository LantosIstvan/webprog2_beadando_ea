<x-mainpage>
    @include('components.banner')

    @php
        // Ha explicit módot adnak meg, vagy van $product, akkor edit módban vagyunk
        $isEdit = (isset($mode) && $mode === 'edit') || isset($product);
        $formAction = $isEdit ? route('crud.update', $product) : route('crud.store');
    @endphp

    <section class="my-5">
        <div class="container-lg">
            <div class="row">
                <div class="col-12 col-md-10 col-lg-10 mx-auto">
                    {{-- Create/Edit form --}}
                    <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data" class="card p-4">
                        @csrf
                        @if($isEdit)
                            @method('PUT')
                        @endif

                        @if($isEdit)
                            <div class="mb-3">
                                <label class="form-label">Árukód</label>
                                <input type="text" value="{{ $product->aru_kod ?? $product->getKey() }}" class="form-control border border-secondary rounded ps-2 py-2 me-3" readonly disabled>
                            </div>
                        @else
                            <div class="mb-3">
                                <label class="form-label">Árukód</label>
                                <div class="form-text">Az árukód automatikusan kerül kiosztásra létrehozáskor.</div>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label">Név</label>
                            <input type="text" name="nev" value="{{ old('nev', $product->nev ?? '') }}" class="form-control border border-secondary rounded ps-2 py-2 me-3" required>
                            @error('nev') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategória (kat_kod)</label>
                            <input type="text" name="kat_kod" value="{{ old('kat_kod', $product->kat_kod ?? '') }}" class="form-control border border-secondary rounded ps-2 py-2 me-3">
                            @error('kat_kod') <div class="text-danger small">{{ $message }}</div> @enderror
                            @if(session('failed'))
                                <div class="text-danger small">{{ session('failed') }}</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mértékegység</label>
                            <input type="text" name="egyseg" value="{{ old('egyseg', $product->egyseg ?? '') }}" class="form-control border border-secondary rounded ps-2 py-2 me-3">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Egységár (Ft)</label>
                            <input type="number" name="ar" value="{{ old('ar', $product->ar ?? '') }}" class="form-control border border-secondary rounded ps-2 py-2 me-3" step="1">
                            @error('ar') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('crud.index') }}" class="btn btn-secondary">Vissza</a>
                            <button class="btn btn-primary">{{ $isEdit ? 'Frissítés' : 'Mentés' }}</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </section>
</x-mainpage>
