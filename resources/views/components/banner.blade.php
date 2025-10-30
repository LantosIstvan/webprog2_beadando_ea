<section class="jarallax py-5">
    @isset($title)
        <img src="{{ asset('images/banner-1.jpg') }}" class="jarallax-img" alt="{{ $title }} fejléckép">
        <div class="hero-content py-0 py-md-5">
        <div class="container-lg d-flex flex-column d-md-block align-items-center">
        <h1>{{ $title }}</h1>
        </div>
        </div>
    @endisset
</section>
