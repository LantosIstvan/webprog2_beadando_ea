<form action="{{route('kapcsolat.store')}}" method="POST">
    @csrf

    @if(Session::has('success'))
        <div class="alert alert-success" role="alert">
            {{Session::get('success')}}
        </div>
    @elseif(Session::has('failed'))
        <div class="alert alert-danger" role="alert">
            {{Session::get('failed')}}
        </div>
    @endif

    <div class="row g-3">
        {{-- Név mező --}}
        <div class="col-md-6">
            <label for="name" class="form-label d-none">Név</label>
            <input
                type="text"
                class="form-control border border-secondary rounded ps-2 py-2 me-3"
                name="name"
                id="name"
                placeholder="Név*"
                value="{{ old('name', auth()->user()->name ?? '') }}"
                @auth disabled @endauth
            >
            @error('name')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Email mező --}}
        <div class="col-md-6">
            <label for="email" class="form-label d-none">Email</label>
            <input
                type="text"
                class="form-control border border-secondary rounded ps-2 py-2 me-3"
                name="email"
                id="email"
                placeholder="Email*"
                value="{{ old('email', auth()->user()->email ?? '') }}"
                @auth disabled @endauth
            >
            @error('email')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Telefon mező --}}
        <div class="col-12">
            <label for="phone" class="form-label d-none">Telefon</label>
            <input type="text" class="form-control border border-secondary rounded ps-2 py-2 me-3" name="phone" id="phone" placeholder="Telefon" value="{{ old('phone') }}">
            @error('phone')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tárgy mező --}}
        <div class="col-12">
            <label for="subject" class="form-label d-none">Tárgy</label>
            <input type="text" class="form-control border border-secondary rounded ps-2 py-2 me-3" name="subject" id="subject" placeholder="Tárgy*" value="{{ old('subject') }}">
            @error('subject')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Üzenet mező --}}
        <div class="col-12">
            <textarea class="form-control border border-secondary rounded ps-2 py-2 me-3" style="height:150px;" name="message" id="message" placeholder="Üzenet*">{{ old('message') }}</textarea>
            @error('message')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        {{-- Küldés gomb --}}
        <div class="col-12 d-grid">
            <button type="submit" class="btn btn-primary btn-lg text-uppercase btn-rounded-none">Küldés</button>
        </div>
    </div>
</form>
