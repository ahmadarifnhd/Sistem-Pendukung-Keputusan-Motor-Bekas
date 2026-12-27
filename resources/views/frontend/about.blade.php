@extends('layouts.frontend')

@section('content')
<div class="page-header breadcrumb-wrap">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('home') }}" rel="nofollow">beranda</a>
            <a href="#"><span></span> about me </a>
        </div>
    </div>
</div>

<header style="text-align: center; color: white; padding: 1.5em;">
    <img src="frontend/imgs/fakultas.png" width="170" height="170" style="border-radius: 50%;" />
    <h1 class="fw-700 mb-10" style="color: white;">Fakultas Teknik</h1>
    <p style="font-size: 15px; color: white;">
        Universitas Islam Kadiri - Kediri
    </p>
</header>

<hr style="border-color: white;" />

<article style="text-align: center; max-width: 1000px; margin: 3em auto; color: white; padding: 1.5em;">
    <h2 style="color: white;">Overview</h2>
    <table width="100%">
        <tr>
            <td>
                <p style="text-indent: 45px; color: white; padding: 1.5em;">
                    Platform ini merupakan sebuah Sistem Pendukung Keputusan (SPK) untuk pemilihan motor bekas
                    yang dirancang untuk membantu pengguna dalam menentukan pilihan kendaraan terbaik sesuai dengan kebutuhan dan preferensi
                    mereka. Melalui sistem ini, pengguna tidak hanya dapat menelusuri berbagai jenis motor bekas berdasarkan merek,
                    harga, tahun, maupun kondisi, tetapi juga memperoleh rekomendasi objektif yang dihasilkan dari proses analisis
                    berbasis metode Simple Additive Weighting (SAW).
                </p>
                <p style="text-indent: 45px; color: white; padding: 1.5em;">
                    Dengan mengintegrasikan data dan kriteria penilaian yang relevan, seperti performa kendaraan,
                    efisiensi bahan bakar, harga pasar, serta tingkat kenyamanan—platform ini menghadirkan solusi informatif, akurat, dan
                    efisien bagi calon pembeli motor bekas. Tujuan utama pengembangan sistem ini adalah untuk meminimalkan risiko kesalahan
                    dalam pengambilan keputusan, serta memberikan pengalaman yang lebih cerdas dan terarah bagi pengguna dalam menemukan motor
                    terbaik sesuai preferensi dan anggaran mereka.
                </p>
            </td>
        </tr>
    </table>
</article>
@endsection