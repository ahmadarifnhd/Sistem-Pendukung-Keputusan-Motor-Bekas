@extends('layouts.frontend')

@section('content')
<div class="page-header breadcrumb-wrap">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('home') }}" rel="nofollow">Beranda</a>
            <a href="#"><span></span> Rekomendasi </a>
        </div>
    </div>
</div>

<article style="text-align:center; margin:3em auto; max-width:95%; color:white;">
    <h3 style="text-align:center; margin-bottom:1em; color:white;">
        HALAMAN INI AKAN DI SESUAIKAN SETELAH FILTER PENCARIAN MOBIL TERBAIK TELAH BERFUNGSI!
    </h3>

@endsection