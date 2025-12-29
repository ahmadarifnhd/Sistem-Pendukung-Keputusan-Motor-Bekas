<!-- Search & Filter Section -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h5 class="m-0 font-weight-bold text-primary">Filter Pencarian Mobil</h5>
    </div>
    <div class="card-body">
        <form id="filterForm" class="filter-form">
            <!-- Baris Pertama: 3 Kolom Filter -->
            <div class="row mb-3">
                <!-- Filter 1: Harga -->
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <select class="form-control criteria-select" id="criteria1" data-column="1" style="border-radius: 0.25rem 0 0 0.25rem; min-width: 180px;">
                                <option value="">Pilih Kriteria</option>
                                <option value="harga">Harga</option>
                                <option value="kilometer">Kilometer (KM)</option>
                                <option value="tahun">Tahun</option>
                                <option value="mesin">Kap. Mesin (CC)</option>
                                <option value="penumpang">Kap. Penumpang</option>
                                <option value="bahan_bakar">Bahan Bakar</option>
                            </select>
                        </div>
                        <input type="text" id="input1" class="form-control criteria-input" placeholder="Masukkan nilai" disabled>
                    </div>
                </div>

                <!-- Filter 2: Kilometer -->
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <select class="form-control criteria-select" id="criteria2" data-column="2" style="border-radius: 0.25rem 0 0 0.25rem; min-width: 180px;">
                                <option value="">Pilih Kriteria</option>
                                <option value="harga">Harga</option>
                                <option value="kilometer">Kilometer (KM)</option>
                                <option value="tahun">Tahun</option>
                                <option value="mesin">Kap. Mesin (CC)</option>
                                <option value="penumpang">Kap. Penumpang</option>
                                <option value="bahan_bakar">Bahan Bakar</option>
                            </select>
                        </div>
                        <input type="text" id="input2" class="form-control criteria-input" placeholder="Masukkan nilai" disabled>
                    </div>
                </div>

                <!-- Filter 3: Tahun -->
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <select class="form-control criteria-select" id="criteria3" data-column="3" style="border-radius: 0.25rem 0 0 0.25rem; min-width: 180px;">
                                <option value="">Pilih Kriteria</option>
                                <option value="harga">Harga</option>
                                <option value="kilometer">Kilometer (KM)</option>
                                <option value="tahun">Tahun</option>
                                <option value="mesin">Kap. Mesin (CC)</option>
                                <option value="penumpang">Kap. Penumpang</option>
                                <option value="bahan_bakar">Bahan Bakar</option>
                            </select>
                        </div>
                        <input type="text" id="input3" class="form-control criteria-input" placeholder="Masukkan nilai" disabled>
                    </div>
                </div>
            </div>

            <!-- Baris Kedua: 3 Kolom Filter -->
            <div class="row mb-3">
                <!-- Filter 4: Kapasitas Mesin -->
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <select class="form-control criteria-select" id="criteria4" data-column="4" style="border-radius: 0.25rem 0 0 0.25rem; min-width: 180px;">
                                <option value="">Pilih Kriteria</option>
                                <option value="harga">Harga</option>
                                <option value="kilometer">Kilometer (KM)</option>
                                <option value="tahun">Tahun</option>
                                <option value="mesin">Kap. Mesin (CC)</option>
                                <option value="penumpang">Kap. Penumpang</option>
                                <option value="bahan_bakar">Bahan Bakar</option>
                            </select>
                        </div>
                        <input type="text" id="input4" class="form-control criteria-input" placeholder="Masukkan nilai" disabled>
                    </div>
                </div>

                <!-- Filter 5: Kapasitas Penumpang -->
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <select class="form-control criteria-select" id="criteria5" data-column="5" style="border-radius: 0.25rem 0 0 0.25rem; min-width: 180px;">
                                <option value="">Pilih Kriteria</option>
                                <option value="harga">Harga</option>
                                <option value="kilometer">Kilometer (KM)</option>
                                <option value="tahun">Tahun</option>
                                <option value="mesin">Kap. Mesin (CC)</option>
                                <option value="penumpang">Kap. Penumpang</option>
                                <option value="bahan_bakar">Bahan Bakar</option>
                            </select>
                        </div>
                        <input type="text" id="input5" class="form-control criteria-input" placeholder="Masukkan nilai" disabled>
                    </div>
                </div>

                <!-- Filter 6: Bahan Bakar -->
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <select class="form-control criteria-select" id="criteria6" data-column="6" style="border-radius: 0.25rem 0 0 0.25rem; min-width: 180px;">
                                <option value="">Pilih Kriteria</option>
                                <option value="harga">Harga</option>
                                <option value="kilometer">Kilometer (KM)</option>
                                <option value="tahun">Tahun</option>
                                <option value="mesin">Kap. Mesin (CC)</option>
                                <option value="penumpang">Kap. Penumpang</option>
                                <option value="bahan_bakar">Bahan Bakar</option>
                            </select>
                        </div>
                        <input type="text" id="input6" class="form-control criteria-input" placeholder="Masukkan nilai" disabled>
                    </div>
                </div>
            </div>

            <!-- Baris Tombol -->
            <div class="row mt-4">
                <div class="col-md-12 d-flex gap-2">
                    <button type="button" class="btn btn-primary" id="searchBtn">
                        <i class="fas fa-search"></i> Cari
                    </button>
                    <button type="reset" class="btn btn-secondary" id="resetBtn">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    .filter-form {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
    }

    .criteria-select {
        appearance: none;
        /* hilangkan style default */
        -webkit-appearance: none;
        -moz-appearance: none;

        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='none' stroke='%23666' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='2 4 6 8 10 4'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-size: 16px;
        background-position: right 0.5rem center !important;

        font-weight: 500;
        background-color: #d3d7dbff;
        border: 1px solid #dee2e6;
        color: #495057;
        padding: 0.5rem 0.75rem;
    }

    #searchBtn {
        margin-right: 12px;
    }


    .criteria-input {
        border: 1px solid #dee2e6;
        padding: 0.5rem 0.75rem;
    }

    .criteria-input:disabled {
        background-color: #e9ecef;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .criteria-input:enabled {
        background-color: #ffffff;
        cursor: text;
    }

    .input-group-prepend {
        margin-right: -1px;
    }

    .btn {
        min-width: 110px;
        font-weight: 500;
    }

    /* Spacing untuk responsive design */
    @media (max-width: 768px) {
        .col-md-4 {
            margin-bottom: 1rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectElements = document.querySelectorAll('.criteria-select');
        const inputElements = document.querySelectorAll('.criteria-input');

        // Array untuk menyimpan kriteria yang sudah dipilih
        let selectedCriteria = {};

        // Fungsi untuk update dropdown (exclude kriteria yang sudah dipilih)
        function updateDropdownOptions() {
            selectElements.forEach((select, index) => {
                const currentValue = select.value;
                const options = select.querySelectorAll('option');

                options.forEach(option => {
                    if (option.value === '') return; // Skip placeholder

                    // Cek apakah kriteria ini dipilih di dropdown lain
                    const isUsedElsewhere = Array.from(selectElements).some((otherSelect, otherIndex) => {
                        return otherIndex !== index && otherSelect.value === option.value;
                    });

                    // Tampilkan/sembunyikan option
                    if (isUsedElsewhere && option.value !== currentValue) {
                        option.style.display = 'none';
                    } else {
                        option.style.display = 'block';
                    }
                });
            });
        }

        // Event listener untuk setiap select dropdown
        selectElements.forEach((select, index) => {
            select.addEventListener('change', function() {
                const inputField = document.getElementById(`input${index + 1}`);
                const selectedValue = this.value;

                if (selectedValue === '') {
                    // Jika tidak dipilih, disable input
                    inputField.disabled = true;
                    inputField.value = '';
                } else {
                    // Jika dipilih, enable input
                    inputField.disabled = false;
                    inputField.focus();
                }

                // Update semua dropdown options
                updateDropdownOptions();

                // Simpan kriteria yang dipilih
                selectedCriteria[index] = selectedValue;
            });
        });

        // Event listener untuk tombol Cari
        document.getElementById('searchBtn').addEventListener('click', function() {
            const filters = {};
            let hasValidFilter = false;

            selectElements.forEach((select, index) => {
                const inputField = document.getElementById(`input${index + 1}`);
                const criteria = select.value;
                const value = inputField.value.trim();

                if (criteria && value) {
                    filters[criteria] = value;
                    hasValidFilter = true;
                }
            });

            if (!hasValidFilter) {
                alert('Silakan pilih minimal satu kriteria dan masukkan nilainya');
                return;
            }

            // Simpan filter ke localStorage untuk digunakan di table
            localStorage.setItem('mobilFilters', JSON.stringify(filters));
            console.log('Filter yang diterapkan:', filters);

            // Nanti akan ditambah logic untuk filter table
            alert('Filter akan diterapkan dan ditambahkan kemudian (flow untuk cost & benefit masih rancu)'); // alert('Filter akan diterapkan (logic untuk filter akan ditambahkan kemudian)');
        });

        // Event listener untuk tombol Reset
        document.getElementById('resetBtn').addEventListener('click', function() {
            selectElements.forEach(select => select.value = '');
            inputElements.forEach(input => {
                input.value = '';
                input.disabled = true;
            });

            // Clear filter dari localStorage
            localStorage.removeItem('mobilFilters');
            console.log('Filter direset');

            // Update dropdown options
            updateDropdownOptions();
        });

        // Inisialisasi dropdown saat pertama kali load
        updateDropdownOptions();
    });
</script>