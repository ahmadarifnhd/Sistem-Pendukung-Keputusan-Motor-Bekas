<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

$mobils = DB::table('mobils')->orderBy('nama')->get();

// Panduan penilaian dari gambar "Panduan Sistem Penilaian Kriteria"
echo "=== ANALISIS DETAIL SKOR PER KRITERIA ===\n\n";
echo "PANDUAN PENILAIAN:\n";
echo "C1 (Harga - Cost):\n";
echo "  < 120 Juta = 5\n";
echo "  120 - 160 Juta = 4\n";
echo "  160 - 220 Juta = 3\n";
echo "  220 - 310 Juta = 2\n";
echo "  > 310 Juta = 1\n\n";

echo "C2 (Kilometer - Cost):\n";
echo "  < 100000 km = 5\n";
echo "  100000 - 180000 km = 4\n";
echo "  180001 - 250000 km = 3\n";
echo "  250001 - 320000 km = 2\n";
echo "  > 320000 km = 1\n\n";

echo "C3 (Tahun - Benefit):\n";
echo "  2025 - 2021 = 5\n";
echo "  2020 - 2016 = 4\n";
echo "  2015 - 2011 = 3\n";
echo "  2010 - 2006 = 2\n";
echo "  2005 - 2001 = 1\n\n";

echo "C4 (Kapasitas Mesin - Benefit):\n";
echo "  > 2500 cc = 5\n";
echo "  >= 2000 cc = 4\n";
echo "  >= 1800 cc = 3\n";
echo "  1500 - 1799 cc = 2\n";
echo "  < 1500 cc = 1\n\n";

echo "C5 (Kapasitas Penumpang - Benefit):\n";
echo "  > 6 Penumpang = 4\n";
echo "  5 - 6 Penumpang = 3\n";
echo "  3 - 4 Penumpang = 2\n";
echo "  1 - 2 Penumpang = 1\n\n";

echo "C6 (Bahan Bakar - Benefit):\n";
echo "  Solar = 2\n";
echo "  Bensin = 1\n\n";

echo str_repeat("=", 140) . "\n";

// Analisis per mobil
foreach ($mobils as $m) {
    $nama = $m->nama;
    $harga = (int)$m->c1;
    $km = (int)$m->c2;
    $tahun = (int)$m->c3;
    $cc = (int)$m->c4;
    $penumpang = (int)$m->c5;
    $bakar = $m->c6;
    
    // Kalkulasi skor yang benar
    $skor_c1 = ($harga < 120) ? 5 : (($harga < 160) ? 4 : (($harga < 220) ? 3 : (($harga < 310) ? 2 : 1)));
    $skor_c2 = ($km < 100000) ? 5 : (($km < 180000) ? 4 : (($km < 250000) ? 3 : (($km < 320000) ? 2 : 1)));
    $skor_c3 = ($tahun >= 2021) ? 5 : (($tahun >= 2016) ? 4 : (($tahun >= 2011) ? 3 : (($tahun >= 2006) ? 2 : 1)));
    $skor_c4 = ($cc > 2500) ? 5 : (($cc >= 2000) ? 4 : (($cc >= 1800) ? 3 : (($cc >= 1500) ? 2 : 1)));
    $skor_c5 = ($penumpang > 6) ? 4 : (($penumpang >= 5) ? 3 : (($penumpang >= 3) ? 2 : 1));
    $skor_c6 = ($bakar === 'Solar' || $bakar === 'Diesel') ? 2 : 1;
    
    echo "\n$nama\n";
    echo "Data Spesifikasi:\n";
    printf("  Harga: %d juta -> Skor C1 yang benar: %d\n", $harga, $skor_c1);
    printf("  Kilometer: %d km -> Skor C2 yang benar: %d\n", $km, $skor_c2);
    printf("  Tahun: %d -> Skor C3 yang benar: %d\n", $tahun, $skor_c3);
    printf("  Kapasitas Mesin: %d cc -> Skor C4 yang benar: %d\n", $cc, $skor_c4);
    printf("  Kapasitas Penumpang: %d -> Skor C5 yang benar: %d\n", $penumpang, $skor_c5);
    printf("  Bahan Bakar: %s -> Skor C6 yang benar: %d\n", $bakar, $skor_c6);
}
