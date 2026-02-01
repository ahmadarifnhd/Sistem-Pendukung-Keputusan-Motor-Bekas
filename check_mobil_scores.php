<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Mobil;
use Illuminate\Support\Facades\DB;

// Direct database query
$mobils = DB::table('mobils')->orderBy('nama')->get();

echo "=== DATA MOBIL DARI DATABASE ===\n\n";
echo count($mobils) . " mobils ditemukan\n\n";

foreach ($mobils as $mobil) {
    echo "Nama: " . $mobil->nama . "\n";
    echo "  Harga: " . $mobil->harga . " juta\n";
    echo "  Kilometer: " . $mobil->kilometer . " km\n";
    echo "  Tahun: " . $mobil->tahun . "\n";
    echo "  Kapasitas Mesin: " . $mobil->kapasitas_mesin . " cc\n";
    echo "  Jml Kursi: " . $mobil->jml_kursi . "\n";
    echo "  Bahan Bakar: " . $mobil->bahan_bakar . "\n\n";
}
