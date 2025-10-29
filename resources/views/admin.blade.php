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

    <section class="contact-us py-5 my-5">
        <div class="container-lg">
            <div class="row">

                {{-- Flash üzenetek --}}
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="mt-3">
                    {{ $users->onEachSide(2)->links() }}
                </div>

                {{-- Felhasználók listája --}}
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Név</th>
                                    <th>Email</th>
                                    <th>Szerep</th>
                                    <th>Műveletek</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                    <tr>
                                        <td>{{ $user->id }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->role === 1 ? 'admin' : 'user' }}</td>
                                        <td>
                                            {{-- Törlés űrlap --}}
                                            <form action="{{ route('admin.destroy') }}" method="POST" onsubmit="return confirm('Biztosan törli a felhasználót?');" style="display:inline">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $user->id }}">
                                                <button type="submit" class="btn btn-sm btn-danger">Törlés</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">Nincsenek felhasználók.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $users->onEachSide(2)->links() }}
                    </div>
                </div>

            </div>
        </div>
    </section>
</x-mainpage>
