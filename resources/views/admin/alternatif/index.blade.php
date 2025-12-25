@extends('layouts.admin')
@section('content')

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <a href="{{route('alternatif.create')}}" class="btn btn-primary float-right"><i
                class="fas fa-fw fa-plus-circle mr-2"></i>Tambah Data</a>
        <h5 class="m-0 font-weight-bold text-primary">Alternatif</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="example" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Kilometer (km)</th>
                        <th>Tahun</th>
                        <th>Kapasitas Mesin (cc)</th>
                        <th>Kapasitas Penumpang</th>
                        <th>Bahan Bakar</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $no = 1;
                    @endphp
                    @foreach ($alternatif as $key => $item)

                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{$item->nama}}</td>
                        <td>Rp {{ number_format($item->C1, 0, ',', '.') }}</td>
                        <td>{{ number_format($item->C2, 0, ',', '.') }} Km</td>
                        <td>{{ $item->C3 }}</td>
                        <td>{{ number_format($item->C4, 0, ',', '.') }} cc</td>
                        <td>{{ $item->C5 }} Orang</td>
                        <td>{{ $item->C6 ?? '-' }}</td>
                        <td style="width:100px; white-space:nowrap;">
                            <div class="ml-4">
                                <form action="{{ route('alternatif.destroy', $item->id)}}" method="POST">
                                    @csrf
                                    @method('delete')
                                    <a href="{{ route('alternatif.edit', $item->id) }}"
                                        class="btn bg-gradient-success btn-sm text-white"><i
                                            class="fas fa-fw fa-edit"></i></a>
                                    <button type="submit" class="btn bg-gradient-danger btn-sm text-white"
                                        onclick="return confirm('apa kamu yakin akan menghapus data?')"><i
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


@endsection