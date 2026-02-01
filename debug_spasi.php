<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== PENGECEKAN SUB KRITERIA - C5 & C6 ===\n\n";

echo "C5 - Kapasitas Penumpang:\n";
$c5 = DB::table('sub_kriterias')->where('by_kriteria', 'Kapasitas Penumpang')->get();
foreach ($c5 as $row) {
    echo "  ID: {$row->id}, Sub: '{$row->sub_kriteria}', Skor: {$row->skor_sub_kriteria}\n";
}

echo "\nC6 - Bahan Bakar:\n";
$c6 = DB::table('sub_kriterias')->where('by_kriteria', 'Bahan Bakar')->get();
foreach ($c6 as $row) {
    echo "  ID: {$row->id}, Sub: '{$row->sub_kriteria}', Skor: {$row->skor_sub_kriteria}\n";
}

// Normalize dan validasi
function normalizeString($str) {
    return trim(preg_replace('/\s+/', ' ', $str));
}

echo "\n=== VALIDASI C5 vs PANDUAN ===\n";
$expectedC5 = [
    '> 5 Penumpang' => 3,
    '3 - 4 Penumpang' => 2,
    '1 - 2 Penumpang' => 1
];

foreach ($c5 as $row) {
    $normalized = normalizeString($row->sub_kriteria);
    echo "DB: '{$normalized}' = {$row->skor_sub_kriteria}\n";
}

foreach ($expectedC5 as $desc => $score) {
    echo "Expected: '{$desc}' = {$score}\n";
}
?>
