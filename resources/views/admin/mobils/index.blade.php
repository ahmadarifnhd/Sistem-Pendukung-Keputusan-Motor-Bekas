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
                                // Gunakan gambar dari public/uploads folder
                                $placeholder = asset('backend/img/mobil-placeholder.svg');
                                if (!empty($mobil->gambar)) {
                                $img = asset($mobil->gambar);
                                } else {
                                $img = $placeholder;
                                }
                                @endphp
                                <img src="{{ $img }}" width="60" alt="{{ $mobil->nama }}"
                                    style="object-fit: cover; height: 60px; width: auto; border-radius: 4px;"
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