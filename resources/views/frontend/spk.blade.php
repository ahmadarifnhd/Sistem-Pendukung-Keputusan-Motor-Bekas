@extends('layouts.frontend')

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

<div class="page-header breadcrumb-wrap">
    <div class="container">
        <div class="breadcrumb">
            <a href="{{ route('home') }}" rel="nofollow">Beranda</a>
            <a href="#"><span></span> Rekomendasi </a>
        </div>
    </div>
</div>

<article style="text-align:center; margin:3em auto; max-width:95%; color:white;">
    <h3 style="text-align:center; margin-bottom:1em; color:white;">
        Hasil Rekomendasi Sistem Pendukung Keputusan Metode SAW (Simple Additive Weighting)
        <!-- <span style="color:#ff4c3b;">SAW (Simple Additive Weighting)</span> -->
    </h3>
</article>

<!-- Hasil Pemilihan Motor Terbaik Section -->
@if(!empty($rankedMotors) && count($rankedMotors) > 0)
<div style="max-width:95%; margin: 2em auto; background: #f8f9fa; border-radius: 8px; padding: 2em;">
    <div style="background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); overflow: hidden;">

        <!-- Header Section -->
        <div style="background: linear-gradient(135deg, #ff4c3b 0%, #270404 100%); padding: 2em; color: white;">
            <h4 style="margin: 0; font-weight: 600; color: #ffffff;">Hasil Pemilihan Motor Terbaik</h4>
        </div>

        <!-- Filter Section -->
        <div style="padding: 2em; border-bottom: 1px solid #e9ecef;">
            <h6 style="margin-bottom: 1.5em; color: #333; font-weight: 600; font-size: 1rem;">
                Filter Pencarian Motor Berdasarkan Kriteria
            </h6>

            <!-- Input Area -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5em; margin-bottom: 1.5em;">
                <div>
                    <select class="form-control criteria-select"
                        id="criteria1"
                        data-column="1"
                        data-criteria=""
                        style="padding: 0.75em; border: 1px solid #dee2e6; border-radius: 4px; font-size: 0.95em;">
                        <option value="">Pilih Kriteria</option>
                        <option value="seri" data-criteria="benefit">Seri</option>
                        @foreach($kriteria as $k)
                        <option value="{{ strtolower($k->kode) }}" data-criteria="{{ strtolower($k->atribut) }}">{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <input type="text"
                        id="input1"
                        class="form-control criteria-input"
                        placeholder="Masukkan nilai"
                        disabled
                        style="padding: 0.75em; border: 1px solid #dee2e6; border-radius: 4px; font-size: 0.95em;">
                </div>
            </div>

            <!-- Button Area -->
            <div style="display: flex; gap: 1em;">
                <button type="button" class="btn btn-dark" id="searchBtn" style="padding: 0.6em 2em; border-radius: 4px; border: none; background: #333; color: white; cursor: pointer; font-weight: 500;">
                    <i class="fas fa-search" style="margin-right: 0.5em;"></i> Cari
                </button>
                <button type="reset" class="btn btn-outline-secondary" id="resetBtn" style="padding: 0.6em 2em; border-radius: 4px; border: 1px solid #dee2e6; background: white; color: #333; cursor: pointer; font-weight: 500;">
                    <i class="fas fa-redo" style="margin-right: 0.5em;"></i> Reset
                </button>
            </div>
        </div>

        <!-- Table Section -->
        <div style="padding: 2em; overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 0.9em;">
                <thead>
                    <tr style="background: #343a40; color: white; text-align: left;">
                        <th style="padding: 1em; min-width: 50px;">Rank</th>
                        <th style="padding: 1em; min-width: 120px;">Gambar</th>
                        <th style="padding: 1em; min-width: 100px;">Nopol</th>
                        <th style="padding: 1em; min-width: 150px;">Nama</th>
                        <th style="padding: 1em; min-width: 100px;">Seri</th>
                        @foreach($kriteria as $k)
                        <th style="padding: 1em; min-width: 100px;">{{ $k->nama }} ({{ $k->kode }})</th>
                        @endforeach
                        <th style="padding: 1em; min-width: 110px;">Ketersediaan</th>
                    </tr>
                </thead>
                <tbody id="motor-table-body">
                    @foreach ($rankedMotors as $index => $motor)
                    @php
                    $rankInfo = $sawResult[$index] ?? null;
                    $badgeClass = ($index + 1) == 1 ? 'badge-success' :
                    (($index + 1) == 2 ? 'badge-info' :
                    (($index + 1) == 3 ? 'badge-warning' : 'badge-secondary'));
                    $bgClass = '';
                    @endphp
                    <tr style="border-bottom: 1px solid #e9ecef; transition: background-color 0.2s;">
                        <td style="padding: 1em;">
                            <strong style="background: {{ ($index + 1) == 1 ? '#28a745' : (($index + 1) == 2 ? '#17a2b8' : (($index + 1) == 3 ? '#ffc107' : '#6c757d')) }}; color: {{ ($index + 1) == 3 ? '#000' : '#fff' }}; padding: 0.4em 0.8em; border-radius: 50px; font-weight: 600; font-size: 0.85em; display: inline-block;">#{{ $index + 1 }}</strong>
                        </td>
                        <td style="padding: 1em;">
                            @php
                            $placeholder = asset('backend/img/motor-placeholder.svg');

                            if ($motor->gambar) {
                            if (filter_var($motor->gambar, FILTER_VALIDATE_URL)) {
                            $img = $motor->gambar;
                            } elseif (file_exists(public_path('storage/' . $motor->gambar))) {
                            $img = url('/storage/' . $motor->gambar);
                            } elseif (file_exists(public_path($motor->gambar))) {
                            $img = asset($motor->gambar);
                            } else {
                            $staticPath = 'frontend/imgs/motors/motor-' . trim($motor->nopol) . '.png';
                            if (file_exists(public_path($staticPath))) {
                            $img = asset($staticPath);
                            } else {
                            $img = $placeholder;
                            }
                            }
                            } else {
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
                        <td style="padding: 1em;">
                            <strong style="color: #333;">{{ $motor->nopol ?? '-' }}</strong>
                        </td>
                        <td style="padding: 1em;">{{ $motor->nama ?? '-' }}</td>
                        <td style="padding: 1em;">{{ $motor->seri ?? '-' }}</td>
                        @foreach($kriteria as $k)
                        @php
                        $fieldName = strtolower($k->kode);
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
                        <td style="padding: 1em;">
                            {{ $value }}
                        </td>
                        @endforeach
                        <td style="padding: 1em;">
                            <span style="background: {{ strtolower($motor->ketersediaan) === 'tersedia' ? '#28a745' : '#dc3545' }}; color: white; padding: 0.4em 0.8em; border-radius: 50px; font-size: 0.85em; display: inline-block;">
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
                        const value = parseInt(cellText) || cellText;
                        motor.data[fieldName] = value;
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

@endsection