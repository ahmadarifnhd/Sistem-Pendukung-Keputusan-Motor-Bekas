@extends('layouts.frontend')

@section('content')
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
        Sistem Pendukung Keputusan (SPK) Pembelian Mobil Bekas Terbaik Menggunakan Metode SAW
    </h3>

    <!-- 🔍 Kolom pencarian (kategori + input + tombol) -->
    <div style="text-align:center; margin-bottom:1.5em;">
        <div class="search-bar"
            style="display:flex; align-items:center; justify-content:center; gap:10px; width:85%; max-width:900px; margin:auto;">

            <!-- <label for="searchInput" style="font-weight:bold; color:white; margin-right:6px; white-space:nowrap;">
                Cari Mobil:
            </label> -->

            <!-- Category dropdown -->
            <div style="position:relative; display:inline-block; vertical-align:middle;">
                <select id="searchCategory"
                    class="search-select"
                    aria-label="Pilih kategori pencarian"
                    style="background:rgba(255,255,255,0.06);
             color:white;
             border:1px solid rgba(255,255,255,0.08);
             padding:8px 36px 8px 10px; /* tambahkan padding-right untuk ruang icon */
             border-radius:8px;
             width:140px;
             min-width:110px;
             text-align:center;
             appearance:none; -webkit-appearance:none; -moz-appearance:none;">
                    <option value="All">Semua Kategori</option>
                    <option value="Harga">Harga</option>
                    <option value="Tahun">Tahun</option>
                    <option value="Kilometer">Kilometer (KM)</option>
                    <option value="Bahan Bakar">Bahan Bakar</option>
                    <option value="Mesin">Mesin (cc)</option>
                    <option value="Seater">Seater</option>
                    <option value="Transmisi">Transmisi</option>
                </select>

                <svg aria-hidden="true" focusable="false"
                    style="position:absolute; right:10px; top:50%; transform:translateY(-50%); pointer-events:none; width:14px; height:14px; color:white;"
                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </div>

            <!-- Text input -->
            <input type="text"
                id="searchInput"
                onkeyup="searchTable(event)"
                placeholder="Cari berdasarkan nama mobil, harga, bahan bakar, tahun, dll..."
                class="search-input"
                style="flex:1;
               padding:10px 16px;
               border-radius:10px;
               border:1px solid rgba(255,255,255,0.06);
               background:rgba(255,255,255,0.03);
               color:white;
               font-size:15px;">

            <!-- Search button -->
            <button id="searchBtn"
                class="search-btn"
                onclick="searchTable()"
                aria-label="Cari"
                style="background:linear-gradient(180deg, rgba(255,255,255,0.08), rgba(255,255,255,0.04));
               border:1px solid rgba(255,255,255,0.08);
               color:white;
               height:44px;
               padding:0 28px;
               border-radius:10px;
               display:inline-flex;
               align-items:center;
               justify-content:center;
               font-weight:600;
               letter-spacing:0.5px;">
                <svg xmlns="http://www.w3.org/2000/svg"
                    width="18" height="18"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    style="margin-right:8px;">
                    <circle cx="11" cy="11" r="7"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                Cari
            </button>
        </div>

        <style>
            /* Placeholder color */
            .search-input::placeholder {
                color: rgba(255, 255, 255, 0.6);
            }

            /* Dropdown options */
            .search-select option {
                background: #111;
                color: #fff;
            }

            .search-select {
                appearance: none;
            }

            /* Hover effect */
            .search-btn:hover {
                transform: translateY(-1px);
                background: linear-gradient(180deg, rgba(255, 255, 255, 0.12), rgba(255, 255, 255, 0.06));
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4);
            }

            /* Responsive */
            @media (max-width: 640px) {
                .search-bar {
                    flex-direction: column;
                    width: 95%;
                }

                .search-select,
                .search-input,
                .search-btn {
                    width: 100%;
                }

                .search-btn {
                    margin-top: 6px;
                }
            }
        </style>
    </div>


    <!-- Tabel data -->
    <div style="overflow-x:auto;">
        <style>
            /* Force all text in the mobilTable to be white and fully opaque */
            #mobilTable,
            #mobilTable thead,
            #mobilTable tbody,
            #mobilTable th,
            #mobilTable td {
                color: #ffffff !important;
                opacity: 1 !important;
            }

            /* Make sure any links or strong/em inside the table are white */
            #mobilTable a,
            #mobilTable a * {
                color: #ffffff !important;
            }

            /* If there are background overlays, ensure cell text remains readable */
            #mobilTable th,
            #mobilTable td {
                text-shadow: none !important;
            }
        </style>
        <table id="mobilTable" class="table table-striped"
            style="width:100%; min-width:1100px; border-collapse:collapse; color:white;">
            <thead>
                <tr style="background:rgba(255,255,255,0.2); color:white; text-align:center;">
                    <th style="padding:8px 12px;">No.</th>
                    <th style="padding:8px 12px;">Nopol</th>
                    <th style="padding:8px 12px;">Nama</th>
                    <th style="padding:8px 12px;">Harga</th>
                    <th style="padding:8px 12px;">Tahun</th>
                    <th style="padding:8px 12px;">Kilometer</th>
                    <th style="padding:8px 12px;">Bahan Bakar</th>
                    <th style="padding:8px 12px;">Mesin</th>
                    <th style="padding:8px 12px;">Seater</th>
                    <th style="padding:8px 12px;">Transmisi</th>
                    <th style="padding:8px 12px;">Ketersediaan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>G3850YQ</td>
                    <td>Nissan Grand Livina</td>
                    <td>110 juta</td>
                    <td>2013</td>
                    <td>100789km</td>
                    <td>Solar</td>
                    <td>1500cc</td>
                    <td>7</td>
                    <td>Matic</td>
                    <td>Tersedia</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>G2770SZE</td>
                    <td>Suzuki Ignis</td>
                    <td>135 juta</td>
                    <td>2017</td>
                    <td>62227km</td>
                    <td>Bensin</td>
                    <td>1200cc</td>
                    <td>7</td>
                    <td>Manual</td>
                    <td>Tersedia</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>G2862TYY</td>
                    <td>Daihatsu Sigra</td>
                    <td>105 juta</td>
                    <td>2019</td>
                    <td>63641km</td>
                    <td>Bensin</td>
                    <td>1000cc</td>
                    <td>7</td>
                    <td>Manual</td>
                    <td>Tersedia</td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>G1056NMQ</td>
                    <td>Daihatsu Terios</td>
                    <td>122 juta</td>
                    <td>2011</td>
                    <td>137989km</td>
                    <td>Solar</td>
                    <td>1500cc</td>
                    <td>7</td>
                    <td>Matic</td>
                    <td>Tersedia</td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>G1500HFI</td>
                    <td>Daihatsu Ayla</td>
                    <td>145 juta</td>
                    <td>2022</td>
                    <td>10261km</td>
                    <td>Bensin</td>
                    <td>1200cc</td>
                    <td>5</td>
                    <td>Matic</td>
                    <td>Tersedia</td>
                </tr>
                <tr>
                    <td>6</td>
                    <td>G2187SKS</td>
                    <td>Toyota Agya</td>
                    <td>115 juta</td>
                    <td>2016</td>
                    <td>120571km</td>
                    <td>Solar</td>
                    <td>1000cc</td>
                    <td>5</td>
                    <td>Matic</td>
                    <td>Tersedia</td>
                </tr>
                <tr>
                    <td>7</td>
                    <td>G2113FFK</td>
                    <td>Honda Brio</td>
                    <td>155 juta</td>
                    <td>2020</td>
                    <td>32564km</td>
                    <td>Bensin</td>
                    <td>1500cc</td>
                    <td>5</td>
                    <td>Matic</td>
                    <td>Tersedia</td>
                </tr>
                <tr>
                    <td>8</td>
                    <td>G2725KVE</td>
                    <td>Toyota Innova</td>
                    <td>168 juta</td>
                    <td>2014</td>
                    <td>128575km</td>
                    <td>Bensin</td>
                    <td>2000cc</td>
                    <td>7</td>
                    <td>Manual</td>
                    <td>Tersedia</td>
                </tr>
                <tr>
                    <td>9</td>
                    <td>G1693PYQ</td>
                    <td>Daihatsu Xenia</td>
                    <td>140 juta</td>
                    <td>2018</td>
                    <td>129256km</td>
                    <td>Bensin</td>
                    <td>1200cc</td>
                    <td>7</td>
                    <td>Manual</td>
                    <td>Tersedia</td>
                </tr>
            </tbody>
        </table>
    </div>
