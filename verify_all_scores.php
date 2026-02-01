<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== VERIFIKASI SKOR SEMUA MOBIL VS PANDUAN ===\n\n";

$mobils = DB::table('mobils')->orderBy('id')->get();

foreach ($mobils as $mobil) {
    $nama = $mobil->nama;
    $harga = $mobil->c1;
    $km = $mobil->c2;
    $tahun = intval($mobil->c3);
    $cc = $mobil->c4;
    $penumpang = $mobil->c5;
    $bb = strtolower(trim($mobil->c6));
    
    // Hitung skor sesuai panduan
    if ($harga < 120000000) {
        $skorC1 = 5;
    } elseif ($harga <= 160000000) {
        $skorC1 = 4;
    } elseif ($harga <= 220000000) {
        $skorC1 = 3;
    } elseif ($harga <= 310000000) {
        $skorC1 = 2;
    } else {
        $skorC1 = 1;
    }
    
    if ($km < 100000) {
        $skorC2 = 5;
    } elseif ($km <= 180000) {
        $skorC2 = 4;
    } elseif ($km <= 250000) {
        $skorC2 = 3;
    } elseif ($km <= 320000) {
        $skorC2 = 2;
    } else {
        $skorC2 = 1;
    }
    
    if ($tahun >= 2021) {
        $skorC3 = 5;
    } elseif ($tahun >= 2016) {
        $skorC3 = 4;
    } elseif ($tahun >= 2011) {
        $skorC3 = 3;
    } elseif ($tahun >= 2006) {
        $skorC3 = 2;
    } else {
        $skorC3 = 1;
    }
    
    if ($cc > 2500) {
        $skorC4 = 5;
    } elseif ($cc >= 2000) {
        $skorC4 = 4;
    } elseif ($cc >= 1800) {
        $skorC4 = 3;
    } elseif ($cc >= 1500) {
        $skorC4 = 2;
    } else {
        $skorC4 = 1;
    }
    
    if ($penumpang > 5) {
        $skorC5 = 3;
    } elseif ($penumpang >= 3) {
        $skorC5 = 2;
    } else {
        $skorC5 = 1;
    }
    
    if (strpos($bb, 'solar') !== false || strpos($bb, 'diesel') !== false) {
        $skorC6 = 2;
    } else {
        $skorC6 = 1;
    }
    
    echo "{$nama}:\n";
    echo "  Data: H={$harga}, KM={$km}, TH={$tahun}, CC={$cc}, P={$penumpang}, BB={$mobil->c6}\n";
    echo "  Skor: C1={$skorC1}, C2={$skorC2}, C3={$skorC3}, C4={$skorC4}, C5={$skorC5}, C6={$skorC6}\n";
    echo "\n";
}
?>
