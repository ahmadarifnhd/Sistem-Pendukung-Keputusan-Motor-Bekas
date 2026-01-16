@extends('layouts.admin')
@section('content')

<style>
    /* Styling untuk dropdown arrow */
    .criteria-select {
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 1.5em 1.5em;
        padding-right: 2.5rem;
    }
</style>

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

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h5 class="m-0 font-weight-bold text-primary">Hasil Pemilihan Mobil Terbaik</h5>
    </div>

    <!-- Kolom Filter (Cost dan Benefit) -->
    <div class="card-body border-bottom">
        <h6 class="mb-4 text-dark">
            Filter Pencarian Mobil Berdasarkan Kriteria
        </h6>

        <!-- Input Area -->
        <div class="row g-4">
            <div class="col-md-6">
                <!-- <label class="form-label text-muted">Kriteria</label> -->
                <select class="form-control criteria-select"
                    id="criteria1"
                    data-column="1"
                    data-criteria="">
                    <option value="">Pilih Kriteria</option>
                    <option value="harga" data-criteria="cost">Harga</option>
                    <option value="kilometer" data-criteria="cost">Kilometer (KM)</option>
                    <option value="tahun" data-criteria="benefit">Tahun</option>
                    <option value="mesin" data-criteria="benefit">Kapasitas Mesin (CC)</option>
                    <option value="penumpang" data-criteria="benefit">Kapasitas Penumpang</option>
                    <option value="bahan_bakar" data-criteria="benefit">Bahan Bakar</option>
                </select>
            </div>

            <div class="col-md-6">
                <!-- <label class="form-label text-muted">Nilai</label> -->
                <input type="text"
                    id="input1"
                    class="form-control criteria-input"
                    placeholder="Masukkan nilai"
                    disabled>
            </div>
        </div>

        <!-- Button Area -->
        <div class="mt-4">
            <button type="button" class="btn btn-dark px-5" id="searchBtn" style="margin-right: 15px;">
                <i class="fas fa-search me-3"></i> Cari
            </button>
            <button type="reset" class="btn btn-outline-secondary px-5" id="resetBtn">
                <i class="fas fa-redo me-3"></i> Reset
            </button>
        </div>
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
                    // $bgClass = ($index + 1) == 1 ? 'bg-light-success' :
                    // (($index + 1) == 2 ? 'bg-light-info' :
                    // (($index + 1) == 3 ? 'bg-light-warning' : ''));
                    $bgClass = '';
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

