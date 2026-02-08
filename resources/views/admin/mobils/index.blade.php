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
                            <th>Seri</th>
                            <!-- Kriteria Header - Dinamis dari Database C1-C20 -->
                            @foreach($kriteria as $k)
                            <th>{{ $k->nama }} ({{ $k->kode }})</th>
                            @endforeach
                            <th>Ketersediaan</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mobils as $mobil)
                        <tr>
                            <td>
                                @php
                                $placeholder = asset('backend/img/mobil-placeholder.svg');
                                // Gambar berupa URL dari Supabase atau placeholder
                                $img = !empty($mobil->gambar) ? $mobil->gambar : $placeholder;
                                @endphp
                                <img src="{{ $img }}" width="60" alt="{{ $mobil->nama }}"
                                    style="object-fit: cover; height: 60px; width: auto; border-radius: 4px;"
                                    onerror="this.onerror=null;this.src='{{ $placeholder }}';">
                            </td>
                            <td>{{ $mobil->nopol }}</td>
                            <td>{{ $mobil->nama }}</td>
                            <td>{{ $mobil->seri }}</td>
                            <!-- Kriteria Data - Dinamis dari Database C1-C20 -->
                            @foreach($kriteria as $k)
                            @php
                            // Field name dari kode: C1 → c1, C2 → c2, dst
                            $fieldName = strtolower($k->kode);

                            // Get value dari Mobil, handle JSON
                            $value = $mobil->$fieldName ?? '-';
                            if (is_array($value) || is_object($value)) {
                            $value = is_object($value) ? (array)$value : $value;
                            $value = reset($value) ?: $value;
                            }

                            // Tambahkan "Juta" untuk C1 (Harga)
                            if ($k->kode === 'C1' && $value !== '-') {
                            $value = $value . ' Juta';
                            }
                            @endphp
                            <td>{{ $value }}</td>
                            @endforeach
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