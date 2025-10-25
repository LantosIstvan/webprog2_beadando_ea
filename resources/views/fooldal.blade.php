<x-mainpage>

    <section style="background-image: url('images/banner-1.jpg');background-repeat: no-repeat;background-size: cover;">
        <div class="container-lg">
        <div class="row">
            <div class="col-lg-6 pt-5 mt-5">
            <h2 class="display-1 ls-1"><span class="fw-bold text-primary">Bio</span> élelmiszerek az <span class="fw-bold">ajtódhoz</span></h2>
            <p class="fs-4">Egy falat természet minden napra.</p>
            <div class="d-flex gap-3">
                <a href="#akcios-termekek" class="btn btn-primary text-uppercase fs-6 rounded-pill px-4 py-3 mt-3">Vásárlás indítása</a>
                <a href="{{ route('kapcsolat') }}" class="btn btn-dark text-uppercase fs-6 rounded-pill px-4 py-3 mt-3">Csatlakozz most</a>
            </div>
            <div class="row my-5">
                <div class="col">
                <div class="row text-dark">
                    <div class="col-auto"><p class="fs-1 fw-bold lh-sm mb-0">14k+</p></div>
                    <div class="col"><p class="text-uppercase lh-sm mb-0">Termékváltozatok</p></div>
                </div>
                </div>
                <div class="col">
                <div class="row text-dark">
                    <div class="col-auto"><p class="fs-1 fw-bold lh-sm mb-0">50k+</p></div>
                    <div class="col"><p class="text-uppercase lh-sm mb-0">Elégedett vásárlók</p></div>
                </div>
                </div>
                <div class="col">
                <div class="row text-dark">
                    <div class="col-auto"><p class="fs-1 fw-bold lh-sm mb-0">10+</p></div>
                    <div class="col"><p class="text-uppercase lh-sm mb-0">Üzlethelyszínek</p></div>
                </div>
                </div>
            </div>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-sm-3 row-cols-lg-3 g-0 justify-content-center">
            <div class="col">
            <div class="card border-0 bg-primary rounded-0 p-4 text-light">
                <div class="row">
                <div class="col-md-3 text-center">
                    <svg width="60" height="60"><use xlink:href="#fresh"></use></svg>
                </div>
                <div class="col-md-9">
                    <div class="card-body p-0">
                    <h5 class="text-light">Frissen a farmról</h5>
                    <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipi elit.</p>
                    </div>
                </div>
                </div>
            </div>
            </div>
            <div class="col">
            <div class="card border-0 bg-secondary rounded-0 p-4 text-light">
                <div class="row">
                <div class="col-md-3 text-center">
                    <svg width="60" height="60"><use xlink:href="#organic"></use></svg>
                </div>
                <div class="col-md-9">
                    <div class="card-body p-0">
                    <h5 class="text-light">100% bio</h5>
                    <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipi elit.</p>
                    </div>
                </div>
                </div>
            </div>
            </div>
            <div class="col">
            <div class="card border-0 bg-danger rounded-0 p-4 text-light">
                <div class="row">
                <div class="col-md-3 text-center">
                    <svg width="60" height="60"><use xlink:href="#delivery"></use></svg>
                </div>
                <div class="col-md-9">
                    <div class="card-body p-0">
                    <h5 class="text-light">Ingyenes kiszállítás</h5>
                    <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipi elit.</p>
                    </div>
                </div>
                </div>
            </div>
            </div>
        </div>

        </div>
    </section>

    {{-- <section class="py-5 overflow-hidden">
        <div class="container-lg">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-header d-flex flex-wrap justify-content-between mb-5">
                        <h2 class="section-title">Kategóriák</h2>
                        <div class="d-flex align-items-center">
                            <a href="{{ route('fooldal') }}" class="btn btn-primary me-2">Összes</a>
                            <div class="swiper-buttons">
                                <button class="swiper-prev category-carousel-prev btn btn-yellow">❮</button>
                                <button class="swiper-next category-carousel-next btn btn-yellow">❯</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="category-carousel swiper">
                        <div class="swiper-wrapper">
                            <a href="category.html" class="nav-link swiper-slide text-center">
                                <img src="images/category-thumb-1.jpg" class="rounded-circle" alt="Category Thumbnail">
                                <h4 class="fs-6 mt-3 fw-normal category-title">Fruits & Veges</h4>
                            </a>
                            <a href="category.html" class="nav-link swiper-slide text-center">
                                <img src="images/category-thumb-2.jpg" class="rounded-circle" alt="Category Thumbnail">
                                <h4 class="fs-6 mt-3 fw-normal category-title">Breads & Sweets</h4>
                            </a>
                            <a href="category.html" class="nav-link swiper-slide text-center">
                                <img src="images/category-thumb-3.jpg" class="rounded-circle" alt="Category Thumbnail">
                                <h4 class="fs-6 mt-3 fw-normal category-title">Fruits & Veges</h4>
                            </a>
                            <a href="category.html" class="nav-link swiper-slide text-center">
                                <img src="images/category-thumb-4.jpg" class="rounded-circle" alt="Category Thumbnail">
                                <h4 class="fs-6 mt-3 fw-normal category-title">Beverages</h4>
                            </a>
                            <a href="category.html" class="nav-link swiper-slide text-center">
                                <img src="images/category-thumb-5.jpg" class="rounded-circle" alt="Category Thumbnail">
                                <h4 class="fs-6 mt-3 fw-normal category-title">Meat Products</h4>
                            </a>
                            <a href="category.html" class="nav-link swiper-slide text-center">
                                <img src="images/category-thumb-6.jpg" class="rounded-circle" alt="Category Thumbnail">
                                <h4 class="fs-6 mt-3 fw-normal category-title">Breads</h4>
                            </a>
                            <a href="category.html" class="nav-link swiper-slide text-center">
                                <img src="images/category-thumb-7.jpg" class="rounded-circle" alt="Category Thumbnail">
                                <h4 class="fs-6 mt-3 fw-normal category-title">Fruits & Veges</h4>
                            </a>
                            <a href="category.html" class="nav-link swiper-slide text-center">
                                <img src="images/category-thumb-8.jpg" class="rounded-circle" alt="Category Thumbnail">
                                <h4 class="fs-6 mt-3 fw-normal category-title">Breads & Sweets</h4>
                            </a>
                            <a href="category.html" class="nav-link swiper-slide text-center">
                                <img src="images/category-thumb-1.jpg" class="rounded-circle" alt="Category Thumbnail">
                                <h4 class="fs-6 mt-3 fw-normal category-title">Fruits & Veges</h4>
                            </a>
                            <a href="category.html" class="nav-link swiper-slide text-center">
                                <img src="images/category-thumb-1.jpg" class="rounded-circle" alt="Category Thumbnail">
                                <h4 class="fs-6 mt-3 fw-normal category-title">Beverages</h4>
                            </a>
                            <a href="category.html" class="nav-link swiper-slide text-center">
                                <img src="images/category-thumb-1.jpg" class="rounded-circle" alt="Category Thumbnail">
                                <h4 class="fs-6 mt-3 fw-normal category-title">Meat Products</h4>
                            </a>
                            <a href="category.html" class="nav-link swiper-slide text-center">
                                <img src="images/category-thumb-1.jpg" class="rounded-circle" alt="Category Thumbnail">
                                <h4 class="fs-6 mt-3 fw-normal category-title">Breads</h4>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    <section class="py-5 pb-5">
        <div class="container-lg">

            <div class="row">
                <div class="col-md-12">
                <div class="section-header d-flex flex-wrap justify-content-between my-4">
                    <h2 id="akcios-termekek" class="section-title">Akciós termékek</h2>
                    <div class="d-flex align-items-center">
                    <a href="{{ route('adatbazis.index') }}" class="btn btn-primary rounded-1">Összes termék</a>
                    </div>
                </div>
                </div>
            </div>

            <div class="row">
            <div class="col-md-12">
            <div class="product-grid row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-3 row-cols-xl-4 row-cols-xxl-5">
                @forelse($products as $product)
                    <div class="col">
                    <div class="product-item">
                        <figure>
                            <a href="{{ route('fooldal.index') }}" title="{{ $product->nev }}">
                                <img src="{{ asset($product->product_pic) }}" alt="{{ $product->nev }}" class="tab-image">
                            </a>
                        </figure>
                        <div class="d-flex flex-column text-center">
                            <h3 class="fs-6 fw-normal">{{ $product->nev }}</h3>
                            <div>
                                @php
                                    $price = (int) $product->ar;
                                    $rating = 0; // ha egyik sem osztó, 0 teli csillag
                                    foreach ([5, 4, 3, 2, 1] as $n) {
                                        if ($price % $n === 0) {
                                            $rating = $n;
                                            break;
                                        }
                                    }
                                @endphp
                                <span class="rating">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg width="18" height="18" class="{{ $i <= $rating ? 'text-warning' : 'text-muted' }}">
                                            <use xlink:href="{{ $i <= $rating ? '#star-full' : '#star-empty' }}"></use>
                                        </svg>
                                    @endfor
                                </span>
                            </div>
                            <div class="d-flex justify-content-center align-items-center gap-2">
                                <del>{{ number_format($product->ar, 0, ',', ' ') . ' Ft'}}</del>
                                <span class="text-dark fw-semibold">
                                    {{ number_format(round($product->ar * 0.9), 0, ',', ' ') . ' Ft' }}
                                </span>
                                <span class="badge border border-dark-subtle rounded-0 fw-normal px-1 fs-7 lh-1 text-body-tertiary">10% OFF</span>
                            </div>
                            <div class="button-area p-3 pt-0">
                                <div class="row g-1 mt-2">
                                    <div class="col-3"><input type="number" name="quantity" class="form-control border-dark-subtle input-number quantity" value="1"></div>
                                    <div class="col-7"><a href="#" class="btn btn-primary rounded-1 p-2 fs-7 btn-cart"><svg width="18" height="18"><use xlink:href="#cart"></use></svg> Kosárba</a></div>
                                    <div class="col-2"><a href="#" class="btn btn-outline-dark rounded-1 p-2 fs-6"><svg width="18" height="18"><use xlink:href="#heart"></use></svg></a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                @empty
                    <h3 class="fs-6 fw-normal">Nincs megjeleníthető adat.</h3>
                @endforelse
            </div><!-- / product-grid -->
            </div>
            </div>

        </div>
    </section>



    <section class="py-3">
        <div class="container-lg">
        <div class="row">
            <div class="col-md-12">

            <div class="banner-blocks">

                <div class="banner-ad d-flex align-items-center large bg-info block-1" style="background: url('images/banner-ad-1.jpg') no-repeat; background-size: cover;">
                <div class="banner-content p-5">
                    <div class="content-wrapper text-light">
                    <h3 class="banner-title text-light">Akciós termékek</h3>
                    <p>Akár 30% kedvezmény</p>
                    <a href="#akcios-termekek" class="btn-link text-white">Vásárolj most</a>
                    </div>
                </div>
                </div>

                <div class="banner-ad bg-success-subtle block-2" style="background:url('images/banner-ad-2.jpg') no-repeat;background-size: cover">
                <div class="banner-content align-items-center p-5">
                    <div class="content-wrapper text-light">
                    <h3 class="banner-title text-light">Csomagajánlatok</h3>
                    <p>Akár 50% kedvezmény</p>
                    <a href="{{ route('kapcsolat') }}" class="btn-link text-white">Vásárolj most</a>
                    </div>
                </div>
                </div>

                <div class="banner-ad bg-danger block-3" style="background:url('images/banner-ad-3.jpg') no-repeat;background-size: cover">
                <div class="banner-content align-items-center p-5">
                    <div class="content-wrapper text-light">
                    <h3 class="banner-title text-light">Kedvezménykuponok</h3>
                    <p>Akár 40% kedvezmény</p>
                    <a href="{{ route('kapcsolat') }}" class="btn-link text-white">Vásárolj most</a>
                    </div>
                </div>
                </div>

            </div>
            <!-- / Banner Blocks -->

            </div>
        </div>
        </div>
    </section>

    {{-- <section id="latest-blog" class="pb-4">
        <div class="container-lg">
        <div class="row">
            <div class="section-header d-flex align-items-center justify-content-between my-4">
            <h2 class="section-title">Legfrissebb blog-ok</h2>
            <a href="#" class="btn btn-primary">Továbbiak</a>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
            <article class="post-item card border-0 shadow-sm p-3">
                <div class="image-holder zoom-effect">
                <a href="#">
                    <img src="images/post-thumbnail-1.jpg" alt="post" class="card-img-top">
                </a>
                </div>
                <div class="card-body">
                <div class="post-meta d-flex text-uppercase gap-3 my-2 align-items-center">
                    <div class="meta-date"><svg width="16" height="16"><use xlink:href="#calendar"></use></svg>22 Aug 2021</div>
                    <div class="meta-categories"><svg width="16" height="16"><use xlink:href="#category"></use></svg>tips & tricks</div>
                </div>
                <div class="post-header">
                    <h3 class="post-title">
                    <a href="#" class="text-decoration-none">Top 10 casual look ideas to dress up your kids</a>
                    </h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipi elit. Aliquet eleifend viverra enim tincidunt donec quam. A in arcu, hendrerit neque dolor morbi...</p>
                </div>
                </div>
            </article>
            </div>
            <div class="col-md-4">
            <article class="post-item card border-0 shadow-sm p-3">
                <div class="image-holder zoom-effect">
                <a href="#">
                    <img src="images/post-thumbnail-2.jpg" alt="post" class="card-img-top">
                </a>
                </div>
                <div class="card-body">
                <div class="post-meta d-flex text-uppercase gap-3 my-2 align-items-center">
                    <div class="meta-date"><svg width="16" height="16"><use xlink:href="#calendar"></use></svg>25 Aug 2021</div>
                    <div class="meta-categories"><svg width="16" height="16"><use xlink:href="#category"></use></svg>trending</div>
                </div>
                <div class="post-header">
                    <h3 class="post-title">
                    <a href="#" class="text-decoration-none">Latest trends of wearing street wears supremely</a>
                    </h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipi elit. Aliquet eleifend viverra enim tincidunt donec quam. A in arcu, hendrerit neque dolor morbi...</p>
                </div>
                </div>
            </article>
            </div>
            <div class="col-md-4">
            <article class="post-item card border-0 shadow-sm p-3">
                <div class="image-holder zoom-effect">
                <a href="#">
                    <img src="images/post-thumbnail-3.jpg" alt="post" class="card-img-top">
                </a>
                </div>
                <div class="card-body">
                <div class="post-meta d-flex text-uppercase gap-3 my-2 align-items-center">
                    <div class="meta-date"><svg width="16" height="16"><use xlink:href="#calendar"></use></svg>28 Aug 2021</div>
                    <div class="meta-categories"><svg width="16" height="16"><use xlink:href="#category"></use></svg>inspiration</div>
                </div>
                <div class="post-header">
                    <h3 class="post-title">
                    <a href="#" class="text-decoration-none">10 Different Types of comfortable clothes ideas for women</a>
                    </h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipi elit. Aliquet eleifend viverra enim tincidunt donec quam. A in arcu, hendrerit neque dolor morbi...</p>
                </div>
                </div>
            </article>
            </div>
        </div>
        </div>
    </section> --}}

    <section class="pb-4 my-4">
        <div class="container-lg">

        <div class="bg-warning pt-5 rounded-5">
            <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-md-6">
                    <h2 class="mt-5">Töltsd Le a {{ config('app.name', 'Laravel') }} Appot</h2>
                    <p>Online rendelés egyszerűen, gyorsan és megbízhatóan</p>
                    <div class="d-flex gap-2 flex-wrap mb-5">
                        <a href="{{ route('fooldal') }}" title="App store"><img src="images/img-app-store.png" alt="app-store"></a>
                        <a href="{{ route('fooldal') }}" title="Google Play"><img src="images/img-google-play.png" alt="google-play"></a>
                    </div>
                </div>
                <div class="col-md-5">
                    <img src="images/banner-onlineapp.png" alt="phone" class="img-fluid">
                </div>
            </div>
            </div>
        </div>

        </div>
    </section>

    <section>
        <div class="container-lg">
        <div class="bg-secondary text-light py-5 my-5" style="background: url('images/banner-newsletter.jpg') no-repeat; background-size: cover;">
        <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 p-3">
            <div class="section-header">
                <h2 class="section-title display-5 text-light">Lépjen velünk kapcsolatba</h2>
            </div>
            <p>Az alábbi űrlap segítségével lépjen velünk kapcsolatba itt vagy a <a href="{{ route('kapcsolat') }}" style="color:#fff;">Kapcsolat</a> oldalon.</p>
            </div>
            <div class="col-md-5 p-3">
            <form>
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label d-none">Név</label>
                    <input type="text" class="form-control form-control-md rounded-0" name="name" id="name" placeholder="Név">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label d-none">Email</label>
                    <input type="email" class="form-control form-control-md rounded-0" name="email" id="email" placeholder="Email">
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label d-none">Telefon</label>
                    <input type="text" class="form-control form-control-md rounded-0" name="phone" id="phone" placeholder="Telefon">
                </div>
                <div class="mb-3">
                    <label for="subject" class="form-label d-none">Tárgy</label>
                    <input type="text" class="form-control form-control-md rounded-0" name="subject" id="subject" placeholder="Tárgy">
                </div>
                <div class="mb-3">
                    <textarea class="form-control form-control-md rounded-0" style="height:150px;" placeholder="Üzenet"></textarea>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-md rounded-0">Küldés</button>
                </div>
            </form>
            </div>
        </div>
        </div>
        </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container-lg">
        <div class="row row-cols-1 row-cols-sm-3 row-cols-lg-5">
            <div class="col">
            <div class="card mb-3 border border-dark-subtle p-3">
                <div class="text-dark mb-3">
                <svg width="32" height="32"><use xlink:href="#package"></use></svg>
                </div>
                <div class="card-body p-0">
                <h5>Ingyenes kiszállítás</h5>
                <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipi elit.</p>
                </div>
            </div>
            </div>
            <div class="col">
            <div class="card mb-3 border border-dark-subtle p-3">
                <div class="text-dark mb-3">
                <svg width="32" height="32"><use xlink:href="#secure"></use></svg>
                </div>
                <div class="card-body p-0">
                <h5>Biztonságos fizetés</h5>
                <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipi elit.</p>
                </div>
            </div>
            </div>
            <div class="col">
            <div class="card mb-3 border border-dark-subtle p-3">
                <div class="text-dark mb-3">
                <svg width="32" height="32"><use xlink:href="#quality"></use></svg>
                </div>
                <div class="card-body p-0">
                <h5>Minőségi garancia</h5>
                <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipi elit.</p>
                </div>
            </div>
            </div>
            <div class="col">
            <div class="card mb-3 border border-dark-subtle p-3">
                <div class="text-dark mb-3">
                <svg width="32" height="32"><use xlink:href="#savings"></use></svg>
                </div>
                <div class="card-body p-0">
                <h5>Garantált megtakarítás</h5>
                <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipi elit.</p>
                </div>
            </div>
            </div>
            <div class="col">
            <div class="card mb-3 border border-dark-subtle p-3">
                <div class="text-dark mb-3">
                <svg width="32" height="32"><use xlink:href="#offers"></use></svg>
                </div>
                <div class="card-body p-0">
                <h5>Napi ajánlatok</h5>
                <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipi elit.</p>
                </div>
            </div>
            </div>
        </div>
        </div>
    </section>

</x-mainpage>