<!-- Function Filtering and Searching -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const criteriaSelect = document.getElementById('criteria1');
        const valueInput = document.getElementById('input1');
        const searchBtn = document.getElementById('searchBtn');
        const resetBtn = document.getElementById('resetBtn');

        // Cari table terakhir di halaman (tabel data mobil)
        const tables = document.querySelectorAll('table');
        const tableBody = tables[tables.length - 1]?.querySelector('tbody');

        if (!tableBody) {
            console.error('Table tidak ditemukan');
            return;
        }

        let mobilsData = [];
        let originalMobilsData = []; // Simpan data asli untuk reset

        // Kumpulkan data mobil dari tabel
        function collectMobilsData() {
            const rows = tableBody.querySelectorAll('tr');
            mobilsData = [];

            rows.forEach((row, index) => {
                const cells = row.querySelectorAll('td');
                if (cells.length > 0) {
                    const nopol = cells[2]?.textContent.trim() || '';
                    const nama = cells[3]?.textContent.trim() || '';
                    const harga = parseInt(cells[4]?.textContent.trim()) || 0;
                    const tahun = parseInt(cells[5]?.textContent.trim()) || 0;
                    const kilometer = parseInt(cells[6]?.textContent.trim().replace(' KM', '')) || 0;
                    const mesin = parseInt(cells[8]?.textContent.trim()) || 0;
                    const seater = parseInt(cells[9]?.textContent.trim()) || 0;
                    const bahanBakar = cells[7]?.textContent.trim() || '';

                    mobilsData.push({
                        index: index,
                        element: row.cloneNode(true),
                        nopol: nopol,
                        nama: nama,
                        harga: harga,
                        tahun: tahun,
                        kilometer: kilometer,
                        mesin: mesin,
                        seater: seater,
                        bahanBakar: bahanBakar
                    });
                }
            });
            console.log('Data mobil:', mobilsData);
        }

        // Enable/disable input berdasarkan kriteria
        criteriaSelect.addEventListener('change', function() {
            if (this.value) {
                valueInput.disabled = false;
                valueInput.focus();
            } else {
                valueInput.disabled = true;
                valueInput.value = '';
            }
        });

        // Fungsi pencarian
        searchBtn.addEventListener('click', function() {
            const selectedCriteria = criteriaSelect.value;
            const inputValue = valueInput.value;

            console.log('Search clicked - Kriteria:', selectedCriteria, 'Nilai:', inputValue);

            if (!selectedCriteria) {
                alert('Pilih kriteria terlebih dahulu!');
                return;
            }

            if (!inputValue) {
                alert('Masukkan nilai pencarian!');
                return;
            }

            collectMobilsData();
            const searchValue = parseFloat(inputValue);

            console.log('Search value:', searchValue);

            // Sort berdasarkan tipe kriteria
            let sortedData = [...mobilsData];

            if (selectedCriteria === 'harga') {
                // Cost: ascending (terendah ke tertinggi)
                sortedData.sort((a, b) => a.harga - b.harga);
            } else if (selectedCriteria === 'kilometer') {
                // Cost: ascending
                sortedData.sort((a, b) => a.kilometer - b.kilometer);
            } else if (selectedCriteria === 'tahun') {
                // Benefit: descending (tertinggi ke terendah)
                sortedData.sort((a, b) => b.tahun - a.tahun);
            } else if (selectedCriteria === 'mesin') {
                // Benefit: descending
                sortedData.sort((a, b) => b.mesin - a.mesin);
            } else if (selectedCriteria === 'penumpang') {
                // Benefit: descending
                sortedData.sort((a, b) => b.seater - a.seater);
            } else if (selectedCriteria === 'bahan_bakar') {
                // Tidak perlu sort khusus untuk bahan bakar
            }

            // Cari nilai terdekat atau sama dengan input
            let matchedMobils = [];
            let closestMobil = null;
            let minDifference = Infinity;

            sortedData.forEach(mobil => {
                let actualValue = 0;
                let isExactMatch = false;

                if (selectedCriteria === 'harga') {
                    actualValue = mobil.harga;
                    const difference = Math.abs(actualValue - searchValue);
                    if (difference < minDifference) {
                        minDifference = difference;
                        closestMobil = mobil;
                    }
                } else if (selectedCriteria === 'kilometer') {
                    actualValue = mobil.kilometer;
                    const difference = Math.abs(actualValue - searchValue);
                    if (difference < minDifference) {
                        minDifference = difference;
                        closestMobil = mobil;
                    }
                } else if (selectedCriteria === 'tahun') {
                    actualValue = mobil.tahun;
                    const difference = Math.abs(actualValue - searchValue);
                    if (difference < minDifference) {
                        minDifference = difference;
                        closestMobil = mobil;
                    }
                } else if (selectedCriteria === 'mesin') {
                    actualValue = mobil.mesin;
                    const difference = Math.abs(actualValue - searchValue);
                    if (difference < minDifference) {
                        minDifference = difference;
                        closestMobil = mobil;
                    }
                } else if (selectedCriteria === 'penumpang') {
                    // Untuk penumpang, cari yang sama persis
                    if (mobil.seater === searchValue) {
                        matchedMobils.push(mobil);
                        isExactMatch = true;
                    }
                } else if (selectedCriteria === 'bahan_bakar') {
                    // Untuk bahan bakar, cari yang sama persis (case-insensitive)
                    if (mobil.bahanBakar.toLowerCase() === inputValue.toLowerCase()) {
                        matchedMobils.push(mobil);
                        isExactMatch = true;
                    }
                }
            });

            // Tampilkan hasil di tabel
            tableBody.innerHTML = '';
            sortedData.forEach((mobil) => {
                const newRow = mobil.element.cloneNode(true);

                // Highlight baris yang cocok
                if (selectedCriteria === 'bahan_bakar' || selectedCriteria === 'penumpang') {
                    // Untuk kriteria exact match
                    if (matchedMobils.some(m => m.nopol === mobil.nopol)) {
                        newRow.classList.remove('bg-light-info', 'bg-light-warning');
                        newRow.classList.add('bg-light-success');
                    } else {
                        newRow.classList.remove('bg-light-success', 'bg-light-info', 'bg-light-warning');
                    }
                } else {
                    // Untuk kriteria nilai terdekat
                    if (closestMobil && mobil.nopol === closestMobil.nopol) {
                        newRow.classList.remove('bg-light-info', 'bg-light-warning');
                        newRow.classList.add('bg-light-success');
                    } else {
                        newRow.classList.remove('bg-light-success', 'bg-light-info', 'bg-light-warning');
                    }
                }

                tableBody.appendChild(newRow);
            });

            console.log('Baris yang cocok:', selectedCriteria === 'bahan_bakar' || selectedCriteria === 'penumpang' ? matchedMobils : closestMobil);
        });

        // Reset fungsi - kembalikan ke kondisi awal
        resetBtn.addEventListener('click', function() {
            console.log('Reset clicked');

            // Reset form
            criteriaSelect.value = '';
            valueInput.value = '';
            valueInput.disabled = true;

            // Restore tabel ke data asli tanpa filter/sort
            tableBody.innerHTML = '';
            originalMobilsData.forEach(mobil => {
                const newRow = mobil.element.cloneNode(true);
                newRow.classList.remove('bg-light-success', 'bg-light-info', 'bg-light-warning');
                tableBody.appendChild(newRow);
            });

            console.log('Tabel berhasil di-reset ke kondisi awal');
        });

        // Load data awal dan simpan sebagai original data
        collectMobilsData();
        originalMobilsData = [...mobilsData]; // Simpan data asli untuk reset
        console.log('Data asli disimpan:', originalMobilsData);
    });
</script>