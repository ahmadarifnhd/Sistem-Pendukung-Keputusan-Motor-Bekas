@extends('layouts.frontend')

@section('content')
<style>
    .product-img {
        min-height: 300px !important;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .product-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }

    .single-slider-img img {
        border-radius: 12px;
    }
</style>
<main class="main">
    <section class="home-slider position-relative pt-50">
        <div class="hero-slider-1 dot-style-1 dot-style-1-position-1">
            <div class="single-hero-slider single-animation-wrap">
                <div class="container">
                    <div class="row align-items-center slider-animated-1">
                        <div class="col-lg-5 col-md-6">
                            <div class="hero-slider-content-2">
                                <h4 class="animated text-white">Penawaran terbaik</h4>
                                <h2 class="animated fw-900 text-white">Harga Terbaik</h2>
                                <h1 class="animated fw-900 text-brand">Koleksi terbaru dan terlengkap</h1>
                                <p class="animated text-white">Aman dan Terjamin</p>
                                <a class="animated btn btn-brush btn-brush-3 text-white" href="#browse-section"> Beli
                                    Sekarang </a>
                            </div>
                        </div>
                        <div class="col-lg-7 col-md-6">
                            <div class="single-slider-img single-slider-img-1">
                                <img class="animated slider-1-1" src="{{ asset('frontend/imgs/slider/slider-3.png') }}"
                                    alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="single-hero-slider single-animation-wrap">
                <div class="container">
                    <div class="row align-items-center slider-animated-1">
                        <div class="col-lg-5 col-md-6">
                            <div class="hero-slider-content-2">
                                <h4 class="animated text-white">Rekomendasi </h4>
                                <h2 class="animated fw-900 text-white">Pilihan Cerdas Beli Mobil</h2>
                                <h1 class="animated fw-900 text-white">Tanpa Kantong Terkuras</h1>
                                <p class="animated text-white">koleksi terlengkap dan terbanyak</p>
                                <a class="animated btn btn-brush btn-brush-2 text-white" href="#browse-section"> Pilih
                                    Sekarang </a>
                            </div>
                        </div>
                        <div class="col-lg-7 col-md-6">
                            <div class="single-slider-img single-slider-img-1">
                                <img class="animated slider-1-2" src="{{ asset('frontend/imgs/slider/slider-2.jpg') }}"
                                    alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="slider-arrow hero-slider-1-arrow"></div>
    </section>

    <!-- Tambahan Section Judul Utama + Sub Judul -->
    <section id="browse-section" class="text-center mt-80 mb-40">
        <div class="container">
            <h1 class="fw-700 text-white mb-10">Cari Mobil Sesuai Merek Favorit Anda</h1>
            <p class="text-muted" style="font-size: 15px;">
                Temukan mobil impian dari berbagai merek populer dengan harga dan kualitas terbaik
            </p>
        </div>
    </section>

    <section class="featured section-padding position-relative">
        <div class="container">
            <div class="row">
                <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                    <div class="banner-features wow fadeIn animated hover-up">
                        <img src="{{ asset('frontend/imgs/theme/icons/feature-1.png') }}" alt="" height="100px"
                            weight="100px">
                        <h4 class="bg-1 text-dark">Toyota</h4>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                    <div class="banner-features wow fadeIn animated hover-up">
                        <img src="{{ asset('frontend/imgs/theme/icons/feature-2.png') }}" alt="" height="100px"
                            weight="100px">
                        <h4 class="bg-3 text-dark">Honda</h4>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                    <div class="banner-features wow fadeIn animated hover-up">
                        <img src="{{ asset('frontend/imgs/theme/icons/feature-3.png') }}" alt="" height="100px"
                            weight="100px">
                        <h4 class="bg-2 text-dark">Mercedes-Benz</h4>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                    <div class="banner-features wow fadeIn animated hover-up">
                        <img src="{{ asset('frontend/imgs/theme/icons/feature-4.png') }}" alt="" height="100px"
                            weight="100px">
                        <h4 class="bg-4 text-dark">Hyundai</h4>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                    <div class="banner-features wow fadeIn animated hover-up">
                        <img src="{{ asset('frontend/imgs/theme/icons/feature-5.png') }}" alt="" height="100px"
                            weight="100px">
                        <h4 class="bg-5 text-dark">Mitsubishi</h4>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                    <div class="banner-features wow fadeIn animated hover-up">
                        <img src="{{ asset('frontend/imgs/theme/icons/feature-6.png') }}" alt="" height="100px"
                            weight="100px">
                        <h4 class="bg-6 text-dark">Daihatsu</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py">
        <div class="container">
            <div class="tab-content wow fadeIn animated" id="myTabContent">
                <div class="tab-pane fade show active" id="tab-one" role="tabpanel" aria-labelledby="tab-one">
                    <div class="row product-grid-4">
                        @foreach ($mobils as $mobil)
                        <div class="col-lg-4 col-md-4 col-6 col-sm-6">
                            <div class="product-cart-wrap mb-30">
                                <div class="product-img-action-wrap">
                                    <div class="product-img product-img-zoom">
                                        <a href="{{route('detail', $mobil->slug)}}">
                                            @php
                                            $placeholder = asset('backend/img/mobil-placeholder.svg');
                                            // Prioritas gambar:
                                            // 1) Jika gambar adalah URL absolut (dari Supabase) -> gunakan langsung
                                            // 2) Jika ada file di storage lokal -> gunakan /storage/...
                                            // 3) Jika ada gambar statis di public/frontend/imgs/mobils berdasarkan nopol
                                            // 4) Jika tidak ada, gunakan placeholder default

                                            if ($mobil->gambar) {
                                            // Cek apakah gambar adalah URL absolut (dari Supabase atau sumber lain)
                                            if (filter_var($mobil->gambar, FILTER_VALIDATE_URL)) {
                                            $imgSrc = $mobil->gambar;
                                            } elseif (file_exists(public_path('storage/' . $mobil->gambar))) {
                                            // Path lokal di storage
                                            $imgSrc = url('/storage/' . $mobil->gambar);
                                            } elseif (file_exists(public_path($mobil->gambar))) {
                                            // Path relatif dari public
                                            $imgSrc = asset($mobil->gambar);
                                            } else {
                                            // Cek gambar statis
                                            $staticPath = 'frontend/imgs/mobils/mobil-' . trim($mobil->nopol) . '.png';
                                            if (file_exists(public_path($staticPath))) {
                                            $imgSrc = asset($staticPath);
                                            } else {
                                            $imgSrc = $placeholder;
                                            }
                                            }
                                            } else {
                                            // Jika tidak ada gambar, cek static path dulu
                                            $staticPath = 'frontend/imgs/mobils/mobil-' . trim($mobil->nopol) . '.png';
                                            if (file_exists(public_path($staticPath))) {
                                            $imgSrc = asset($staticPath);
                                            } else {
                                            $imgSrc = $placeholder;
                                            }
                                            }
                                            @endphp
                                            <img class="default-img" src="{{ $imgSrc }}" alt="{{ $mobil->nama }}"
                                                onerror="this.onerror=null;this.src='{{ $placeholder }}'">
                                        </a>
                                    </div>
                                    <div class="product-badges product-badges-position product-badges-mrg">
                                        @php
                                        // default badge class is 'hot' (existing styling)
                                        $badgeClasses = 'hot';
                                        if (isset($mobil->ketersediaan) && strtolower(trim($mobil->ketersediaan)) === 'tidak tersedia') {
                                        // add a modifier class to make it red
                                        $badgeClasses .= ' badge-unavailable';
                                        }
                                        @endphp
                                        <span class="{{ $badgeClasses }}">{{ $mobil->ketersediaan }}</span>
                                    </div>
                                </div>
                                <div class="product-content-wrap">
                                    <div class="product-category">
                                        <a>{{ $mobil->merek }}</a>
                                    </div>
                                    <h2><a href="{{route('detail', $mobil->slug)}}">{{ $mobil->nama }}</a></h2>
                                    <div class="product-price">
                                        <span>Rp.{{ $mobil->c1 }} Juta </span>
                                    </div>
                                    <div class="product-action-1 show">
                                        <a aria-label="Detail" class="action-btn hover-up"
                                            href="{{route('detail', $mobil->slug)}}">
                                            <i class="fi-rs-info"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection