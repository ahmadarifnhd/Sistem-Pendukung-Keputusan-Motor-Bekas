@extends('layouts.admin')
@section('content')

@if(count($errors)>0)
@foreach($errors->all() as $error)
<div class="alert alert-danger" role="alert">
    {{ $error }}
</div>
@endforeach
@endif

@if(Session::has('success'))
<div class="alert alert-success" role="alert">
    {{ Session('success') }}
</div>

@endif
<div class="col-lg-12 order-lg-1">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Edit Alternatif</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('alternatif.update' , $alternatif->id ) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" class="form-control" name="nama" value="{{ old('nama', $alternatif->nama) }}" required>
                </div>

                <div class="form-group">
                    <label>Harga (dalam Rupiah)</label>
                    <small class="form-text text-muted">
                        &lt;120 Juta = Score 5 | 120-160 Juta = Score 4 | 160-220 Juta = Score 3 | 220-310 Juta = Score 2 | &gt;310 Juta = Score 1
                    </small>
                    <input type="number" class="form-control" name="C1" value="{{ old('C1', $alternatif->C1) }}" required>
                </div>

                <div class="form-group">
                    <label>Kilometer (km)</label>
                    <small class="form-text text-muted">
                        &lt;100,000 Km = Score 5 | 100,000-180,000 Km = Score 4 | 180,001-250,000 Km = Score 3 | 250,001-320,000 Km = Score 2 | &gt;320,000 Km = Score 1
                    </small>
                    <input type="number" class="form-control" name="C2" value="{{ old('C2', $alternatif->C2) }}" required>
                </div>

                <div class="form-group">
                    <label>Tahun</label>
                    <small class="form-text text-muted">
                        2021-2025 = Score 5 | 2016-2020 = Score 4 | 2011-2015 = Score 3 | 2006-2010 = Score 2 | 2001-2005 = Score 1
                    </small>
                    <input type="number" class="form-control" name="C3" value="{{ old('C3', $alternatif->C3) }}" min="2001" max="2025" required>
                </div>

                <div class="form-group">
                    <label>Kapasitas Mesin (cc)</label>
                    <small class="form-text text-muted">
                        &gt;2500 cc = Score 5 | 2000-2500 cc = Score 4 | 1800-2000 cc = Score 3 | 1500-1800 cc = Score 2 | &lt;1500 cc = Score 1
                    </small>
                    <input type="number" class="form-control" name="C4" value="{{ old('C4', $alternatif->C4) }}" required>
                </div>

                <div class="form-group">
                    <label>Kapasitas Penumpang</label>
                    <small class="form-text text-muted">
                        5-6 = Score 3 | 3-4 = Score 2 | 1-2 = Score 1
                    </small>
                    <input type="number" class="form-control" name="C5" value="{{ old('C5', $alternatif->C5) }}" min="1" max="8" required>
                </div>

                <div class="form-group">
                    <label>Bahan Bakar</label>
                    <small class="form-text text-muted">
                        Listrik = Score 2 | Bensin = Score 1
                    </small>
                    <select class="form-control" name="C6" required>
                        <option value="">-- Pilih Bahan Bakar --</option>
                        <option value="Bensin" {{ old('C6', $alternatif->C6) == 'Bensin' ? 'selected' : '' }}>Bensin (Score: 1)</option>
                        <option value="Listrik" {{ old('C6', $alternatif->C6) == 'Listrik' ? 'selected' : '' }}>Listrik (Score: 2)</option>
                    </select>
                </div>

                <div class="form-group">
                    <button class="btn btn-primary btn-block">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection