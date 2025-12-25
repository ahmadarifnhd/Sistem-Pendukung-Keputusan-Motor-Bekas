@extends('layouts.admin')

@section('content')
    <div class="row">
        <style>
            nav svg {
                height: 20px;
                ;
            }

            nav.hidden {
                display: block;
            }

            th {
                font-size: 0.875em;
            }
        </style>
        <div class="col-md">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="m-0 font-weight-bold text-primary">Daftar Semua Mobil</h3>
                    <a href="{{ route('mobils.create') }}" class="btn btn-primary">
                        <i class="fas fa-fw fa-plus-circle"></i> Tambah Data
                    </a>
                </div>

                <div class="card-body">
                    {{-- @if (Session::has('message'))
                    <div class="alert alert-success" role="alert">{{ Session::get('message') }}
                    </div>
                    @endif --}}
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Gambar</th>
                                    <th>Nopol</th>
                                    <th>Nama</th>
                                    <th>Harga</th>
                                    <th>Tahun</th>
                                    <th>Kilometer</th>
                                    <th>BahanBakar</th>
                                    <th>Mesin</th>
                                    <th>Seater</th>
                                    <th>Transmisi</th>
                                    <th>Ketersediaan</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($mobils as $mobil)
                                    <tr>
                                        <td>
                                            @php
                                                // prioritas gambar:
                                                // 1) jika ada file di storage (uploaded) -> gunakan /storage/...
                                                // 2) jika tidak ada, coba gunakan gambar statis di public/frontend/imgs/mobils berdasarkan nopol
                                                // file bernama seperti mobil-<NOPOL>.png (contoh: mobil-G1056NMQ.png)
                                                // 3) jika tidak ada juga, gunakan placeholder default di backend
                                                $placeholder = asset('backend/img/undraw_profile.svg');
                                                if ($mobil->gambar && file_exists(public_path('storage/' . $mobil->gambar))) {
                                                    $img = url('/storage/' . $mobil->gambar);
                                                } else {
                                                    $staticPath = 'frontend/imgs/mobils/mobil-' . trim($mobil->nopol) . '.png';
                                                    if (file_exists(public_path($staticPath))) {
                                                        $img = asset($staticPath);
                                                    } else {
                                                        $img = $placeholder;
                                                    }
                                                }
                                            @endphp
                                            <img src="{{ $img }}" width="60" alt="{{ $mobil->nama }}"
                                                onerror="this.onerror=null;this.src='{{ $placeholder }}';">
                                        </td>
                                        <td>{{ $mobil->nopol }}</td>
                                        <td>{{ $mobil->nama }}</td>
                                        <td>{{ $mobil->harga }} Juta</td>
                                        <td>{{ $mobil->tahun }}</td>
                                        <td>{{ $mobil->kilometer }} KM</td>
                                        <td>{{ $mobil->bahan_bakar }}</td>
                                        <td>{{ $mobil->kapasitas_mesin }} cc</td>
                                        <td>{{ $mobil->jml_kursi }}</td>
                                        <td>{{ $mobil->transmisi }}</td>
                                        <td>{{ $mobil->ketersediaan }}</td>
                                        <td class="text-nowrap">
                                            <a href="{{route('mobils.edit', $mobil->id)}}"
                                                class="btn btn-sm btn-warning">Edit</a>
                                            <form onclick="return confirm('anda yakin data dihapus?');" class="d-inline"
                                                action="{{route('mobils.destroy', $mobil->id)}}" method="POST">
                                                @csrf
                                                @method('delete')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="14" class="text-center">data kosong</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{-- {{ $mobils->links() }} --}}
                </div>
            </div>
        </div>
    </div>
@endsection