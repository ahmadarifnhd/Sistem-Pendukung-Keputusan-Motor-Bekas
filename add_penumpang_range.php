<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Menambahkan sub kriteria C5 untuk kapasitas > 6 penumpang...\n\n";

// Cek apakah sudah ada
$existing = DB::table('sub_kriterias')
    ->where('by_kriteria', 'Kapasitas Penumpang')
    ->where('sub_kriteria', '> 6 Penumpang')
    ->first();

if ($existing) {
    echo "✓ Sub kriteria > 6 Penumpang sudah ada\n";
} else {
    $newSubKriteria = [
        'sub_kriteria' => '> 6 Penumpang',
        'skor_sub_kriteria' => 3,
        'by_kriteria' => 'Kapasitas Penumpang',
        'atribut' => 'Benefit',
    ];
    
    DB::table('sub_kriterias')->insert($newSubKriteria);
    echo "✓ Sub kriteria ditambahkan!\n";
}

// Verifikasi
echo "\nC5 - Kapasitas Penumpang (AFTER UPDATE):\n";
$c5 = DB::table('sub_kriterias')
    ->where('by_kriteria', 'Kapasitas Penumpang')
    ->orderBy('skor_sub_kriteria', 'desc')
    ->get();

foreach ($c5 as $row) {
    echo "  - {$row->sub_kriteria} = Skor {$row->skor_sub_kriteria}\n";
}
?>
