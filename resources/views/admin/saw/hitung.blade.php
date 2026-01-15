@extends('layouts.admin')
@section('content')

@if(empty($kriteriaList) || count($kriteriaList) == 0)
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <strong>⚠️ Data Tidak Lengkap!</strong> Silakan tambahkan kriteria terlebih dahulu di <a href="{{ route('kriteria.index') }}">menu Kriteria</a>.
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@elseif(empty($sawResult) || count($sawResult) == 0)
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <strong>⚠️ Data Tidak Lengkap!</strong> Silakan tambahkan alternatif (mobil) terlebih dahulu di <a href="{{ route('alternatif.index') }}">menu Alternatif</a>.
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

<!-- Bobot Kriteria -->
@if(!empty($kriteriaList) && count($kriteriaList) > 0)
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h5 class="m-0 font-weight-bold text-primary">Bobot Kriteria (Ternormalisasi)</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Bobot Asli</th>
                        <th>Bobot Ternormalisasi</th>
                        <th>Atribut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kriteriaList as $k)
                    <tr>
                        <td>{{ $k['kode'] ?? '-' }}</td>
                        <td>{{ $k['nama'] ?? '-' }}</td>
                        <td>{{ $k['bobot_asli'] ?? '-' }}</td>
                        <td><strong>{{ $k['bobot_normalisasi'] ?? '-' }}</strong></td>
                        <td>{{ $k['atribut'] ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<!-- Skor Per Kriteria -->
@if(!empty($sawResult) && count($sawResult) > 0)
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h5 class="m-0 font-weight-bold text-primary">Skor Per Kriteria (Berdasarkan Range)</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nama Alternatif</th>
                        <th>Harga (C1)</th>
                        <th>Kilometer (C2)</th>
                        <th>Tahun (C3)</th>
                        <th>Mesin cc (C4)</th>
                        <th>Penumpang (C5)</th>
                        <th>Bahan Bakar (C6)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sawResult as $result)
                    <tr>
                        <td><strong>{{ $result['nama'] ?? '-' }}</strong></td>
                        <td>{{ $result['scores']['C1'] ?? '-' }}</td>
                        <td>{{ $result['scores']['C2'] ?? '-' }}</td>
                        <td>{{ $result['scores']['C3'] ?? '-' }}</td>
                        <td>{{ $result['scores']['C4'] ?? '-' }}</td>
                        <td>{{ $result['scores']['C5'] ?? '-' }}</td>
                        <td>{{ $result['scores']['C6'] ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

@include('admin.saw.normalisasi')

<!-- Hasil Akhir (Ranking) -->
@if(!empty($sawResult) && count($sawResult) > 0)
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h5 class="m-0 font-weight-bold text-primary">Nilai Preferensi SAW</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 50px;">Rank</th>
                        <th>Nama Mobil</th>
                        <th style="width: 450px;">Skor Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sawResult as $result)
                    <tr>
                        <td>
                            <strong class="badge 
            {{ 
                $result['rank'] == 1 ? 'badge-success' : 
                ($result['rank'] == 2 ? 'badge-info' : 
                ($result['rank'] == 3 ? 'badge-warning' : 'badge-secondary')) 
            }}">
                                #{{ $result['rank'] }}
                            </strong>
                        </td>
                        <td>{{ $result['nama'] ?? '-' }}</td>
                        <td>
                            <strong>{{ number_format($result['final_score'] ?? 0, 4) }}</strong>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar 
                {{ 
                    $result['rank'] == 1 ? 'bg-success' : 
                    ($result['rank'] == 2 ? 'bg-info' : 
                    ($result['rank'] == 3 ? 'bg-warning' : 'bg-secondary')) 
                }}"
                                    role="progressbar"
                                    style="width: {{ ($result['final_score'] ?? 0) * 100 }}%">
                                </div>
                            </div>
                        </td>
                    </tr>

                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Hasil Pemilihan Mobil Terbaik -->
@if(!empty($rankedMobils) && count($rankedMobils) > 0)

<!-- Filter Pencarian Mobil -->
@include('admin.saw.search-filter')

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h5 class="m-0 font-weight-bold text-primary">Hasil Pemilihan Mobil Terbaik</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th style="width: 120px;">Gambar</th>
                        <th>Nopol</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Tahun</th>
                        <th>Kilometer</th>
                        <th>Bahan Bakar</th>
                        <th>Mesin</th>
                        <th>Seater</th>
                        <th>Transmisi</th>
                        <th>Ketersediaan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rankedMobils as $index => $mobil)
                    @php
                    $rankInfo = $sawResult[$index] ?? null;
                    $badgeClass = ($index + 1) == 1 ? 'badge-success' :
                    (($index + 1) == 2 ? 'badge-info' :
                    (($index + 1) == 3 ? 'badge-warning' : 'badge-secondary'));
                    $bgClass = ($index + 1) == 1 ? 'bg-light-success' :
                    (($index + 1) == 2 ? 'bg-light-info' :
                    (($index + 1) == 3 ? 'bg-light-warning' : ''));
                    @endphp
                    <tr class="{{ $bgClass }}">
                        <td>
                            <strong class="badge {{ $badgeClass }}">#{{ $index + 1 }}</strong>
                        </td>
                        <td>
                            @php
                            // Prioritas gambar:
                            // 1) Jika gambar adalah URL absolut (dari Supabase) -> gunakan langsung
                            // 2) Jika ada file di storage lokal -> gunakan /storage/...
                            // 3) Jika ada gambar statis di public/frontend/imgs/mobils berdasarkan nopol
                            // 4) Jika tidak ada, gunakan placeholder default
                            $placeholder = asset('backend/img/mobil-placeholder.svg');
                            
                            if ($mobil->gambar) {
                                // Cek apakah gambar adalah URL absolut (dari Supabase atau sumber lain)
                                if (filter_var($mobil->gambar, FILTER_VALIDATE_URL)) {
                                    $img = $mobil->gambar;
                                } elseif (file_exists(public_path('storage/' . $mobil->gambar))) {
                                    // Path lokal di storage
                                    $img = url('/storage/' . $mobil->gambar);
                                } elseif (file_exists(public_path($mobil->gambar))) {
                                    // Path relatif dari public
                                    $img = asset($mobil->gambar);
                                } else {
                                    // Cek gambar statis
                                    $staticPath = 'frontend/imgs/mobils/mobil-' . trim($mobil->nopol) . '.png';
                                    if (file_exists(public_path($staticPath))) {
                                        $img = asset($staticPath);
                                    } else {
                                        $img = $placeholder;
                                    }
                                }
                            } else {
                                // Jika tidak ada gambar, cek static path dulu
                                $staticPath = 'frontend/imgs/mobils/mobil-' . trim($mobil->nopol) . '.png';
                                if (file_exists(public_path($staticPath))) {
                                    $img = asset($staticPath);
                                } else {
                                    $img = $placeholder;
                                }
                            }
                            @endphp
                            <img src="{{ $img }}"
                                style="max-width: 100px; max-height: 80px; border-radius: 4px; object-fit: cover;"
                                alt="{{ $mobil->nama }}"
                                onerror="this.onerror=null;this.src='{{ $placeholder }}';">
                        </td>
                        <td>
                            <strong>{{ $mobil->nopol ?? '-' }}</strong>
                        </td>
                        <td>{{ $mobil->nama ?? '-' }}</td>
                        <td>{{ $mobil->harga ?? '-' }} <span class="text-muted" style="font-size: 0.85em;">Juta</span></td>
                        <td>{{ $mobil->tahun ?? '-' }}</td>
                        <td>{{ $mobil->kilometer ?? '-' }} <span class="text-muted" style="font-size: 0.85em;">KM</span></td>
                        <td>
                            <span class="badge badge-pill 
                                {{ $mobil->bahan_bakar === 'Solar' || $mobil->bahan_bakar === 'Diesel' ? 'badge-success' : 'badge-primary' }}">
                                {{ $mobil->bahan_bakar ?? '-' }}
                            </span>
                        </td>
                        <td>{{ $mobil->kapasitas_mesin ?? '-' }} <span class="text-muted" style="font-size: 0.85em;">cc</span></td>
                        <td>
                            <span class="badge badge-info">{{ $mobil->jml_kursi ?? '-' }} Seat</span>
                        </td>
                        <td>{{ $mobil->transmisi ?? '-' }}</td>
                        <td>
                            <span class="badge 
                                {{ strtolower($mobil->ketersediaan) === 'tersedia' ? 'badge-success' : 'badge-danger' }}">
                                {{ $mobil->ketersediaan ?? '-' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endif

@endsection