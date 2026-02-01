@extends('layouts.admin')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <a href="{{route('kriteria.create')}}" class="btn btn-primary float-right"><i
                class="fas fa-fw fa-plus-circle mr-2"></i>Tambah Data</a>
        <h5 class="m-0 font-weight-bold text-primary">Kriteria</h5>
    </div>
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
                        <th>Sub Kriteria</th>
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
                        <td>
                            @forelse($item->subKriterias as $subKriteria)
                            <small class="d-block"><strong>{{ $subKriteria->sub_kriteria }}</strong> = {{ $subKriteria->skor_sub_kriteria }}</small>
                            @empty
                            <span class="text-muted small">Belum ada sub kriteria</span>
                            @endforelse
                        </td>
                        <td style="width:120px; white-space:nowrap;">
                            <div class="ml-4">
                                <form action="{{ route('kriteria.destroy', $item->id)}}" method="POST">
                                    @csrf
                                    @method('delete')
                                    <a href="{{ route('kriteria.edit', $item->id) }}"
                                        class="btn bg-gradient-success btn-sm text-white"><i
                                            class="fas fa-fw fa-edit"></i></a>
                                    <button type="submit" class="btn bg-gradient-danger btn-sm text-white"
                                        onclick="return confirm('Apa kamu yakin akan menghapus data Kriteria {{$item->nama}}?')"><i
                                            class="fas fa-fw fa-trash"></i></button>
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

<!-- Penjelasan Scoring - Dynamic dari Database -->
<div class="card shadow mt-4">
    <div class="card-header py-3">
        <h5 class="m-0 font-weight-bold text-primary">Panduan Sistem Penilaian Kriteria</h5>
    </div>
    <div class="card-body">
        <p class="text-muted mb-4">Penjelasan berikut membantu Anda memahami bagaimana sistem penilaian bekerja untuk setiap kriteria kendaraan:</p>

        <div class="row">
            @forelse($kriteria as $item)
            <div class="col-md-6 mb-4">
                <div class="border-left {{ $item->atribut === 'Cost' ? 'border-info' : 'border-success' }} pl-3">
                    <h6 class="font-weight-bold {{ $item->atribut === 'Cost' ? 'text-info' : 'text-success' }}">
                        {{ $item->kode }} - {{ $item->nama }} ({{ $item->atribut }})
                    </h6>
                    <small class="text-muted d-block mb-2">
                        @if($item->atribut === 'Cost')
                        Semakin rendah nilai, semakin tinggi skornya
                        @else
                        Semakin tinggi nilai, semakin tinggi skornya
                        @endif
                    </small>
                    @if($item->subKriterias->count() > 0)
                    <ul class="mb-0 small">
                        @foreach($item->subKriterias as $subKriteria)
                        <li>
                            {{ $subKriteria->sub_kriteria }} =
                            <span class="badge badge-{{ 
                                            $subKriteria->skor_sub_kriteria == 5 ? 'success' : 
                                            ($subKriteria->skor_sub_kriteria == 4 ? 'info' : 
                                            ($subKriteria->skor_sub_kriteria == 3 ? 'warning' : 
                                            ($subKriteria->skor_sub_kriteria == 2 ? 'secondary' : 'danger')))
                                        }}">
                                Skor {{ $subKriteria->skor_sub_kriteria }}
                            </span>
                        </li>
                        @endforeach
                    </ul>
                    @else
                    <p class="small text-muted mb-0"><em>Belum ada sub kriteria yang didefinisikan</em></p>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-12">
                <p class="text-muted">Belum ada kriteria yang didefinisikan dalam sistem.</p>
            </div>
            @endforelse
        </div>

        <div class="alert alert-info mt-3 mb-0" role="alert">
            <strong>Note:</strong> Sistem ini menggunakan metode SAW (Simple Additive Weighting).
            Kriteria dibagi menjadi dua jenis: <strong>Cost</strong> (Semakin Rendah Semakin Baik) dan <strong>Benefit</strong> (Semakin Tinggi Semakin Baik).
            <br><em class="small">Panduan ini secara otomatis diperbarui ketika ada kriteria atau sub kriteria baru yang ditambahkan.</em>
        </div>
    </div>
</div>

@endsection