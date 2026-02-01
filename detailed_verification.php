<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== VERIFIKASI DETAIL SKOR VS PANDUAN ===\n\n";

// Panduan dari gambar
$panduan = [
    'C1' => [
        '< 120 Juta' => 5,
        '120 - 160 Juta' => 4,
        '160 - 220 Juta' => 3,
        '220 - 310 Juta' => 2,
        '> 310 Juta' => 1,
    ],
    'C2' => [
        '< 100000 km' => 5,
        '100000 - 180000 km' => 4,
        '180001 - 250000 km' => 3,
        '250001 - 320000 km' => 2,
        '> 320000 km' => 1,
    ],
    'C3' => [
        '2025 - 2021' => 5,
        '2020 - 2016' => 4,
        '2015 - 2011' => 3,
        '2010 - 2006' => 2,
        '2005 - 2001' => 1,
    ],
    'C4' => [
        '> 2500 CC' => 5,
        '>= 2000 CC' => 4,
        '>= 1800 CC' => 3,
        '1500 - 1799 CC' => 2,
        '< 1500 CC' => 1,
    ],
    'C5' => [
        '5 - 6 Penumpang' => 3,
        '3 - 4 Penumpang' => 2,
        '1 - 2 Penumpang' => 1,
    ],
    'C6' => [
        'Solar' => 2,
        'Bensin' => 1,
    ],
];

$mobils = DB::table('mobils')->orderBy('nama')->get();
$issues = [];

echo "DATA MOBIL DAN VERIFIKASI:\n";
echo str_repeat("=", 120) . "\n\n";

foreach ($mobils as $mobil) {
    $c1 = intval($mobil->c1);
    $c2 = intval($mobil->c2);
    $c3 = intval($mobil->c3);
    $c4 = intval($mobil->c4);
    $c5 = intval($mobil->c5);
    $c6 = strtolower(trim($mobil->c6));
    
    echo "📍 {$mobil->nama}\n";
    echo "   Raw Data: C1={$c1}, C2={$c2}, C3={$c3}, C4={$c4}, C5={$c5}, C6={$c6}\n";
    
    // C1 - Harga
    if ($c1 < 120) {
        $skorC1 = 5;
        $rangeC1 = '< 120 Juta';
    } elseif ($c1 <= 160) {
        $skorC1 = 4;
        $rangeC1 = '120 - 160 Juta';
    } elseif ($c1 <= 220) {
        $skorC1 = 3;
        $rangeC1 = '160 - 220 Juta';
    } elseif ($c1 <= 310) {
        $skorC1 = 2;
        $rangeC1 = '220 - 310 Juta';
    } else {
        $skorC1 = 1;
        $rangeC1 = '> 310 Juta';
    }
    
    // C2 - Kilometer
    if ($c2 < 100000) {
        $skorC2 = 5;
        $rangeC2 = '< 100000 km';
    } elseif ($c2 <= 180000) {
        $skorC2 = 4;
        $rangeC2 = '100000 - 180000 km';
    } elseif ($c2 <= 250000) {
        $skorC2 = 3;
        $rangeC2 = '180001 - 250000 km';
    } elseif ($c2 <= 320000) {
        $skorC2 = 2;
        $rangeC2 = '250001 - 320000 km';
    } else {
        $skorC2 = 1;
        $rangeC2 = '> 320000 km';
    }
    
    // C3 - Tahun
    if ($c3 >= 2021) {
        $skorC3 = 5;
        $rangeC3 = '2025 - 2021';
    } elseif ($c3 >= 2016) {
        $skorC3 = 4;
        $rangeC3 = '2020 - 2016';
    } elseif ($c3 >= 2011) {
        $skorC3 = 3;
        $rangeC3 = '2015 - 2011';
    } elseif ($c3 >= 2006) {
        $skorC3 = 2;
        $rangeC3 = '2010 - 2006';
    } else {
        $skorC3 = 1;
        $rangeC3 = '2005 - 2001';
    }
    
    // C4 - Kapasitas Mesin
    if ($c4 > 2500) {
        $skorC4 = 5;
        $rangeC4 = '> 2500 CC';
    } elseif ($c4 >= 2000) {
        $skorC4 = 4;
        $rangeC4 = '>= 2000 CC';
    } elseif ($c4 >= 1800) {
        $skorC4 = 3;
        $rangeC4 = '>= 1800 CC';
    } elseif ($c4 >= 1500) {
        $skorC4 = 2;
        $rangeC4 = '1500 - 1799 CC';
    } else {
        $skorC4 = 1;
        $rangeC4 = '< 1500 CC';
    }
    
    // C5 - Kapasitas Penumpang
    if ($c5 >= 5 && $c5 <= 6) {
        $skorC5 = 3;
        $rangeC5 = '5 - 6 Penumpang';
    } elseif ($c5 >= 3 && $c5 <= 4) {
        $skorC5 = 2;
        $rangeC5 = '3 - 4 Penumpang';
    } elseif ($c5 >= 1 && $c5 <= 2) {
        $skorC5 = 1;
        $rangeC5 = '1 - 2 Penumpang';
    } else {
        $skorC5 = -1; // TIDAK SESUAI PANDUAN
        $rangeC5 = "❌ TIDAK ADA RANGE (nilai={$c5})";
    }
    
    // C6 - Bahan Bakar
    if ($c6 === 'solar') {
        $skorC6 = 2;
        $rangeC6 = 'Solar';
    } else {
        $skorC6 = 1;
        $rangeC6 = 'Bensin';
    }
    
    echo "   Skor Benar: C1={$skorC1} ({$rangeC1}), C2={$skorC2} ({$rangeC2}), C3={$skorC3} ({$rangeC3}), C4={$skorC4} ({$rangeC4}), C5={$skorC5} ({$rangeC5}), C6={$skorC6} ({$rangeC6})\n";
    
    if ($skorC5 == -1) {
        $issues[] = [
            'nama' => $mobil->nama,
            'kriteria' => 'C5',
            'nilai' => $c5,
            'masalah' => 'Kapasitas penumpang tidak sesuai panduan (bukan 1-2, 3-4, atau 5-6)'
        ];
    }
    
    echo "\n";
}

if (!empty($issues)) {
    echo "\n" . str_repeat("=", 120) . "\n";
    echo "❌ MASALAH DITEMUKAN:\n\n";
    foreach ($issues as $issue) {
        echo "📌 {$issue['nama']} - {$issue['kriteria']}\n";
        echo "   Masalah: {$issue['masalah']}\n";
        echo "   Nilai: {$issue['nilai']}\n\n";
    }
} else {
    echo "\n" . str_repeat("=", 120) . "\n";
    echo "✅ SEMUA SKOR SUDAH SESUAI PANDUAN!\n";
}
?>
