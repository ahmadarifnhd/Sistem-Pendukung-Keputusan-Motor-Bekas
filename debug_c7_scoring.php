<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "===== DETAIL CEK SUB KRITERIA C7 =====\n\n";
$c7 = DB::table('sub_kriterias')
    ->where('by_kriteria', 'Biaya Perawatan')
    ->get();

foreach ($c7 as $row) {
    echo "Sub Kriteria: '{$row->sub_kriteria}'\n";
    echo "Skor: {$row->skor_sub_kriteria}\n";
    echo "Atribut: {$row->atribut}\n";
    echo "---\n";
}

echo "\n===== DATA MOBIL DENGAN C7 =====\n\n";
$mobil = DB::table('mobils')
    ->where('id', 69)
    ->first();

echo "ID: {$mobil->id}\n";
echo "Nama: {$mobil->nama}\n";
echo "C7 Value: '{$mobil->c7}'\n";
echo "C7 Type: " . gettype($mobil->c7) . "\n";

// Check kriteria C7
echo "\n===== CEK KRITERIA C7 =====\n\n";
$k7 = DB::table('kriterias')
    ->where('kode', 'C7')
    ->first();

if ($k7) {
    echo "Kode: {$k7->kode}\n";
    echo "Nama: {$k7->nama}\n";
    echo "Atribut: {$k7->atribut}\n";
    echo "Bobot: {$k7->bobot}\n";
}
?>
