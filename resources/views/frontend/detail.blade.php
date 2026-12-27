@extends('layouts.frontend')

@section('content')
<div class="page-header breadcrumb-wrap">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('home') }}" rel="nofollow">beranda</a>
            <a rel="nofollow"><span></span> detail </a>
            <span></span> {{ $motor->nama }}
            <span></span>
        </div>
    </div>
</div>
<section class="mt-10 mb-10">
    <div class="container px-5 px-lg mt-10">
        <div class="row justify-content-center">
            <div class="col-lg-6 mb-5">
                <div class="detail-gallery">
                    <div class="product-image-slider">
                        @php
                        $placeholder = asset('backend/img/motor-placeholder.svg');
                        // Prioritas gambar:
                        // 1) Jika gambar adalah URL absolut (dari Supabase) -> gunakan langsung
                        // 2) Jika ada file di storage lokal -> gunakan /storage/...
                        // 3) Jika ada gambar statis di public/frontend/imgs/motors berdasarkan nopol
                        // 4) Jika tidak ada, gunakan placeholder default

                        if ($motor->gambar) {
                        // Cek apakah gambar adalah URL absolut (dari Supabase atau sumber lain)
                        if (filter_var($motor->gambar, FILTER_VALIDATE_URL)) {
                        $imgSrc = $motor->gambar;
                        } elseif (file_exists(public_path('storage/' . $motor->gambar))) {
                        // Path lokal di storage
                        $imgSrc = url('/storage/' . $motor->gambar);
                        } elseif (file_exists(public_path($motor->gambar))) {
                        // Path relatif dari public
                        $imgSrc = asset($motor->gambar);
                        } else {
                        // Cek gambar statis
                        $staticPath = 'frontend/imgs/motors/motor-' . trim($motor->nopol) . '.png';
                        if (file_exists(public_path($staticPath))) {
                        $imgSrc = asset($staticPath);
                        } else {
                        $imgSrc = $placeholder;
                        }
                        }
                        } else {
                        // Jika tidak ada gambar, cek static path dulu
                        $staticPath = 'frontend/imgs/motors/motor-' . trim($motor->nopol) . '.png';
                        if (file_exists(public_path($staticPath))) {
                        $imgSrc = asset($staticPath);
                        } else {
                        $imgSrc = $placeholder;
                        }
                        }
                        @endphp
                        <img src="{{ $imgSrc }}" alt="{{ $motor->nama }}"
                            onerror="this.onerror=null;this.src='{{ $placeholder }}'">
                    </div>
                </div>
                <div class="card-body card-body-custom pt-4">
                    <div>
                        <h3 class="text-white">Deskripsi</h3>
                        <p class="text-white">
                            {{ $motor->deskripsi }}
                        </p>
                    </div>
                </div>
                <div class="card-body card-body-custom pt-4">
                    <!-- <div class="social-icons single-share">
                            <ul class="text-white d-inline-block">
                                <li><strong class="mr-10">Share this:</strong></li>
                                <li class="social-facebook"><a href="#"><img
                                            src="{{ asset('frontend/imgs/theme/icons/icon-facebook.svg') }}" alt=""></a>
                                </li>
                                <li class="social-twitter"> <a href="#"><img
                                            src="{{ asset('frontend/imgs/theme/icons/icon-twitter.svg') }}" alt=""></a>
                                </li>
                                <li class="social-instagram"><a href="#"><img
                                            src="{{ asset('frontend/imgs/theme/icons/icon-instagram.svg') }}"
                                            alt=""></a></li>
                                <li class="social-linkedin"><a href="#"><img
                                            src="{{ asset('frontend/imgs/theme/icons/icon-pinterest.svg') }}"
                                            alt=""></a></li>
                            </ul>
                        </div> -->
                </div>
            </div>
            <div class="col-md-6 col-sm-12 col-xs-12">
                <div class="detail-info">
                    <h2 class="title-detail text-white"> {{ $motor->nama }}</h2>
                    <div class="pro-details-brand text-white">
                        <span> No. Polisi: <a href="shop.html">{{ $motor->nopol }}</a></span>
                    </div>
                    <div class="clearfix product-price-cover">
                        <div class="product-price primary-color float-left">
                            <ins><span class="text-brand">Rp.{{ $motor->c1 }} Juta</span></ins>
                        </div>
                    </div>
                    <ul class="list-unstyled list-style-group">
                        <!-- Render kriteria dinamis dari database C1-C20 -->
                        @foreach($kriteria as $k)
                            @php
                                // Field name dari kode: C1 → c1, C2 → c2, dst
                                $fieldName = strtolower($k->kode);
                                
                                // Get value dari Motor, handle JSON
                                $value = $motor->$fieldName ?? '-';
                                if (is_array($value) || is_object($value)) {
                                    $value = is_object($value) ? (array)$value : $value;
                                    $value = reset($value) ?: $value;
                                }
                            @endphp
                            <li class="border-bottom p-2 d-flex justify-content-between text-white">
                                <span>{{ $k->nama }}</span>
                                <span style="font-weight: 600">{{ $value }}</span>
                            </li>
                        @endforeach
                        <li class="border-bottom p-2 d-flex justify-content-between text-white">
                            <span>Seri</span>
                            <span style="font-weight: 600">{{ $motor->seri ?? '-' }}</span>
                        </li>
                        <li class="border-bottom p-2 d-flex justify-content-between text-white">
                            <span>Pemilik</span>
                            <span style="font-weight: 600">{{ $motor->pemilik }}</span>
                        </li>
                        <li class="border-bottom p-2 d-flex justify-content-between text-white">
                            <span>Alamat Pemilik</span>
                            <span style="font-weight: 600">{{ $motor->alamat_pemilik }}</span>
                        </li>
                    </ul>
                    <div class="bt-1 border-color-1 mt-30 mb-30"></div>
                    <div class="detail-extralink">
                        <div class="product-extra-link2">
                            @php
                            // Prepare contact query params dengan kriteria dinamis
                            $kriteriaList = [];
                            foreach($kriteria as $k) {
                                $fieldName = strtolower($k->kode);
                                $value = $motor->$fieldName ?? '-';
                                if (is_array($value) || is_object($value)) {
                                    $value = is_object($value) ? (array)$value : $value;
                                    $value = reset($value) ?: $value;
                                }
                                $kriteriaList[] = "{$k->nama}: {$value}";
                            }
                            
                            $contactParams = [
                                'name' => auth()->check() ? optional(auth()->user())->name : null,
                                'email' => auth()->check() ? optional(auth()->user())->email : null,
                                'nomor' => auth()->check() ? (optional(auth()->user())->nomor ?? optional(auth()->user())->phone ?? null) : null,
                                'subjek' => 'Pembelian Motor',
                                'pesan' => "Saya berencana untuk melakukan pembelian motor dengan spesifikasi sebagai berikut :\n" .
                                "Nama Motor : {$motor->nama},\n" .
                                "No. Polisi : {$motor->nopol},\n" .
                                "Seri : " . ($motor->seri ?? '-') . ",\n" .
                                implode(",\n", $kriteriaList) . ",\n" .
                                "Pemilik : {$motor->pemilik}, dan\n" .
                                "Alamat Pemilik : {$motor->alamat_pemilik}.",
                            ];
                            @endphp

                            <a href="{{ route('contact', $contactParams) }}"
                                class="button button-add-to-cart w-100 h-50 text-center" style="line-height: 1;">
                                <span class="fi-rs-shopping-cart me-2" style="position: relative; top: -1px;"></span>
                                <span style="position: relative; top: -1px;">Booking</span>
                            </a>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
</section>
@endsection