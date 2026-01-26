@extends('layouts.admin')

@section('content')
<div class="card shadow mb-4">
    <!-- <div class="card-header py-3">
        <a href="{{route('kriteria.create')}}" class="btn btn-primary float-right"><i
                class="fas fa-fw fa-plus-circle mr-2"></i>Tambah Data</a>
        <h5 class="m-0 font-weight-bold text-primary">Kriteria</h5>
    </div> -->
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="example" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Bobot</th>
                        <th>Atribut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $no = 1;
                    @endphp
                    @foreach ($kriteria as $key => $item)

                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{$item->kode}}</td>
                        <td>{{$item->nama}}</td>
                        <td>{{$item->bobot}}</td>
                        <td style="text-transform:none !important;">{{ $item->atribut }}</td>
                        <td style="width:120px; white-space:nowrap;">
                            <div class="ml-4">
                                <form action="{{ route('kriteria.destroy', $item->id)}}" method="POST">
                                    @csrf
                                    @method('delete')
                                    <a href="{{ route('kriteria.edit', $item->id) }}"
                                        class="btn bg-gradient-success btn-sm text-white"><i
                                            class="fas fa-fw fa-edit"></i></a>
                                    <!-- <button type="submit" class="btn bg-gradient-danger btn-sm text-white"
                                        onclick="return confirm('apa kamu yakin akan menghapus data?')"><i
                                            class="fas fa-fw fa-trash"></i></button> -->
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Penjelasan Scoring -->
<div class="card shadow mt-4">
    <div class="card-header py-3">
        <h5 class="m-0 font-weight-bold text-primary">Panduan Sistem Penilaian Kriteria</h5>
    </div>
    <div class="card-body">
        <p class="text-muted mb-4">Penjelasan berikut membantu Anda memahami bagaimana sistem penilaian bekerja untuk setiap kriteria kendaraan:</p>

        <div class="row">
            <!-- C1 Harga -->
            <div class="col-md-6 mb-4">
                <div class="border-left border-info pl-3">
                    <h6 class="font-weight-bold text-info">C1 - Harga (Cost)</h6>
                    <small class="text-muted d-block mb-2">Semakin murah harga, semakin tinggi nilainya</small>
                    <ul class="mb-0 small">
                        <li>&lt; 120 Juta = <span class="badge badge-success">Skor 5</span></li>
                        <li>120 - 160 Juta = <span class="badge badge-info">Skor 4</span></li>
                        <li>160 - 220 Juta = <span class="badge badge-warning">Skor 3</span></li>
                        <li>220 - 310 Juta = <span class="badge badge-secondary">Skor 2</span></li>
                        <li>&gt; 310 Juta = <span class="badge badge-danger">Skor 1</span></li>
                    </ul>
                </div>
            </div>

            <!-- C2 Kilometer -->
            <div class="col-md-6 mb-4">
                <div class="border-left border-info pl-3">
                    <h6 class="font-weight-bold text-info">C2 - Kilometer (Cost)</h6>
                    <small class="text-muted d-block mb-2">Semakin rendah kilometer, semakin tinggi nilainya</small>
                    <ul class="mb-0 small">
                        <li>&lt; 100.000 KM = <span class="badge badge-success">Skor 5</span></li>
                        <li>100.000 - 180.000 KM = <span class="badge badge-info">Skor 4</span></li>
                        <li>180.001 - 250.000 KM = <span class="badge badge-warning">Skor 3</span></li>
                        <li>250.001 - 320.000 KM = <span class="badge badge-secondary">Skor 2</span></li>
                        <li>&gt; 320.000 KM = <span class="badge badge-danger">Skor 1</span></li>
                    </ul>
                </div>
            </div>

            <!-- C3 Tahun -->
            <div class="col-md-6 mb-4">
                <div class="border-left border-success pl-3">
                    <h6 class="font-weight-bold text-success">C3 - Tahun Produksi (Benefit)</h6>
                    <small class="text-muted d-block mb-2">Semakin baru tahun produksi, semakin tinggi nilainya</small>
                    <ul class="mb-0 small">
                        <li>2025 - 2021 = <span class="badge badge-success">Skor 5</span></li>
                        <li>2020 - 2016 = <span class="badge badge-info">Skor 4</span></li>
                        <li>2015 - 2011 = <span class="badge badge-warning">Skor 3</span></li>
                        <li>2010 - 2006 = <span class="badge badge-secondary">Skor 2</span></li>
                        <li>2005 - 2001 = <span class="badge badge-danger">Skor 1</span></li>
                    </ul>
                </div>
            </div>

            <!-- C4 Kapasitas Mesin -->
            <div class="col-md-6 mb-4">
                <div class="border-left border-success pl-3">
                    <h6 class="font-weight-bold text-success">C4 - Kapasitas Mesin (Benefit)</h6>
                    <small class="text-muted d-block mb-2">Semakin besar kapasitas mesin, semakin tinggi nilainya</small>
                    <ul class="mb-0 small">
                        <li>&gt; 2500 CC = <span class="badge badge-success">Skor 5</span></li>
                        <li>&ge; 2000 CC = <span class="badge badge-info">Skor 4</span></li>
                        <li>&ge; 1800 CC = <span class="badge badge-warning">Skor 3</span></li>
                        <li>&ge; 1500 CC = <span class="badge badge-secondary">Skor 2</span></li>
                        <li>&lt; 1200 CC = <span class="badge badge-danger">Skor 1</span></li>
                    </ul>
                </div>
            </div>

            <!-- C5 Kapasitas Penumpang -->
            <div class="col-md-6 mb-4">
                <div class="border-left border-success pl-3">
                    <h6 class="font-weight-bold text-success">C5 - Kapasitas Penumpang (Benefit)</h6>
                    <small class="text-muted d-block mb-2">Semakin banyak kapasitas penumpang, semakin tinggi nilainya</small>
                    <ul class="mb-0 small">
                        <li>5 - 6 Penumpang = <span class="badge badge-info">Skor 3</span></li>
                        <li>3 - 4 Penumpang = <span class="badge badge-secondary">Skor 2</span></li>
                        <li>1 - 2 Penumpang = <span class="badge badge-danger">Skor 1</span></li>
                    </ul>
                </div>
            </div>

            <!-- C6 Bahan Bakar -->
            <div class="col-md-6 mb-4">
                <div class="border-left border-success pl-3">
                    <h6 class="font-weight-bold text-success">C6 - Jenis Bahan Bakar (Benefit)</h6>
                    <small class="text-muted d-block mb-2">Diesel dianggap lebih efisien dibanding Bensin</small>
                    <ul class="mb-0 small">
                        <li>Diesel = <span class="badge badge-info">Skor 2</span></li>
                        <li>Bensin = <span class="badge badge-secondary">Skor 1</span></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="alert alert-info mt-3 mb-0" role="alert">
            <strong>Note:</strong> Sistem ini menggunakan metode SAW (Simple Additive Weighting).
            Kriteria dibagi menjadi dua jenis: <strong>Cost</strong> (Semakin Rendah Semakin Baik) dan <strong>Benefit</strong> (Semakin Tinggi Semakin Baik).
        </div>
    </div>
</div>

@endsection