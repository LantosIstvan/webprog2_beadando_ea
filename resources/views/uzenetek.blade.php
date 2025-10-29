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
                <div class="mt-3">
                    {{ $uzenetek->onEachSide(2)->links() }}
                </div>

                <div class="col-12">
                    <div class="table-responsive mt-3">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Dátum</th>
                                    <th scope="col">Név</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Telefon</th>
                                    <th scope="col">Tárgy</th>
                                    <th scope="col">Üzenet</th>
                                    @if(auth()->check() && auth()->user()->role === 1)
                                        <th scope="col">Felhasználó</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($uzenetek as $uzenet)
                                    <tr>
                                        <th scope="row">{{ $uzenet->id }}</th>
                                        <td>{{ $uzenet->created_at->format('Y-m-d H:i') }}</td>
                                        <td>{{ $uzenet->name }}</td>
                                        <td><a href="mailto:#">{{ $uzenet->email }}</a></td>
                                        <td><a href="tel:#">{{ $uzenet->phone ?? '-' }}</a></td>
                                        <td>{{ $uzenet->subject }}</td>
                                        <td>{{ $uzenet->message }}</td>
                                        @if(auth()->check() && auth()->user()->role === 1)
                                            <td>
                                                @if($uzenet->user)
                                                    {{ $uzenet->user->name }}<br>
                                                    <small class="text-muted">{{ $uzenet->user->email }}</small>
                                                @else
                                                    <span class="text-muted">Vendég</span>
                                                @endif
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ auth()->check() && auth()->user()->role === 1 ? 8 : 7 }}" class="text-center">
                                            Nincs megjeleníthető üzenet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-3">
                    {{ $uzenetek->onEachSide(2)->links() }}
                </div>
            </div>
        </div>
    </section>
</x-mainpage>
