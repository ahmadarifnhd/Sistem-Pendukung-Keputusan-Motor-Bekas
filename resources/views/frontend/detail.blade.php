@extends('layouts.frontend')

@section('content')
    <div class="page-header breadcrumb-wrap">
        <div class="container">
            <div class="breadcrumb">
                <a href="{{ route('home') }}" rel="nofollow">beranda</a>
                <a rel="nofollow"><span></span> detail </a>
                <span></span> {{ $mobil->nama }}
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
                            <img src="{{ $imgSrc }}" alt="{{ $mobil->nama }}"
                                onerror="this.onerror=null;this.src='{{ $placeholder }}'">
                        </div>
                    </div>
                    <div class="card-body card-body-custom pt-4">
                        <div>
                            <h3 class="text-white">Deskripsi</h3>
                            <p class="text-white">
                                {{ $mobil->deskripsi }}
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
                        <h2 class="title-detail text-white"> {{ $mobil->nama }}</h2>
                        <div class="pro-details-brand text-white">
                            <span> Merek: <a href="shop.html">{{ $mobil->merek }}</a></span>
                        </div>
                        <div class="clearfix product-price-cover">
                            <div class="product-price primary-color float-left">
                                <ins><span class="text-brand">Rp.{{ $mobil->harga }} juta</span></ins>
                                {{-- <ins><span class="old-price font-md ml-15">$200.00</span></ins>
                                <span class="save-price  font-md color3 ml-15">25% Off</span> --}}
                            </div>
                        </div>
                        <ul class="list-unstyled list-style-group">
                            <li class="border-bottom p-2 d-flex justify-content-between text-white">
                                <span>Tahun</span>
                                <span style="font-weight: 600">{{ $mobil->tahun }}</span>
                            </li>
                            <li class="border-bottom p-2 d-flex justify-content-between text-white">
                                <span>Kilometer</span>
                                <span style="font-weight: 600">{{ $mobil->kilometer }} km</span>
                            </li>
                            <li class="border-bottom p-2 d-flex justify-content-between text-white">
                                <span>Bahan Bakar</span>
                                <span style="font-weight: 600">{{ $mobil->bahan_bakar }}</span>
                            </li>
                            <li class="border-bottom p-2 d-flex justify-content-between text-white">
                                <span>Kapasitas Mesin</span>
                                <span style="font-weight: 600">{{ $mobil->kapasitas_mesin }} cc</span>
                            </li>
                            <li class="border-bottom p-2 d-flex justify-content-between text-white">
                                <span>Tipe</span>
                                <span style="font-weight: 600">{{ $mobil->tipe_mobil }}</span>
                            </li>
                            <li class="border-bottom p-2 d-flex justify-content-between text-white">
                                <span>Jumlah Kursi</span>
                                <span style="font-weight: 600">{{ $mobil->jml_kursi }} seater</span>
                            </li>
                            <li class="border-bottom p-2 d-flex justify-content-between text-white">
                                <span>Transmisi</span>
                                <span style="font-weight: 600">{{ $mobil->transmisi }}</span>
                            </li>
                            <li class="border-bottom p-2 d-flex justify-content-between text-white">
                                <span>Warna</span>
                                <span style="font-weight: 600">{{ $mobil->warna }}</span>
                            </li>
                            <li class="border-bottom p-2 d-flex justify-content-between text-white">
                                <span>Pemilik</span>
                                <span style="font-weight: 600">{{ $mobil->pemilik }}</span>
                            </li>
                            <li class="border-bottom p-2 d-flex justify-content-between text-white">
                                <span>Alamat Pemilik</span>
                                <span style="font-weight: 600">{{ $mobil->alamat_pemilik }}</span>
                            </li>
                        </ul>
                        <div class="bt-1 border-color-1 mt-30 mb-30"></div>
                        <div class="detail-extralink">
                            <div class="product-extra-link2">
                                @php
                                    // Prepare contact query params. If user is logged in, use their data.
                                    $contactParams = [
                                        'name' => auth()->check() ? optional(auth()->user())->name : null,
                                        'email' => auth()->check() ? optional(auth()->user())->email : null,
                                        'nomor' => auth()->check() ? (optional(auth()->user())->nomor ?? optional(auth()->user())->phone ?? null) : null,
                                        'subjek' => 'Pembelian Mobil',
                                        'pesan' => "Saya berencana untuk melakukan pembelian mobil dengan spesifikasi sebagai berikut :\n" .
                                            "Nama Mobil : {$mobil->nama},\n" .
                                            "Merek : {$mobil->merek},\n" .
                                            "Harga : Rp.{$mobil->harga} juta,\n" .
                                            "Tahun : {$mobil->tahun},\n" .
                                            "Kilometer : {$mobil->kilometer} KM,\n" .
                                            "Bahan Bakar : {$mobil->bahan_bakar},\n" .
                                            "Kapasitas Mesin : {$mobil->kapasitas_mesin} CC,\n" .
                                            "Tipe : {$mobil->tipe_mobil}\n" .
                                            "Jumlah Kursi : {$mobil->jml_kursi} Seater,\n" .
                                            "Transmisi : {$mobil->transmisi},\n" .
                                            "Warna : {$mobil->warna},\n" .
                                            "Pemilik : {$mobil->pemilik}, dan\n" .
                                            "Alamat Pemilik : {$mobil->alamat_pemilik}.",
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