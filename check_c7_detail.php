<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "===== CEK SUB KRITERIA C7 =====\n\n";
$c7 = DB::table('sub_kriterias')->where('by_kriteria', 'Biaya Perawatan')->get();
if (count($c7) > 0) {
    foreach ($c7 as $row) {
        echo "Sub Kriteria: {$row->sub_kriteria}\n";
        echo "Skor: {$row->skor_sub_kriteria}\n";
        echo "---\n";
    }
} else {
    echo "TIDAK ADA SUB KRITERIA C7!\n";
}

echo "\n===== CEK DATA MOBIL UNTUK C7 =====\n\n";
$mobils = DB::table('mobils')->select('id', 'nama', 'c7')->get();
foreach ($mobils as $m) {
    echo "ID: {$m->id} | Nama: {$m->nama} | C7 Value: {$m->c7}\n";
}

echo "\n===== CEK KRITERIA TABLE =====\n\n";
$kriteria = DB::table('kriterias')->get();
foreach ($kriteria as $k) {
    echo "Kode: {$k->kode} | Nama: {$k->nama} | Bobot: {$k->bobot}\n";
}
?>