</article>

<!-- 🧠 Script pencarian (dengan filter per-kategori) -->
<script>
    (function() {
        // map kategori ke indeks kolom pada tabel (0-based)
        const categoryIndex = {
            'Harga': 3,
            'Tahun': 4,
            'Kilometer': 5,
            'Bahan Bakar': 6,
            'Mesin': 7,
            'Seater': 8,
            'Transmisi': 9
        };

        const table = document.getElementById('mobilTable');
        const tHead = table && table.tHead ? table.tHead.rows[0] : null;

        function setVisibleColumns(category) {
            // always visible columns: No(0), Nopol(1), Nama(2), KeTersediaan(10)
            const baseCols = [0, 1, 2, 10];

            let visible = [];
            if (!category || category === 'All' || !categoryIndex.hasOwnProperty(category)) {
                // show all columns
                // Determine number of columns from header
                const colCount = tHead ? tHead.cells.length : 11;
                visible = Array.from({
                    length: colCount
                }, (_, i) => i);
            } else {
                visible = baseCols.slice();
                visible.push(categoryIndex[category]);
                // ensure unique and sorted
                visible = Array.from(new Set(visible)).sort((a, b) => a - b);
            }

            // toggle header cells
            if (tHead) {
                for (let i = 0; i < tHead.cells.length; i++) {
                    tHead.cells[i].style.display = visible.indexOf(i) > -1 ? '' : 'none';
                }
            }

            // toggle body cells
            const rows = table.tBodies[0] ? table.tBodies[0].rows : table.getElementsByTagName('tr');
            for (let r = 0; r < rows.length; r++) {
                const cells = rows[r].cells;
                for (let c = 0; c < cells.length; c++) {
                    cells[c].style.display = visible.indexOf(c) > -1 ? '' : 'none';
                }
            }
        }

        function searchTable(event) {
            let input = document.getElementById('searchInput');
            let filter = (input.value || '').toLowerCase();
            let category = document.getElementById('searchCategory').value;
            let tr = table.getElementsByTagName('tr');

            for (let i = 1; i < tr.length; i++) { // skip header
                let td = tr[i].getElementsByTagName('td');
                let match = false;

                if (!filter) {
                    match = true;
                } else if (category && category !== 'All' && categoryIndex.hasOwnProperty(category)) {
                    let idx = categoryIndex[category];
                    if (td[idx]) {
                        let textValue = (td[idx].textContent || td[idx].innerText).toLowerCase();
                        if (textValue.indexOf(filter) > -1) match = true;
                    }
                } else {
                    for (let j = 0; j < td.length; j++) {
                        if (td[j] && td[j].style.display !== 'none') { // only check visible cells
                            let textValue = (td[j].textContent || td[j].innerText).toLowerCase();
                            if (textValue.indexOf(filter) > -1) {
                                match = true;
                                break;
                            }
                        }
                    }
                }

                tr[i].style.display = match ? '' : 'none';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const inputEl = document.getElementById('searchInput');
            const selectEl = document.getElementById('searchCategory');

            // initialize visible columns based on current select
            setVisibleColumns(selectEl.value);

            // events
            inputEl.addEventListener('keyup', function(e) {
                searchTable(e);
            });
            inputEl.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    searchTable();
                }
            });
            selectEl.addEventListener('change', function() {
                setVisibleColumns(this.value);
                searchTable();
            });

            // also expose functions to window for debugging if needed
            window._setVisibleColumns = setVisibleColumns;
            window._searchTable = searchTable;
        });
    })();
</script>
@endsection