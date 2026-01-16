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

<!-- Hasil Pemilihan Mobil Terbaik Section -->
@if(!empty($rankedMobils) && count($rankedMobils) > 0)
<div style="max-width:95%; margin: 2em auto; background: #f8f9fa; border-radius: 8px; padding: 2em;">
    <div style="background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); overflow: hidden;">

        <!-- Header Section -->
        <div style="background: linear-gradient(135deg, #ff4c3b 0%, #270404 100%); padding: 2em; color: white;">
            <h4 style="margin: 0; font-weight: 600; color: #ffffff;">Hasil Pemilihan Mobil Terbaik</h4>
        </div>

        <!-- Filter Section -->
        <div style="padding: 2em; border-bottom: 1px solid #e9ecef;">
            <h6 style="margin-bottom: 1.5em; color: #333; font-weight: 600; font-size: 1rem;">
                Filter Pencarian Mobil Berdasarkan Kriteria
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
                        <option value="harga" data-criteria="cost">Harga</option>
                        <option value="kilometer" data-criteria="cost">Kilometer (KM)</option>
                        <option value="tahun" data-criteria="benefit">Tahun</option>
                        <option value="mesin" data-criteria="benefit">Kapasitas Mesin (CC)</option>
                        <option value="penumpang" data-criteria="benefit">Kapasitas Penumpang</option>
                        <option value="bahan_bakar" data-criteria="benefit">Bahan Bakar</option>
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
                        <th style="padding: 1em; min-width: 50px;">No</th>
                        <th style="padding: 1em; min-width: 120px;">Gambar</th>
                        <th style="padding: 1em; min-width: 100px;">Nopol</th>
                        <th style="padding: 1em; min-width: 150px;">Nama</th>
                        <th style="padding: 1em; min-width: 100px;">Harga</th>
                        <th style="padding: 1em; min-width: 80px;">Tahun</th>
                        <th style="padding: 1em; min-width: 120px;">Kilometer</th>
                        <th style="padding: 1em; min-width: 110px;">Bahan Bakar</th>
                        <th style="padding: 1em; min-width: 100px;">Mesin</th>
                        <th style="padding: 1em; min-width: 90px;">Seater</th>
                        <th style="padding: 1em; min-width: 110px;">Transmisi</th>
                        <th style="padding: 1em; min-width: 110px;">Ketersediaan</th>
                    </tr>
                </thead>
                <tbody id="mobil-table-body">
                    @foreach ($rankedMobils as $index => $mobil)
                    @php
                    $badgeClass = ($index + 1) == 1 ? 'badge-success' :
                    (($index + 1) == 2 ? 'badge-info' :
                    (($index + 1) == 3 ? 'badge-warning' : 'badge-secondary'));
                    $placeholder = asset('backend/img/mobil-placeholder.svg');

                    if ($mobil->gambar) {
                    if (filter_var($mobil->gambar, FILTER_VALIDATE_URL)) {
                    $img = $mobil->gambar;
                    } elseif (file_exists(public_path('storage/' . $mobil->gambar))) {
                    $img = url('/storage/' . $mobil->gambar);
                    } elseif (file_exists(public_path($mobil->gambar))) {
                    $img = asset($mobil->gambar);
                    } else {
                    $staticPath = 'frontend/imgs/mobils/mobil-' . trim($mobil->nopol) . '.png';
                    if (file_exists(public_path($staticPath))) {
                    $img = asset($staticPath);
                    } else {
                    $img = $placeholder;
                    }
                    }
                    } else {
                    $staticPath = 'frontend/imgs/mobils/mobil-' . trim($mobil->nopol) . '.png';
                    if (file_exists(public_path($staticPath))) {
                    $img = asset($staticPath);
                    } else {
                    $img = $placeholder;
                    }
                    }
                    @endphp
                    <tr style="border-bottom: 1px solid #e9ecef; transition: background-color 0.2s;">
                        <td style="padding: 1em;">
                            <span style="background: {{ ($index + 1) == 1 ? '#28a745' : (($index + 1) == 2 ? '#17a2b8' : (($index + 1) == 3 ? '#ffc107' : '#6c757d')) }}; color: {{ ($index + 1) == 3 ? '#000' : '#fff' }}; padding: 0.4em 0.8em; border-radius: 50px; font-weight: 600; font-size: 0.85em; display: inline-block;">#{{ $index + 1 }}</span>
                        </td>
                        <td style="padding: 1em;">
                            <img src="{{ $img }}"
                                style="max-width: 100px; max-height: 80px; border-radius: 4px; object-fit: cover;"
                                alt="{{ $mobil->nama }}"
                                onerror="this.onerror=null;this.src='{{ $placeholder }}';">
                        </td>
                        <td style="padding: 1em;">
                            <strong style="color: #333;">{{ $mobil->nopol ?? '-' }}</strong>
                        </td>
                        <td style="padding: 1em;">{{ $mobil->nama ?? '-' }}</td>
                        <td style="padding: 1em;">
                            {{ $mobil->harga ?? '-' }}
                            <span style="color: #666; font-size: 0.85em;">Juta</span>
                        </td>
                        <td style="padding: 1em;">{{ $mobil->tahun ?? '-' }}</td>
                        <td style="padding: 1em;">
                            {{ $mobil->kilometer ?? '-' }}
                            <span style="color: #666; font-size: 0.85em;">KM</span>
                        </td>
                        <td style="padding: 1em;">
                            <span style="background: {{ $mobil->bahan_bakar === 'Solar' || $mobil->bahan_bakar === 'Diesel' ? '#28a745' : '#007bff' }}; color: white; padding: 0.4em 0.8em; border-radius: 50px; font-size: 0.85em; display: inline-block;">
                                {{ $mobil->bahan_bakar ?? '-' }}
                            </span>
                        </td>
                        <td style="padding: 1em;">
                            {{ $mobil->kapasitas_mesin ?? '-' }}
                            <span style="color: #666; font-size: 0.85em;">cc</span>
                        </td>
                        <td style="padding: 1em;">
                            <span style="background: #17a2b8; color: white; padding: 0.4em 0.8em; border-radius: 50px; font-size: 0.85em; display: inline-block;">
                                {{ $mobil->jml_kursi ?? '-' }} Seat
                            </span>
                        </td>
                        <td style="padding: 1em;">{{ $mobil->transmisi ?? '-' }}</td>
                        <td style="padding: 1em;">
                            <span style="background: {{ strtolower($mobil->ketersediaan) === 'tersedia' ? '#28a745' : '#dc3545' }}; color: white; padding: 0.4em 0.8em; border-radius: 50px; font-size: 0.85em; display: inline-block;">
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

                // Highlight baris yang cocok dengan inline styles (hijau)
                if (selectedCriteria === 'bahan_bakar' || selectedCriteria === 'penumpang') {
                    // Untuk kriteria exact match
                    if (matchedMobils.some(m => m.nopol === mobil.nopol)) {
                        newRow.style.backgroundColor = '#d4edda';
                        newRow.style.borderLeft = '4px solid #28a745';
                    } else {
                        newRow.style.backgroundColor = '';
                        newRow.style.borderLeft = '';
                    }
                } else {
                    // Untuk kriteria nilai terdekat
                    if (closestMobil && mobil.nopol === closestMobil.nopol) {
                        newRow.style.backgroundColor = '#d4edda';
                        newRow.style.borderLeft = '4px solid #28a745';
                    } else {
                        newRow.style.backgroundColor = '';
                        newRow.style.borderLeft = '';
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
                newRow.style.backgroundColor = '';
                newRow.style.borderLeft = '';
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

@endsection