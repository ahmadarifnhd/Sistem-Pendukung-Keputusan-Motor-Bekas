<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

$mobils = DB::table('mobils')->orderBy('nama')->get();

// Data dari gambar "Skor Per Kriteria (Berdasarkan Range)"
$gambarData = [
    'Daihatsu Ayla' => ['C1'=>5, 'C2'=>5, 'C3'=>5, 'C4'=>1, 'C5'=>3, 'C6'=>1],
    'Daihatsu Terios' => ['C1'=>4, 'C2'=>4, 'C3'=>4, 'C4'=>2, 'C5'=>4, 'C6'=>1],
    'Honda Brio' => ['C1'=>4, 'C2'=>5, 'C3'=>4, 'C4'=>1, 'C5'=>3, 'C6'=>1],
    'Honda HRV' => ['C1'=>3, 'C2'=>5, 'C3'=>3, 'C4'=>2, 'C5'=>3, 'C6'=>1],
    'Honda Jazz' => ['C1'=>2, 'C2'=>5, 'C3'=>4, 'C4'=>2, 'C5'=>3, 'C6'=>1],
    'Honda Mobilio' => ['C1'=>4, 'C2'=>5, 'C3'=>4, 'C4'=>2, 'C5'=>4, 'C6'=>1],
    'Hondaa HRV' => ['C1'=>1, 'C2'=>5, 'C3'=>5, 'C4'=>2, 'C5'=>3, 'C6'=>1],
    'Mitsubishi Pajero' => ['C1'=>1, 'C2'=>5, 'C3'=>4, 'C4'=>4, 'C5'=>4, 'C6'=>2],
    'Mitsubishi Xpander' => ['C1'=>2, 'C2'=>5, 'C3'=>5, 'C4'=>2, 'C5'=>4, 'C6'=>1],
    'Suzuki Ertiga' => ['C1'=>5, 'C2'=>4, 'C3'=>3, 'C4'=>2, 'C5'=>4, 'C6'=>1],
    'Suzuki Ertigaa' => ['C1'=>3, 'C2'=>5, 'C3'=>5, 'C4'=>2, 'C5'=>4, 'C6'=>1],
    'Toyota Agya' => ['C1'=>4, 'C2'=>5, 'C3'=>4, 'C4'=>1, 'C5'=>3, 'C6'=>1],
    'Toyota Innova' => ['C1'=>2, 'C2'=>4, 'C3'=>4, 'C4'=>4, 'C5'=>4, 'C6'=>2],
    'Toyota Yaris' => ['C1'=>5, 'C2'=>4, 'C3'=>3, 'C4'=>2, 'C5'=>3, 'C6'=>1],
];

// Helper function untuk menghitung skor yang benar
function hitungSkor($harga, $km, $tahun, $cc, $penumpang, $bakar) {
    $skor_c1 = ($harga < 120) ? 5 : (($harga < 160) ? 4 : (($harga < 220) ? 3 : (($harga < 310) ? 2 : 1)));
    $skor_c2 = ($km < 100000) ? 5 : (($km < 180000) ? 4 : (($km < 250000) ? 3 : (($km < 320000) ? 2 : 1)));
    $skor_c3 = ($tahun >= 2021) ? 5 : (($tahun >= 2016) ? 4 : (($tahun >= 2011) ? 3 : (($tahun >= 2006) ? 2 : 1)));
    $skor_c4 = ($cc > 2500) ? 5 : (($cc >= 2000) ? 4 : (($cc >= 1800) ? 3 : (($cc >= 1500) ? 2 : 1)));
    $skor_c5 = ($penumpang > 6) ? 4 : (($penumpang >= 5) ? 3 : (($penumpang >= 3) ? 2 : 1));
    $skor_c6 = ($bakar === 'Solar' || $bakar === 'Diesel') ? 2 : 1;
    
    return [
        'C1' => $skor_c1,
        'C2' => $skor_c2,
        'C3' => $skor_c3,
        'C4' => $skor_c4,
        'C5' => $skor_c5,
        'C6' => $skor_c6
    ];
}

echo "=== PERBANDINGAN SKOR DI GAMBAR VS SKOR YANG BENAR ===\n\n";
echo sprintf("%-30s | %7s | %7s | %7s | %7s | %7s | %7s | %7s\n", 
    "NAMA", "C1", "C2", "C3", "C4", "C5", "C6", "STATUS");
echo str_repeat("-", 135) . "\n";

$errors = [];
foreach ($mobils as $m) {
    $nama = $m->nama;
    $harga = (int)$m->c1;
    $km = (int)$m->c2;
    $tahun = (int)$m->c3;
    $cc = (int)$m->c4;
    $penumpang = (int)$m->c5;
    $bakar = $m->c6;
    
    $skorBenar = hitungSkor($harga, $km, $tahun, $cc, $penumpang, $bakar);
    $skorGambar = $gambarData[$nama] ?? null;
    
    if (!$skorGambar) {
        continue;
    }
    
    // Cek apakah ada yang tidak cocok
    $ada_error = false;
    foreach (['C1', 'C2', 'C3', 'C4', 'C5', 'C6'] as $kriteria) {
        if ($skorBenar[$kriteria] !== $skorGambar[$kriteria]) {
            $ada_error = true;
            $errors[] = [
                'nama' => $nama,
                'kriteria' => $kriteria,
                'gambar' => $skorGambar[$kriteria],
                'benar' => $skorBenar[$kriteria],
                'harga' => $harga,
                'km' => $km,
                'tahun' => $tahun,
                'cc' => $cc,
                'penumpang' => $penumpang,
                'bakar' => $bakar
            ];
        }
    }
    
    $status = $ada_error ? "❌ SALAH" : "✓ BENAR";
    printf("%-30s | %7s | %7s | %7s | %7s | %7s | %7s | %7s\n",
        substr($nama, 0, 28),
        $skorBenar['C1'],
        $skorBenar['C2'],
        $skorBenar['C3'],
        $skorBenar['C4'],
        $skorBenar['C5'],
        $skorBenar['C6'],
        $status
    );
}

echo "\n\n=== DETAIL KESALAHAN ===\n\n";
if (count($errors) > 0) {
    foreach ($errors as $err) {
        echo "MOBIL: " . $err['nama'] . "\n";
        echo "  KRITERIA: " . $err['kriteria'] . "\n";
        echo "    Data: ";
        if ($err['kriteria'] === 'C1') {
            echo "Harga = " . $err['harga'] . " juta";
        } elseif ($err['kriteria'] === 'C2') {
            echo "Kilometer = " . $err['km'] . " km";
        } elseif ($err['kriteria'] === 'C3') {
            echo "Tahun = " . $err['tahun'];
        } elseif ($err['kriteria'] === 'C4') {
            echo "CC = " . $err['cc'];
        } elseif ($err['kriteria'] === 'C5') {
            echo "Penumpang = " . $err['penumpang'];
        } elseif ($err['kriteria'] === 'C6') {
            echo "Bakar = " . $err['bakar'];
        }
        echo "\n";
        echo "    Skor di Gambar: " . $err['gambar'] . "\n";
        echo "    Skor yang Benar: " . $err['benar'] . "\n\n";
    }
} else {
    echo "Semua skor di gambar sudah BENAR!\n";
}
