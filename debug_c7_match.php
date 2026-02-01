<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Mobil;
use App\Models\Kriteria;

// Get Honda Mobilio
$mobil = Mobil::find(69);

echo "===== DETAIL HONDA MOBILIO (ID 69) =====\n\n";
echo "Nama: {$mobil->nama}\n";
echo "C7 Raw Value: " . var_export($mobil->getRawOriginal('c7'), true) . "\n";
echo "C7 Casted Value: " . var_export($mobil->c7, true) . "\n";
echo "C7 Type: " . gettype($mobil->c7) . "\n";

// Get C7 kriteria dan sub kriterias
$c7 = Kriteria::where('kode', 'C7')->with('subKriterias')->first();
echo "\nC7 Kriteria:\n";
echo "- Nama: {$c7->nama}\n";
echo "- Atribut: {$c7->atribut}\n";
echo "- Sub Kriterias:\n";
foreach ($c7->subKriterias as $sub) {
    echo "  - '{$sub->sub_kriteria}' = Skor {$sub->skor_sub_kriteria} (Atribut: {$sub->atribut})\n";
}

// Try to match manually
echo "\n===== MATCHING TEST =====\n";
$c7Value = $mobil->c7;
echo "Comparing: '$c7Value' (type: " . gettype($c7Value) . ")\n";

foreach ($c7->subKriterias as $sub) {
    $subKriteria = $sub->sub_kriteria;
    $match = strtolower($c7Value) === strtolower($subKriteria);
    echo "Against: '$subKriteria' → Match: " . ($match ? 'YES' : 'NO') . "\n";
}
?>
