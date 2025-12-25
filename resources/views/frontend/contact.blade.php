@extends('layouts.frontend')

@section('content')
<div class="page-header breadcrumb-wrap">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('home') }}" rel="nofollow">Beranda</a>
            <a href="#"><span></span> contact </a>
        </div>
    </div>
</div>
<section class="pt-50 pb-50">
    <div class="container">
        @if (session()->has('message'))
        <div class="alert alert-{{ session()->get('alert-type') }} alert-dismissible fade show" role="alert">
            {{ session()->get('message') }}
        </div>
        @endif
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <div class="row">
            <div class="col-xl-8 col-lg-10 m-auto">
                <div class="contact-from-area padding-20-row-col wow FadeInUp"
                    style="background-color: #2f2f2f; border-radius: 10px; padding: 2rem;">
                    <h3 class="mb-10 text-center text-white">Kontak Kami</h3>
                    <p class="text-white mb-30 text-center font-sm">Silahkan tinggalkan pesan anda, pada kolom yang
                        tersedia</p>
                    <form action="{{ route('contact') }}" class="contact-form-style text-center" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-lg-6 col-md-6">
                                <div class="input-style mb-20">
                                    <input name="name" placeholder="Nama Lengkap" type="text"
                                        value="{{ old('name', request('name', optional(auth()->user())->name ?? '')) }}">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="input-style mb-20">
                                    <input name="email" placeholder="Email" type="email"
                                        value="{{ old('email', request('email', optional(auth()->user())->email ?? '')) }}">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="input-style mb-20">
                                    <input name="nomor" placeholder="Telepon" type="tel"
                                        value="{{ old('nomor', request('no_telepon', optional(auth()->user())->no_telepon ?? '')) }}">
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="input-style mb-20">
                                    <input name="subjek" placeholder="Subjek" type="text"
                                        value="{{ old('subjek', request('subjek', '')) }}">
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12">
                                <div class="textarea-style mb-30">
                                    <textarea name="pesan" placeholder="Pesan">{{ old('pesan', request('pesan', "")) }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                            </div>
                        </div>
                    </form>
                    <p class="form-messege"></p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection