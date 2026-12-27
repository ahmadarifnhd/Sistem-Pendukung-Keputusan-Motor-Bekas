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
                <h3 class="m-0 font-weight-bold text-primary">Daftar Semua Motor</h3>
                <a href="{{ route('motors.create') }}" class="btn btn-primary">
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
                        @forelse ($motors as $motor)
                        <tr>
                            <td>
                                @php
                                $placeholder = asset('backend/img/motor-placeholder.svg');
                                // Gambar berupa URL dari Supabase atau placeholder
                                $img = !empty($motor->gambar) ? $motor->gambar : $placeholder;
                                @endphp
                                <img src="{{ $img }}" width="60" alt="{{ $motor->nama }}"
                                    style="object-fit: cover; height: 60px; width: auto; border-radius: 4px;"
                                    onerror="this.onerror=null;this.src='{{ $placeholder }}';">
                            </td>
                            <td>{{ $motor->nopol }}</td>
                            <td>{{ $motor->nama }}</td>
                            <td>{{ $motor->seri }}</td>
                            <!-- Kriteria Data - Dinamis dari Database C1-C20 -->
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

                            // Tambahkan "Juta" untuk C1 (Harga)
                            if ($k->kode === 'C1' && $value !== '-') {
                            $value = $value . ' Juta';
                            }
                            @endphp
                            <td>{{ $value }}</td>
                            @endforeach
                            <td>{{ $motor->ketersediaan }}</td>
                            <td class="text-nowrap">
                                <a href="{{route('motors.edit', $motor->id)}}"
                                    class="btn btn-sm btn-warning">Edit</a>
                                <form onclick="return confirm('anda yakin data dihapus?');" class="d-inline"
                                    action="{{route('motors.destroy', $motor->id)}}" method="POST">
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
            {{-- {{ $motors->links() }} --}}
        </div>
    </div>
</div>
</div>
@endsection