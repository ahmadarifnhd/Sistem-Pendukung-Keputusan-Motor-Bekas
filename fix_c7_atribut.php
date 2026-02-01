<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Updating Kriteria C7 atribut dari 'Cost' menjadi 'Text'...\n";

DB::table('kriterias')
    ->where('kode', 'C7')
    ->update(['atribut' => 'Text']);

echo "✅ Kriteria C7 atribut sudah diubah menjadi 'Text'\n";

// Verifikasi
$c7 = DB::table('kriterias')
    ->where('kode', 'C7')
    ->first();

echo "\nVerifikasi:\n";
echo "Kode: {$c7->kode}\n";
echo "Nama: {$c7->nama}\n";
echo "Atribut: {$c7->atribut}\n";
?>
