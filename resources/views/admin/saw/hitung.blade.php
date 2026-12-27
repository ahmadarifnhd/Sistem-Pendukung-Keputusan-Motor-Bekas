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
    <strong>⚠️ Data Tidak Lengkap!</strong> Silakan tambahkan alternatif (motor) terlebih dahulu di <a href="{{ route('alternatif.index') }}">menu Alternatif</a>.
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
                        @foreach($kriteriaList as $k)
                        <th>{{ $k['nama'] }} ({{ $k['kode'] }})</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sawResult as $result)
                    <tr>
                        <td><strong>{{ $result['nama'] ?? '-' }}</strong></td>
                        @foreach($kriteriaList as $k)
                        @php
                        $value = $result['scores'][$k['kode']] ?? '-';
                        @endphp
                        <td>{{ $value }}</td>
                        @endforeach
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
                        <th>Nama Motor</th>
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

<!-- Hasil Pemilihan Motor Terbaik -->
@if(!empty($rankedMotors) && count($rankedMotors) > 0)

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h5 class="m-0 font-weight-bold text-primary">Hasil Pemilihan Motor Terbaik</h5>
    </div>

    <!-- Kolom Filter (Cost dan Benefit) -->
    <div class="card-body border-bottom">
        <h6 class="mb-4 text-dark">
            Filter Pencarian Motor Berdasarkan Kriteria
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
                    <option value="seri" data-criteria="benefit">Seri</option>
                    @foreach($kriteria as $k)
                    @php
                    $fieldName = strtolower($k->kode); // C1 -> c1, C2 -> c2, etc
                    $isCost = $k->atribut === 'Cost';
                    @endphp
                    <option value="{{ $fieldName }}" data-criteria="{{ $isCost ? 'cost' : 'benefit' }}">
                        {{ $k->nama }} ({{ $k->kode }})
                    </option>
                    @endforeach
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
                        <th style="width: 50px;">Rank</th>
                        <th style="width: 120px;">Gambar</th>
                        <th>Nopol</th>
                        <th>Nama</th>
                        <th>Seri</th>
                        @foreach($kriteria as $k)
                        <th>{{ $k->nama }} ({{ $k->kode }})</th>
                        @endforeach
                        <th>Ketersediaan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rankedMotors as $index => $motor)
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
                            // 3) Jika ada gambar statis di public/frontend/imgs/motors berdasarkan nopol
                            // 4) Jika tidak ada, gunakan placeholder default
                            $placeholder = asset('backend/img/motor-placeholder.svg');

                            if ($motor->gambar) {
                            // Cek apakah gambar adalah URL absolut (dari Supabase atau sumber lain)
                            if (filter_var($motor->gambar, FILTER_VALIDATE_URL)) {
                            $img = $motor->gambar;
                            } elseif (file_exists(public_path('storage/' . $motor->gambar))) {
                            // Path lokal di storage
                            $img = url('/storage/' . $motor->gambar);
                            } elseif (file_exists(public_path($motor->gambar))) {
                            // Path relatif dari public
                            $img = asset($motor->gambar);
                            } else {
                            // Cek gambar statis
                            $staticPath = 'frontend/imgs/motors/motor-' . trim($motor->nopol) . '.png';
                            if (file_exists(public_path($staticPath))) {
                            $img = asset($staticPath);
                            } else {
                            $img = $placeholder;
                            }
                            }
                            } else {
                            // Jika tidak ada gambar, cek static path dulu
                            $staticPath = 'frontend/imgs/motors/motor-' . trim($motor->nopol) . '.png';
                            if (file_exists(public_path($staticPath))) {
                            $img = asset($staticPath);
                            } else {
                            $img = $placeholder;
                            }
                            }
                            @endphp
                            <img src="{{ $img }}"
                                style="max-width: 100px; max-height: 80px; border-radius: 4px; object-fit: cover;"
                                alt="{{ $motor->nama }}"
                                onerror="this.onerror=null;this.src='{{ $placeholder }}';">
                        </td>
                        <td>
                            <strong>{{ $motor->nopol ?? '-' }}</strong>
                        </td>
                        <td>{{ $motor->nama ?? '-' }}</td>
                        <td>{{ $motor->seri ?? '-' }}</td>
                        @foreach($kriteria as $k)
                        @php
                        $fieldName = strtolower($k->kode); // C1 -> c1, C2 -> c2, etc
                        $value = $motor->$fieldName ?? '-';

                        // Handle JSON untuk C7-C20
                        if (is_array($value) || is_object($value)) {
                        $value = is_object($value) ? (array)$value : $value;
                        $value = reset($value) ?: $value;
                        }

                        // Tambahkan "Juta" untuk C1 (Harga)
                        if ($k->kode === 'C1' && $value !== '-') {
                        $value = $value . ' Juta';
                        }
                        @endphp
                        <td>
                            {{ $value }}
                        </td>
                        @endforeach
                        <td>
                            <span class="badge 
                                {{ strtolower($motor->ketersediaan) === 'tersedia' ? 'badge-success' : 'badge-danger' }}">
                                {{ $motor->ketersediaan ?? '-' }}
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

        // Cari table terakhir di halaman (tabel data motor)
        const tables = document.querySelectorAll('table');
        const tableBody = tables[tables.length - 1]?.querySelector('tbody');

        if (!tableBody) {
            console.error('Table tidak ditemukan');
            return;
        }

        let motorsData = [];
        let originalMotorsData = []; // Simpan data asli untuk reset
        let fieldIndexMap = {}; // Map untuk field name ke index kolom

        // Kumpulkan data motor dari tabel
        function collectMotorsData() {
            const rows = tableBody.querySelectorAll('tr');
            const headerRow = tables[tables.length - 1]?.querySelector('thead tr');

            // Bangun mapping field name ke index kolom
            if (headerRow) {
                const headers = headerRow.querySelectorAll('th');
                headers.forEach((header, index) => {
                    const headerText = header.textContent.trim().toLowerCase();

                    // Map untuk kolom Seri
                    if (headerText === 'seri') {
                        fieldIndexMap['seri'] = index;
                    }
                    // Map untuk kriteria C1-C7
                    else if (index > 4 && index < headers.length - 1) {
                        // Extract kode dari header (misalnya "Harga (C1)" -> "c1")
                        const match = header.textContent.trim().match(/\(C(\d+)\)/i);
                        if (match) {
                            const fieldName = 'c' + match[1];
                            fieldIndexMap[fieldName] = index;
                        }
                    }
                });
            }

            motorsData = [];
            rows.forEach((row) => {
                const cells = row.querySelectorAll('td');
                if (cells.length > 0) {
                    const nopol = cells[2]?.textContent.trim() || '';
                    const nama = cells[3]?.textContent.trim() || '';
                    const seri = cells[4]?.textContent.trim() || '';

                    const motor = {
                        nopol: nopol,
                        nama: nama,
                        seri: seri,
                        element: row.cloneNode(true),
                        data: {} // Store data dinamis
                    };

                    // Extract semua data kriteria dinamis
                    Object.entries(fieldIndexMap).forEach(([fieldName, index]) => {
                        const cellText = cells[index]?.textContent.trim() || '';
                        // Parse angka jika bisa
                        const numValue = parseFloat(cellText.replace(/[^0-9.-]/g, ''));
                        motor.data[fieldName] = isNaN(numValue) ? cellText : numValue;
                    });

                    motorsData.push(motor);
                }
            });

            console.log('Data motor dikumpulkan:', motorsData);
            console.log('Field index map:', fieldIndexMap);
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

            // PENTING: Gunakan originalMotorsData (clean), jangan re-collect dari DOM
            // yang sudah ter-filter/ter-highlight dari pencarian sebelumnya
            const searchValue = parseFloat(inputValue);

            console.log('Search value:', searchValue);

            // Tentukan tipe kriteria dari attribute di option
            const selectedOption = criteriaSelect.options[criteriaSelect.selectedIndex];
            const isCost = selectedOption.getAttribute('data-criteria') === 'cost';

            // Sort berdasarkan tipe kriteria menggunakan ORIGINAL DATA (clean)
            let sortedData = [...originalMotorsData];

            if (isCost) {
                // Cost: ascending (terendah ke tertinggi)
                sortedData.sort((a, b) => {
                    const aVal = a.data[selectedCriteria] || 0;
                    const bVal = b.data[selectedCriteria] || 0;
                    return aVal - bVal;
                });
            } else {
                // Benefit: descending (tertinggi ke terendah)
                sortedData.sort((a, b) => {
                    const aVal = a.data[selectedCriteria] || 0;
                    const bVal = b.data[selectedCriteria] || 0;
                    return bVal - aVal;
                });
            }

            // Cari nilai terdekat atau sama dengan input
            let matchedMotors = [];
            let closestMotor = null;
            let minDifference = Infinity;

            sortedData.forEach(motor => {
                let actualValue = motor.data[selectedCriteria] || motor[selectedCriteria] || 0;

                // Khusus untuk field seri, ambil langsung dari motor object
                if (selectedCriteria === 'seri') {
                    actualValue = motor.seri || '';
                }

                // Untuk field seri atau text lainnya: cari yang mengandung keyword (partial match)
                if (selectedCriteria === 'seri' || (typeof actualValue === 'string' && selectedCriteria !== 'seri')) {
                    if (actualValue.toString().toLowerCase().includes(inputValue.toLowerCase())) {
                        matchedMotors.push(motor);
                    }
                } else if (typeof actualValue === 'number') {
                    // Untuk nilai numeric, cari yang terdekat
                    const difference = Math.abs(actualValue - searchValue);
                    if (difference < minDifference) {
                        minDifference = difference;
                        closestMotor = motor;
                    }
                }
            });

            // PENTING: Clear tabel sebelum render hasil baru
            tableBody.innerHTML = '';

            // Tampilkan hasil di tabel dengan highlight yang tepat
            sortedData.forEach((motor) => {
                const newRow = motor.element.cloneNode(true);

                // Highlight baris yang cocok (HANYA 1!)
                // Untuk text: highlight semua yang match
                // Untuk numeric: highlight HANYA yang terdekat
                let shouldHighlight = false;

                if (selectedCriteria === 'seri' || typeof motor.data[selectedCriteria] === 'string') {
                    // Text attribute (termasuk seri): highlight semua yang match
                    if (matchedMotors.some(m => m.nopol === motor.nopol)) {
                        shouldHighlight = true;
                    }
                } else {
                    // Numeric attribute: highlight HANYA yang terdekat (closest value)
                    if (closestMotor && motor.nopol === closestMotor.nopol) {
                        shouldHighlight = true;
                    }
                }

                if (shouldHighlight) {
                    newRow.style.backgroundColor = '#d4edda'; // Light green
                } else {
                    newRow.style.backgroundColor = ''; // Clear background
                }

                tableBody.appendChild(newRow);
            });

            console.log('Hasil pencarian:', selectedCriteria === 'string' ? matchedMotors : closestMotor);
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
            originalMotorsData.forEach(motor => {
                const newRow = motor.element.cloneNode(true);
                newRow.style.backgroundColor = ''; // Clear background
                tableBody.appendChild(newRow);
            });

            console.log('Tabel berhasil di-reset ke kondisi awal');
        });

        // Load data awal dan simpan sebagai original data
        collectMotorsData();
        originalMotorsData = motorsData.map(m => ({
            ...m,
            element: m.element.cloneNode(true)
        }));
        console.log('Data asli disimpan:', originalMotorsData);
    });
</script>