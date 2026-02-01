<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== PENGECEKAN SUB KRITERIA - C5 & C6 ===\n\n";

echo "C5 - Kapasitas Penumpang:\n";
$c5 = DB::table('sub_kriterias')->where('by_kriteria', 'Kapasitas Penumpang')->get();
foreach ($c5 as $row) {
    echo "  - {$row->sub_kriteria} = Skor {$row->skor_sub_kriteria}\n";
}

echo "\nC6 - Bahan Bakar:\n";
$c6 = DB::table('sub_kriterias')->where('by_kriteria', 'Bahan Bakar')->get();
foreach ($c6 as $row) {
    echo "  - {$row->sub_kriteria} = Skor {$row->skor_sub_kriteria}\n";
}

echo "\n=== STATUS ===\n";
echo "C5 - Kapasitas Penumpang: " . count($c5) . " sub kriteria\n";
echo "C6 - Bahan Bakar: " . count($c6) . " sub kriteria\n";

// Cek apakah sub kriteria sudah sesuai dengan gambar
$expectedC5 = [
    '> 5 Penumpang' => 3,
    '3 - 4 Penumpang' => 2,
    '1 - 2 Penumpang' => 1
];

$expectedC6 = [
    'Solar' => 2,
    'Bensin' => 1
];

echo "\n=== VALIDASI C5 vs PANDUAN ===\n";
$c5Valid = true;
foreach ($expectedC5 as $desc => $score) {
    $found = false;
    foreach ($c5 as $row) {
        if (strtolower(trim($row->sub_kriteria)) === strtolower(trim($desc))) {
            if ($row->skor_sub_kriteria == $score) {
                echo "✓ {$desc} = {$score}\n";
                $found = true;
            } else {
                echo "✗ {$desc} = {$row->skor_sub_kriteria} (SEHARUSNYA {$score})\n";
                $c5Valid = false;
                $found = true;
            }
        }
    }
    if (!$found) {
        echo "✗ {$desc} TIDAK DITEMUKAN\n";
        $c5Valid = false;
    }
}

echo "\n=== VALIDASI C6 vs PANDUAN ===\n";
$c6Valid = true;
foreach ($expectedC6 as $desc => $score) {
    $found = false;
    foreach ($c6 as $row) {
        if (strtolower(trim($row->sub_kriteria)) === strtolower(trim($desc))) {
            if ($row->skor_sub_kriteria == $score) {
                echo "✓ {$desc} = {$score}\n";
                $found = true;
            } else {
                echo "✗ {$desc} = {$row->skor_sub_kriteria} (SEHARUSNYA {$score})\n";
                $c6Valid = false;
                $found = true;
            }
        }
    }
    if (!$found) {
        echo "✗ {$desc} TIDAK DITEMUKAN\n";
        $c6Valid = false;
    }
}

if ($c5Valid && $c6Valid) {
    echo "\n✅ SEMUA SUB KRITERIA SUDAH BENAR!\n";
} else {
    echo "\n❌ ADA SUB KRITERIA YANG SALAH\n";
}
?>
